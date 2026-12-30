import { toAsset } from '../../config/paths';
import { capitalizeName, isOnline } from '../../utils/subscriberHelpers';
import {
  ActivityTab,
  AddDaysTab,
  AddonsTab,
  DataUsageTab,
  DocumentsTab,
  EditInfoTab,
  ExtrasTab,
  GeoTab,
  InvoicesTab,
  LedgerTab,
  LogsTab,
  SessionsTab,
} from './SubscriberInfoTabs';

function UsageStat({ label, value, className = '', extra }) {
  return (
    <div className="card custom-card overflow-hidden subscriber-usage-stat">
      <div className="card-body" style={{ padding: '.6rem' }}>
        <div className="flex-grow-1 ms-2 me-2">
          <p className={`mb-0 ${className}`}><b>{label}</b></p>
          <h4 className="subscriber-usage-value">{value}</h4>
        </div>
      </div>
      {extra}
    </div>
  );
}

export default function SubscriberInfoSmart({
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

  return (
    <div className="container-fluid subscriber-info-page subscriber-info-smart">
      <div className="row">
        <div className="col-xl-12">
          <div className="card custom-card">
            <div className="card-body">
              <div className="d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div className="d-flex flex-wrap align-items-start gap-3 flex-grow-1">
                  <span className="avatar avatar-rounded avatar-lg subscriber-avatar">
                    <img src={toAsset('assets/images/user.jpg')} alt="" />
                  </span>
                  <div className="subscriber-profile-meta">
                    <h5 className="fw-bold mb-0">
                      {capitalizeName(sub.firstname)} {capitalizeName(sub.lastname)}
                    </h5>
                    <p className="mb-0 mt-2 subscriber-meta-line">Username: <span>{sub.username}</span></p>
                    <p className="mb-2 subscriber-meta-line">Expiration: <span>{sub.expiration ?? '—'}</span></p>
                    <div className="popular-tags d-flex flex-wrap gap-1 align-items-center">
                      {sub.status === 'active' ? (
                        <span className="badge rounded-pill bg-success-transparent">Active</span>
                      ) : (
                        <span className="badge rounded-pill bg-danger-transparent">Expired</span>
                      )}
                      {online ? (
                        <>
                          <span className="badge rounded-pill bg-success">Online</span>
                          <button type="button" className="badge rounded-pill bg-danger border-0" onClick={kick}>Kick</button>
                        </>
                      ) : (
                        <span className="badge rounded-pill bg-danger">
                          Offline{sub.last_log_off ? ` | ${sub.last_log_off}` : ' | Not Connected'}
                        </span>
                      )}
                    </div>
                  </div>
                  <div className="form-check form-switch mb-0 align-self-center">
                    <input
                      className="form-check-input"
                      type="checkbox"
                      role="switch"
                      checked={sub.subscriber_enable === 1}
                      disabled={busy === 'enable'}
                      onChange={(e) => toggleEnable(e.target.checked)}
                    />
                  </div>
                </div>

                <div className="d-flex flex-nowrap gap-2 subscriber-usage-row">
                  <UsageStat label="Allowed" value={`${usage.allowed} GB`} />
                  <UsageStat label="Used" value={`${usage.used} GB`} className="text-success" />
                  <UsageStat
                    label="Remaining"
                    value={`${usage.remaining} GB`}
                    className="text-danger"
                    extra={usage.showBuy ? (
                      <button type="button" className="btn btn-danger btn-sm w-100 rounded-0"
                        onClick={() => setModals((m) => ({ ...m, buyQuota: true }))}>
                        Buy Quota
                      </button>
                    ) : null}
                  />
                </div>
              </div>

              <hr className="subscriber-divider" />

              <div className="subscriber-actions-scroll mb-0">
                <button type="button" className="btn btn-primary btn-sm" onClick={loadSubscriber}>
                  <i className="bx bx-refresh fs-15" />
                </button>
                <button type="button" className="btn btn-primary btn-raised-shadow btn-wave btn-sm"
                  onClick={() => setModals((m) => ({ ...m, password: true }))}>Change Password</button>
                <button type="button" className="btn btn-success btn-raised-shadow btn-wave btn-sm"
                  onClick={() => setModals((m) => ({ ...m, recharge: true }))}>Recharge</button>
                <button type="button" className="btn btn-orange btn-raised-shadow btn-wave btn-sm"
                  onClick={() => setModals((m) => ({ ...m, service: true }))}>Change Service</button>
                {canUpgrade && (
                  <button type="button" className="btn btn-info btn-raised-shadow btn-wave btn-sm"
                    onClick={() => setModals((m) => ({ ...m, upgrade: true }))}>Upgrade</button>
                )}
                <button type="button" className="btn btn-success btn-raised-shadow btn-wave btn-sm"
                  onClick={() => setModals((m) => ({ ...m, expire: true }))}>Change Expire</button>
                <button type="button" className="btn btn-success btn-raised-shadow btn-wave btn-sm"
                  onClick={() => setModals((m) => ({ ...m, owner: true }))}>Change Owner</button>
                <button type="button" className="btn btn-danger btn-raised-shadow btn-wave btn-sm"
                  onClick={sync} disabled={busy === 'sync'}>{busy === 'sync' ? 'Syncing...' : 'Sync'}</button>
                <button type="button" className="btn btn-danger btn-raised-shadow btn-wave btn-sm"
                  onClick={closeSessionAction} disabled={busy === 'session'}>Close Session</button>
                <button type="button" className="btn btn-danger btn-raised-shadow btn-wave btn-sm"
                  onClick={resetQuotaAction} disabled={busy === 'quota'}>Reset Quota</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div className="row mt-0">
        <div className="col-xl-12">
          <div className="card custom-card">
            <div className="card-body">
              <div className="row g-0">
                <div className="col-xl-2 subscriber-tab-nav">
                  <nav className="nav nav-tabs flex-column nav-style-5" role="tablist">
                    {visibleTabs.map((tab) => (
                      <button
                        key={tab.id}
                        type="button"
                        className={`nav-link text-start d-flex align-items-center ${activeTab === tab.id ? 'active' : ''}`}
                        onClick={() => setActiveTab(tab.id)}
                      >
                        <i className={`${tab.icon} me-2 align-middle d-inline-block`} />
                        <span>{tab.label}</span>
                        {tab.badge && (
                          <span className="badge bg-secondary ms-auto">{logsCount}</span>
                        )}
                      </button>
                    ))}
                  </nav>
                </div>
                <div className="col-xl-10">
                  <div className="tab-content mt-2 mt-xl-0">
                    {activeTab === 'edit' && (
                      <EditInfoTab sub={sub} form={form} setForm={setFormField} onSave={saveProfile}
                        saving={saving} onClearMac={handleClearMac} />
                    )}
                    {activeTab === 'addons' && <AddonsTab username={sub.username} onMessage={showMessage} />}
                    {activeTab === 'extras' && <ExtrasTab sub={sub} onMessage={showMessage} />}
                    {activeTab === 'data_usage' && <DataUsageTab username={sub.username} />}
                    {activeTab === 'adddays' && <AddDaysTab sub={sub} onMessage={showMessage} onReload={loadSubscriber} />}
                    {activeTab === 'ledger' && <LedgerTab username={sub.username} />}
                    {activeTab === 'invoices' && <InvoicesTab username={sub.username} onMessage={showMessage} />}
                    {activeTab === 'documents' && <DocumentsTab sub={sub} onMessage={showMessage} />}
                    {activeTab === 'geo' && <GeoTab sub={sub} onMessage={showMessage} />}
                    {activeTab === 'sessions' && <SessionsTab username={sub.username} />}
                    {activeTab === 'logs' && <LogsTab username={sub.username} />}
                    {activeTab === 'activity' && <ActivityTab username={sub.username} />}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
