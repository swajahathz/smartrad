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

function QuotaRing({ label, value, unit, color, pct }) {
  const r = 36;
  const circ = 2 * Math.PI * r;
  const offset = circ - (Math.min(pct, 100) / 100) * circ;

  return (
    <div className="sip-quota-card">
      <div className="sip-quota-ring-wrap">
        <svg viewBox="0 0 88 88" className="sip-quota-ring">
          <circle cx="44" cy="44" r={r} className="sip-quota-ring-bg" />
          <circle
            cx="44"
            cy="44"
            r={r}
            className="sip-quota-ring-fill"
            style={{ stroke: color, strokeDasharray: circ, strokeDashoffset: offset }}
          />
        </svg>
        <div className="sip-quota-ring-center">
          <strong>{value}</strong>
          <small>{unit}</small>
        </div>
      </div>
      <span className="sip-quota-label">{label}</span>
    </div>
  );
}

function ActionBtn({ icon, label, onClick, variant = 'primary', disabled, loading }) {
  return (
    <button
      type="button"
      className={`sip-action-btn sip-action-${variant}`}
      onClick={onClick}
      disabled={disabled}
    >
      <span className="sip-action-icon"><i className={icon} /></span>
      <span className="sip-action-label">{loading ? 'Please wait...' : label}</span>
    </button>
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

export default function SubscriberInfoPro({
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
}) {
  const online = isOnline(sub.onlinestatus);
  const allowed = Number(usage.allowed) || 0;
  const used = Number(usage.used) || 0;
  const remaining = Number(usage.remaining) || 0;
  const usedPct = allowed > 0 ? (used / allowed) * 100 : 0;
  const remainPct = allowed > 0 ? (remaining / allowed) * 100 : 0;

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

  return (
    <div className="sip-page">
      <nav className="sip-breadcrumb">
        <Link to="/subscriber"><i className="ri-group-line" /> Users</Link>
        <i className="ri-arrow-right-s-line" />
        <strong>{sub.username}</strong>
      </nav>

      <section className="sip-hero">
        <div className="sip-hero-bg" />
        <div className="sip-hero-content">
          <div className="sip-profile-block">
            <div className={`sip-avatar-wrap ${online ? 'is-online' : 'is-offline'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" className="sip-avatar" />
              <span className="sip-avatar-status" />
            </div>
            <div className="sip-profile-text">
              <h1>{capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}</h1>
              <div className="sip-profile-meta-row">
                <span className="sip-username"><i className="ri-user-3-line" />{sub.username}</span>
                <span className="sip-expiry"><i className="ri-calendar-line" />{sub.expiration ?? '—'}</span>
              </div>
              <div className="sip-badges">
                {sub.status === 'active' ? (
                  <span className="sip-badge sip-badge-active"><i className="ri-checkbox-circle-fill" /> Active</span>
                ) : (
                  <span className="sip-badge sip-badge-expired"><i className="ri-close-circle-fill" /> Expired</span>
                )}
                {online ? (
                  <>
                    <span className="sip-badge sip-badge-online"><i className="ri-wifi-line" /> Online</span>
                    <button type="button" className="sip-badge sip-badge-kick" onClick={kick}>
                      <i className="ri-logout-box-r-line" /> Kick
                    </button>
                  </>
                ) : (
                  <span className="sip-badge sip-badge-offline">
                    <i className="ri-wifi-off-line" />
                    Offline{sub.last_log_off ? ` · ${sub.last_log_off}` : ' · Not Connected'}
                  </span>
                )}
              </div>
            </div>
            <label className="sip-enable-toggle">
              <input
                type="checkbox"
                checked={sub.subscriber_enable === 1}
                disabled={busy === 'enable'}
                onChange={(e) => toggleEnable(e.target.checked)}
              />
              <span className="sip-toggle-track" />
              <span className="sip-toggle-label">{sub.subscriber_enable === 1 ? 'Enabled' : 'Disabled'}</span>
            </label>
          </div>

          <div className="sip-quota-strip">
            <QuotaRing label="Allowed" value={allowed} unit="GB" color="#006eac" pct={100} />
            <QuotaRing label="Used" value={used} unit="GB" color="#16a34a" pct={usedPct} />
            <QuotaRing label="Remaining" value={remaining} unit="GB" color="#e11d48" pct={remainPct} />
            {usage.showBuy && (
              <button
                type="button"
                className="sip-buy-quota"
                onClick={() => setModals((m) => ({ ...m, buyQuota: true }))}
              >
                <i className="ri-shopping-cart-2-line" />
                Buy Quota
              </button>
            )}
          </div>
        </div>
      </section>

      <section className="sip-actions-panel">
        <div className="sip-actions-head">
          <h3><i className="ri-flashlight-line" /> Quick Actions</h3>
          <button type="button" className="sip-refresh-btn" onClick={loadSubscriber} title="Refresh">
            <i className="ri-refresh-line" />
          </button>
        </div>
        <div className="sip-actions-grid">
          <ActionBtn icon="ri-lock-password-line" label="Change Password"
            onClick={() => setModals((m) => ({ ...m, password: true }))} />
          <ActionBtn icon="ri-exchange-line" label="Change Service" variant="orange"
            onClick={() => setModals((m) => ({ ...m, service: true }))} />
          {canUpgrade && (
            <ActionBtn icon="ri-arrow-up-circle-line" label="Upgrade" variant="cyan"
              onClick={() => setModals((m) => ({ ...m, upgrade: true }))} />
          )}
          <ActionBtn icon="ri-calendar-check-line" label="Change Expire" variant="green"
            onClick={() => setModals((m) => ({ ...m, expire: true }))} />
          <ActionBtn icon="ri-user-shared-line" label="Change Owner" variant="teal"
            onClick={() => setModals((m) => ({ ...m, owner: true }))} />
          <ActionBtn icon="ri-refresh-line" label="Sync" variant="danger"
            onClick={sync} disabled={busy === 'sync'} loading={busy === 'sync'} />
          <ActionBtn icon="ri-shut-down-line" label="Close Session" variant="danger"
            onClick={closeSessionAction} disabled={busy === 'session'} loading={busy === 'session'} />
          <ActionBtn icon="ri-restart-line" label="Reset Quota" variant="dark"
            onClick={resetQuotaAction} disabled={busy === 'quota'} loading={busy === 'quota'} />
        </div>
      </section>

      <section className="sip-main-panel">
        <div className="sip-tabs-rail">
          {visibleTabs.map((tab) => (
            <button
              key={tab.id}
              type="button"
              className={`sip-tab-btn ${activeTab === tab.id ? 'active' : ''}`}
              onClick={() => setActiveTab(tab.id)}
            >
              <i className={tab.icon} />
              <span>{tab.label}</span>
              {tab.badge && logsCount > 0 && (
                <em className="sip-tab-badge">{logsCount}</em>
              )}
            </button>
          ))}
        </div>
        <div className="sip-tab-body">
          <TabContent activeTab={activeTab} props={tabProps} />
        </div>
      </section>
    </div>
  );
}
