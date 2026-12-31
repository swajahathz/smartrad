import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import ColumnPicker, { useColumnVisibility } from '../components/ui/ColumnPicker';
import { useAuth } from '../context/AuthContext';
import { getManagerHierarchy, getSubscriberOnlineAjax } from '../services/api';
import { formatBytes, formatLiveDuration } from '../utils/subscriberHelpers';

const PAGE_LENGTHS = [10, 25, 50, 100];
/** Shared by the Online and Offline pages. */
const COLUMN_STORAGE_KEY = 'fiberish-online-columns';

const SESSION_COLUMNS = [
  { id: 'user', label: 'User', locked: true },
  { id: 'service', label: 'Service' },
  { id: 'session', label: 'Login / Time' },
  { id: 'usage', label: 'Usage' },
  { id: 'ip', label: 'IP' },
  { id: 'expiration', label: 'Expiration' },
  { id: 'mac', label: 'MAC' },
  { id: 'nas', label: 'NAS' },
  { id: 'owner', label: 'Owner', hidden: true },
  { id: 'address', label: 'Address', hidden: true },
];

const MUTED_COLUMNS = new Set(['mac', 'nas', 'owner', 'address']);

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'Subdealer',
  6: 'Junior',
};

const ONLINE_LIST_OPTIONS = [
  { value: 'online', label: 'Online' },
  { value: 'online_expire', label: 'Expire Online' },
  { value: 'online_disable', label: 'Disable Online' },
];

const OFFLINE_LIST_OPTIONS = [
  { value: 'offline', label: 'Active Offline' },
];

function defaultFilters(listMode) {
  return {
    managerId: '0',
    listStatus: listMode === 'offline' ? 'offline' : 'online',
    search: '',
  };
}

function formatCount(n) {
  return Number(n || 0).toLocaleString('en-IN');
}

function ExpirationCell({ expiration, status }) {
  if (!expiration) return <span className="sz-muted-dash">—</span>;

  const exp = new Date(expiration);
  const now = new Date();
  const diffMs = Math.abs(now - exp);
  const totalHours = Math.floor(diffMs / (1000 * 60 * 60));
  const days = Math.floor(totalHours / 24);
  const hours = totalHours % 24;
  const isActive = status !== 'expired';
  const tip = isActive
    ? `${days} day${days !== 1 ? 's' : ''} ${hours} hour${hours !== 1 ? 's' : ''} remaining`
    : `Expired ${days} day${days !== 1 ? 's' : ''} ${hours} hour${hours !== 1 ? 's' : ''} ago`;

  return (
    <div className={`sz-exp-tip ${isActive ? 'is-ok' : 'is-expired'}`}>
      <span className="sz-exp-date">{expiration}</span>
      <i className={`bx ${isActive ? 'bx-time-five' : 'bx-error-circle'}`} aria-hidden="true" />
      <div className="sz-exp-popup" role="tooltip">{tip}</div>
    </div>
  );
}

function SessionCell({ startTime, isOffline }) {
  if (!startTime) return <span className="sz-muted-dash">—</span>;
  const duration = formatLiveDuration(startTime);
  return (
    <div className="sz-session-cell">
      <span className="sz-session-login">{startTime}</span>
      <span className={`sz-session-uptime ${isOffline ? 'is-down' : 'is-up'}`}>
        {isOffline ? 'Down' : 'Up'} {duration}
      </span>
    </div>
  );
}

function UsageCell({ download, upload }) {
  const hasDown = download != null && download !== '' && Number(download) !== 0;
  const hasUp = upload != null && upload !== '' && Number(upload) !== 0;
  if (!hasDown && !hasUp && (download == null || download === '') && (upload == null || upload === '')) {
    return <span className="sz-muted-dash">—</span>;
  }
  return (
    <span className="sz-usage-pill">
      <i className="bx bx-down-arrow-alt" aria-hidden="true" />
      {formatBytes(download)}
      <span className="sz-usage-sep">|</span>
      {formatBytes(upload)}
      <i className="bx bx-up-arrow-alt" aria-hidden="true" />
    </span>
  );
}

function sessionColumnContent(id, row, { isOffline, dotClass, listLabel }) {
  switch (id) {
    case 'user':
      return (
        <div className="sz-user-cell-stack">
          <div className="sz-user-top">
            <Link
              to={`/subscriber_info/${encodeURIComponent(row.username)}`}
              className="sz-user-link"
            >
              {row.username || '—'}
            </Link>
            <span className={`sz-online-dot ${dotClass}`} title={listLabel} />
          </div>
          <strong className="sz-user-name">
            {`${row.firstname || ''} ${row.lastname || ''}`.trim() || '—'}
          </strong>
        </div>
      );
    case 'service':
      return row.srvid?.srvname
        ? <span className="sz-pill sz-pill-service">{row.srvid.srvname}</span>
        : <span className="sz-muted-dash">—</span>;
    case 'session':
      return <SessionCell startTime={row.acctstarttime} isOffline={isOffline} />;
    case 'usage':
      return <UsageCell download={row.acctoutputoctets} upload={row.acctinputoctets} />;
    case 'ip':
      return (
        <span className="sz-pill sz-pill-service">
          {row.framedipaddress || row.ipaddress || '—'}
        </span>
      );
    case 'expiration':
      return <ExpirationCell expiration={row.expiration} status={row.status} />;
    case 'mac':
      return row.callingstationid || '—';
    case 'nas':
      return row.nas_name || row.nasipaddress || '—';
    case 'owner':
      return row.owner?.managername || '—';
    case 'address':
      return row.address || '—';
    default:
      return '—';
  }
}

export default function OnlineUsers({ listMode = 'online' }) {
  const isOfflinePage = listMode === 'offline';
  const listOptions = isOfflinePage ? OFFLINE_LIST_OPTIONS : ONLINE_LIST_OPTIONS;
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const initialFilters = defaultFilters(listMode);

  /** Draft filters — changed by selects/inputs; applied only on Search */
  const [managerId, setManagerId] = useState(initialFilters.managerId);
  const [listStatus, setListStatus] = useState(initialFilters.listStatus);
  const [search, setSearch] = useState(initialFilters.search);
  /** Applied filters — drive API calls */
  const [applied, setApplied] = useState(initialFilters);

  const [managers, setManagers] = useState([]);
  const [managersLoading, setManagersLoading] = useState(true);
  const [rows, setRows] = useState([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(25);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [columnVisibility, setColumnVisibility] = useColumnVisibility(SESSION_COLUMNS, COLUMN_STORAGE_KEY);
  const visibleColumns = SESSION_COLUMNS.filter((col) => columnVisibility[col.id]);
  const tableColSpan = 1 + visibleColumns.length;
  const [, setTick] = useState(0);
  const fetchSeq = useRef(0);

  const roleName = ROLE_NAMES[Number(rolesId)] || 'Manager';
  const listStatusForApi = isOfflinePage ? 'offline' : (applied.listStatus === 'offline' ? 'online' : applied.listStatus);
  const isOffline = listStatusForApi === 'offline';

  const prevListMode = useRef(listMode);
  useEffect(() => {
    if (prevListMode.current === listMode) return;
    prevListMode.current = listMode;
    const next = defaultFilters(listMode);
    fetchSeq.current += 1;
    setListStatus(next.listStatus);
    setSearch('');
    setPage(0);
    setRows([]);
    setTotal(0);
    setError('');
    setApplied((prev) => ({
      managerId: prev?.managerId || next.managerId,
      listStatus: next.listStatus,
      search: '',
    }));
  }, [listMode]);

  useEffect(() => {
    if (isOffline) return undefined;
    const id = setInterval(() => setTick((n) => n + 1), 1000);
    return () => clearInterval(id);
  }, [isOffline]);

  useEffect(() => {
    if (!userId) return;
    setManagersLoading(true);
    getManagerHierarchy(true)
      .then(({ data }) => setManagers(Array.isArray(data) ? data : []))
      .catch(() => setManagers([]))
      .finally(() => setManagersLoading(false));
  }, [userId]);

  const loadRows = useCallback(async () => {
    if (!userId || !applied) return;
    const seq = ++fetchSeq.current;
    setLoading(true);
    setError('');
    try {
      const isAll = String(applied.managerId) === '0';
      const ownerId = isAll ? userId : applied.managerId;
      const allFlag = isAll ? 0 : 1;

      const { data } = await getSubscriberOnlineAjax(ownerId, allFlag, listStatusForApi, {
        draw: 1,
        start: page * pageLength,
        length: pageLength,
        search: { value: applied.search },
      });
      if (seq !== fetchSeq.current) return;
      setRows(Array.isArray(data?.data) ? data.data : []);
      setTotal(Number(data?.recordsFiltered ?? data?.recordsTotal ?? 0) || 0);
    } catch (err) {
      if (seq !== fetchSeq.current) return;
      setRows([]);
      setTotal(0);
      setError(err.response?.data?.message || 'Failed to load users');
    } finally {
      if (seq === fetchSeq.current) setLoading(false);
    }
  }, [userId, applied, page, pageLength, listStatusForApi]);

  useEffect(() => {
    loadRows();
  }, [loadRows]);

  const totalPages = pageLength > 0 ? Math.max(1, Math.ceil(total / pageLength)) : 1;
  const from = total === 0 ? 0 : page * pageLength + 1;
  const to = Math.min(total, (page + 1) * pageLength);

  const managerOptions = useMemo(() => {
    const opts = [{ value: '0', label: `All under me (${roleName})` }];
    managers.forEach((m) => {
      if (m?.user_id == null) return;
      const role = m.actype || ROLE_NAMES[Number(m.roles_id)] || 'Manager';
      opts.push({
        value: String(m.user_id),
        label: `${m.managername || m.username || m.user_id} | ${role}`,
      });
    });
    return opts;
  }, [managers, roleName]);

  const listLabel = listOptions.find((o) => o.value === listStatusForApi)?.label
    || (isOfflinePage ? 'Active Offline' : 'Online');

  const handleSearch = (e) => {
    e.preventDefault();
    setPage(0);
    setApplied({
      managerId,
      listStatus: isOfflinePage ? 'offline' : listStatus,
      search: search.trim(),
    });
  };

  const legendClass =
    listStatusForApi === 'offline'
      ? 'is-off'
      : listStatusForApi === 'online_expire'
        ? 'is-expire'
        : listStatusForApi === 'online_disable'
          ? 'is-disable'
          : 'is-on';

  return (
    <div className={`sz-users-page ${isOfflinePage ? 'is-offline' : 'is-online'}`}>
      <div className="sz-users-head">
        <div>
          <h2>{isOfflinePage ? 'Offline Users' : 'Online Users'}</h2>
          <p>
            {isOfflinePage
              ? `Active subscribers currently offline for ${roleName}`
              : `Browse live sessions for ${roleName}`}
          </p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>{isOfflinePage ? 'Offline Users' : 'Online Users'}</strong>
        </nav>
      </div>

      <form className="sz-users-filters" onSubmit={handleSearch}>
        <div className="sz-filter-grid">
          <label className="sz-filter-field">
            <span><i className="bx bx-user-circle" /> Manager</span>
            <select
              value={managerId}
              disabled={managersLoading}
              onChange={(e) => setManagerId(e.target.value)}
            >
              {managersLoading && <option value="0">Loading managers...</option>}
              {!managersLoading && managerOptions.map((opt) => (
                <option key={opt.value} value={opt.value}>{opt.label}</option>
              ))}
            </select>
          </label>

          {!isOfflinePage && (
            <label className="sz-filter-field">
              <span><i className="bx bx-filter-alt" /> List</span>
              <select
                value={listStatus}
                onChange={(e) => setListStatus(e.target.value)}
              >
                {listOptions.map((opt) => (
                  <option key={opt.value} value={opt.value}>{opt.label}</option>
                ))}
              </select>
            </label>
          )}

          <button type="submit" className="sz-filter-submit">
            <i className="bx bx-search-alt-2" />
            Search
          </button>
        </div>
      </form>

      {error && <div className="sz-users-error">{error}</div>}

      <div className="sz-users-panel">
        <div className="sz-users-toolbar">
          <div className="sz-users-toolbar-left">
            <div className="sz-rows-select">
              <select
                value={pageLength}
                onChange={(e) => {
                  setPageLength(Number(e.target.value));
                  setPage(0);
                }}
                aria-label="Rows per page"
              >
                {PAGE_LENGTHS.map((n) => (
                  <option key={n} value={n}>{n} rows</option>
                ))}
              </select>
            </div>
            <span className="sz-users-count">
              {loading ? 'Loading…' : `${from}–${to} of ${formatCount(total)} users`}
            </span>
            <span className="sz-online-legend">
              <i className={`sz-online-dot ${legendClass}`} /> {listLabel}
            </span>
          </div>
          <div className="sz-users-tools">
            <ColumnPicker
              columns={SESSION_COLUMNS}
              visibility={columnVisibility}
              onChange={setColumnVisibility}
            />
            <form
              className="sz-users-search"
              onSubmit={(e) => {
                e.preventDefault();
                setPage(0);
                setApplied({
                  managerId,
                  listStatus: isOfflinePage ? 'offline' : listStatus,
                  search: search.trim(),
                });
              }}
            >
              <i className="bx bx-search" />
              <input
                type="search"
                placeholder="Search username, IP, MAC…"
                value={search}
                onChange={(e) => setSearch(e.target.value)}
              />
            </form>
          </div>
        </div>

        <div className="sz-users-table-wrap">
          <table className="sz-users-table">
            <thead>
              <tr>
                <th className="sz-col-num">#</th>
                {visibleColumns.map((col) => (
                  <th key={col.id}>
                    {col.id === 'session'
                      ? (isOffline ? 'Last Login / Down' : 'Login / Up Time')
                      : col.label}
                  </th>
                ))}
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={tableColSpan} className="sz-users-empty">
                    <span className="sz-users-spinner" />
                    Loading users…
                  </td>
                </tr>
              ) : rows.length === 0 ? (
                <tr>
                  <td colSpan={tableColSpan} className="sz-users-empty">No users found</td>
                </tr>
              ) : (
                rows.map((row, idx) => (
                  <tr key={`${row.username}-${row.acctstarttime}-${idx}`} className="sz-row-enabled">
                    <td className="sz-col-num">{from + idx}</td>
                    {visibleColumns.map((col) => {
                      const content = sessionColumnContent(col.id, row, {
                        isOffline,
                        dotClass: legendClass,
                        listLabel,
                      });
                      const clip = col.id === 'address';
                      return (
                        <td
                          key={col.id}
                          className={MUTED_COLUMNS.has(col.id) ? `sz-cell-muted${clip ? ' sz-cell-clip' : ''}` : undefined}
                          title={clip && content !== '—' ? content : undefined}
                        >
                          {content}
                        </td>
                      );
                    })}
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        {totalPages > 1 && (
          <div className="sz-users-pager">
            <button
              type="button"
              className="sz-pager-btn"
              disabled={page === 0}
              onClick={() => setPage((p) => p - 1)}
            >
              <i className="bx bx-chevron-left" /> Previous
            </button>
            <span>Page {page + 1} of {totalPages}</span>
            <button
              type="button"
              className="sz-pager-btn"
              disabled={page + 1 >= totalPages}
              onClick={() => setPage((p) => p + 1)}
            >
              Next <i className="bx bx-chevron-right" />
            </button>
          </div>
        )}
      </div>
    </div>
  );
}
