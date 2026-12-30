import { Link } from 'react-router-dom';
import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useAuth } from '../context/AuthContext';
import Modal from '../components/ui/Modal';
import { formatCreatedAt } from '../utils/subscriberHelpers';
import {
  bulkChargeSubscribers,
  bulkDisableSubscribers,
  bulkEnableSubscribers,
  getAssignedServices,
  getManagerHierarchy,
  getManagerHierarchyCounts,
  getSubscriberOnlineStatusBatch,
  getSubscribersAjax,
} from '../services/api';

const PAGE_LENGTHS = [10, 25, 50, 500, 1000];
const COLUMN_STORAGE_KEY = 'fiberish-users-columns';

const USER_COLUMNS = [
  { id: 'user', label: 'User', locked: true },
  { id: 'package', label: 'Package' },
  { id: 'expiration', label: 'Expiration' },
  { id: 'mobile', label: 'Mobile' },
  { id: 'phone', label: 'Phone' },
  { id: 'cnic', label: 'CNIC' },
  { id: 'address', label: 'Address' },
  { id: 'owner', label: 'Owner', hidden: true },
  { id: 'city', label: 'City', hidden: true },
  { id: 'email', label: 'Email', hidden: true },
  { id: 'area', label: 'Area', hidden: true },
  { id: 'remarks', label: 'Remarks', hidden: true },
  { id: 'pon', label: 'PON', hidden: true },
  { id: 'salesperson', label: 'Sale Person', hidden: true },
  { id: 'created', label: 'Created', hidden: true },
];

const MUTED_COLUMNS = new Set([
  'phone', 'cnic', 'address', 'city', 'email', 'area', 'remarks', 'pon', 'salesperson', 'created',
]);

function defaultColumnVisibility() {
  return Object.fromEntries(
    USER_COLUMNS.map((col) => [col.id, col.locked ? true : !col.hidden]),
  );
}

function loadColumnVisibility() {
  const defaults = defaultColumnVisibility();
  try {
    const saved = JSON.parse(localStorage.getItem(COLUMN_STORAGE_KEY) || 'null');
    if (!saved || typeof saved !== 'object') return defaults;
    const next = { ...defaults };
    USER_COLUMNS.forEach((col) => {
      if (col.locked) next[col.id] = true;
      else if (typeof saved[col.id] === 'boolean') next[col.id] = saved[col.id];
    });
    return next;
  } catch {
    return defaults;
  }
}

const LIST_MODES = {
  all: {
    title: 'Users',
    subtitle: 'Browse and filter all network users',
    crumb: 'Users',
    status: '1',
    subscriber: '1',
    lockFilters: false,
    badge: null,
  },
  active: {
    title: 'Active Users',
    subtitle: 'All enabled subscribers with active package',
    crumb: 'Active',
    status: '3',
    subscriber: '3',
    lockFilters: true,
    badge: 'active',
  },
  expire: {
    title: 'Expired Users',
    subtitle: 'Subscribers whose package has expired',
    crumb: 'Expire',
    status: '2',
    subscriber: '1',
    lockFilters: true,
    badge: 'expire',
  },
  disableActive: {
    title: 'Active · Disabled',
    subtitle: 'Disabled accounts with an active package',
    crumb: 'Active Disable',
    status: '3',
    subscriber: '2',
    lockFilters: true,
    badge: 'disable',
    lockedLabel: 'Active · Disabled',
  },
  disableExpire: {
    title: 'Expire · Disabled',
    subtitle: 'Disabled accounts with an expired package',
    crumb: 'Expire Disable',
    status: '2',
    subscriber: '2',
    lockFilters: true,
    badge: 'disable',
    lockedLabel: 'Expire · Disabled',
  },
  disable: {
    title: 'Disabled Users',
    subtitle: 'All disabled subscriber accounts',
    crumb: 'Disable',
    status: '1',
    subscriber: '2',
    lockFilters: true,
    badge: 'disable',
    lockedLabel: 'All · Disabled',
  },
};

const roleLabel = (rolesId) => {
  const map = { 2: 'Admin', 3: 'Franchise', 4: 'Dealer', 5: 'Subdealer' };
  return map[rolesId] || 'Manager';
};

function SearchableSelect({
  value,
  onChange,
  options,
  placeholder = 'Search…',
  emptyLabel = 'No results',
}) {
  const [open, setOpen] = useState(false);
  const [query, setQuery] = useState('');
  const rootRef = useRef(null);
  const inputRef = useRef(null);

  const selected = options.find((o) => String(o.value) === String(value));
  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    if (!q) return options;
    return options.filter((o) => String(o.label).toLowerCase().includes(q));
  }, [options, query]);

  useEffect(() => {
    if (!open) return undefined;
    const onDoc = (e) => {
      if (!rootRef.current?.contains(e.target)) setOpen(false);
    };
    document.addEventListener('mousedown', onDoc);
    return () => document.removeEventListener('mousedown', onDoc);
  }, [open]);

  useEffect(() => {
    if (open) {
      setQuery('');
      setTimeout(() => inputRef.current?.focus(), 0);
    }
  }, [open]);

  return (
    <div className={`sz-sselect ${open ? 'is-open' : ''}`} ref={rootRef}>
      <button
        type="button"
        className="sz-sselect-trigger"
        onClick={() => setOpen((v) => !v)}
        aria-haspopup="listbox"
        aria-expanded={open}
      >
        <span>
          {selected
            ? selected.meta
              ? `${selected.label} | ${selected.meta}`
              : selected.label
            : 'Select…'}
        </span>
        <i className={`bx bx-chevron-${open ? 'up' : 'down'}`} />
      </button>
      {open && (
        <div className="sz-sselect-panel">
          <div className="sz-sselect-search">
            <i className="bx bx-search" />
            <input
              ref={inputRef}
              type="search"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder={placeholder}
            />
          </div>
          <ul className="sz-sselect-list" role="listbox">
            {filtered.length === 0 && (
              <li className="sz-sselect-empty">{emptyLabel}</li>
            )}
            {filtered.map((opt) => (
              <li key={String(opt.value)}>
                <button
                  type="button"
                  className={String(opt.value) === String(value) ? 'is-active' : ''}
                  onClick={() => {
                    onChange(String(opt.value));
                    setOpen(false);
                  }}
                >
                  <span>{opt.label}</span>
                  {opt.meta != null && <em>{opt.meta}</em>}
                </button>
              </li>
            ))}
          </ul>
        </div>
      )}
    </div>
  );
}

function ColumnPicker({ visibility, onChange }) {
  const [open, setOpen] = useState(false);
  const rootRef = useRef(null);
  const shown = USER_COLUMNS.filter((col) => visibility[col.id]).length;

  useEffect(() => {
    if (!open) return undefined;
    const onDoc = (e) => {
      if (!rootRef.current?.contains(e.target)) setOpen(false);
    };
    document.addEventListener('mousedown', onDoc);
    return () => document.removeEventListener('mousedown', onDoc);
  }, [open]);

  return (
    <div className={`sz-colvis ${open ? 'is-open' : ''}`} ref={rootRef}>
      <button
        type="button"
        className="sz-colvis-btn"
        onClick={() => setOpen((v) => !v)}
        aria-expanded={open}
        aria-haspopup="menu"
      >
        <i className="bx bx-columns" />
        Columns
        <em>{shown}</em>
      </button>
      {open && (
        <div className="sz-colvis-panel" role="menu">
          <div className="sz-colvis-head">
            <strong>Show columns</strong>
            <div>
              <button
                type="button"
                onClick={() => onChange(Object.fromEntries(USER_COLUMNS.map((col) => [col.id, true])))}
              >
                All
              </button>
              <button type="button" onClick={() => onChange(defaultColumnVisibility())}>
                Reset
              </button>
            </div>
          </div>
          <ul>
            {USER_COLUMNS.map((col) => (
              <li key={col.id}>
                <label>
                  <input
                    type="checkbox"
                    checked={Boolean(visibility[col.id])}
                    disabled={col.locked}
                    onChange={() => {
                      if (col.locked) return;
                      onChange({ ...visibility, [col.id]: !visibility[col.id] });
                    }}
                  />
                  <span>{col.label}</span>
                  {col.hidden && <small>extra</small>}
                </label>
              </li>
            ))}
          </ul>
        </div>
      )}
    </div>
  );
}

function userColumnContent(id, row, isOnline) {
  const fullName = `${row.firstname || ''} ${row.lastname || ''}`.trim() || '—';
  switch (id) {
    case 'user':
      return (
        <div className="sz-user-cell-stack">
          <div className="sz-user-top">
            <Link
              to={`/subscriber_info/${encodeURIComponent(row.username)}`}
              className="sz-user-link"
            >
              {row.username}
            </Link>
            {isOnline && (
              <span className="sz-online-dot is-on" title="Online" />
            )}
          </div>
          <strong className="sz-user-name">{fullName}</strong>
        </div>
      );
    case 'package':
      return (
        <span className="sz-pill sz-pill-service">
          {row.srvid?.srvname ?? '—'}
        </span>
      );
    case 'expiration':
      return <ExpirationCell expiration={row.expiration} status={row.status} />;
    case 'owner':
      return (
        <span className="sz-pill sz-pill-owner">
          {row.owner?.managername || '—'}
        </span>
      );
    case 'mobile':
      return row.mobile || '—';
    case 'phone':
      return row.phone || '—';
    case 'cnic':
      return row.cnic || '—';
    case 'address':
      return row.address || '—';
    case 'city':
      return row.city || '—';
    case 'email':
      return row.email || '—';
    case 'area':
      return row.area_name || row.area || '—';
    case 'remarks':
      return row.remarks || '—';
    case 'pon':
      return row.pon_name || '—';
    case 'salesperson':
      return row.sale_person || '—';
    case 'created':
      return formatCreatedAt(row.created_at);
    default:
      return '—';
  }
}

function ExpirationCell({ expiration, status }) {
  if (!expiration) return <span className="sz-muted-dash">—</span>;

  const exp = new Date(expiration);
  const now = new Date();
  const diffMs = Math.abs(now - exp);
  const totalHours = Math.floor(diffMs / (1000 * 60 * 60));
  const days = Math.floor(totalHours / 24);
  const hours = totalHours % 24;
  const isActive = status === 'active';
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

export default function Subscriber({ listMode = 'all', bulkMode = false }) {
  const mode = LIST_MODES[listMode] || LIST_MODES.all;
  const pageTitle = bulkMode ? 'Bulk Action' : mode.title;
  const pageSubtitle = bulkMode
    ? 'Select subscribers, then enable or disable them'
    : mode.subtitle;
  const { user, rolesId, details } = useAuth();
  const userId = user?.id ?? details?.[0]?.user_id;

  const [managers, setManagers] = useState([]);
  const [managerCounts, setManagerCounts] = useState({});
  const [services, setServices] = useState([]);
  const [filters, setFilters] = useState({
    manager: '',
    status: mode.status,
    subscriber: mode.subscriber,
    service: '0',
  });
  const [applied, setApplied] = useState(null);
  const [rows, setRows] = useState([]);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(false);
  const [search, setSearch] = useState('');
  const [debouncedSearch, setDebouncedSearch] = useState('');
  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(10);
  const [onlineSet, setOnlineSet] = useState(() => new Set());
  const [selected, setSelected] = useState(() => new Set());
  const [pendingAction, setPendingAction] = useState(null);
  const [acting, setActing] = useState(false);
  const [notice, setNotice] = useState('');
  const [actionError, setActionError] = useState('');
  const [chargeConfirmOpen, setChargeConfirmOpen] = useState(false);
  const [charging, setCharging] = useState(false);
  const [chargeResult, setChargeResult] = useState(null);
  const [columnVisibility, setColumnVisibility] = useState(loadColumnVisibility);
  const onlineReqId = useRef(0);
  const selectAllRef = useRef(null);
  const visibleColumns = useMemo(
    () => USER_COLUMNS.filter((col) => columnVisibility[col.id]),
    [columnVisibility],
  );
  // Expire list gets row checkboxes + Bulk Charge (same as Upcoming Expire)
  const chargeMode = !bulkMode && listMode === 'expire';
  const selectable = bulkMode || chargeMode;
  const tableColSpan = (selectable ? 1 : 0) + 1 + visibleColumns.length;

  useEffect(() => {
    localStorage.setItem(COLUMN_STORAGE_KEY, JSON.stringify(columnVisibility));
  }, [columnVisibility]);

  useEffect(() => {
    const t = setTimeout(() => setDebouncedSearch(search), 400);
    return () => clearTimeout(t);
  }, [search]);

  useEffect(() => {
    if (!userId || !rolesId) return;

    setPage(0);
    setSearch('');
    setDebouncedSearch('');
    setApplied(null);
    setFilters((f) => ({
      ...f,
      status: mode.status,
      subscriber: mode.subscriber,
      service: '0',
    }));

    Promise.all([
      getManagerHierarchy(false),
      getAssignedServices(userId, rolesId),
    ]).then(([mgrRes, svcRes]) => {
      const mgrList = Array.isArray(mgrRes.data) ? mgrRes.data : [];
      setManagers(mgrList);
      setServices(Array.isArray(svcRes.data) ? svcRes.data : []);

      const fromHierarchy = {};
      mgrList.forEach((m) => {
        if (m?.user_id == null) return;
        fromHierarchy[String(m.user_id)] = Number(m.totaluser ?? 0);
      });
      setManagerCounts(fromHierarchy);

      const defaultManager = mgrList[0]?.user_id ?? userId;
      const initial = {
        manager: String(defaultManager),
        status: mode.status,
        subscriber: mode.subscriber,
        service: '0',
      };
      setFilters(initial);
      setApplied(initial);
    }).catch(() => {
      const initial = {
        manager: String(userId),
        status: mode.status,
        subscriber: mode.subscriber,
        service: '0',
      };
      setFilters(initial);
      setApplied(initial);
    });

    getManagerHierarchyCounts()
      .then((countRes) => {
        const raw = countRes?.data;
        if (!raw || typeof raw !== 'object' || Array.isArray(raw)) return;
        const normalized = {};
        Object.entries(raw).forEach(([key, value]) => {
          normalized[String(key)] = Number(value) || 0;
        });
        setManagerCounts((prev) => ({ ...prev, ...normalized }));
      })
      .catch(() => {});
  }, [userId, rolesId, mode.status, mode.subscriber]);

  const managerOptions = useMemo(() => {
    const opts = managers.map((m) => {
      const id = String(m.user_id);
      const role = m.actype || roleLabel(m.roles_id);
      const count = Number(
        managerCounts[id] ?? managerCounts[m.user_id] ?? m.totaluser ?? 0
      );
      return {
        value: id,
        label: `${m.managername} | ${role}`,
        meta: `${count} Users`,
      };
    });
    opts.push({ value: '2', label: 'All', meta: null });
    return opts;
  }, [managers, managerCounts]);

  const serviceOptions = useMemo(() => {
    const opts = [
      { value: '0', label: 'All', meta: null },
      ...services.map((s) => ({
        value: String(s.srvid),
        label: s.service?.srvname ?? s.srvname ?? String(s.srvid),
        meta: null,
      })),
    ];
    return opts;
  }, [services]);

  const refreshOnlineStatus = useCallback(async (list, filterSnapshot) => {
    const usernames = list.map((r) => r.username).filter(Boolean);
    onlineReqId.current += 1;
    const reqId = onlineReqId.current;
    setOnlineSet(new Set());

    if (!usernames.length || !filterSnapshot) return;

    try {
      const { data } = await getSubscriberOnlineStatusBatch({
        manager: Number(filterSnapshot.manager),
        status: Number(filterSnapshot.status),
        subscriber: Number(filterSnapshot.subscriber),
        service: Number(filterSnapshot.service),
        usernames,
      });
      if (reqId !== onlineReqId.current) return;
      const online = Array.isArray(data?.online) ? data.online.map(String) : [];
      setOnlineSet(new Set(online));
    } catch {
      if (reqId !== onlineReqId.current) return;
      setOnlineSet(new Set());
    }
  }, []);

  const fetchRows = useCallback(async () => {
    if (!applied) return;
    setLoading(true);
    try {
      const { data } = await getSubscribersAjax(
        applied.manager,
        applied.status,
        applied.subscriber,
        applied.service,
        {
          draw: 1,
          start: page * pageLength,
          length: pageLength,
          search: { value: debouncedSearch.trim() },
        }
      );
      const nextRows = data.data || [];
      setRows(nextRows);
      setSelected(new Set());
      setTotal(data.recordsFiltered ?? data.recordsTotal ?? 0);
      refreshOnlineStatus(nextRows, applied);
    } catch {
      setRows([]);
      setSelected(new Set());
      setTotal(0);
      setOnlineSet(new Set());
    } finally {
      setLoading(false);
    }
  }, [applied, page, pageLength, debouncedSearch, refreshOnlineStatus]);

  useEffect(() => {
    fetchRows();
  }, [fetchRows]);

  const handleSearch = (e) => {
    e.preventDefault();
    setPage(0);
    setApplied({
      ...filters,
      status: mode.lockFilters ? mode.status : filters.status,
      subscriber: mode.lockFilters ? mode.subscriber : filters.subscriber,
    });
  };

  const totalPages = pageLength > 0 ? Math.ceil(total / pageLength) : 1;
  const from = total === 0 ? 0 : page * pageLength + 1;
  const to = Math.min(total, (page + 1) * pageLength);

  const visibleNames = rows.map((r) => r.username).filter(Boolean);
  const selectedNames = visibleNames.filter((name) => selected.has(name));
  const allChecked = visibleNames.length > 0 && selectedNames.length === visibleNames.length;
  const someChecked = selectedNames.length > 0 && !allChecked;

  useEffect(() => {
    if (selectAllRef.current) {
      selectAllRef.current.indeterminate = someChecked;
    }
  }, [someChecked]);

  function toggleOne(username) {
    setSelected((prev) => {
      const next = new Set(prev);
      if (next.has(username)) next.delete(username);
      else next.add(username);
      return next;
    });
  }

  function toggleAll() {
    setSelected((prev) => {
      const next = new Set(prev);
      if (allChecked) visibleNames.forEach((name) => next.delete(name));
      else visibleNames.forEach((name) => next.add(name));
      return next;
    });
  }

  async function runBulkAction() {
    if (!pendingAction || !selectedNames.length || acting) return;
    setActing(true);
    setNotice('');
    setActionError('');
    const names = [...selectedNames];
    const enabling = pendingAction === 'enable';
    try {
      const { data } = enabling
        ? await bulkEnableSubscribers(names)
        : await bulkDisableSubscribers(names);
      if (Number(data?.status) !== 1) {
        setActionError(data?.message || 'Bulk action failed.');
        setPendingAction(null);
        return;
      }
      setNotice(data?.message || (enabling ? 'Subscribers enabled.' : 'Subscribers disabled.'));
      setPendingAction(null);
      await fetchRows();
    } catch (err) {
      setPendingAction(null);
      setActionError(err.response?.data?.message || 'Bulk action failed.');
    } finally {
      setActing(false);
    }
  }

  async function runBulkCharge() {
    if (!selectedNames.length || charging) return;
    setCharging(true);
    setActionError('');
    try {
      const { data } = await bulkChargeSubscribers(selectedNames);
      setChargeResult({
        message: data?.message || 'Bulk operation completed',
        success: Array.isArray(data?.success) ? data.success : [],
        failed: Array.isArray(data?.failed) ? data.failed : [],
      });
      setChargeConfirmOpen(false);
      setSelected(new Set());
      await fetchRows();
    } catch (err) {
      setChargeConfirmOpen(false);
      setActionError(err.response?.data?.message || 'Bulk charge failed.');
    } finally {
      setCharging(false);
    }
  }

  return (
    <div className={`sz-users-page ${mode.badge ? `is-${mode.badge}` : ''}`}>
      <div className="sz-users-head">
        <div>
          <h2>{pageTitle}</h2>
          <p>{pageSubtitle}</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          {bulkMode ? (
            <>
              <Link to="/subscriber">Users</Link>
              <span>/</span>
              <strong>Bulk Action</strong>
            </>
          ) : listMode !== 'all' ? (
            <>
              <Link to="/subscriber">Users</Link>
              <span>/</span>
              <strong>{mode.crumb}</strong>
            </>
          ) : (
            <strong>Users</strong>
          )}
        </nav>
      </div>

      <form className="sz-users-filters" onSubmit={handleSearch}>
        <div className={`sz-filter-grid ${mode.lockFilters ? 'is-locked' : ''}`}>
          <label className="sz-filter-field">
            <span><i className="bx bx-user-circle" /> Manager</span>
            <SearchableSelect
              value={filters.manager}
              onChange={(val) => setFilters({ ...filters, manager: val })}
              options={managerOptions}
              placeholder="Search Manager"
            />
          </label>

          {!mode.lockFilters ? (
            <>
              <label className="sz-filter-field">
                <span><i className="bx bx-pulse" /> Status</span>
                <select
                  value={filters.status}
                  onChange={(e) => setFilters({ ...filters, status: e.target.value })}
                >
                  <option value="1">All</option>
                  <option value="3">Active</option>
                  <option value="2">Expire</option>
                </select>
              </label>

              <label className="sz-filter-field">
                <span><i className="bx bx-toggle-left" /> Account</span>
                <select
                  value={filters.subscriber}
                  onChange={(e) => setFilters({ ...filters, subscriber: e.target.value })}
                >
                  <option value="1">All</option>
                  <option value="3">Enable</option>
                  <option value="2">Disable</option>
                </select>
              </label>
            </>
          ) : (
            <label className="sz-filter-field">
              <span><i className="bx bx-filter-alt" /> List</span>
              <div className="sz-filter-locked">
                {mode.lockedLabel
                  || (listMode === 'active' ? 'Active · Enabled' : 'Expired')}
              </div>
            </label>
          )}

          <label className="sz-filter-field">
            <span><i className="bx bx-package" /> Service</span>
            <SearchableSelect
              value={filters.service}
              onChange={(val) => setFilters({ ...filters, service: val })}
              options={serviceOptions}
              placeholder="Search Service"
            />
          </label>

          <button type="submit" className="sz-filter-submit">
            <i className="bx bx-search-alt-2" />
            Search
          </button>
        </div>
      </form>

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
              {loading ? 'Loading…' : `${from}–${to} of ${total} users`}
            </span>
            <span className="sz-online-legend">
              <i className="sz-online-dot is-on" /> Online
            </span>
            <span className="sz-enable-legend">
              <i className="sz-leg-swatch is-on" /> Enabled
              <i className="sz-leg-swatch is-off" /> Disabled
            </span>
            {selectable && selectedNames.length > 0 && (
              <span className="sz-selected-chip">{selectedNames.length} selected</span>
            )}
            {bulkMode && (
              <>
                <button
                  type="button"
                  className="sue-bulk-btn"
                  disabled={loading || acting || selectedNames.length === 0}
                  onClick={() => setPendingAction('enable')}
                >
                  <i className="bx bx-check-circle" />
                  Enable
                </button>
                <button
                  type="button"
                  className="sue-bulk-btn is-disable"
                  disabled={loading || acting || selectedNames.length === 0}
                  onClick={() => setPendingAction('disable')}
                >
                  <i className="bx bx-block" />
                  Disable
                </button>
              </>
            )}
            {chargeMode && (
              <button
                type="button"
                className="sue-bulk-btn"
                disabled={loading || charging || selectedNames.length === 0}
                onClick={() => setChargeConfirmOpen(true)}
              >
                {charging ? <span className="sz-users-spinner" /> : <i className="bx bx-wallet" />}
                Bulk Charge
              </button>
            )}
          </div>
          <div className="sz-users-tools">
            <ColumnPicker visibility={columnVisibility} onChange={setColumnVisibility} />
            <div className="sz-users-search">
              <i className="bx bx-search" />
              <input
                type="search"
                placeholder="Quick search…"
                value={search}
                onChange={(e) => {
                  setSearch(e.target.value);
                  setPage(0);
                }}
              />
            </div>
          </div>
        </div>

        {selectable && actionError && (
          <div className="sua-error" style={{ margin: '0.75rem 1rem' }}>{actionError}</div>
        )}
        {bulkMode && notice && (
          <div className="sz-bulk-note">{notice}</div>
        )}
        {chargeMode && chargeResult && (
          <div className="sue-bulk-result">
            <h4>{chargeResult.message}</h4>
            {[
              { key: 'ok', title: 'Transaction Successful', list: chargeResult.success },
              { key: 'fail', title: 'Transaction Failed', list: chargeResult.failed },
            ].filter((b) => b.list.length > 0).map((b) => (
              <div key={b.key} className={`sue-bulk-block is-${b.key}`}>
                <h5>{b.title} ({b.list.length})</h5>
                <table>
                  <thead>
                    <tr>
                      <th>Username</th>
                      <th>Reason</th>
                    </tr>
                  </thead>
                  <tbody>
                    {b.list.map((entry) => (
                      <tr key={`${b.key}-${entry.username}`}>
                        <td>{entry.username}</td>
                        <td>{entry.reason}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ))}
          </div>
        )}

        <div className="sz-users-table-wrap">
          <table className="sz-users-table">
            <thead>
              <tr>
                {selectable && (
                  <th className="sz-col-check">
                    <input
                      ref={selectAllRef}
                      type="checkbox"
                      className="sue-check"
                      checked={allChecked}
                      onChange={toggleAll}
                      disabled={loading || rows.length === 0}
                      aria-label="Select all"
                    />
                  </th>
                )}
                <th className="sz-col-num">#</th>
                {visibleColumns.map((col) => (
                  <th key={col.id}>{col.label}</th>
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
                rows.map((row, idx) => {
                  const enabled = Number(row.subscriber_enable) === 1;
                  const isOnline = onlineSet.has(String(row.username));
                  return (
                    <tr
                      key={row.username || idx}
                      className={enabled ? 'sz-row-enabled' : 'sz-row-disabled'}
                    >
                      {selectable && (
                        <td className="sz-col-check">
                          <input
                            type="checkbox"
                            className="sue-check"
                            checked={selected.has(row.username)}
                            onChange={() => toggleOne(row.username)}
                            aria-label={`Select ${row.username}`}
                          />
                        </td>
                      )}
                      <td className="sz-col-num">{page * pageLength + idx + 1}</td>
                      {visibleColumns.map((col) => {
                        const content = userColumnContent(col.id, row, isOnline);
                        const muted = MUTED_COLUMNS.has(col.id);
                        return (
                          <td
                            key={col.id}
                            className={muted ? 'sz-cell-muted sz-cell-clip' : undefined}
                            title={muted && typeof content === 'string' && content !== '—' ? content : undefined}
                          >
                            {content}
                          </td>
                        );
                      })}
                    </tr>
                  );
                })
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

      {bulkMode && (
        <Modal
          show={Boolean(pendingAction)}
          onClose={() => { if (!acting) setPendingAction(null); }}
          title={pendingAction === 'disable' ? 'Disable subscribers' : 'Enable subscribers'}
          size="modal-dialog-centered"
          footer={(
            <>
              <button
                type="button"
                className="btn btn-light"
                disabled={acting}
                onClick={() => setPendingAction(null)}
              >
                No
              </button>
              <button
                type="button"
                className={pendingAction === 'disable' ? 'btn btn-danger' : 'btn btn-success'}
                disabled={acting}
                onClick={runBulkAction}
              >
                {acting ? 'Working…' : 'Yes'}
              </button>
            </>
          )}
        >
          <p className="mb-0">
            {pendingAction === 'disable' ? 'Disable' : 'Enable'} {selectedNames.length} subscriber(s)?
          </p>
        </Modal>
      )}

      {chargeMode && (
        <Modal
          show={chargeConfirmOpen}
          onClose={() => { if (!charging) setChargeConfirmOpen(false); }}
          title="Confirm Bulk Charge"
          size="modal-dialog-centered"
          footer={(
            <>
              <button
                type="button"
                className="btn btn-light"
                disabled={charging}
                onClick={() => setChargeConfirmOpen(false)}
              >
                No
              </button>
              <button
                type="button"
                className="btn btn-success"
                disabled={charging}
                onClick={runBulkCharge}
              >
                {charging ? 'Charging…' : 'Yes'}
              </button>
            </>
          )}
        >
          <p className="mb-0">
            Are you sure you want to bulk charge {selectedNames.length} subscriber(s)?
          </p>
        </Modal>
      )}
    </div>
  );
}
