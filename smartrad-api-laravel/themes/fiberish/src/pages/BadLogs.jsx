import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import {
  getBadLogsReject,
  getManagerHierarchy,
  updateSubscriberPasswordByName,
} from '../services/api';

const PAGE_LENGTHS = [10, 25, 50, 100];

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'Subdealer',
  6: 'Junior',
};

const MANAGER_FILTER_ROLES = [2, 3, 4];

function minChildRoleFor(role) {
  if (role === 2) return 3;
  if (role === 3) return 4;
  if (role === 4) return 5;
  return 99;
}

function formatCount(n) {
  return Number(n || 0).toLocaleString('en-IN');
}

function parseFilterValue(raw) {
  const parts = String(raw || '0:0').split(':');
  return {
    manager_id: parseInt(parts[0], 10) || 0,
    roles_id: parseInt(parts[1], 10) || 0,
  };
}

export default function BadLogs() {
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const role = Number(rolesId);
  const roleName = ROLE_NAMES[role] || 'Manager';
  const displayName = manager?.managername || user?.name || 'Me';
  const showManagerFilter = MANAGER_FILTER_ROLES.includes(role);
  const minChildRole = minChildRoleFor(role);

  const [managerFilter, setManagerFilter] = useState('0:0');
  const [managers, setManagers] = useState([]);
  const [managersLoading, setManagersLoading] = useState(showManagerFilter);

  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [live, setLive] = useState(false);
  const [liveLabel, setLiveLabel] = useState('Connecting…');
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(10);
  const [savingUser, setSavingUser] = useState('');

  const pollSeq = useRef(0);
  const lastCounts = useRef({});

  const managerOptions = useMemo(() => {
    const opts = [
      { value: '0:0', label: 'All Managers' },
      { value: `${userId}:${role}`, label: `${displayName} | ${roleName} | My Logs` },
    ];
    managers.forEach((item) => {
      const itemRole = parseInt(item.roles_id, 10);
      if (itemRole < minChildRole || itemRole > 6) return;
      if (parseInt(item.user_id, 10) === parseInt(userId, 10)) return;
      const count = Number(item.totaluser ?? 0);
      opts.push({
        value: `${item.user_id}:${itemRole}`,
        label: `${item.managername || item.username || item.user_id} | ${item.actype || ROLE_NAMES[itemRole] || 'Manager'} | ${count} Subscriber`,
      });
    });
    return opts;
  }, [managers, userId, role, displayName, roleName, minChildRole]);

  useEffect(() => {
    if (!showManagerFilter || !userId) {
      setManagersLoading(false);
      return undefined;
    }
    setManagersLoading(true);
    getManagerHierarchy(false)
      .then(({ data }) => setManagers(Array.isArray(data) ? data : []))
      .catch(() => setManagers([]))
      .finally(() => setManagersLoading(false));
  }, [showManagerFilter, userId]);

  const fetchLogs = useCallback(async () => {
    const seq = ++pollSeq.current;
    const params = showManagerFilter ? parseFilterValue(managerFilter) : {};
    try {
      const { data } = await getBadLogsReject(params);
      if (seq !== pollSeq.current) return;
      if (!Array.isArray(data)) {
        setLive(false);
        setLiveLabel('No data');
        return;
      }
      const next = data.map((row) => {
        const username = row.username || '';
        const count = parseInt(row.reject_count, 10) || 1;
        const prev = lastCounts.current[username];
        lastCounts.current[username] = count;
        return { ...row, _countBump: prev !== undefined && count > prev };
      });
      setRows(next);
      setLive(true);
      setLiveLabel('Live');
      setError('');
    } catch (err) {
      if (seq !== pollSeq.current) return;
      setLive(false);
      setLiveLabel(err.response?.status ? `Error ${err.response.status}` : 'Disconnected');
      setError(err.response?.data?.message || 'Failed to load bad logs');
    } finally {
      if (seq === pollSeq.current) setLoading(false);
    }
  }, [managerFilter, showManagerFilter]);

  useEffect(() => {
    lastCounts.current = {};
    setPage(0);
    setLoading(true);
    setLive(false);
    setLiveLabel('Connecting…');
    fetchLogs();
    const timer = setInterval(fetchLogs, 3000);
    return () => {
      pollSeq.current += 1;
      clearInterval(timer);
    };
  }, [fetchLogs]);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((row) =>
      [
        row.username,
        row.owner_label,
        row.owner_name,
        row.pass,
        row.reply,
        row.type,
        row.mac,
        row.authdate,
      ]
        .filter(Boolean)
        .some((v) => String(v).toLowerCase().includes(q))
    );
  }, [rows, search]);

  const total = filtered.length;
  const totalPages = pageLength > 0 ? Math.max(1, Math.ceil(total / pageLength)) : 1;
  const safePage = Math.min(page, totalPages - 1);
  const from = total === 0 ? 0 : safePage * pageLength + 1;
  const to = Math.min(total, (safePage + 1) * pageLength);
  const pageRows = filtered.slice(safePage * pageLength, (safePage + 1) * pageLength);

  useEffect(() => {
    if (page > totalPages - 1) setPage(Math.max(0, totalPages - 1));
  }, [page, totalPages]);

  const handleSetPassword = async (username, pass) => {
    if (!username || pass == null || pass === '') return;
    if (!window.confirm(`Set password for ${username} to the attempted password?`)) return;
    setSavingUser(username);
    setNotice('');
    try {
      const { data } = await updateSubscriberPasswordByName(username, String(pass));
      if (Number(data?.status) === 1) {
        setNotice(data.message || `Password updated for ${username}.`);
        fetchLogs();
      } else {
        window.alert(data?.message || 'Unable to update password.');
      }
    } catch (err) {
      window.alert(err.response?.data?.message || 'Something went wrong.');
    } finally {
      setSavingUser('');
    }
  };

  const renderAction = (row) => {
    if (row.type === 'Wrong Password.') {
      return (
        <button
          type="button"
          className="sz-log-action"
          disabled={savingUser === row.username}
          onClick={() => handleSetPassword(row.username, row.pass)}
        >
          {savingUser === row.username ? 'Saving…' : 'Set Password'}
        </button>
      );
    }
    if (row.type === 'Account Expired') {
      return (
        <Link
          to={`/subscriber_info/${encodeURIComponent(row.username)}`}
          className="sz-log-action"
        >
          Recharge Account
        </Link>
      );
    }
    return row.type || '—';
  };

  return (
    <div className="sz-users-page is-badlogs">
      <div className="sz-users-head">
        <div>
          <h2>Bad Logs</h2>
          <p>Live access rejects — latest attempt per username</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>Bad Logs</strong>
        </nav>
      </div>

      {showManagerFilter && (
        <div className="sz-users-filters">
          <div className="sz-filter-grid">
            <label className="sz-filter-field">
              <span><i className="bx bx-user-circle" /> Manager</span>
              <select
                value={managerFilter}
                disabled={managersLoading}
                onChange={(e) => setManagerFilter(e.target.value)}
              >
                {managersLoading && <option value="0:0">Loading managers...</option>}
                {!managersLoading && managerOptions.map((opt) => (
                  <option key={opt.value} value={opt.value}>{opt.label}</option>
                ))}
              </select>
            </label>
          </div>
        </div>
      )}

      {error && !live && <div className="sz-users-error">{error}</div>}
      {notice && <div className="sz-users-notice">{notice}</div>}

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
              {loading ? 'Loading…' : `${from}–${to} of ${formatCount(total)} logs`}
            </span>
            <span className={`sz-stream-pill ${live ? 'on' : 'off'}`}>
              {liveLabel}
            </span>
          </div>
          <form
            className="sz-users-search"
            onSubmit={(e) => {
              e.preventDefault();
              setPage(0);
            }}
          >
            <i className="bx bx-search" />
            <input
              type="search"
              placeholder="Search username, MAC, reason…"
              value={search}
              onChange={(e) => {
                setSearch(e.target.value);
                setPage(0);
              }}
            />
          </form>
        </div>

        <div className="sz-users-table-wrap">
          <table className="sz-users-table">
            <thead>
              <tr>
                <th className="sz-col-num">#</th>
                <th>Username</th>
                <th>Owner</th>
                <th>Pass</th>
                <th>Reply</th>
                <th>Reason</th>
                <th>MAC</th>
                <th>Authdate</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={9} className="sz-users-empty">
                    <span className="sz-users-spinner" />
                    Loading bad logs…
                  </td>
                </tr>
              ) : pageRows.length === 0 ? (
                <tr>
                  <td colSpan={9} className="sz-users-empty">No bad logs</td>
                </tr>
              ) : (
                pageRows.map((row, idx) => {
                  const count = parseInt(row.reject_count, 10) || 1;
                  return (
                    <tr key={`${row.username}-${row.authdate}-${idx}`}>
                      <td className="sz-col-num">{from + idx}</td>
                      <td>
                        <Link
                          to={`/subscriber_info/${encodeURIComponent(row.username)}`}
                          className="sz-user-link"
                        >
                          {row.username || '—'}
                        </Link>
                      </td>
                      <td className="sz-cell-muted">{row.owner_label || row.owner_name || '—'}</td>
                      <td className="sz-cell-muted">{row.pass || '—'}</td>
                      <td>
                        <div className="sz-reject-cell">
                          <span className="sz-reject-reply">{row.reply || 'Access-Reject'}</span>
                          <span className={`sz-reject-count ${row._countBump ? 'is-bump' : ''}`}>
                            x{count}
                          </span>
                        </div>
                      </td>
                      <td>
                        {row.type ? (
                          <span className="sz-reason-pill">{row.type}</span>
                        ) : '—'}
                      </td>
                      <td className="sz-cell-muted">{row.mac || '—'}</td>
                      <td className="sz-cell-muted">{row.authdate || '—'}</td>
                      <td>{renderAction(row)}</td>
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
              disabled={safePage === 0}
              onClick={() => setPage((p) => Math.max(0, p - 1))}
            >
              <i className="bx bx-chevron-left" /> Previous
            </button>
            <span>Page {safePage + 1} of {totalPages}</span>
            <button
              type="button"
              className="sz-pager-btn"
              disabled={safePage + 1 >= totalPages}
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
