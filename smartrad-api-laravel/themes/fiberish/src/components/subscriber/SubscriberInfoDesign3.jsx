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

function MetricTile({ label, value, unit, accent, icon }) {
  return (
    <div className={`sid3-metric sid3-metric-${accent}`}>
      <div className="sid3-metric-icon"><i className={icon} /></div>
      <div className="sid3-metric-body">
        <span>{label}</span>
        <strong>{value}<small>{unit}</small></strong>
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

export default function SubscriberInfoDesign3({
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

  const primaryActions = [
    { icon: 'ri-lock-password-line', label: 'Password', onClick: () => setModals((m) => ({ ...m, password: true })) },
    { icon: 'ri-exchange-line', label: 'Service', onClick: () => setModals((m) => ({ ...m, service: true })) },
    ...(canUpgrade ? [{ icon: 'ri-arrow-up-circle-line', label: 'Upgrade', onClick: () => setModals((m) => ({ ...m, upgrade: true })) }] : []),
    { icon: 'ri-calendar-check-line', label: 'Expire', onClick: () => setModals((m) => ({ ...m, expire: true })) },
    { icon: 'ri-user-shared-line', label: 'Owner', onClick: () => setModals((m) => ({ ...m, owner: true })) },
  ];

  const dangerActions = [
    { icon: 'ri-refresh-line', label: busy === 'sync' ? 'Syncing' : 'Sync', onClick: sync, disabled: busy === 'sync' },
    { icon: 'ri-shut-down-line', label: 'Close Session', onClick: closeSessionAction, disabled: busy === 'session' },
    { icon: 'ri-restart-line', label: 'Reset Quota', onClick: resetQuotaAction, disabled: busy === 'quota' },
  ];

  return (
    <div className="sid3-page">
      <header className="sid3-topbar">
        <div className="sid3-identity">
          <Link to="/subscriber" className="sid3-back" title="Back to users">
            <i className="ri-arrow-left-line" />
          </Link>
          <div className={`sid3-avatar ${online ? 'on' : 'off'}`}>
            <img src={toAsset('assets/images/user.jpg')} alt="" />
          </div>
          <div className="sid3-id-text">
            <div className="sid3-name-row">
              <h1>{capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}</h1>
              {sub.status === 'active' ? (
                <span className="sid3-pill ok">Active</span>
              ) : (
                <span className="sid3-pill bad">Expired</span>
              )}
              {online ? (
                <span className="sid3-pill live">Online</span>
              ) : (
                <span className="sid3-pill bad">Offline</span>
              )}
            </div>
            <div className="sid3-submeta">
              <span><i className="ri-at-line" />{sub.username}</span>
              <span><i className="ri-calendar-event-line" />{sub.expiration ?? '—'}</span>
              <span><i className="ri-wifi-line" />{sub.srvid?.srvname ?? '—'}</span>
            </div>
          </div>
        </div>

        <div className="sid3-top-actions">
          {online && (
            <button type="button" className="sid3-btn-kick" onClick={kick}>
              <i className="ri-logout-box-r-line" /> Kick
            </button>
          )}
          <label className="sid3-enable">
            <input
              type="checkbox"
              checked={sub.subscriber_enable === 1}
              disabled={busy === 'enable'}
              onChange={(e) => toggleEnable(e.target.checked)}
            />
            <span className="sid3-enable-track" />
            <span>{sub.subscriber_enable === 1 ? 'On' : 'Off'}</span>
          </label>
          <button type="button" className="sid3-btn-ghost" onClick={loadSubscriber} title="Refresh">
            <i className="ri-refresh-line" />
          </button>
        </div>
      </header>

      <section className="sid3-metrics">
        <MetricTile label="Allowed" value={allowed} unit=" GB" accent="blue" icon="ri-database-2-line" />
        <MetricTile label="Used" value={used} unit=" GB" accent="green" icon="ri-pie-chart-2-line" />
        <MetricTile label="Remaining" value={remaining} unit=" GB" accent="red" icon="ri-battery-charge-line" />
        {usage.showBuy && (
          <button
            type="button"
            className="sid3-buy-tile"
            onClick={() => setModals((m) => ({ ...m, buyQuota: true }))}
          >
            <i className="ri-shopping-bag-3-line" />
            <span>Buy Quota</span>
          </button>
        )}
      </section>

      <section className="sid3-command">
        <div className="sid3-cmd-group">
          <span className="sid3-cmd-label">Manage</span>
          {primaryActions.map((a) => (
            <button key={a.label} type="button" className="sid3-cmd-btn" onClick={a.onClick}>
              <i className={a.icon} />
              {a.label}
            </button>
          ))}
        </div>
        <div className="sid3-cmd-group sid3-cmd-danger">
          <span className="sid3-cmd-label">Ops</span>
          {dangerActions.map((a) => (
            <button
              key={a.label}
              type="button"
              className="sid3-cmd-btn danger"
              onClick={a.onClick}
              disabled={a.disabled}
            >
              <i className={a.icon} />
              {a.label}
            </button>
          ))}
        </div>
      </section>

      <section className="sid3-workspace">
        <div className="sid3-seg">
          {visibleTabs.map((tab) => (
            <button
              key={tab.id}
              type="button"
              className={`sid3-seg-btn ${activeTab === tab.id ? 'active' : ''}`}
              onClick={() => setActiveTab(tab.id)}
            >
              <i className={tab.icon} />
              <span>{tab.label}</span>
              {tab.badge && logsCount > 0 && <em>{logsCount}</em>}
            </button>
          ))}
        </div>
        <div className="sid3-workspace-body">
          <TabContent activeTab={activeTab} props={tabProps} />
        </div>
      </section>
    </div>
  );
}
