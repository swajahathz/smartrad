import { Link } from 'react-router-dom';
import { toAsset } from '../../config/paths';
import { capitalizeName, isOnline } from '../../utils/subscriberHelpers';
import {
  ActivityTab,
  AddDaysTab,
  AddonsTab,
  DataUsageTab,
  DocumentsTab,
  EditInfoTabPro,
  ExtrasTab,
  GeoTab,
  InvoicesTab,
  LedgerTab,
  LogsTab,
  RechargeTab,
  SessionsTab,
} from './SubscriberInfoTabs';

function TabContent({ activeTab, props }) {
  const { sub, form, setFormField, saveProfile, saving, handleClearMac, showMessage, loadSubscriber } = props;

  switch (activeTab) {
    case 'edit':
      return (
        <EditInfoTabPro
          sub={sub}
          form={form}
          setForm={setFormField}
          onSave={saveProfile}
          saving={saving}
          onClearMac={handleClearMac}
        />
      );
    case 'addons':
      return <AddonsTab username={sub.username} onMessage={showMessage} />;
    case 'extras':
      return <ExtrasTab sub={sub} onMessage={showMessage} />;
    case 'data_usage':
      return <DataUsageTab username={sub.username} />;
    case 'recharge':
      return <RechargeTab sub={sub} onMessage={showMessage} onReload={loadSubscriber} />;
    case 'adddays':
      return <AddDaysTab sub={sub} onMessage={showMessage} onReload={loadSubscriber} />;
    case 'ledger':
      return <LedgerTab username={sub.username} />;
    case 'invoices':
      return <InvoicesTab username={sub.username} onMessage={showMessage} />;
    case 'documents':
      return <DocumentsTab sub={sub} onMessage={showMessage} />;
    case 'geo':
      return <GeoTab sub={sub} onMessage={showMessage} />;
    case 'sessions':
      return <SessionsTab username={sub.username} />;
    case 'logs':
      return <LogsTab username={sub.username} />;
    case 'activity':
      return <ActivityTab username={sub.username} />;
    default:
      return null;
  }
}

export default function SubscriberInfoDesign4({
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
}) {
  const online = isOnline(sub.onlinestatus);
  const allowed = Number(usage.allowed) || 0;
  const used = Number(usage.used) || 0;
  const remaining = Number(usage.remaining) || 0;
  const usedPct = allowed > 0 ? Math.min((used / allowed) * 100, 100) : 0;

  const tabProps = {
    sub,
    form,
    setFormField,
    saveProfile,
    saving,
    handleClearMac,
    showMessage,
    loadSubscriber,
  };

  const actions = [
    { icon: 'ri-lock-password-line', label: 'Password', onClick: () => setModals((m) => ({ ...m, password: true })) },
    { icon: 'ri-exchange-line', label: 'Service', onClick: () => setModals((m) => ({ ...m, service: true })) },
    ...(canUpgrade ? [{ icon: 'ri-arrow-up-circle-line', label: 'Upgrade', onClick: () => setModals((m) => ({ ...m, upgrade: true })) }] : []),
    { icon: 'ri-calendar-check-line', label: 'Expire', onClick: () => setModals((m) => ({ ...m, expire: true })) },
    { icon: 'ri-user-shared-line', label: 'Owner', onClick: () => setModals((m) => ({ ...m, owner: true })) },
    { icon: 'ri-refresh-line', label: busy === 'sync' ? '...' : 'Sync', onClick: sync, disabled: busy === 'sync', danger: true },
    { icon: 'ri-shut-down-line', label: 'Session', onClick: closeSessionAction, disabled: busy === 'session', danger: true },
    { icon: 'ri-restart-line', label: 'Quota', onClick: resetQuotaAction, disabled: busy === 'quota', danger: true },
  ];

  return (
    <div className="sid4-page">
      <nav className="sid4-crumb">
        <Link to="/subscriber"><i className="ri-arrow-left-s-line" /> Users</Link>
        <span>/</span>
        <strong>{sub.username}</strong>
      </nav>

      <div className="sid4-sheet">
        {/* Unified header: profile + quota in one band */}
        <div className="sid4-header">
          <div className="sid4-profile">
            <div className={`sid4-avatar ${online ? 'on' : 'off'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" />
            </div>
            <div className="sid4-profile-info">
              <h1>{capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}</h1>
              <p>
                <span>@{sub.username}</span>
                <span className="sid4-dot" />
                <span>{sub.expiration ?? '—'}</span>
                <span className="sid4-dot" />
                <span>{sub.srvid?.srvname ?? '—'}</span>
              </p>
              <div className="sid4-badges">
                {sub.status === 'active'
                  ? <span className="sid4-badge ok">Active</span>
                  : <span className="sid4-badge bad">Expired</span>}
                {online
                  ? <span className="sid4-badge live">Online</span>
                  : <span className="sid4-badge bad">Offline{sub.last_log_off ? ` · ${sub.last_log_off}` : ''}</span>}
                {online && (
                  <button type="button" className="sid4-badge kick" onClick={kick}>Kick</button>
                )}
              </div>
            </div>
            <label className="sid4-switch" title={sub.subscriber_enable === 1 ? 'Enabled' : 'Disabled'}>
              <input
                type="checkbox"
                checked={sub.subscriber_enable === 1}
                disabled={busy === 'enable'}
                onChange={(e) => toggleEnable(e.target.checked)}
              />
              <span />
            </label>
          </div>

          <div className="sid4-quota">
            <div className="sid4-quota-nums">
              <div>
                <em>Allowed</em>
                <strong>{allowed}<small>GB</small></strong>
              </div>
              <div>
                <em>Used</em>
                <strong className="used">{used}<small>GB</small></strong>
              </div>
              <div>
                <em>Left</em>
                <strong className="left">{remaining}<small>GB</small></strong>
              </div>
            </div>
            <div className="sid4-quota-track">
              <div className="sid4-quota-used" style={{ width: `${usedPct}%` }} />
            </div>
            <div className="sid4-quota-foot">
              <button type="button" className="sid4-refresh" onClick={loadSubscriber}>
                <i className="ri-refresh-line" /> Refresh
              </button>
              {usage.showBuy && (
                <button type="button" className="sid4-buy" onClick={() => setModals((m) => ({ ...m, buyQuota: true }))}>
                  Buy Quota
                </button>
              )}
            </div>
          </div>
        </div>

        {/* Actions as a thin row inside the same sheet */}
        <div className="sid4-actions">
          {actions.map((a) => (
            <button
              key={a.label}
              type="button"
              className={`sid4-action ${a.danger ? 'danger' : ''}`}
              onClick={a.onClick}
              disabled={a.disabled}
            >
              <i className={a.icon} />
              {a.label}
            </button>
          ))}
        </div>

        {/* Tabs + content — same sheet, no second card */}
        <div className="sid4-body">
          <aside className="sid4-nav">
            {visibleTabs.map((tab) => (
              <button
                key={tab.id}
                type="button"
                className={`sid4-nav-item ${activeTab === tab.id ? 'active' : ''}`}
                onClick={() => setActiveTab(tab.id)}
              >
                <i className={tab.icon} />
                <span>{tab.label}</span>
                {tab.badge && logsCount > 0 && <em>{logsCount}</em>}
              </button>
            ))}
          </aside>
          <div className="sid4-panel">
            <TabContent activeTab={activeTab} props={tabProps} />
          </div>
        </div>
      </div>
    </div>
  );
}
