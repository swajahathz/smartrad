import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Navigate, useNavigate, useParams } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import ManagerProfileView from '../components/manager/ManagerProfileView';
import { MoveDealerModal } from '../components/manager/ManagerProfileTabs';
import {
  getManagerPermission,
  getManagerSingle,
  getManagerSyncStatus,
  getManagerSyncUsernames,
  importSubscriberSyncBatch,
  kickManagerSubscribersBulk,
  updateManager,
  updateManagerEnable,
  updateManagerMacLock,
  approveManager,
} from '../services/managerProfileApi';
import { deleteManager } from '../services/api';
import { normalizeHrmPermission, normalizeManagerPermission } from '../utils/subscriberPermissions';
import '../styles/manager-profile.css';

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'SubDealer',
  6: 'JuniorDealer',
};

const ALL_TABS = [
  { id: 'overview', label: 'Overview', icon: 'ri-profile-line' },
  { id: 'edit', label: 'Edit', icon: 'ri-edit-line' },
  { id: 'subscribers', label: 'Users', icon: 'ri-group-line' },
  { id: 'services', label: 'Services', icon: 'ri-stack-line' },
  { id: 'invoices', label: 'Invoice', icon: 'ri-bill-line' },
  { id: 'wallet_ledger', label: 'Wallet Ledger', icon: 'ri-bank-card-line' },
  { id: 'manager_ledger', label: 'Manager Ledger', icon: 'ri-bank-line' },
  { id: 'commission_report', label: 'Commission Report', icon: 'ri-percent-line' },
  { id: 'package_type', label: 'Package Type', icon: 'ri-price-tag-3-line', adminOnly: true },
  { id: 'permissions', label: 'Permissions', icon: 'ri-shield-keyhole-line', adminOnly: true },
];

function hrmOk(hrm, key) {
  if (hrm == null) return true;
  return Number(hrm[key]) === 1;
}

function buildForm(manager) {
  return {
    firstname: manager.firstname ?? '',
    lastname: manager.lastname ?? '',
    address: manager.address ?? '',
    mobile: manager.mobile ?? '',
    phone: manager.phone ?? '',
    email: manager.email ?? '',
    cnic: manager.cnic ?? '',
    remarks: manager.remarks ?? '',
    ref_id: manager.ref_id ?? '',
    token: '',
    cty_id: manager.cty_id?.cty_id ?? manager.cty_id ?? '',
    dplc_id: manager.dplc_id?.id ?? manager.dplc_id ?? '',
    aggr_id: manager.aggr_id?.cty_id ?? manager.aggr_id ?? '',
  };
}

function Toast({ toast, onClose }) {
  if (!toast) return null;
  return (
    <div className={`mip-toast is-${toast.type}`}>
      <span>{toast.message}</span>
      <button type="button" onClick={onClose} aria-label="Close">×</button>
    </div>
  );
}

export default function ManagerProfile() {
  const { managername } = useParams();
  const navigate = useNavigate();
  const {
    user,
    details,
    rolesId,
    permissions,
    hrmPerm,
    jumpToManager,
  } = useAuth();

  const viewerRole = Number(rolesId);
  const viewerId = user?.id ?? details?.[0]?.user_id;
  const viewerName = user?.name || details?.[0]?.managername || '';
  const ownPerm = normalizeManagerPermission(permissions);
  const hrm = normalizeHrmPermission(hrmPerm);
  const jumpFrom = Number(localStorage.getItem('jump_from') || 0);
  const isHrm = localStorage.getItem('login_type') === 'HRM';

  const [manager, setManager] = useState(null);
  const [permission, setPermission] = useState(null);
  const [ownRevTopup, setOwnRevTopup] = useState(Number(ownPerm?.perm_revtopup) === 1);
  const [form, setForm] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [activeTab, setActiveTab] = useState('overview');
  const [saving, setSaving] = useState(false);
  const [busy, setBusy] = useState('');
  const [jumping, setJumping] = useState(false);
  const [syncing, setSyncing] = useState(false);
  const [kicking, setKicking] = useState('');
  const [syncCount, setSyncCount] = useState(null);
  const [syncMap, setSyncMap] = useState({});
  const [filterMismatchOnly, setFilterMismatchOnly] = useState(false);
  const [moveOpen, setMoveOpen] = useState(false);
  const [toast, setToast] = useState(null);
  const [forbidden, setForbidden] = useState(false);

  const showMessage = useCallback((type, message) => {
    setToast({ type, message });
  }, []);

  useEffect(() => {
    if (!toast) return undefined;
    const t = setTimeout(() => setToast(null), 3500);
    return () => clearTimeout(t);
  }, [toast]);

  const loadSync = useCallback(async (ownerId) => {
    if (!ownerId) return;
    try {
      const { data } = await getManagerSyncStatus(ownerId);
      setSyncMap(data?.users || {});
      setSyncCount(data?.mismatch_count ?? 0);
    } catch {
      setSyncCount('!');
    }
  }, []);

  const loadManager = useCallback(async () => {
    if (!managername) return;
    setLoading(true);
    setError('');
    setForbidden(false);
    try {
      const [{ data }, permRes] = await Promise.all([
        getManagerSingle(managername),
        getManagerPermission(managername).catch(() => ({ data: null })),
      ]);

      const mgr = data?.manager || null;
      if (!mgr) {
        setManager(null);
        setError('Manager not found');
        return;
      }

      if (String(mgr.managername).toLowerCase() === String(viewerName).toLowerCase()) {
        setForbidden(true);
        return;
      }
      if (viewerRole === 3 && Number(mgr.roles_id) === 2) {
        setForbidden(true);
        return;
      }
      if (viewerRole === 4 && [2, 3].includes(Number(mgr.roles_id))) {
        setForbidden(true);
        return;
      }
      if (viewerRole >= 5) {
        setForbidden(true);
        return;
      }
      if (isHrm && hrm && (Number(hrm.perm_reseler_mod) === 0 || Number(hrm.perm_mng_list) === 0)) {
        setForbidden(true);
        return;
      }

      setManager(mgr);
      setForm(buildForm(mgr));
      setPermission(permRes?.data || null);
      if (viewerRole === 2) {
        loadSync(mgr.user_id);
      } else {
        setSyncCount(null);
        setSyncMap({});
      }

      if (viewerRole !== 2 && viewerName) {
        getManagerPermission(viewerName)
          .then(({ data: own }) => {
            const p = Array.isArray(own) ? own[0] : own;
            setOwnRevTopup(Number(p?.perm_revtopup) === 1);
          })
          .catch(() => {});
      }
    } catch (err) {
      setManager(null);
      setError(err.response?.data?.message || 'Failed to load manager');
    } finally {
      setLoading(false);
    }
  }, [managername, viewerName, viewerRole, isHrm, hrm, loadSync]);

  const reloadPermission = useCallback(async () => {
    if (!managername) return;
    try {
      const { data } = await getManagerPermission(managername);
      setPermission(data || null);
    } catch {
      // ignore
    }
  }, [managername]);

  useEffect(() => {
    loadManager();
  }, [loadManager]);

  const setFormField = (name, value) => setForm((f) => ({ ...f, [name]: value }));

  const targetRole = Number(manager?.roles_id);

  const canEdit = hrmOk(hrm, 'perm_mng_edit');
  const canViewPass = hrmOk(hrm, 'perm_mng_pass_view');
  // Packages/rates only for a direct child (Admin → Franchise, Franchise → Dealer, …); the API checks this too.
  const isDirectChild = targetRole === viewerRole + 1;
  const canAssignService = isDirectChild && hrmOk(hrm, 'perm_mng_srv_add');
  const canEditService = isDirectChild && hrmOk(hrm, 'perm_mng_srv_edit');
  const canEditPackage = viewerRole === 2 && hrmOk(hrm, 'perm_mng_cst_pck_edit');
  const canEditPerm = viewerRole === 2 && hrmOk(hrm, 'perm_mng_perm_edit');

  // Topup: HRM gate + downline-only for franchise/dealer (same as interface)
  const canTopup = hrmOk(hrm, 'perm_mng_topup') && (
    viewerRole === 2
    || (viewerRole === 3 && targetRole === 4)
    || (viewerRole === 4 && targetRole === 5)
    || (viewerRole === 5 && targetRole === 6)
  );

  // Reverse: HRM gate for admin; franchise/dealer need jump-from-admin or own perm_revtopup
  const canReverse = hrmOk(hrm, 'perm_mng_topup_rev') && (
    viewerRole === 2
      ? true
      : (jumpFrom === 2 || ownRevTopup)
  );

  const canJump = hrmOk(hrm, 'perm_mng_jump') && targetRole > viewerRole;
  const canMove = viewerRole === 2 && [4, 5].includes(targetRole);
  const canKickSync = viewerRole === 2
    || (viewerRole === 3 && String(viewerName).toLowerCase() === 'mylink');

  const visibleTabs = useMemo(() => {
    if (!manager) return [];
    return ALL_TABS.filter((tab) => {
      if (tab.adminOnly && viewerRole !== 2) return false;
      if (tab.id === 'package_type' && !canEditPackage) return false;
      if (tab.id === 'permissions' && !canEditPerm) return false;
      if (tab.id === 'edit' && !canEdit && !canViewPass) return false;
      return true;
    });
  }, [manager, viewerRole, canEditPackage, canEditPerm, canEdit, canViewPass]);

  useEffect(() => {
    if (!visibleTabs.some((t) => t.id === activeTab)) {
      setActiveTab('overview');
    }
  }, [visibleTabs, activeTab]);

  const saveProfile = async () => {
    if (!manager || !form) return;
    setSaving(true);
    try {
      const payload = {
        firstname: form.firstname,
        lastname: form.lastname,
        address: form.address,
        mobile: form.mobile,
        phone: form.phone,
        email: form.email,
        cnic: form.cnic,
        remarks: form.remarks,
        ref_id: form.ref_id,
        cty_id: form.cty_id || undefined,
        dplc_id: form.dplc_id || undefined,
        aggr_id: form.aggr_id || undefined,
      };
      if (form.token && String(form.token).trim() !== '') {
        payload.token = form.token;
      }
      const { data } = await updateManager(manager.user_id, payload);
      if (Number(data?.status) === 1) {
        showMessage('success', data.message || 'Manager updated');
        loadManager();
      } else {
        showMessage('danger', data?.message || 'Update failed');
      }
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setSaving(false);
    }
  };

  const toggleMacLock = async (checked) => {
    if (!manager) return;
    setBusy('mac');
    try {
      const { data } = await updateManagerMacLock(manager.user_id, checked ? 1 : 0);
      if (Number(data?.status) === 1 || data?.data) {
        setManager((m) => ({ ...m, mac_lock: checked ? 1 : 0 }));
        showMessage('success', data?.data?.message || data?.message || 'Mac lock updated');
      } else {
        showMessage('danger', data?.message || 'Mac lock failed');
      }
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Mac lock failed');
    } finally {
      setBusy('');
    }
  };

  const toggleEnable = async (checked) => {
    if (!manager) return;
    setBusy('enable');
    try {
      const { data } = await updateManagerEnable(manager.user_id, checked ? 1 : 0);
      if (Number(data?.status) === 1) {
        setManager((m) => ({ ...m, enablemanager: checked ? 1 : 0 }));
        showMessage('success', data.message || 'Manager updated');
      } else {
        showMessage('danger', data?.message || 'Update failed');
      }
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setBusy('');
    }
  };

  const handleJump = async () => {
    if (!canJump || jumping || !manager?.managername) return;
    setJumping(true);
    const result = await jumpToManager(manager.managername);
    setJumping(false);
    if (result.success) {
      navigate('/dashboard');
      window.location.reload();
    } else {
      showMessage('danger', result.message || 'Jump failed');
    }
  };

  const handleSyncAll = async () => {
    if (!manager?.user_id || syncing) return;
    if (!window.confirm('Sync all subscribers for this manager?')) return;
    setSyncing(true);
    try {
      const { data } = await getManagerSyncUsernames(manager.user_id);
      const usernames = data?.usernames || [];
      if (Number(data?.status) !== 1 || usernames.length === 0) {
        showMessage('danger', data?.message || 'No subscribers to sync');
        return;
      }
      const batchSize = 25;
      let synced = 0;
      let failed = 0;
      for (let i = 0; i < usernames.length; i += batchSize) {
        const batch = usernames.slice(i, i + batchSize);
        try {
          const { data: res } = await importSubscriberSyncBatch(manager.user_id, batch);
          synced += res?.synced || 0;
          failed += res?.failed?.length || 0;
        } catch {
          failed += batch.length;
        }
      }
      showMessage(
        failed > 0 ? 'danger' : 'success',
        `Sync done. Synced ${synced}, failed ${failed}.`
      );
      loadSync(manager.user_id);
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Sync failed');
    } finally {
      setSyncing(false);
    }
  };

  const handleKick = async (type) => {
    if (!manager?.user_id || kicking) return;
    if (!window.confirm(`Kick subscribers (${type})?`)) return;
    setKicking(type);
    try {
      const { data } = await kickManagerSubscribersBulk(manager.user_id, type);
      showMessage(
        Number(data?.status) === 1 ? 'success' : 'danger',
        data?.message || (Number(data?.status) === 1 ? 'Kick started' : 'Kick failed')
      );
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Kick failed');
    } finally {
      setKicking('');
    }
  };

  if (forbidden) {
    return <Navigate to="/manager" replace />;
  }

  if (loading) {
    return (
      <div className="sid6-page mip-page">
        <div className="mip-empty-page"><span className="sz-users-spinner" /> Loading manager…</div>
      </div>
    );
  }

  if (error || !manager || !form) {
    return (
      <div className="sid6-page mip-page">
        <nav className="sid6-crumb">
          <Link to="/manager"><i className="ri-arrow-left-s-line" /> Managers</Link>
        </nav>
        <div className="mip-empty-page is-error">{error || 'Manager not found'}</div>
      </div>
    );
  }

  const isPendingApproval = Number(manager.approval_status ?? 1) !== 1
    && [4, 5].includes(Number(manager.roles_id));

  // Franchise / dealer cannot open full profile until admin approves
  if (isPendingApproval && [3, 4].includes(viewerRole)) {
    return (
      <div className="sid6-page mip-page">
        <nav className="sid6-crumb">
          <Link to="/manager"><i className="ri-arrow-left-s-line" /> Managers</Link>
          <span>/</span>
          <strong>{manager.managername}</strong>
        </nav>
        <div className="mip-empty-page" style={{ textAlign: 'center', padding: '3rem 1rem' }}>
          <h2 style={{ marginBottom: '0.5rem' }}>
            {manager.firstname} {manager.lastname}
          </h2>
          <p style={{ color: '#6c757d', marginBottom: '1rem' }}>{manager.managername}</p>
          <div style={{
            display: 'inline-block',
            background: '#fff3cd',
            color: '#856404',
            border: '1px solid #ffecb5',
            borderRadius: 8,
            padding: '0.85rem 1.25rem',
          }}>
            <strong>Approval required from admin</strong>
            <div style={{ fontSize: 13, marginTop: 4 }}>
              Profile will open after admin approval.
            </div>
          </div>
        </div>
      </div>
    );
  }

  const enabled = manager.enablemanager == null
    ? true
    : Number(manager.enablemanager) === 1;

  const handleApprove = async () => {
    if (!manager?.user_id || busy === 'approve') return;
    if (!window.confirm('Approve this manager?')) return;
    setBusy('approve');
    try {
      const { data } = await approveManager(manager.user_id);
      if (Number(data?.status) === 1) {
        showMessage('success', data.message || 'Manager approved');
        loadManager();
      } else {
        showMessage('danger', data?.message || 'Approve failed');
      }
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Approve failed');
    } finally {
      setBusy('');
    }
  };

  const handleDeletePending = async () => {
    if (!manager?.user_id || busy === 'delete') return;
    if (!window.confirm(`Delete manager "${manager.managername}"? This cannot be undone.`)) return;
    setBusy('delete');
    try {
      const { data } = await deleteManager(manager.user_id);
      if (Number(data?.status) === 1) {
        showMessage('success', data.message || 'Manager deleted');
        navigate('/manager');
      } else {
        const reasons = Array.isArray(data?.reasons) ? data.reasons.join('\n') : '';
        showMessage('danger', reasons || data?.message || 'Delete failed');
      }
    } catch (err) {
      const body = err.response?.data;
      const reasons = Array.isArray(body?.reasons) ? body.reasons.join('\n') : '';
      showMessage('danger', reasons || body?.message || 'Delete failed');
    } finally {
      setBusy('');
    }
  };

  return (
    <>
      <Toast toast={toast} onClose={() => setToast(null)} />
      <ManagerProfileView
        manager={manager}
        roleName={ROLE_NAMES[Number(manager.roles_id)] || 'Manager'}
        activeTab={activeTab}
        setActiveTab={setActiveTab}
        visibleTabs={visibleTabs}
        form={form}
        setFormField={setFormField}
        saveProfile={saveProfile}
        saving={saving}
        canEdit={canEdit}
        canViewPass={canViewPass}
        canAssignService={canAssignService}
        canEditService={canEditService}
        canEditPackage={canEditPackage}
        canEditPerm={canEditPerm}
        permission={permission}
        viewerRolesId={viewerRole}
        senderId={viewerId}
        syncCount={syncCount}
        syncMap={syncMap}
        filterMismatchOnly={filterMismatchOnly}
        setFilterMismatchOnly={setFilterMismatchOnly}
        showMessage={showMessage}
        reloadManager={loadManager}
        reloadPermission={reloadPermission}
        enabled={enabled}
        macLock={Number(manager.mac_lock) === 1}
        busy={busy}
        toggleEnable={toggleEnable}
        toggleMacLock={toggleMacLock}
        onJump={handleJump}
        canJump={canJump}
        jumping={jumping}
        onRefresh={loadManager}
        onSyncAll={handleSyncAll}
        syncing={syncing}
        onKick={handleKick}
        kicking={kicking}
        canKickSync={canKickSync}
        canMove={canMove}
        onMove={() => setMoveOpen(true)}
        isAdmin={viewerRole === 2}
        canTopup={canTopup}
        canReverse={canReverse}
        isPendingApproval={isPendingApproval}
        onApprove={handleApprove}
        onDeletePending={handleDeletePending}
      />
      <MoveDealerModal
        manager={manager}
        open={moveOpen}
        onClose={() => setMoveOpen(false)}
        onMessage={showMessage}
        onDone={loadManager}
      />
    </>
  );
}
