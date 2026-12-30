import { Link, useParams } from 'react-router-dom';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useAuth } from '../context/AuthContext';
import SubscriberInfoModals, { useSubscriberActions } from '../components/subscriber/SubscriberInfoModals';
import SubscriberInfoSmart from '../components/subscriber/SubscriberInfoSmart';
import SubscriberInfoPro from '../components/subscriber/SubscriberInfoPro';
import SubscriberInfoDesign2 from '../components/subscriber/SubscriberInfoDesign2';
import SubscriberInfoDesign3 from '../components/subscriber/SubscriberInfoDesign3';
import SubscriberInfoDesign4 from '../components/subscriber/SubscriberInfoDesign4';
import SubscriberInfoDesign5 from '../components/subscriber/SubscriberInfoDesign5';
import SubscriberInfoDesign6 from '../components/subscriber/SubscriberInfoDesign6';
import { getAssignedServices } from '../services/api';
import {
  clearMac,
  getAuthLogs,
  getSubscriberSingle,
  getUsageSingle,
  updateSubscriber,
} from '../services/subscriberInfoApi';
import { getOwnerRolesId, toGb } from '../utils/subscriberHelpers';
import { getSubscriberInfoUiVariant, setSubscriberInfoUiVariant } from '../utils/subscriberInfoUiVariant';

const TABS = [
  { id: 'user_info', label: 'User Info', icon: 'ri-user-search-line' },
  { id: 'edit', label: 'Edit', icon: 'ri-edit-line' },
  { id: 'addons', label: 'Addons', icon: 'ri-archive-drawer-line', adminOnly: true },
  { id: 'extras', label: 'Extras', icon: 'ri-contacts-book-2-line', adminOnly: true },
  { id: 'data_usage', label: 'Data Usage', icon: 'ri-bar-chart-2-line' },
  { id: 'adddays', label: 'Add Days', icon: 'ri-home-smile-line', adminOnly: true },
  { id: 'ledger', label: 'Ledger', icon: 'ri-bank-line', adminOnly: true },
  { id: 'invoices', label: 'Invoices', icon: 'ri-bank-line' },
  { id: 'documents', label: 'Documents', icon: 'ri-bank-line' },
  { id: 'sessions', label: 'Sessions', icon: 'ri-contacts-book-2-line' },
  { id: 'logs', label: 'Logs', icon: 'ri-file-list-3-line', badge: true },
  { id: 'activity', label: 'Activity', icon: 'ri-contacts-book-2-line', adminOnly: true },
];

function Toast({ toast, onClose }) {
  if (!toast) return null;
  return (
    <div className="toast-container position-fixed top-0 end-0 p-3" style={{ zIndex: 2000 }}>
      <div className={`toast show colored-toast bg-${toast.type}-transparent`}>
        <div className={`toast-header bg-${toast.type} text-white`}>
          <strong className="me-auto">Notice</strong>
          <button type="button" className="btn-close btn-close-white" onClick={onClose} />
        </div>
        <div className="toast-body">{toast.message}</div>
      </div>
    </div>
  );
}

function buildForm(sub) {
  return {
    firstname: sub.firstname ?? '',
    lastname: sub.lastname ?? '',
    address: sub.address ?? '',
    address2: sub.address2 ?? '',
    mobile: sub.mobile ?? '',
    phone: sub.phone ?? '',
    email: sub.email ?? '',
    cnic: sub.cnic ?? '',
    main_type: sub.main_type ?? 'residential',
    remarks: sub.remarks ?? '',
  };
}

export default function SubscriberInfo() {
  const { username } = useParams();
  const { user, details, rolesId } = useAuth();
  const userId = user?.id ?? details?.[0]?.user_id;

  const [uiVariant] = useState(() => {
    const current = getSubscriberInfoUiVariant();
    if (current === 'smart') return 'smart';
    setSubscriberInfoUiVariant('design6');
    return 'design6';
  });
  const [sub, setSub] = useState(null);
  const [form, setForm] = useState(null);
  const [usage, setUsage] = useState({ allowed: 0, used: 0, remaining: 0, tranId: null, showBuy: false });
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [activeTab, setActiveTab] = useState('user_info');
  const [saving, setSaving] = useState(false);
  const [toast, setToast] = useState(null);
  const [logsCount, setLogsCount] = useState(0);
  const [modals, setModals] = useState({
    password: false,
    service: false,
    upgrade: false,
    expire: false,
    owner: false,
    buyQuota: false,
    recharge: false,
  });
  const [managerServices, setManagerServices] = useState([]);
  const [ownerServices, setOwnerServices] = useState([]);

  const showMessage = useCallback((type, message) => {
    setToast({ type, message });
    setTimeout(() => setToast(null), 4000);
  }, []);

  const loadSubscriber = useCallback(() => {
    if (!username) return Promise.resolve();
    setLoading(true);
    setError('');
    return Promise.all([
      getSubscriberSingle(username),
      getUsageSingle(username).catch(() => ({ data: null })),
    ])
      .then(([subRes, usageRes]) => {
        const data = subRes.data;
        if (data?.message) {
          setError(data.message);
          setSub(null);
          return;
        }
        const row = Array.isArray(data) ? data[0] : data;
        if (!row) {
          setError('User not found');
          return;
        }
        setSub(row);
        setForm(buildForm(row));

        const ownerRolesId = getOwnerRolesId(row);
        if (row.owner_id) {
          getAssignedServices(row.owner_id, ownerRolesId)
            .then(({ data }) => setOwnerServices(Array.isArray(data) ? data : []))
            .catch(() => setOwnerServices([]));
        }

        const u = usageRes.data;
        if (u && typeof u === 'object' && !u.message) {
          setUsage({
            allowed: toGb(u.allowed) + toGb(u.extra),
            used: toGb(u.usage),
            remaining: toGb(u.remaining),
            tranId: u.tranId,
            showBuy: u.status === 1 && u.apply === 1,
          });
        }
      })
      .catch((err) => {
        setError(err.response?.data?.message || 'Failed to load user');
      })
      .finally(() => setLoading(false));
  }, [username]);

  useEffect(() => { loadSubscriber(); }, [loadSubscriber]);

  useEffect(() => {
    if (!username) return undefined;
    const poll = () => {
      getAuthLogs(username).then(({ data }) => {
        if (Array.isArray(data)) setLogsCount(data.length);
      }).catch(() => {});
    };
    poll();
    const t = setInterval(poll, 3000);
    return () => clearInterval(t);
  }, [username]);

  const { busy, sync, closeSessionAction, resetQuotaAction, kick, toggleEnable } = useSubscriberActions({
    sub,
    tranId: usage.tranId,
    onMessage: showMessage,
    onReload: loadSubscriber,
    setSub,
  });

  const setFormField = (name, value) => setForm((f) => ({ ...f, [name]: value }));

  const saveProfile = async () => {
    setSaving(true);
    try {
      const { data } = await updateSubscriber(sub.subscriber_id, form);
      showMessage(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      if (data.status === 1) loadSubscriber();
    } catch (err) {
      showMessage('danger', err.response?.data?.message || 'Update failed');
    } finally {
      setSaving(false);
    }
  };

  const handleClearMac = async () => {
    try {
      const { data } = await clearMac(sub.username);
      showMessage(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      loadSubscriber();
    } catch {
      showMessage('danger', 'Clear MAC failed');
    }
  };

  const visibleTabs = useMemo(() => TABS.filter((t) => {
    if (t.adminOnly && rolesId !== 2) return false;
    return true;
  }), [rolesId]);

  const canUpgrade = sub?.status === 'active' && ownerServices.some((item) => {
    const sid = Number(item.srvid ?? item.service?.srvid);
    const pt = Number(item.total ?? item.totalPrice ?? 0);
    return sid && sid !== Number(sub.srvid?.srvid) && pt > Number(sub.card_amount ?? 0);
  });

  if (loading) {
    return <div className="text-center py-5"><span className="spinner-border text-primary" /></div>;
  }

  if (error || !sub || !form) {
    return (
      <div className="alert alert-danger">
        {error || 'User not found'}{' '}
        <Link to="/subscriber" className="alert-link">Back to list</Link>
      </div>
    );
  }

  const layoutProps = {
    sub,
    form,
    usage,
    activeTab,
    setActiveTab,
    visibleTabs,
    logsCount,
    canUpgrade,
    busy,
    saving,
    modals,
    setModals,
    loadSubscriber,
    setFormField,
    saveProfile,
    handleClearMac,
    showMessage,
    sync,
    closeSessionAction,
    resetQuotaAction,
    kick,
    toggleEnable,
    rolesId,
  };

  const layouts = {
    smart: SubscriberInfoSmart,
    pro: SubscriberInfoPro,
    design2: SubscriberInfoDesign2,
    design3: SubscriberInfoDesign3,
    design4: SubscriberInfoDesign4,
    design5: SubscriberInfoDesign5,
    design6: SubscriberInfoDesign6,
  };
  const Layout = layouts[uiVariant] || SubscriberInfoDesign6;

  return (
    <>
      <Toast toast={toast} onClose={() => setToast(null)} />
      <Layout {...layoutProps} />
      <SubscriberInfoModals
        sub={sub}
        userId={userId}
        rolesId={rolesId}
        modals={modals}
        setModals={setModals}
        tranId={usage.tranId}
        onMessage={showMessage}
        onReload={loadSubscriber}
        ownerServices={ownerServices}
        setOwnerServices={setOwnerServices}
        managerServices={managerServices}
        setManagerServices={setManagerServices}
      />
    </>
  );
}
