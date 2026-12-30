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

function QuotaBar({ label, value, max, color }) {
  const pct = max > 0 ? Math.min((Number(value) / Number(max)) * 100, 100) : 0;
  return (
    <div className="sid2-quota-bar">
      <div className="sid2-quota-bar-top">
        <span>{label}</span>
        <strong>{value} <em>GB</em></strong>
      </div>
      <div className="sid2-quota-track">
        <div className="sid2-quota-fill" style={{ width: `${pct}%`, background: color }} />
      </div>
    </div>
  );
}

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

export default function SubscriberInfoDesign2({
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
    { icon: 'ri-lock-password-line', label: 'Password', onClick: () => setModals((m) => ({ ...m, password: true })), tone: 'blue' },
    { icon: 'ri-exchange-line', label: 'Service', onClick: () => setModals((m) => ({ ...m, service: true })), tone: 'orange' },
    ...(canUpgrade ? [{ icon: 'ri-arrow-up-circle-line', label: 'Upgrade', onClick: () => setModals((m) => ({ ...m, upgrade: true })), tone: 'cyan' }] : []),
    { icon: 'ri-calendar-check-line', label: 'Expire', onClick: () => setModals((m) => ({ ...m, expire: true })), tone: 'green' },
    { icon: 'ri-user-shared-line', label: 'Owner', onClick: () => setModals((m) => ({ ...m, owner: true })), tone: 'teal' },
    { icon: 'ri-refresh-line', label: busy === 'sync' ? '...' : 'Sync', onClick: sync, tone: 'red', disabled: busy === 'sync' },
    { icon: 'ri-shut-down-line', label: 'Session', onClick: closeSessionAction, tone: 'red', disabled: busy === 'session' },
    { icon: 'ri-restart-line', label: 'Quota', onClick: resetQuotaAction, tone: 'slate', disabled: busy === 'quota' },
  ];

  return (
    <div className="sid2-page">
      <nav className="sid2-crumb">
        <Link to="/subscriber">Users</Link>
        <span>/</span>
        <strong>{sub.username}</strong>
      </nav>

      <div className="sid2-layout">
        <aside className="sid2-sidebar">
          <div className="sid2-side-card">
            <div className={`sid2-avatar-ring ${online ? 'on' : 'off'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" />
            </div>

            <h2>{capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}</h2>
            <p className="sid2-handle">@{sub.username}</p>

            <div className="sid2-status-row">
              {sub.status === 'active' ? (
                <span className="sid2-chip ok">Active</span>
              ) : (
                <span className="sid2-chip bad">Expired</span>
              )}
              {online ? (
                <span className="sid2-chip ok live">Online</span>
              ) : (
                <span className="sid2-chip bad">Offline</span>
              )}
            </div>

            {online && (
              <button type="button" className="sid2-kick" onClick={kick}>
                <i className="ri-logout-box-r-line" /> Kick Session
              </button>
            )}

            <div className="sid2-meta-list">
              <div>
                <span>Expires</span>
                <strong>{sub.expiration ?? '—'}</strong>
              </div>
              <div>
                <span>Service</span>
                <strong>{sub.srvid?.srvname ?? '—'}</strong>
              </div>
              <div>
                <span>Owner</span>
                <strong>{sub.owner?.managername ?? '—'}</strong>
              </div>
              {!online && sub.last_log_off && (
                <div>
                  <span>Last Offline</span>
                  <strong>{sub.last_log_off}</strong>
                </div>
              )}
            </div>

            <label className="sid2-switch">
              <input
                type="checkbox"
                checked={sub.subscriber_enable === 1}
                disabled={busy === 'enable'}
                onChange={(e) => toggleEnable(e.target.checked)}
              />
              <span className="sid2-switch-ui" />
              <span className="sid2-switch-text">
                {sub.subscriber_enable === 1 ? 'Account Enabled' : 'Account Disabled'}
              </span>
            </label>
          </div>

          <div className="sid2-side-card sid2-quota-card">
            <div className="sid2-quota-head">
              <h3>Data Quota</h3>
              <button type="button" className="sid2-icon-btn" onClick={loadSubscriber} title="Refresh">
                <i className="ri-refresh-line" />
              </button>
            </div>
            <QuotaBar label="Allowed" value={allowed} max={allowed || 1} color="#006eac" />
            <QuotaBar label="Used" value={used} max={allowed || 1} color="#16a34a" />
            <QuotaBar label="Remaining" value={remaining} max={allowed || 1} color="#e11d48" />
            {usage.showBuy && (
              <button
                type="button"
                className="sid2-buy"
                onClick={() => setModals((m) => ({ ...m, buyQuota: true }))}
              >
                <i className="ri-shopping-cart-2-line" /> Buy Quota
              </button>
            )}
          </div>
        </aside>

        <div className="sid2-main">
          <div className="sid2-toolbar">
            <div className="sid2-toolbar-label">
              <i className="ri-flashlight-fill" />
              Actions
            </div>
            <div className="sid2-toolbar-actions">
              {actions.map((a) => (
                <button
                  key={a.label}
                  type="button"
                  className={`sid2-tool sid2-tool-${a.tone}`}
                  onClick={a.onClick}
                  disabled={a.disabled}
                >
                  <i className={a.icon} />
                  <span>{a.label}</span>
                </button>
              ))}
            </div>
          </div>

          <div className="sid2-content-card">
            <div className="sid2-tabs">
              {visibleTabs.map((tab) => (
                <button
                  key={tab.id}
                  type="button"
                  className={`sid2-tab ${activeTab === tab.id ? 'active' : ''}`}
                  onClick={() => setActiveTab(tab.id)}
                >
                  <i className={tab.icon} />
                  <span>{tab.label}</span>
                  {tab.badge && logsCount > 0 && <em>{logsCount}</em>}
                </button>
              ))}
            </div>
            <div className="sid2-tab-panel">
              <TabContent activeTab={activeTab} props={tabProps} />
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
