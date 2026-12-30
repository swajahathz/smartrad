import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Navigate, useNavigate, useParams } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import {
  deleteManager,
  getManagerOnlineCounts,
  getManagersByType,
} from '../services/api';

const PAGE_LENGTHS = [10, 25, 50, 100];

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'SubDealer',
  6: 'JuniorDealer',
};

const TYPE_BY_SLUG = {
  admin: 2,
  franchise: 3,
  dealer: 4,
  subdealer: 5,
  junior: 6,
};

export function managerLinksForRole(role, canCreateJunior = false) {
  const junior = canCreateJunior ? [{ slug: 'junior', label: 'Junior Dealer' }] : [];
  if (role === 1) return [{ slug: 'admin', label: 'Admin' }];
  if (role === 2) {
    return [
      { slug: 'franchise', label: 'Franchise' },
      { slug: 'dealer', label: 'Dealer' },
      { slug: 'subdealer', label: 'SubDealer' },
      { slug: 'junior', label: 'Junior Dealer' },
    ];
  }
  if (role === 3) {
    return [
      { slug: 'dealer', label: 'Dealer' },
      { slug: 'subdealer', label: 'SubDealer' },
      ...junior,
    ];
  }
  if (role === 4) return [{ slug: 'subdealer', label: 'SubDealer' }, ...junior];
  if (role === 5) return junior;
  return [];
}

export function defaultManagerSlug(role, canCreateJunior = false) {
  const links = managerLinksForRole(role, canCreateJunior);
  return links[0]?.slug || '';
}

function createdByName(row, typeId) {
  if (typeId === 3) return row.admin_name || '';
  if (typeId === 4) return row.franchise_name || '';
  if (typeId === 5) return row.dealer_name || '';
  if (typeId === 6) return row.subdealer_name || '';
  return '';
}

function formatMoney(n) {
  const num = Number(n);
  if (!Number.isFinite(num)) return String(n ?? '0');
  return num.toLocaleString('en-IN', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  });
}

function capitalize(name) {
  if (!name) return '—';
  return name.charAt(0).toUpperCase() + name.slice(1);
}

function isManagerEnabled(row) {
  if (row?.enablemanager == null) return true;
  return Number(row.enablemanager) === 1;
}

export default function ManagerList() {
  const { type: typeSlug } = useParams();
  const navigate = useNavigate();
  const { user, details, rolesId, hrmPerm, jumpToManager, canCreateJunior } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const role = Number(rolesId);
  const roleName = ROLE_NAMES[role] || manager?.actype || 'Manager';
  const allowedLinks = useMemo(
    () => managerLinksForRole(role, canCreateJunior),
    [role, canCreateJunior],
  );
  const typeId = TYPE_BY_SLUG[typeSlug];
  const typeLabel = ROLE_NAMES[typeId] || 'Manager';
  const slugOk = !!typeSlug && !!typeId && allowedLinks.some((l) => l.slug === typeSlug);
  const canJump = localStorage.getItem('login_type') !== 'HRM';
  const canDelete = role === 1 || role === 2;
  const showRefCity = role !== 1;

  const [rows, setRows] = useState([]);
  const [onlineMap, setOnlineMap] = useState({});
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [jumping, setJumping] = useState('');
  const [deletingId, setDeletingId] = useState(null);

  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(10);
  const [quickSearch, setQuickSearch] = useState('');

  const loadRows = useCallback(async () => {
    if (!userId || !role || !typeId || !slugOk) return;
    setLoading(true);
    setError('');
    setPage(0);
    setQuickSearch('');
    try {
      const { data } = await getManagersByType(typeId, userId, role);
      const list = Array.isArray(data) ? data : [];
      setRows(list);
      setOnlineMap({});

      if (list.length) {
        try {
          const { data: counts } = await getManagerOnlineCounts(
            list.map((r) => ({ user_id: r.user_id, roles_id: r.roles_id })),
          );
          setOnlineMap(counts && typeof counts === 'object' ? counts : {});
        } catch {
          setOnlineMap({});
        }
      }
    } catch (err) {
      setRows([]);
      setError(err.response?.data?.message || 'Failed to load managers');
    } finally {
      setLoading(false);
    }
  }, [userId, role, typeId, slugOk]);

  useEffect(() => {
    loadRows();
  }, [loadRows]);

  const filteredRows = useMemo(() => {
    const q = quickSearch.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((row) => {
      const hay = [
        row.managername,
        row.firstname,
        row.lastname,
        row.mobile,
        row.balance,
        row.ref_id,
        row.city_name,
        createdByName(row, typeId),
        isManagerEnabled(row) ? 'enabled active' : 'disabled disable',
      ]
        .map((v) => String(v ?? '').toLowerCase())
        .join(' ');
      return hay.includes(q);
    });
  }, [rows, quickSearch, typeId]);

  const total = filteredRows.length;
  const totalPages = Math.max(1, Math.ceil(total / pageLength));
  const from = total === 0 ? 0 : page * pageLength + 1;
  const to = Math.min(total, (page + 1) * pageLength);
  const pageRows = filteredRows.slice(page * pageLength, page * pageLength + pageLength);

  const handleJump = async (managername) => {
    if (!canJump || jumping) return;
    setJumping(managername);
    const result = await jumpToManager(managername);
    setJumping('');
    if (result.success) {
      navigate('/dashboard');
      window.location.reload();
    } else {
      window.alert(result.message || 'Jump failed');
    }
  };

  const handleDelete = async (row) => {
    if (!canDelete || deletingId) return;
    const ok = window.confirm(`Delete manager "${row.managername}"? This cannot be undone.`);
    if (!ok) return;
    setDeletingId(row.user_id);
    try {
      const { data } = await deleteManager(row.user_id);
      if (data?.status === 1) {
        await loadRows();
      } else {
        const reasons = Array.isArray(data?.reasons) ? data.reasons.join('\n') : '';
        window.alert(reasons || data?.message || 'Cannot delete manager');
      }
    } catch (err) {
      const body = err.response?.data;
      const reasons = Array.isArray(body?.reasons) ? body.reasons.join('\n') : '';
      window.alert(reasons || body?.message || 'Delete failed');
    } finally {
      setDeletingId(null);
    }
  };

  if (!slugOk) {
    const fallback = defaultManagerSlug(role, canCreateJunior);
    if (!fallback || fallback === typeSlug) {
      return <Navigate to="/dashboard" replace />;
    }
    return <Navigate to={`/manager/${fallback}`} replace />;
  }

  return (
    <div className="sz-users-page is-manager-list">
      <div className="sz-users-head">
        <div>
          <h2>{typeLabel} Managers</h2>
          <p>{roleName} · {typeLabel} list</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>{typeLabel} Manager List</strong>
        </nav>
      </div>

      <div className="sz-mgr-shell">
        <div className="sz-mgr-card-head">
          <h3>All {typeLabel} Manager List</h3>
        </div>

        {error && <div className="sz-users-error">{error}</div>}

        <div className="sz-topup-toolbar">
          <div className="sz-topup-toolbar-left">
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
                  <option key={n} value={n}>Show {n}</option>
                ))}
              </select>
            </div>
            <span className="sz-users-count">
              {loading ? 'Loading…' : `${from}–${to} of ${total}`}
            </span>
            <span className="sz-enable-legend">
              <i className="sz-leg-swatch is-on" /> Enabled
              <i className="sz-leg-swatch is-off" /> Disabled
            </span>
          </div>
          <div className="sz-users-search">
            <i className="bx bx-search" />
            <input
              type="search"
              placeholder="Search…"
              value={quickSearch}
              onChange={(e) => {
                setQuickSearch(e.target.value);
                setPage(0);
              }}
            />
          </div>
        </div>

        <div className="sz-users-table-wrap">
          <table className="sz-users-table sz-mgr-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Manager</th>
                <th>
                  Subscriber
                  <div className="sz-mgr-sub-legend">
                    <span>Total</span><span>|</span>
                    <span>Active</span><span>|</span>
                    <span>Expire</span><span>|</span>
                    <span>Online</span>
                  </div>
                </th>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Mobile</th>
                <th>Balance</th>
                {showRefCity && <th>Ref. ID</th>}
                {showRefCity && <th>City</th>}
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={showRefCity ? 10 : 8} className="sz-users-empty">
                    <span className="sz-users-spinner" /> Loading managers…
                  </td>
                </tr>
              ) : pageRows.length === 0 ? (
                <tr>
                  <td colSpan={showRefCity ? 10 : 8} className="sz-users-empty">
                    No managers found
                  </td>
                </tr>
              ) : (
                pageRows.map((row, idx) => {
                  const createdBy = createdByName(row, typeId);
                  const online = onlineMap[row.user_id] ?? onlineMap[String(row.user_id)] ?? '…';
                  const enabled = isManagerEnabled(row);
                  const isPending = Number(row.approval_status ?? 1) !== 1
                    && [4, 5].includes(Number(row.roles_id));
                  return (
                    <tr
                      key={row.user_id || row.managername}
                      className={enabled ? 'sz-row-enabled' : 'sz-row-disabled'}
                    >
                      <td>{from + idx}</td>
                      <td>
                        <div className="sz-mgr-name-row">
                          <Link
                            to={`/manager/profile/${encodeURIComponent(row.managername)}`}
                            className="sz-mgr-name"
                          >
                            {capitalize(row.managername)}
                          </Link>
                          <span
                            className={`sz-mgr-status ${enabled ? 'is-on' : 'is-off'}`}
                            title={enabled ? 'Manager is enabled' : 'Manager is disabled'}
                          >
                            <i className={`sz-online-dot ${enabled ? 'is-on' : 'is-disable'}`} />
                            {enabled ? 'Enabled' : 'Disabled'}
                          </span>
                        </div>
                        {isPending ? (
                          <div className="sz-mgr-created" style={{ color: '#b45309' }}>
                            Approval required from admin
                          </div>
                        ) : null}
                        {createdBy ? (
                          <div className="sz-mgr-created">Create By: {createdBy}</div>
                        ) : null}
                      </td>
                      <td>
                        <div className="sz-mgr-counts" role="group">
                          <button type="button" className="sz-mgr-count is-total" onClick={() => handleJump(row.managername)}>
                            {row.subscriber_count ?? 0}
                          </button>
                          <button type="button" className="sz-mgr-count is-active" onClick={() => handleJump(row.managername)}>
                            {row.active_count ?? 0}
                          </button>
                          <button type="button" className="sz-mgr-count is-expire" onClick={() => handleJump(row.managername)}>
                            {row.expired_count ?? 0}
                          </button>
                          <button type="button" className="sz-mgr-count is-online" onClick={() => handleJump(row.managername)}>
                            {online}
                          </button>
                        </div>
                      </td>
                      <td>{row.firstname || '—'}</td>
                      <td>{row.lastname || '—'}</td>
                      <td>{row.mobile || '—'}</td>
                      <td>
                        <span className="sz-mgr-balance">{formatMoney(row.balance)}</span>
                      </td>
                      {showRefCity && <td>{row.ref_id || '—'}</td>}
                      {showRefCity && <td>{row.city_name || '—'}</td>}
                      <td>
                        <div className="sz-mgr-actions">
                          {canJump && (
                            <button
                              type="button"
                              className="sz-mgr-action is-jump"
                              disabled={!!jumping}
                              onClick={() => handleJump(row.managername)}
                            >
                              {jumping === row.managername ? '…' : 'Jump'}
                            </button>
                          )}
                          <Link
                            to={`/manager/profile/${encodeURIComponent(row.managername)}`}
                            className="sz-mgr-action is-view"
                            title="View"
                          >
                            <i className="bx bx-show" />
                          </Link>
                          {canDelete && (
                            <button
                              type="button"
                              className="sz-mgr-action is-delete"
                              title="Delete"
                              disabled={deletingId === row.user_id}
                              onClick={() => handleDelete(row)}
                            >
                              <i className="bx bx-trash" />
                            </button>
                          )}
                        </div>
                      </td>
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

      {jumping ? (
        <div className="sz-mgr-jump-overlay" aria-live="polite">
          <div className="sz-mgr-jump-card">
            <span className="sz-users-spinner" />
            <p>Jumping to <strong>{jumping}</strong>…</p>
          </div>
        </div>
      ) : null}
    </div>
  );
}
