import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { toAsset } from '../../config/paths';
import { useAuth } from '../../context/AuthContext';
import {
  capitalizeName,
  formatBytes,
  formatCreatedAt,
  formatLiveDuration,
  isOnline,
} from '../../utils/subscriberHelpers';
import { getSubscriberActionFlags } from '../../utils/subscriberPermissions';
import {
  ActivityTab,
  AddDaysTab,
  AddonsTab,
  DataUsageTab,
  DocumentsTab,
  EditInfoTabPro,
  ExtrasTab,
  InvoicesTab,
  LedgerTab,
  LogsTab,
  SessionsTab,
} from './SubscriberInfoTabs';

function useConnectedFor(online, startTime) {
  const [connectedFor, setConnectedFor] = useState('—');

  useEffect(() => {
    if (!online || !startTime) {
      setConnectedFor('—');
      return undefined;
    }
    const tick = () => setConnectedFor(formatLiveDuration(startTime));
    tick();
    const t = setInterval(tick, 1000);
    return () => clearInterval(t);
  }, [online, startTime]);

  return connectedFor;
}

function UserInfoOverview({
  sub,
  usage,
  onClearMac,
  onBuyQuota,
  onRefresh,
  actions,
}) {
  const allowed = Number(usage.allowed) || 0;
  const used = Number(usage.used) || 0;
  const remaining = Number(usage.remaining) || 0;
  const usedPct = allowed > 0 ? Math.min((used / allowed) * 100, 100) : 0;

  const accountItems = [
    { icon: 'ri-user-3-line', label: 'Username', value: sub.username },
    { icon: 'ri-wifi-line', label: 'Service', value: sub.srvid?.srvname ?? '—' },
    { icon: 'ri-calendar-event-line', label: 'Expiration', value: sub.expiration ?? '—' },
    { icon: 'ri-user-shared-line', label: 'Holder', value: sub.owner?.managername ?? '—' },
    { icon: 'ri-global-line', label: 'Static IP', value: sub.staticIp ?? 'Not Assigned' },
    {
      icon: 'ri-macbook-line',
      label: 'Mac Address',
      value: sub.macss ?? 'Not Set',
      action: (
        <button type="button" className="sid6-clear-mac" onClick={onClearMac}>Clear Mac</button>
      ),
    },
    { icon: 'ri-time-line', label: 'Created On', value: formatCreatedAt(sub.created_at) },
    { icon: 'ri-smartphone-line', label: 'Mobile', value: sub.mobile || '—' },
    { icon: 'ri-mail-line', label: 'Email', value: sub.email || '—' },
  ];

  return (
    <div className="sid6-userinfo">
      <div className="sid6-ui-account">
        <div className="sid6-ui-block-head sid6-ui-account-head">
          <div className="sid6-ui-title">
            <span className="sid6-ui-title-icon navy">
              <i className="ri-profile-line" />
            </span>
            <div>
              <h3>Account Summary</h3>
              <small>Key subscriber details</small>
            </div>
          </div>

          <div className="sid6-ui-head-quota">
            <div className="sid6-ui-head-quota-title">
              <i className="ri-database-2-line" />
              <span>Data Usage</span>
              <button type="button" className="sid6-icon-btn sid6-icon-btn-sm" onClick={onRefresh} title="Refresh">
                <i className="ri-refresh-line" />
              </button>
            </div>
            <div className="sid6-ui-head-quota-stats">
              <div>
                <em>Allowed</em>
                <b>{allowed}<i>GB</i></b>
              </div>
              <div>
                <em>Used</em>
                <b className="u">{used}<i>GB</i></b>
              </div>
              <div>
                <em>Left</em>
                <b className="l">{remaining}<i>GB</i></b>
              </div>
            </div>
            <div className="sid6-bar sid6-bar-sm"><div style={{ width: `${usedPct}%` }} /></div>
            {usage.showBuy && (
              <button type="button" className="sid6-buy sid6-buy-sm" onClick={onBuyQuota}>
                Buy Quota
              </button>
            )}
          </div>
        </div>

        <div className="sid6-ui-account-grid">
          {accountItems.map((item) => (
            <div key={item.label} className="sid6-ui-account-item">
              <span className="sid6-ui-account-ico"><i className={item.icon} /></span>
              <div className="sid6-ui-account-body">
                <em>{item.label}</em>
                <div className="sid6-ui-account-value">
                  <strong>{item.value}</strong>
                  {item.action}
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>

      <div className="sid6-card sid6-tools sid6-tools-inline">
        <h3>Quick Actions</h3>
        <div className="sid6-actions-row">
          {actions.map((a) => (
            <button
              key={a.label}
              type="button"
              className={`sid6-btn sid6-${a.tone}`}
              onClick={a.onClick}
              disabled={a.disabled}
            >
              <i className={a.icon} />
              <span>{a.label}</span>
            </button>
          ))}
        </div>
      </div>
    </div>
  );
}

function LeftSessionBlock({ sub, online, isAdmin, onKick, busy }) {
  const connectedFor = useConnectedFor(online, sub.onlinestarttime);

  if (!online) {
    return (
      <div className="sid6-left-session is-offline">
        <p className="sid6-session-offline">
          Last offline: <strong>{sub.last_log_off || 'Not Connected'}</strong>
        </p>
      </div>
    );
  }

  return (
    <div className="sid6-left-session is-online">
      <div className="sid6-left-stats">
        <div className="sid6-left-timer">
          <small>Connected for</small>
          <strong>{connectedFor}</strong>
        </div>
        <div className="sid6-left-traffic">
          <div>
            <em>Download</em>
            <strong>{formatBytes(sub.download)}</strong>
          </div>
          <div>
            <em>Upload</em>
            <strong>{formatBytes(sub.upload)}</strong>
          </div>
        </div>
      </div>

      <div className="sid6-facts">
        <div><em>Framed IP</em><strong>{sub.ipaddress || '—'}</strong></div>
        <div className="sid6-fact-mac">
          <em>Session MAC</em>
          <strong>{sub.mac || '—'}</strong>
          <span className="sid6-vlan-line">
            VLAN <b>{sub.nasportid || '—'}</b>
          </span>
        </div>
        <div>
          <em>Login Time</em>
          <strong>
            {sub.onlinestarttime
              ? new Date(sub.onlinestarttime).toLocaleString('en-GB')
              : '—'}
          </strong>
        </div>
        {isAdmin && (
          <div><em>NAS</em><strong>{sub.nas || '—'}</strong></div>
        )}
      </div>

      <button type="button" className="sid6-kick-full" onClick={onKick} disabled={busy === 'kick'}>
        <i className="ri-logout-box-r-line" /> Kick Session
      </button>
    </div>
  );
}

function TabContent({ activeTab, props }) {
  const {
    sub, form, setFormField, saveProfile, saving, handleClearMac, showMessage, loadSubscriber,
    usage, setModals, actions,
  } = props;

  switch (activeTab) {
    case 'user_info':
      return (
        <UserInfoOverview
          sub={sub}
          usage={usage}
          onClearMac={handleClearMac}
          onBuyQuota={() => setModals((m) => ({ ...m, buyQuota: true }))}
          onRefresh={loadSubscriber}
          actions={actions}
        />
      );
    case 'edit':
      return (
        <EditInfoTabPro
          sub={sub}
          form={form}
          setForm={setFormField}
          onSave={saveProfile}
          saving={saving}
          onClearMac={handleClearMac}
          hideAccountMeta
        />
      );
    case 'addons':
      return <AddonsTab username={sub.username} onMessage={showMessage} />;
    case 'extras':
      return <ExtrasTab sub={sub} onMessage={showMessage} />;
    case 'data_usage':
      return <DataUsageTab username={sub.username} />;
    case 'adddays':
      return <AddDaysTab sub={sub} onMessage={showMessage} onReload={loadSubscriber} />;
    case 'ledger':
      return <LedgerTab username={sub.username} />;
    case 'invoices':
      return <InvoicesTab username={sub.username} onMessage={showMessage} />;
    case 'documents':
      return <DocumentsTab sub={sub} onMessage={showMessage} />;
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

export default function SubscriberInfoDesign6({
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
  rolesId,
}) {
  const { permissions, hrmPerm } = useAuth();
  const online = isOnline(sub.onlinestatus);
  const isAdmin = Number(rolesId) === 2;
  const flags = getSubscriberActionFlags({ rolesId, permissions, hrmPerm });

  const openRecharge = () => setModals((m) => ({ ...m, recharge: true }));

  const actions = [
    { icon: 'ri-lock-password-line', label: 'Change Password', tone: 'blue', onClick: () => setModals((m) => ({ ...m, password: true })) },
    { icon: 'ri-exchange-line', label: 'Change Service', tone: 'orange', onClick: () => setModals((m) => ({ ...m, service: true })) },
    ...(canUpgrade && flags.canUpgrade
      ? [{ icon: 'ri-arrow-up-circle-line', label: 'Upgrade', tone: 'cyan', onClick: () => setModals((m) => ({ ...m, upgrade: true })) }]
      : []),
    ...(flags.canChangeExpire
      ? [{ icon: 'ri-calendar-check-line', label: 'Change Expire', tone: 'green', onClick: () => setModals((m) => ({ ...m, expire: true })) }]
      : []),
    ...(flags.canChangeOwner
      ? [{ icon: 'ri-user-shared-line', label: 'Change Owner', tone: 'teal', onClick: () => setModals((m) => ({ ...m, owner: true })) }]
      : []),
    ...(flags.canSync
      ? [{ icon: 'ri-refresh-line', label: busy === 'sync' ? 'Syncing...' : 'Sync', tone: 'red', onClick: sync, disabled: busy === 'sync' }]
      : []),
    { icon: 'ri-shut-down-line', label: 'Close Session', tone: 'red', onClick: closeSessionAction, disabled: busy === 'session' },
    ...(flags.canResetQuota
      ? [{ icon: 'ri-restart-line', label: 'Reset Quota', tone: 'slate', onClick: resetQuotaAction, disabled: busy === 'quota' }]
      : []),
  ];

  const tabProps = {
    sub,
    form,
    setFormField,
    saveProfile,
    saving,
    handleClearMac,
    showMessage,
    loadSubscriber,
    usage,
    setModals,
    actions,
  };

  return (
    <div className="sid6-page">
      <nav className="sid6-crumb">
        <Link to="/subscriber"><i className="ri-arrow-left-s-line" /> Users</Link>
        <span>/</span>
        <strong>{sub.username}</strong>
      </nav>

      <div className="sid6-grid">
        <aside className="sid6-col-left">
          <div className="sid6-card sid6-profile">
            <div className="sid6-profile-top">
              <button type="button" className="sid6-recharge-top" onClick={openRecharge}>
                <i className="ri-wallet-3-line" />
                Recharge
              </button>
              <label className="sid6-switch sid6-switch-top">
                <input
                  type="checkbox"
                  checked={sub.subscriber_enable === 1}
                  disabled={busy === 'enable'}
                  onChange={(e) => toggleEnable(e.target.checked)}
                />
                <span className="sid6-switch-ui" />
                <span>{sub.subscriber_enable === 1 ? 'Enabled' : 'Disabled'}</span>
              </label>
            </div>

            <div className={`sid6-avatar ${online ? 'on' : 'off'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" />
            </div>
            <h1>{capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}</h1>
            <p className="sid6-handle">@{sub.username}</p>
            {sub.address ? (
              <p className="sid6-home-address" title={sub.address}>
                <i className="ri-home-4-line" />
                <span>{sub.address}</span>
              </p>
            ) : null}

            <div className="sid6-flags">
              {sub.status === 'active'
                ? <span className="sid6-flag ok">Active</span>
                : <span className="sid6-flag bad">Expired</span>}
              {online
                ? <span className="sid6-flag live">Online</span>
                : <span className="sid6-flag bad">Offline</span>}
            </div>

            <LeftSessionBlock
              sub={sub}
              online={online}
              isAdmin={isAdmin}
              onKick={kick}
              busy={busy}
            />
          </div>
        </aside>

        <section className="sid6-col-right">
          <div className="sid6-card sid6-workspace">
            <div className="sid6-tabs">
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
            <div className="sid6-panel">
              <TabContent activeTab={activeTab} props={tabProps} />
            </div>
          </div>
        </section>
      </div>
    </div>
  );
}
