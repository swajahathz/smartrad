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

export default function SubscriberInfoDesign5({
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
    { icon: 'ri-lock-password-line', label: 'Password', tone: 'blue', onClick: () => setModals((m) => ({ ...m, password: true })) },
    { icon: 'ri-exchange-line', label: 'Service', tone: 'orange', onClick: () => setModals((m) => ({ ...m, service: true })) },
    ...(canUpgrade ? [{ icon: 'ri-arrow-up-circle-line', label: 'Upgrade', tone: 'cyan', onClick: () => setModals((m) => ({ ...m, upgrade: true })) }] : []),
    { icon: 'ri-calendar-check-line', label: 'Expire', tone: 'green', onClick: () => setModals((m) => ({ ...m, expire: true })) },
    { icon: 'ri-user-shared-line', label: 'Owner', tone: 'teal', onClick: () => setModals((m) => ({ ...m, owner: true })) },
    { icon: 'ri-refresh-line', label: busy === 'sync' ? '...' : 'Sync', tone: 'red', onClick: sync, disabled: busy === 'sync' },
    { icon: 'ri-shut-down-line', label: 'Session', tone: 'red', onClick: closeSessionAction, disabled: busy === 'session' },
    { icon: 'ri-restart-line', label: 'Quota', tone: 'slate', onClick: resetQuotaAction, disabled: busy === 'quota' },
  ];

  return (
    <div className="sid5-page">
      <div className="sid5-frame">
        <div className="sid5-ribbon">
          <div className="sid5-ribbon-main">
            <Link to="/subscriber" className="sid5-back">
              <i className="ri-arrow-left-line" />
            </Link>
            <div className={`sid5-avatar ${online ? 'on' : 'off'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" />
            </div>
            <div className="sid5-who">
              <h1>{capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}</h1>
              <div className="sid5-who-meta">
                <span>@{sub.username}</span>
                <span>{sub.srvid?.srvname ?? '—'}</span>
                <span>{sub.expiration ?? '—'}</span>
              </div>
              <div className="sid5-flags">
                {sub.status === 'active'
                  ? <span className="sid5-flag ok">Active</span>
                  : <span className="sid5-flag bad">Expired</span>}
                {online
                  ? <span className="sid5-flag live">Online</span>
                  : <span className="sid5-flag bad">Offline</span>}
                {online && (
                  <button type="button" className="sid5-flag kick" onClick={kick}>Kick</button>
                )}
              </div>
            </div>
            <label className="sid5-toggle">
              <input
                type="checkbox"
                checked={sub.subscriber_enable === 1}
                disabled={busy === 'enable'}
                onChange={(e) => toggleEnable(e.target.checked)}
              />
              <span className="sid5-toggle-ui" />
              <em>{sub.subscriber_enable === 1 ? 'Enabled' : 'Disabled'}</em>
            </label>
          </div>

          <div className="sid5-quota-box">
            <div className="sid5-quota-row">
              <div><small>Allowed</small><b>{allowed}<i>GB</i></b></div>
              <div><small>Used</small><b className="u">{used}<i>GB</i></b></div>
              <div><small>Left</small><b className="l">{remaining}<i>GB</i></b></div>
            </div>
            <div className="sid5-bar"><div style={{ width: `${usedPct}%` }} /></div>
            <div className="sid5-quota-tools">
              <button type="button" onClick={loadSubscriber}><i className="ri-refresh-line" /> Refresh</button>
              {usage.showBuy && (
                <button type="button" className="buy" onClick={() => setModals((m) => ({ ...m, buyQuota: true }))}>
                  Buy Quota
                </button>
              )}
            </div>
          </div>
        </div>

        <div className="sid5-actions">
          {actions.map((a) => (
            <button
              key={a.label}
              type="button"
              className={`sid5-chip sid5-${a.tone}`}
              onClick={a.onClick}
              disabled={a.disabled}
            >
              <i className={a.icon} />
              {a.label}
            </button>
          ))}
        </div>

        <div className="sid5-tabs">
          {visibleTabs.map((tab) => (
            <button
              key={tab.id}
              type="button"
              className={activeTab === tab.id ? 'active' : ''}
              onClick={() => setActiveTab(tab.id)}
            >
              <i className={tab.icon} />
              {tab.label}
              {tab.badge && logsCount > 0 && <em>{logsCount}</em>}
            </button>
          ))}
        </div>

        <div className="sid5-content">
          <TabContent activeTab={activeTab} props={tabProps} />
        </div>
      </div>
    </div>
  );
}
