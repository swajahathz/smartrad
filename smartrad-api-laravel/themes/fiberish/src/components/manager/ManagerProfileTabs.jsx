import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { getOnlineCountMainTotal } from '../../services/api';
import { genTranId, formatCreatedAt } from '../../utils/subscriberHelpers';
import {
  assignServiceManager,
  getAssignedServices,
  getDealerMovePreview,
  getManagerDashboardInfo,
  getManagerInvoiceList,
  getManagerLedger,
  getManagerCommissionReport,
  getManagerSubscribers,
  getManagerSyncStatus,
  getManagerWalletLedger,
  getWithoutAssignService,
  moveDealer,
  reverseTopupManager,
  topupManager,
  unassignServiceManager,
  updateAssignServiceCommission,
  updateManager,
  updateManagerPackageType,
  updateManagerPermission,
  updateManagerVlan,
} from '../../services/managerProfileApi';

const PERM_SWITCHES = [
  { key: 'perm_ExpireEdit', label: 'Edit Expire', type: 1 },
  { key: 'perm_RolesEdit', label: 'Active Service Change', type: 2 },
  { key: 'perm_CardRecharge', label: 'Recharge Subscriber', type: 3 },
  { key: 'perm_updateSubscriber', label: 'Update Subscriber', type: 4 },
  { key: 'perm_AddDays', label: 'Add Days', type: 5 },
  { key: 'perm_AddDaysExpired', label: 'Add Days on Expired', type: 14, hint: 'Allow Add Days on expired accounts' },
  { key: 'perm_ExpireServiceChng', label: 'Expire Service Change', type: 6 },
  { key: 'perm_revtopup', label: 'Topup Reverse', type: 7 },
  { key: 'perm_import', label: 'Import Subscriber', type: 8 },
  { key: 'perm_addsubs', label: 'Add Subscriber', type: 9 },
  { key: 'perm_addmanager', label: 'Add Manager', type: 10 },
  { key: 'perm_skip_commission_isolate', label: 'Skip Commission Isolate', type: 11, hint: 'Commission goes to pending, refund hidden' },
  { key: 'perm_create_junior', label: 'Make Junior Dealer', type: 12, hint: 'Sub-dealers under this franchise can create junior dealers', roles: [3] },
  { key: 'perm_copy_excel', label: 'Copy & Excel', type: 13, hint: 'Subscriber list Copy and Excel buttons', roles: [3, 4, 5, 6] },
];

const RECHARGE_TYPES = [
  { value: '0', label: 'Add Month Fix' },
  { value: '1', label: 'Add Days Fix' },
  { value: '2', label: 'Add Month Per Day' },
  { value: '4', label: 'Billing Cycle Fix Date' },
];

function asRows(data) {
  if (Array.isArray(data)) return data;
  if (Array.isArray(data?.data)) return data.data;
  return [];
}

function Field({ label, icon, children, full }) {
  return (
    <label className={`mip-field ${full ? 'is-full' : ''}`}>
      <span>{label}</span>
      <div className="mip-input">
        {icon ? <i className={icon} /> : null}
        {children}
      </div>
    </label>
  );
}

function ToastSlot({ toast }) {
  if (!toast) return null;
  return <div className={`mip-inline-toast is-${toast.type}`}>{toast.message}</div>;
}

function SearchPager({ search, setSearch, page, setPage, total, pageSize }) {
  const pages = Math.max(1, Math.ceil(total / pageSize));
  return (
    <div className="mip-toolbar">
      <div className="mip-search">
        <i className="ri-search-line" />
        <input
          value={search}
          onChange={(e) => {
            setSearch(e.target.value);
            setPage(1);
          }}
          placeholder="Search…"
        />
      </div>
      <div className="mip-pager">
        <button type="button" disabled={page <= 1} onClick={() => setPage((p) => p - 1)}>Prev</button>
        <span>{page} / {pages}</span>
        <button type="button" disabled={page >= pages} onClick={() => setPage((p) => p + 1)}>Next</button>
      </div>
    </div>
  );
}

function fmtCount(value) {
  return Number(value || 0).toLocaleString('en-IN');
}

export function OverviewTab({ manager, syncCount, onOpenSubscribers }) {
  const [online, setOnline] = useState(null);
  const [stats, setStats] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (!manager?.user_id || !manager?.roles_id) return undefined;
    let alive = true;
    setLoading(true);

    Promise.all([
      getOnlineCountMainTotal(manager.user_id, manager.roles_id),
      getManagerDashboardInfo(manager.user_id),
    ])
      .then(([onlineRes, dashRes]) => {
        if (!alive) return;
        const payload = onlineRes.data?.total_online && typeof onlineRes.data.total_online === 'object'
          ? onlineRes.data.total_online
          : onlineRes.data;
        setOnline(payload ?? null);
        setStats(dashRes.data ?? null);
      })
      .catch(() => {
        if (!alive) return;
        setOnline(null);
        setStats(null);
      })
      .finally(() => {
        if (alive) setLoading(false);
      });

    return () => { alive = false; };
  }, [manager?.user_id, manager?.roles_id]);

  const totalOnline = Number(
    typeof online?.total_online === 'object'
      ? online?.total_online?.total_online
      : online?.total_online
  ) || 0;

  const totalUsers = Number(stats?.total_users || 0);
  const pct = (n) => (totalUsers > 0 ? Math.round((Number(n || 0) / totalUsers) * 100) : 0);
  const onlinePct = Number(stats?.active_users) > 0
    ? Math.min(100, Math.round((totalOnline / Number(stats.active_users)) * 100))
    : 0;

  const userMetrics = [
    { label: 'Total Users', value: stats?.total_users, tone: 'blue', percent: 100 },
    { label: 'Active', value: stats?.active_users, tone: 'sky', percent: pct(stats?.active_users) },
    { label: 'Expire', value: stats?.expired_users, tone: 'steel', percent: pct(stats?.expired_users) },
    { label: 'Disable', value: stats?.disabled_users, tone: 'navy', percent: pct(stats?.disabled_users) },
    { label: 'New Users', value: stats?.new_users, tone: 'ice', percent: pct(stats?.new_users) },
    { label: 'Upcoming 3 Days', value: stats?.upcomingexpire3days, tone: 'mist', percent: pct(stats?.upcomingexpire3days) },
    { label: 'Upcoming 5 Days', value: stats?.upcomingexpire5days, tone: 'soft', percent: pct(stats?.upcomingexpire5days) },
    { label: 'Upcoming 7 Days', value: stats?.upcomingexpire7days, tone: 'deep', percent: pct(stats?.upcomingexpire7days) },
  ];

  const onlineTiles = [
    { label: 'Online Active', value: online?.active_users, icon: 'ri-wifi-line', tone: 'ok' },
    { label: 'Online Expire', value: online?.expire_users, icon: 'ri-timer-line', tone: 'warn' },
    { label: 'Offline', value: online?.offline_users, icon: 'ri-wifi-off-line', tone: 'mute' },
    { label: 'Online Disable', value: online?.disabled_users, icon: 'ri-forbid-line', tone: 'bad' },
  ];

  const primaryMetrics = userMetrics.slice(0, 4);
  const upcomingMetrics = userMetrics.slice(4);

  return (
    <div className="mip-summary">
      <section className="mip-summary-live">
        <div className="mip-summary-live-main">
          <div className="mip-summary-live-label">
            <i className="ri-radio-button-line" />
            <span>Total Online</span>
          </div>
          <strong className={loading ? 'is-loading' : ''}>
            {loading ? '—' : fmtCount(totalOnline)}
          </strong>
          <div className="mip-summary-live-bar" aria-hidden="true">
            <span style={{ width: `${loading ? 0 : onlinePct}%` }} />
          </div>
          <small>
            {loading
              ? 'Loading sessions…'
              : `${onlinePct}% of ${fmtCount(stats?.active_users)} active users`}
          </small>
        </div>
        <div className="mip-summary-live-grid">
          {onlineTiles.map((tile) => (
            <div key={tile.label} className={`mip-summary-live-tile is-${tile.tone}`}>
              <i className={tile.icon} />
              <div>
                <span>{tile.label}</span>
                <b>{loading ? '—' : fmtCount(tile.value)}</b>
              </div>
            </div>
          ))}
        </div>
      </section>

      <section className="mip-summary-block">
        <header>
          <h4>Users</h4>
          <small>Current subscriber mix</small>
        </header>
        <div className="mip-summary-metrics">
          {primaryMetrics.map((item) => (
            <div key={item.label} className={`mip-summary-metric is-${item.tone}`}>
              <div className="mip-summary-metric-top">
                <span>{item.label}</span>
                {!loading && item.percent != null && <em>{item.percent}%</em>}
              </div>
              <strong>{loading ? '—' : fmtCount(item.value)}</strong>
            </div>
          ))}
        </div>
      </section>

      <section className="mip-summary-block">
        <header>
          <h4>Growth & Expiry</h4>
          <small>New joins and upcoming expires</small>
        </header>
        <div className="mip-summary-metrics is-upcoming">
          {upcomingMetrics.map((item) => (
            <div key={item.label} className={`mip-summary-metric is-${item.tone}`}>
              <div className="mip-summary-metric-top">
                <span>{item.label}</span>
                {!loading && item.percent != null && <em>{item.percent}%</em>}
              </div>
              <strong>{loading ? '—' : fmtCount(item.value)}</strong>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
}

export function EditInfoTab({ manager, form, setForm, canEdit, canViewPass, saving, onSave, onMessage }) {
  return (
    <form
      className="sip-edit-form"
      onSubmit={(e) => {
        e.preventDefault();
        if (!canEdit) {
          onMessage?.('danger', "You don't have permission to edit.");
          return;
        }
        onSave();
      }}
    >
      <div className="sip-form-section">
        <h4><i className="ri-user-settings-line" /> Edit Info</h4>
        <div className="sip-form-grid">
          <div className="sip-field">
            <label className="sip-field-label">Managername</label>
            <div className="sip-field-input-wrap"><input className="sip-field-input" value={manager.managername || ''} readOnly /></div>
          </div>
          {canViewPass && (
            <div className="sip-field">
              <label className="sip-field-label">New Password</label>
              <div className="sip-field-input-wrap is-editable">
                <input
                  className="sip-field-input"
                  type="password"
                  autoComplete="new-password"
                  placeholder="Leave blank to keep current"
                  value={form.token}
                  onChange={(e) => setForm('token', e.target.value)}
                />
              </div>
            </div>
          )}
          <div className="sip-field">
            <label className="sip-field-label">First Name</label>
            <div className="sip-field-input-wrap is-editable">
              <input className="sip-field-input" value={form.firstname} onChange={(e) => setForm('firstname', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Last Name</label>
            <div className="sip-field-input-wrap is-editable">
              <input className="sip-field-input" value={form.lastname} onChange={(e) => setForm('lastname', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Mobile</label>
            <div className="sip-field-input-wrap is-editable">
              <i className="ri-smartphone-line" />
              <input className="sip-field-input" value={form.mobile} onChange={(e) => setForm('mobile', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">WhatsApp</label>
            <div className="sip-field-input-wrap is-editable">
              <i className="ri-whatsapp-line" />
              <input className="sip-field-input" value={form.phone} onChange={(e) => setForm('phone', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Email</label>
            <div className="sip-field-input-wrap is-editable">
              <i className="ri-mail-line" />
              <input className="sip-field-input" value={form.email} onChange={(e) => setForm('email', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">ID Card</label>
            <div className="sip-field-input-wrap is-editable">
              <input className="sip-field-input" value={form.cnic} onChange={(e) => setForm('cnic', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Ref. ID</label>
            <div className="sip-field-input-wrap is-editable">
              <input className="sip-field-input" value={form.ref_id} onChange={(e) => setForm('ref_id', e.target.value)} />
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Created at</label>
            <div className="sip-field-input-wrap">
              <input className="sip-field-input" value={formatCreatedAt(manager.created_at)} readOnly />
            </div>
          </div>
        </div>
      </div>

      <div className="sip-form-section">
        <h4><i className="ri-map-pin-line" /> Address & Notes</h4>
        <div className="sip-form-grid sip-form-grid-full">
          <div className="sip-field sip-field-full">
            <label className="sip-field-label">Address</label>
            <div className="sip-field-input-wrap is-editable">
              <input className="sip-field-input" value={form.address} onChange={(e) => setForm('address', e.target.value)} />
            </div>
          </div>
          <div className="sip-field sip-field-full">
            <label className="sip-field-label">Description</label>
            <textarea
              className="sip-field-textarea"
              rows={3}
              value={form.remarks}
              onChange={(e) => setForm('remarks', e.target.value)}
            />
          </div>
        </div>
      </div>

      {canEdit && (
        <div className="sip-form-footer">
          <button type="submit" className="sip-submit-btn" disabled={saving}>
            {saving ? <><span className="sip-btn-spinner" /> Updating...</> : <><i className="ri-save-3-line" /> Update</>}
          </button>
        </div>
      )}
    </form>
  );
}

export function SubscribersTab({ manager, filterMismatchOnly, syncMap, onMessage }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);
  const pageSize = 12;

  const load = useCallback(() => {
    if (!manager?.user_id) return;
    setLoading(true);
    getManagerSubscribers(manager.user_id)
      .then(({ data }) => setRows(asRows(data)))
      .catch(() => {
        setRows([]);
        onMessage?.('danger', 'Failed to load subscribers');
      })
      .finally(() => setLoading(false));
  }, [manager?.user_id, onMessage]);

  useEffect(() => { load(); }, [load]);

  const filtered = useMemo(() => {
    let list = rows;
    if (filterMismatchOnly) {
      list = list.filter((r) => {
        const st = syncMap?.[r.username];
        return st && !st.healthy;
      });
    }
    const q = search.trim().toLowerCase();
    if (!q) return list;
    return list.filter((r) =>
      [r.username, r.firstname, r.lastname, r.mobile, r.address, r.srvid?.srvname]
        .join(' ')
        .toLowerCase()
        .includes(q)
    );
  }, [rows, search, filterMismatchOnly, syncMap]);

  const pageRows = filtered.slice((page - 1) * pageSize, page * pageSize);

  return (
    <div className="mip-tab">
      <SearchPager search={search} setSearch={setSearch} page={page} setPage={setPage} total={filtered.length} pageSize={pageSize} />
      {filterMismatchOnly && <div className="mip-filter-note">Showing sync-issue users only</div>}
      <div className="mip-table-wrap">
        <table className="mip-table">
          <thead>
            <tr>
              <th>#</th>
              <th>User</th>
              <th>Sync</th>
              <th>Mobile</th>
              <th>Service</th>
              <th>Expire</th>
            </tr>
          </thead>
          <tbody>
            {loading && (
              <tr><td colSpan={6} className="mip-empty"><span className="sz-users-spinner" /> Loading…</td></tr>
            )}
            {!loading && pageRows.length === 0 && (
              <tr><td colSpan={6} className="mip-empty">No subscribers found</td></tr>
            )}
            {pageRows.map((row, idx) => {
              const st = syncMap?.[row.username];
              const enabled = Number(row.subscriber_enable) === 1;
              return (
                <tr key={row.username || idx}>
                  <td>{(page - 1) * pageSize + idx + 1}</td>
                  <td>
                    <Link to={`/subscriber_info/${encodeURIComponent(row.username)}`} className="mip-user-link">
                      <span className={`mip-avatar-sm ${enabled ? 'ok' : 'bad'}`}>
                        {(row.firstname?.[0] || '') + (row.lastname?.[0] || '')}
                      </span>
                      <span>
                        <strong>{row.firstname} {row.lastname || ''}</strong>
                        <small>{row.username}</small>
                      </span>
                    </Link>
                  </td>
                  <td className="mip-center">
                    {!st ? '—' : st.healthy
                      ? <i className="ri-checkbox-circle-fill mip-ok" title="Synced" />
                      : <i className="ri-close-circle-fill mip-bad" title={(st.issues || []).map((i) => i.message || i.code).join('\n') || 'Issue'} />}
                  </td>
                  <td>{row.mobile || '—'}</td>
                  <td>{row.srvid?.srvname || '—'}</td>
                  <td>{row.expiration || '—'}</td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>
    </div>
  );
}

export function ServicesTab({
  manager,
  viewerRolesId,
  canAssign,
  canEdit,
  onMessage,
}) {
  const [rows, setRows] = useState([]);
  const [unused, setUnused] = useState([]);
  const [loading, setLoading] = useState(true);
  const [srvId, setSrvId] = useState('');
  const [commission, setCommission] = useState('0');
  const [busy, setBusy] = useState(false);
  const [editRow, setEditRow] = useState(null);
  const [editCommission, setEditCommission] = useState('');
  // Packages and rates are set only by the direct parent (Admin → Franchise → Dealer → SubDealer → Junior).
  // Further down the tree the tab is read-only.
  const readOnly = Number(manager?.roles_id) !== Number(viewerRolesId) + 1;

  const load = useCallback(() => {
    if (!manager?.user_id) return;
    setLoading(true);
    Promise.all([
      getAssignedServices(manager.user_id, manager.roles_id),
      getWithoutAssignService(manager.user_id),
    ])
      .then(([assigned, free]) => {
        setRows(asRows(assigned.data));
        setUnused(asRows(free.data));
      })
      .catch(() => {
        setRows([]);
        setUnused([]);
      })
      .finally(() => setLoading(false));
  }, [manager?.user_id, manager?.roles_id]);

  useEffect(() => { load(); }, [load]);

  const assign = async () => {
    if (!canAssign) return onMessage?.('danger', 'Permission denied');
    if (!srvId) return onMessage?.('danger', 'Select a service');
    setBusy(true);
    try {
      const { data } = await assignServiceManager({
        user_id: manager.user_id,
        commission: commission || 0,
        srvid: srvId,
      });
      if (String(data?.status) === '1') {
        onMessage?.('success', data.message || 'Service assigned');
        setSrvId('');
        setCommission('0');
        load();
      } else {
        onMessage?.('danger', data?.message || 'Assign failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Assign failed');
    } finally {
      setBusy(false);
    }
  };

  const unassign = async (row) => {
    if (!canEdit) return onMessage?.('danger', 'Permission denied');
    if (!window.confirm('Unassign this service?')) return;
    try {
      const { data } = await unassignServiceManager(row.user_id, row.srvid);
      if (String(data?.status) === '1') {
        onMessage?.('success', 'Service unassigned');
        load();
      } else {
        onMessage?.('danger', data?.message || 'Unassign failed');
      }
    } catch {
      onMessage?.('danger', 'Unassign failed');
    }
  };

  const saveCommission = async () => {
    if (!canEdit || !editRow) return;
    setBusy(true);
    try {
      const { data } = await updateAssignServiceCommission(viewerRolesId, {
        commission: editCommission,
        srvid: editRow.srvid,
        user_id: editRow.user_id,
      });
      if (String(data?.status) === '1') {
        onMessage?.('success', data.message || 'Commission updated');
        setEditRow(null);
        load();
      } else {
        onMessage?.('danger', data?.message || 'Update failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setBusy(false);
    }
  };

  return (
    <div className="mip-tab">
      {readOnly ? (
        <div className="mip-readonly-note" style={{ margin: '0 0 12px', padding: '10px 14px', borderRadius: 8, background: '#f1f5f9', color: '#475569', fontSize: 13 }}>
          View only: packages and rates for this manager are set by their direct parent.
        </div>
      ) : (
      <div className="mip-assign-row">
        <select value={srvId} onChange={(e) => setSrvId(e.target.value)}>
          <option value="">Select Service</option>
          {unused.map((item) => (
            <option key={item.srvid} value={item.srvid}>
              {item.service?.srvname || item.srvname || item.srvid}
            </option>
          ))}
        </select>
        <input
          type="number"
          value={commission}
          onChange={(e) => setCommission(e.target.value)}
          placeholder="Commission"
        />
        <button type="button" className="mip-btn is-primary" disabled={busy || !canAssign} onClick={assign}>
          Assign
        </button>
      </div>
      )}

      <div className="mip-table-wrap">
        <table className="mip-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Service</th>
              <th>Price</th>
              <th>Commission</th>
              <th>Total</th>
              <th>Users</th>
              {!readOnly && <th>Action</th>}
            </tr>
          </thead>
          <tbody>
            {loading && <tr><td colSpan={readOnly ? 6 : 7} className="mip-empty"><span className="sz-users-spinner" /> Loading…</td></tr>}
            {!loading && rows.length === 0 && <tr><td colSpan={readOnly ? 6 : 7} className="mip-empty">No services assigned</td></tr>}
            {rows.map((row, idx) => (
              <tr key={`${row.srvid}-${idx}`}>
                <td>{idx + 1}</td>
                <td>{row.service?.srvname || '—'}</td>
                <td>{row.totalPrice ?? '—'}</td>
                <td>{row.commission ?? '—'}</td>
                <td>{row.total ?? '—'}</td>
                <td>{row.totaluser ?? 0}</td>
                {!readOnly && (
                <td className="mip-actions-cell">
                  <button
                    type="button"
                    className="mip-btn is-warn"
                    disabled={!canEdit}
                    onClick={() => {
                      setEditRow(row);
                      setEditCommission(String(row.commission ?? '0'));
                    }}
                  >
                    Update
                  </button>
                  <button
                    type="button"
                    className="mip-btn is-danger"
                    disabled={!canEdit || Number(row.totaluser) > 0}
                    onClick={() => unassign(row)}
                  >
                    Unassign
                  </button>
                </td>
                )}
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {editRow && (
        <div className="mip-modal-backdrop" onClick={() => setEditRow(null)}>
          <div className="mip-modal" onClick={(e) => e.stopPropagation()}>
            <h3>Update Commission</h3>
            <Field label="Service ID">
              <input value={editRow.srvid} readOnly />
            </Field>
            <Field label="Commission">
              <input value={editCommission} onChange={(e) => setEditCommission(e.target.value)} />
            </Field>
            <div className="mip-modal-actions">
              <button type="button" className="mip-btn" onClick={() => setEditRow(null)}>Close</button>
              <button type="button" className="mip-btn is-primary" disabled={busy} onClick={saveCommission}>Update</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

function needsTopupProof(paymentType) {
  return String(paymentType || '').trim() !== '' && String(paymentType).toLowerCase() !== 'cash';
}

function MoneyForm({
  title,
  tone,
  senderId,
  receiverId,
  onMessage,
  onDone,
  reverse = false,
  compact = false,
}) {
  const [amount, setAmount] = useState('');
  const [remarks, setRemarks] = useState('');
  const [paymentType, setPaymentType] = useState('Cash');
  const [proofFile, setProofFile] = useState(null);
  const [tranId] = useState(() => genTranId());
  const [busy, setBusy] = useState(false);
  const [done, setDone] = useState(false);
  const showProof = !reverse && needsTopupProof(paymentType);

  const submit = async () => {
    const value = Number(amount);
    if (!reverse && !paymentType) return onMessage?.('danger', 'Select payment type');
    if (!value || value < 1) return onMessage?.('danger', 'Enter a valid amount');
    if (showProof && !proofFile) return onMessage?.('danger', 'Upload payment proof image');
    setBusy(true);
    try {
      const apiCall = reverse ? reverseTopupManager : topupManager;
      const { data } = await apiCall(
        senderId,
        receiverId,
        value,
        tranId,
        reverse ? 'Cash' : paymentType,
        remarks || (reverse ? 'Reverse Topup' : 'Topup'),
        reverse ? null : (showProof ? proofFile : null)
      );
      if (Number(data?.status) === 1) {
        setDone(true);
        onMessage?.('success', data.msg || data.message || 'Success');
        onDone?.();
      } else {
        onMessage?.('danger', data?.error || data?.message || 'Transaction failed');
      }
    } catch (err) {
      const proofErr = err.response?.data?.errors?.proof?.[0];
      onMessage?.('danger', proofErr || err.response?.data?.message || 'Transaction failed');
    } finally {
      setBusy(false);
    }
  };

  if (done) {
    return (
      <div className={`mip-money-done is-${tone}`}>
        <i className="ri-checkbox-circle-line" />
        <h3>{reverse ? 'Reverse topup successful' : 'Topup successful'}</h3>
        <p>Transaction ID: {tranId}</p>
        <button type="button" className="mip-btn is-primary" onClick={() => window.location.reload()}>
          Refresh
        </button>
      </div>
    );
  }

  return (
    <div className={`mip-money-card is-${tone}${compact ? ' is-compact' : ''}`}>
      {title ? <h3>{title}</h3> : null}
      <div className="mip-money-grid">
        {!reverse && (
          <Field label="Payment Type" icon="ri-bank-card-line">
            <select
              value={paymentType}
              onChange={(e) => {
                const next = e.target.value;
                setPaymentType(next);
                if (!needsTopupProof(next)) setProofFile(null);
              }}
            >
              <option value="Cash">Cash</option>
              <option value="Online Transfer">Online Transfer</option>
              <option value="Cheque">Cheque</option>
            </select>
          </Field>
        )}
        <Field label="Amount" icon="ri-money-dollar-circle-line">
          <input type="number" min="1" value={amount} onChange={(e) => setAmount(e.target.value)} placeholder="0" />
        </Field>
        <Field label="Remarks" icon="ri-chat-1-line" full>
          <input value={remarks} onChange={(e) => setRemarks(e.target.value)} placeholder={reverse ? 'Reverse Topup' : 'Topup'} />
        </Field>
        {showProof && (
          <Field label="Payment Proof" icon="ri-image-add-line" full>
            <input
              type="file"
              accept="image/jpeg,image/png,image/webp"
              onChange={(e) => setProofFile(e.target.files?.[0] || null)}
            />
          </Field>
        )}
      </div>
      <div className="mip-money-total">
        <span>Total</span>
        <strong>{Number(amount || 0).toFixed(2)}</strong>
      </div>
      <button type="button" className={`mip-btn ${reverse ? 'is-danger' : 'is-primary'}`} disabled={busy} onClick={submit}>
        {busy ? 'Processing…' : reverse ? 'Reverse Topup' : 'Submit Topup'}
      </button>
    </div>
  );
}

export function TopupTab({ manager, senderId, onMessage, onDone, compact = false }) {
  return (
    <MoneyForm
      title={compact ? null : 'Wallet Topup'}
      tone="ok"
      senderId={senderId}
      receiverId={manager.user_id}
      onMessage={onMessage}
      onDone={onDone}
      compact={compact}
    />
  );
}

export function ReverseTopupTab({ manager, senderId, onMessage, onDone, compact = false }) {
  return (
    <MoneyForm
      title={compact ? null : 'Reverse Topup'}
      tone="bad"
      // Reverse: money leaves the child manager's wallet and returns to the viewer.
      senderId={manager.user_id}
      receiverId={senderId}
      onMessage={onMessage}
      onDone={onDone}
      reverse
      compact={compact}
    />
  );
}

function LedgerTable({ columns, rows, loading }) {
  return (
    <div className="mip-table-wrap">
      <table className="mip-table">
        <thead>
          <tr>{columns.map((c) => <th key={c}>{c}</th>)}</tr>
        </thead>
        <tbody>
          {loading && <tr><td colSpan={columns.length} className="mip-empty"><span className="sz-users-spinner" /> Loading…</td></tr>}
          {!loading && rows.length === 0 && <tr><td colSpan={columns.length} className="mip-empty">No records found</td></tr>}
          {rows.map((row, idx) => (
            <tr key={row.tranId || idx}>
              <td>{idx + 1}</td>
              {row.cells.map((cell, i) => <td key={i}>{cell ?? '—'}</td>)}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export function InvoicesTab({ manager, onMessage }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);
  const pageSize = 15;

  useEffect(() => {
    if (!manager?.user_id) return;
    setLoading(true);
    getManagerInvoiceList(manager.user_id)
      .then(({ data }) => setRows(asRows(data)))
      .catch(() => {
        setRows([]);
        onMessage?.('danger', 'Failed to load invoices');
      })
      .finally(() => setLoading(false));
  }, [manager?.user_id, onMessage]);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((r) => JSON.stringify(r).toLowerCase().includes(q));
  }, [rows, search]);

  const pageRows = filtered.slice((page - 1) * pageSize, page * pageSize).map((r) => ({
    tranId: r.tranId,
    cells: [r.tranId, r.datetime || r.created_at, r.sender?.managername || r.sender, r.receiver?.managername || r.receiver, r.payment_type, r.amount, r.remarks],
  }));

  return (
    <div className="mip-tab">
      <SearchPager search={search} setSearch={setSearch} page={page} setPage={setPage} total={filtered.length} pageSize={pageSize} />
      <LedgerTable
        loading={loading}
        columns={['#', 'Tran ID', 'Date', 'Sender', 'Receiver', 'Type', 'Amount', 'Remarks']}
        rows={pageRows}
      />
    </div>
  );
}

export function WalletLedgerTab({ manager, onMessage }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);
  const pageSize = 15;

  useEffect(() => {
    if (!manager?.user_id) return;
    setLoading(true);
    getManagerWalletLedger(manager.user_id)
      .then(({ data }) => setRows(asRows(data)))
      .catch(() => {
        setRows([]);
        onMessage?.('danger', 'Failed to load wallet ledger');
      })
      .finally(() => setLoading(false));
  }, [manager?.user_id, onMessage]);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((r) => JSON.stringify(r).toLowerCase().includes(q));
  }, [rows, search]);

  const pageRows = filtered.slice((page - 1) * pageSize, page * pageSize).map((r) => ({
    tranId: r.tranId,
    cells: [r.tranId, r.datetime, r.particular, r.type, r.debit, r.credit, r.balance],
  }));

  return (
    <div className="mip-tab">
      <SearchPager search={search} setSearch={setSearch} page={page} setPage={setPage} total={filtered.length} pageSize={pageSize} />
      <LedgerTable
        loading={loading}
        columns={['#', 'Tran ID', 'Date', 'Particular', 'Type', 'Debit', 'Credit', 'Balance']}
        rows={pageRows}
      />
    </div>
  );
}

export function ManagerLedgerTab({ manager, onMessage }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);
  const pageSize = 15;

  useEffect(() => {
    if (!manager?.user_id) return;
    setLoading(true);
    getManagerLedger(manager.user_id)
      .then(({ data }) => setRows(asRows(data)))
      .catch(() => {
        setRows([]);
        onMessage?.('danger', 'Failed to load manager ledger');
      })
      .finally(() => setLoading(false));
  }, [manager?.user_id, onMessage]);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((r) => JSON.stringify(r).toLowerCase().includes(q));
  }, [rows, search]);

  const pageRows = filtered.slice((page - 1) * pageSize, page * pageSize).map((r) => ({
    tranId: r.tranId,
    cells: [r.tranId, r.datetime, r.particular, r.debit, r.credit, r.balance],
  }));

  return (
    <div className="mip-tab">
      <SearchPager search={search} setSearch={setSearch} page={page} setPage={setPage} total={filtered.length} pageSize={pageSize} />
      <LedgerTable
        loading={loading}
        columns={['#', 'Tran ID', 'Date', 'Particular', 'Debit', 'Credit', 'Balance']}
        rows={pageRows}
      />
    </div>
  );
}

function monthDateDefaults() {
  const now = new Date();
  const start = new Date(now.getFullYear(), now.getMonth(), 1);
  const pad = (n) => String(n).padStart(2, '0');
  const fmt = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  return { startDate: fmt(start), endDate: fmt(now) };
}

function money(n) {
  return Number(n || 0).toLocaleString('en-IN', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

export function CommissionReportTab({ manager, onMessage }) {
  const defaults = useMemo(() => monthDateDefaults(), []);
  const [startDate, setStartDate] = useState(defaults.startDate);
  const [endDate, setEndDate] = useState(defaults.endDate);
  const [status, setStatus] = useState('0');
  const [applied, setApplied] = useState({ ...defaults, status: '0' });
  const [cards, setCards] = useState({ earned: 0, pending: 0, isolated: 0, received: 0 });
  const [fromLabel, setFromLabel] = useState('Downline');
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);
  const pageSize = 15;

  const loadReport = useCallback((range) => {
    if (!manager?.user_id || !range?.startDate || !range?.endDate) return;
    setLoading(true);
    getManagerCommissionReport(manager.user_id, range.startDate, range.endDate, range.status || '0')
      .then(({ data }) => {
        if (Number(data?.status) === 1) {
          setCards(data.cards || { earned: 0, pending: 0, isolated: 0, received: 0 });
          setFromLabel(data.from_label || 'Downline');
          setRows(Array.isArray(data.users) ? data.users : []);
        } else {
          setCards({ earned: 0, pending: 0, isolated: 0, received: 0 });
          setRows([]);
          onMessage?.('danger', data?.message || 'Failed to load commission report');
        }
      })
      .catch(() => {
        setCards({ earned: 0, pending: 0, isolated: 0, received: 0 });
        setRows([]);
        onMessage?.('danger', 'Failed to load commission report');
      })
      .finally(() => setLoading(false));
  }, [manager?.user_id, onMessage]);

  useEffect(() => {
    loadReport(applied);
  }, [applied, loadReport]);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((r) => JSON.stringify(r).toLowerCase().includes(q));
  }, [rows, search]);

  const pageRows = filtered.slice((page - 1) * pageSize, page * pageSize).map((r) => ({
    tranId: r.tranId || r.username,
    cells: [
      r.username,
      r.actype,
      r.managername,
      r.date,
      r.tranId,
      money(r.commission),
      r.status,
    ],
  }));

  const submit = (e) => {
    e.preventDefault();
    setPage(1);
    setSearch('');
    setApplied({ startDate, endDate, status });
  };

  return (
    <div className="mip-tab mip-comm-tab">
      <p className="mip-comm-from">Commission earned from {fromLabel}</p>
      <div className="sz-comm-stats mip-comm-stats" aria-label="Commission summary">
        <div className="sz-comm-stat">
          <span>Earned</span>
          <strong>{loading ? '…' : money(cards.earned)}</strong>
        </div>
        <div className="sz-comm-stat is-isolate">
          <span>Isolated</span>
          <strong>{loading ? '…' : money(cards.isolated)}</strong>
        </div>
        <div className="sz-comm-stat is-pending">
          <span>Pending</span>
          <strong>{loading ? '…' : money(cards.pending)}</strong>
        </div>
        <div className="sz-comm-stat">
          <span>Received</span>
          <strong>{loading ? '…' : money(cards.received)}</strong>
        </div>
      </div>

      <form className="mip-comm-filter" onSubmit={submit}>
        <label>
          <span>Start Date</span>
          <input type="date" value={startDate} onChange={(e) => setStartDate(e.target.value)} />
        </label>
        <label>
          <span>End Date</span>
          <input type="date" value={endDate} onChange={(e) => setEndDate(e.target.value)} />
        </label>
        <label>
          <span>Type</span>
          <select value={status} onChange={(e) => setStatus(e.target.value)}>
            <option value="0">All</option>
            <option value="1">Received</option>
            <option value="2">Pending</option>
            <option value="3">Isolate</option>
          </select>
        </label>
        <button type="submit" disabled={loading}>Submit</button>
      </form>

      <SearchPager search={search} setSearch={setSearch} page={page} setPage={setPage} total={filtered.length} pageSize={pageSize} />
      <LedgerTable
        loading={loading}
        columns={['#', 'Username', 'Type', 'Owner', 'Date', 'Tran ID', 'Commission', 'Status']}
        rows={pageRows}
      />
    </div>
  );
}

export function VlanTab({ manager, canEdit, onMessage, onReload }) {
  const [vlan, setVlan] = useState(manager?.vlan || '');
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    setVlan(manager?.vlan || '');
  }, [manager?.vlan]);

  const save = async (e) => {
    e.preventDefault();
    if (!canEdit) return onMessage?.('danger', 'Permission denied');
    setSaving(true);
    try {
      const { data } = await updateManagerVlan(manager.user_id, vlan);
      if (Number(data?.status) === 1) {
        onMessage?.('success', data.message || 'VLAN updated');
        onReload?.();
      } else {
        onMessage?.('danger', data?.message || 'Update failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setSaving(false);
    }
  };

  return (
    <form className="sip-edit-form" onSubmit={save}>
      <div className="sip-form-section">
        <h4><i className="ri-router-line" /> VLAN Restriction</h4>
        <p className="mip-help">Comma-separated VLAN list. Leave blank to disable restriction.</p>
        <div className="sip-field sip-field-full">
          <label className="sip-field-label">VLAN</label>
          <div className="sip-field-input-wrap is-editable">
            <input className="sip-field-input" value={vlan} onChange={(e) => setVlan(e.target.value)} placeholder="e.g. 100,101,102" />
          </div>
        </div>
      </div>
      {canEdit && (
        <div className="sip-form-footer">
          <button type="submit" className="sip-submit-btn" disabled={saving}>
            {saving ? 'Saving…' : 'Update VLAN'}
          </button>
        </div>
      )}
    </form>
  );
}

export function PackageTypeTab({ manager, canEdit, onMessage, onReload }) {
  const [form, setForm] = useState({
    custom_recharge: String(manager?.custom_recharge ?? 0),
    recharge_type: String(manager?.recharge_type ?? 0),
    qty: String(manager?.qty ?? ''),
  });
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    setForm({
      custom_recharge: String(manager?.custom_recharge ?? 0),
      recharge_type: String(manager?.recharge_type ?? 0),
      qty: String(manager?.qty ?? ''),
    });
  }, [manager]);

  const save = async (e) => {
    e.preventDefault();
    if (!canEdit) return onMessage?.('danger', 'Permission denied');
    setSaving(true);
    try {
      const { data } = await updateManagerPackageType(manager.user_id, form);
      if (Number(data?.status) === 1) {
        onMessage?.('success', data.message || 'Package type updated');
        onReload?.();
      } else {
        onMessage?.('danger', data?.message || 'Update failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setSaving(false);
    }
  };

  return (
    <form className="sip-edit-form" onSubmit={save}>
      <div className="sip-form-section">
        <h4><i className="ri-price-tag-3-line" /> Custom Package Type</h4>
        <div className="sip-form-grid">
          <div className="sip-field">
            <label className="sip-field-label">Custom Recharge</label>
            <div className="sip-field-input-wrap is-editable">
              <select
                className="sip-field-input"
                value={form.custom_recharge}
                onChange={(e) => setForm((f) => ({ ...f, custom_recharge: e.target.value }))}
              >
                <option value="0">Disable</option>
                <option value="1">Enable</option>
              </select>
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Recharge Type</label>
            <div className="sip-field-input-wrap is-editable">
              <select
                className="sip-field-input"
                value={form.recharge_type}
                onChange={(e) => setForm((f) => ({ ...f, recharge_type: e.target.value }))}
              >
                {RECHARGE_TYPES.map((opt) => (
                  <option key={opt.value} value={opt.value}>{opt.label}</option>
                ))}
              </select>
            </div>
          </div>
          <div className="sip-field">
            <label className="sip-field-label">Qty</label>
            <div className="sip-field-input-wrap is-editable">
              <input
                className="sip-field-input"
                value={form.qty}
                onChange={(e) => setForm((f) => ({ ...f, qty: e.target.value }))}
              />
            </div>
          </div>
        </div>
      </div>
      {canEdit && (
        <div className="sip-form-footer">
          <button type="submit" className="sip-submit-btn" disabled={saving}>
            {saving ? 'Saving…' : 'Update Package Type'}
          </button>
        </div>
      )}
    </form>
  );
}

export function PermissionsTab({ manager, permission, canEdit, onMessage, onReload }) {
  const [local, setLocal] = useState(permission || {});
  const [busyKey, setBusyKey] = useState('');

  useEffect(() => {
    setLocal(permission || {});
  }, [permission]);

  const toggle = async (item, checked) => {
    if (!canEdit) return onMessage?.('danger', 'Permission denied');
    setBusyKey(item.key);
    const payload = { [item.key]: checked ? 1 : 0 };
    try {
      const { data } = await updateManagerPermission(manager.managername, item.type, payload);
      if (Number(data?.status) === 1) {
        setLocal((p) => ({ ...p, [item.key]: checked ? 1 : 0 }));
        onMessage?.('success', data.message || 'Permission updated');
        onReload?.();
      } else {
        onMessage?.('danger', data?.message || 'Update failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setBusyKey('');
    }
  };

  return (
    <div className="mip-perm-grid">
      {PERM_SWITCHES.filter((item) => !item.roles || item.roles.includes(Number(manager?.roles_id))).map((item) => {
        const on = Number(local?.[item.key]) === 1;
        return (
          <label key={item.key} className={`mip-perm-item ${on ? 'is-on' : ''}`}>
            <span>
              <strong>{item.label}</strong>
              <small>{item.hint || item.key}</small>
            </span>
            <input
              type="checkbox"
              checked={on}
              disabled={!!busyKey || !canEdit}
              onChange={(e) => toggle(item, e.target.checked)}
            />
          </label>
        );
      })}
    </div>
  );
}

export function MoveDealerModal({ manager, open, onClose, onMessage, onDone }) {
  const [loading, setLoading] = useState(false);
  const [preview, setPreview] = useState(null);
  const [busyId, setBusyId] = useState(null);
  const isSub = Number(manager?.roles_id) === 5;

  useEffect(() => {
    if (!open || !manager?.user_id) return;
    setLoading(true);
    getDealerMovePreview(manager.user_id)
      .then(({ data }) => setPreview(data))
      .catch(() => {
        setPreview(null);
        onMessage?.('danger', 'Failed to load move preview');
      })
      .finally(() => setLoading(false));
  }, [open, manager?.user_id, onMessage]);

  if (!open) return null;

  const targets = asRows(preview?.targets || preview?.franchises || preview?.dealers || preview);

  const doMove = async (targetId) => {
    setBusyId(targetId);
    try {
      const payload = isSub
        ? { target_dealer_id: targetId }
        : { target_franchise_id: targetId };
      const { data } = await moveDealer(manager.user_id, payload);
      if (Number(data?.status) === 1 || data?.success) {
        onMessage?.('success', data.message || 'Moved successfully');
        onDone?.();
        onClose();
      } else {
        onMessage?.('danger', data?.message || 'Move failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Move failed');
    } finally {
      setBusyId(null);
    }
  };

  return (
    <div className="mip-modal-backdrop" onClick={onClose}>
      <div className="mip-modal is-lg" onClick={(e) => e.stopPropagation()}>
        <h3>{isSub ? 'Move Sub-Dealer to Dealer' : 'Move Dealer to Franchise'}</h3>
        {preview?.summary && <p className="mip-help">{preview.summary}</p>}
        {loading ? (
          <div className="mip-empty"><span className="sz-users-spinner" /> Loading…</div>
        ) : (
          <div className="mip-table-wrap">
            <table className="mip-table">
              <thead>
                <tr>
                  <th>{isSub ? 'Dealer' : 'Franchise'}</th>
                  <th>Status</th>
                  <th>Missing Packages</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                {targets.length === 0 && <tr><td colSpan={4} className="mip-empty">No targets found</td></tr>}
                {targets.map((row) => {
                  const id = row.user_id || row.id || row.franchise_id || row.dealer_id;
                  const name = row.managername || row.name || id;
                  return (
                    <tr key={id}>
                      <td>{name}</td>
                      <td>{row.status || row.ready ? 'Ready' : (row.message || '—')}</td>
                      <td>{Array.isArray(row.missing) ? row.missing.join(', ') : (row.missing_packages || '—')}</td>
                      <td>
                        <button
                          type="button"
                          className="mip-btn is-primary"
                          disabled={busyId === id || row.ready === false}
                          onClick={() => doMove(id)}
                        >
                          {busyId === id ? '…' : 'Move here'}
                        </button>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        )}
        <div className="mip-modal-actions">
          <button type="button" className="mip-btn" onClick={onClose}>Close</button>
        </div>
      </div>
    </div>
  );
}

export { ToastSlot, updateManager, getManagerSyncStatus };
