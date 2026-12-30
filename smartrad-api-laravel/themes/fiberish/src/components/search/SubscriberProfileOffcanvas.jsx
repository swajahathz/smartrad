import { useCallback, useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { toAsset, toPath } from '../../config/paths';
import {
  getSubscriberSingle,
  getUsageSingle,
  getRechargePreview,
  cardRecharge,
  kickSubscriber,
  getAuthLogs,
  getSessions,
} from '../../services/subscriberInfoApi';
import { capitalizeName, genTranId, isOnline, STORAGE_BASE_URL } from '../../utils/subscriberHelpers';

function formatBytes(bytes) {
  const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
  const value = parseFloat(bytes || 0);
  if (!value) return '0 B';
  const i = Math.floor(Math.log(value) / Math.log(1024));
  return `${(value / 1024 ** i).toFixed(2)} ${sizes[i]}`;
}

function formatDateTime(value) {
  if (!value) return '-';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return value;
  return d.toLocaleString('en-GB');
}

function formatDuration(startTimeStr) {
  const startTime = new Date(startTimeStr);
  if (Number.isNaN(startTime.getTime())) return '-';
  let diff = Date.now() - startTime.getTime();
  if (diff < 0) diff = 0;
  let seconds = Math.floor(diff / 1000);
  let minutes = Math.floor(seconds / 60);
  let hours = Math.floor(minutes / 60);
  const days = Math.floor(hours / 24);
  seconds %= 60;
  minutes %= 60;
  hours %= 24;
  let text = '';
  if (days > 0) text += `${days}d `;
  if (hours > 0 || days > 0) text += `${hours}h `;
  if (minutes > 0 || hours > 0 || days > 0) text += `${minutes}m `;
  text += `${seconds}s`;
  return text;
}

function UsageCircle({ pct, color, label, value, valueClass }) {
  const displayPct = `${Math.min(100, Math.max(0, pct)).toFixed(1)}%`;
  return (
    <div className="offcanvas-usage-item">
      <div
        className="offcanvas-usage-circle"
        style={{ '--ring-pct': Math.min(100, Math.max(0, pct)), '--ring-color': color }}
      >
        <span>{displayPct}</span>
      </div>
      <p className="fs-11 text-muted mb-0 mt-2">{label}</p>
      <p className={`fs-12 fw-semibold mb-0 ${valueClass}`}>{value}</p>
    </div>
  );
}

function DetailRow({ label, value }) {
  return (
    <div className="profile-detail-row">
      <span className="profile-detail-label">{label}</span>
      <span className="profile-detail-value">{value ?? '-'}</span>
    </div>
  );
}

function SessionBlock({ sub, connectedFor, kicking, onKick }) {
  const online = isOnline(sub.onlinestatus);

  if (!online) {
    return (
      <div className="offcanvas-session-overview">
        <div className="offcanvas-session-status is-offline">
          <div className="d-flex align-items-center gap-2">
            <span className="offcanvas-live-indicator is-offline">
              <span></span>
            </span>
            <div>
              <span className="offcanvas-session-eyebrow fs-11 text-muted">Status</span>
              <div className="fw-bold text-danger">Offline</div>
            </div>
          </div>
          <div className="text-end">
            <span className="offcanvas-session-eyebrow fs-11 text-muted">Last Offline</span>
            <div className="fw-semibold fs-12">{sub.last_log_off || '-'}</div>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="offcanvas-session-overview">
      <div className="offcanvas-session-status">
        <div className="offcanvas-session-status-top">
          <div className="d-flex align-items-center gap-2">
            <span className="offcanvas-live-indicator">
              <span></span>
            </span>
            <div>
              <span className="offcanvas-session-eyebrow fs-11 text-muted">Status</span>
              <div className="fw-bold text-success">Online</div>
            </div>
          </div>
          <div className="d-flex align-items-center gap-2">
            <div className="text-end">
              <span className="offcanvas-session-eyebrow fs-11 text-muted">Connected for</span>
              <div className="fw-semibold text-success fs-12">{connectedFor}</div>
            </div>
            <button
              type="button"
              className="offcanvas-kick-action"
              disabled={kicking || !sub.nas}
              onClick={onKick}
            >
              {kicking ? (
                <span className="spinner-border spinner-border-sm" />
              ) : (
                <>
                  <i className="bx bx-log-out-circle"></i>
                  <span>Kick</span>
                </>
              )}
            </button>
          </div>
        </div>
      </div>

      <div className="offcanvas-session-traffic">
        <div>
          <span className="traffic-icon download">
            <i className="bx bx-down-arrow-alt"></i>
          </span>
          <span className="offcanvas-session-eyebrow fs-11 text-muted d-block">Download</span>
          <strong>{formatBytes(sub.download)}</strong>
        </div>
        <div>
          <span className="traffic-icon upload">
            <i className="bx bx-up-arrow-alt"></i>
          </span>
          <span className="offcanvas-session-eyebrow fs-11 text-muted d-block">Upload</span>
          <strong>{formatBytes(sub.upload)}</strong>
        </div>
      </div>

      <div className="offcanvas-session-grid">
        <div className="offcanvas-session-item">
          <span className="offcanvas-session-item-icon is-blue">
            <i className="bx bx-globe"></i>
          </span>
          <div>
            <span className="fs-11 text-muted">IP Address</span>
            <strong>{sub.ipaddress || '-'}</strong>
          </div>
        </div>
        <div className="offcanvas-session-item">
          <span className="offcanvas-session-item-icon is-purple">
            <i className="bx bx-chip"></i>
          </span>
          <div>
            <span className="fs-11 text-muted">Session MAC</span>
            <strong>{sub.mac || '-'}</strong>
          </div>
        </div>
        <div className="offcanvas-session-item">
          <span className="offcanvas-session-item-icon is-green">
            <i className="bx bx-server"></i>
          </span>
          <div>
            <span className="fs-11 text-muted">NAS</span>
            <strong>{sub.nas || '-'}</strong>
          </div>
        </div>
        <div className="offcanvas-session-item is-wide">
          <span className="offcanvas-session-item-icon is-green">
            <i className="bx bx-time-five"></i>
          </span>
          <div>
            <span className="fs-11 text-muted">Login Time</span>
            <strong>{formatDateTime(sub.onlinestarttime)}</strong>
          </div>
        </div>
      </div>
    </div>
  );
}

export default function SubscriberProfileOffcanvas({ username, onClose }) {
  const offcanvasRef = useRef(null);
  const bsOffcanvasRef = useRef(null);

  const [sub, setSub] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [usage, setUsage] = useState(null);
  const [rechargePreview, setRechargePreview] = useState(null);
  const [rechargeState, setRechargeState] = useState('idle');
  const [recharging, setRecharging] = useState(false);
  const [kicking, setKicking] = useState(false);
  const [connectedFor, setConnectedFor] = useState('-');
  const [activeTab, setActiveTab] = useState('billing');
  const [logs, setLogs] = useState(null);
  const [logsLoading, setLogsLoading] = useState(false);
  const [sessions, setSessions] = useState(null);
  const [sessionsLoading, setSessionsLoading] = useState(false);

  const isBusy = rechargeState === 'processing';

  const loadProfile = useCallback(
    async (silent = false) => {
      if (!username) return;
      if (!silent) {
        setLoading(true);
        setError('');
        setSub(null);
        setUsage(null);
        setRechargePreview(null);
        setRechargeState('idle');
        setActiveTab('billing');
        setLogs(null);
        setSessions(null);
      }

      try {
        const { data } = await getSubscriberSingle(username);
        const row = Array.isArray(data) ? data[0] : null;
        if (!row || data.message) {
          if (!silent) {
            setError(data?.message || 'User not found.');
            setLoading(false);
          }
          return;
        }
        setSub(row);
        if (!silent) setLoading(false);

        getUsageSingle(username)
          .then(({ data: usageData }) => setUsage(usageData))
          .catch(() => setUsage(null));

        getRechargePreview(username)
          .then(({ data: preview }) => setRechargePreview(preview))
          .catch(() => setRechargePreview(null));
      } catch {
        if (!silent) {
          setError('Failed to load user profile.');
          setLoading(false);
        }
      }
    },
    [username]
  );

  useEffect(() => {
    const el = offcanvasRef.current;
    if (!el || !window.bootstrap?.Offcanvas) return undefined;

    bsOffcanvasRef.current = window.bootstrap.Offcanvas.getOrCreateInstance(el);

    const onHidden = () => onClose?.();
    el.addEventListener('hidden.bs.offcanvas', onHidden);

    return () => {
      el.removeEventListener('hidden.bs.offcanvas', onHidden);
      bsOffcanvasRef.current?.dispose?.();
    };
  }, [onClose]);

  useEffect(() => {
    if (!username) {
      bsOffcanvasRef.current?.hide();
      return;
    }
    bsOffcanvasRef.current?.show();
    loadProfile(false);
  }, [username, loadProfile]);

  useEffect(() => {
    if (!username || isBusy) return undefined;
    const poll = setInterval(() => {
      getSubscriberSingle(username)
        .then(({ data }) => {
          const row = Array.isArray(data) ? data[0] : null;
          if (row && !data.message) setSub(row);
        })
        .catch(() => {});
    }, 5000);
    return () => clearInterval(poll);
  }, [username, isBusy]);

  useEffect(() => {
    if (!sub || !isOnline(sub.onlinestatus) || !sub.onlinestarttime) {
      setConnectedFor('-');
      return undefined;
    }
    const tick = () => setConnectedFor(formatDuration(sub.onlinestarttime));
    tick();
    const timer = setInterval(tick, 1000);
    return () => clearInterval(timer);
  }, [sub]);

  useEffect(() => {
    if (activeTab !== 'logs' || !username || logs !== null) return;
    setLogsLoading(true);
    getAuthLogs(username)
      .then(({ data }) => setLogs(Array.isArray(data) ? data : []))
      .catch(() => setLogs([]))
      .finally(() => setLogsLoading(false));
  }, [activeTab, username, logs]);

  useEffect(() => {
    if (activeTab !== 'sessions' || !username || sessions !== null) return;
    setSessionsLoading(true);
    getSessions(username, { draw: 1, start: 0, length: 15 })
      .then(({ data }) => {
        const rows = Array.isArray(data) ? data : data.data || [];
        setSessions(rows);
      })
      .catch(() => setSessions([]))
      .finally(() => setSessionsLoading(false));
  }, [activeTab, username, sessions]);

  const handleRecharge = async () => {
    if (!sub) return;
    const amount = rechargePreview?.amount != null ? parseFloat(rechargePreview.amount).toFixed(2) : '';
    const newExp = rechargePreview?.new_expiration || '-';
    const confirmText = amount
      ? `Recharge ${sub.username} for PKR ${amount}?\nNew Expiration: ${newExp}`
      : `Recharge ${sub.username}?`;
    if (!window.confirm(confirmText)) return;

    setRecharging(true);
    setRechargeState('processing');
    const tranId = genTranId();

    try {
      const { data: response } = await cardRecharge(sub.username, tranId);
      if (response.status === 1) {
        if (sub.status === 'expired' && sub.nas) {
          kickSubscriber(sub.username, sub.nas).catch(() => {});
        }
        setRechargeState('success');
      } else {
        setRechargeState('idle');
        window.alert(response.error || response.message || 'Recharge failed.');
      }
    } catch (err) {
      setRechargeState('idle');
      window.alert(err.response?.data?.message || 'Something went wrong.');
    } finally {
      setRecharging(false);
    }
  };

  const handleKick = async () => {
    if (!sub?.username || !sub?.nas) {
      window.alert('NAS information not available.');
      return;
    }
    setKicking(true);
    try {
      const { data: response } = await kickSubscriber(sub.username, sub.nas);
      if (response.status === 1) {
        loadProfile(true);
      } else {
        window.alert(response.message || 'Unable to kick user.');
      }
    } catch {
      window.alert('Something went wrong.');
    } finally {
      setKicking(false);
    }
  };

  const fullName =
    [sub?.firstname, sub?.lastname].filter(Boolean).map(capitalizeName).join(' ') || sub?.username || '';
  const pic = sub?.profile_pic
    ? `${STORAGE_BASE_URL}/storage/${String(sub.profile_pic).replace(/^\//, '')}`
    : toAsset('assets/images/user.jpg');

  const allowedMb = parseFloat(usage?.allowed || 0);
  const usageMb = parseFloat(usage?.usage || 0);
  const remainingMb = parseFloat(usage?.remaining || 0);
  const usageReady = usage != null;
  const allowedGb = usageReady ? (allowedMb / 1024).toFixed(2) : 'Loading...';
  const usageGb = usageReady ? (usageMb / 1024).toFixed(2) : 'Loading...';
  const remainingGb = usageReady ? (remainingMb / 1024).toFixed(2) : 'Loading...';
  const usedPct = allowedMb > 0 ? (usageMb / allowedMb) * 100 : 0;
  const remainingPct = allowedMb > 0 ? (remainingMb / allowedMb) * 100 : 0;

  return (
    <div
      ref={offcanvasRef}
      className="offcanvas offcanvas-end"
      tabIndex="-1"
      id="subscriberProfileOffcanvas"
      aria-labelledby="subscriberProfileOffcanvasLabel"
    >
      <div className="offcanvas-header border-bottom border-block-end-dashed">
        <h5 className="offcanvas-title" id="subscriberProfileOffcanvasLabel">
          {sub ? `${sub.username} — Profile` : 'User Profile'}
        </h5>
        <button type="button" className="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" />
      </div>
      <div className="offcanvas-body p-0">
        {loading && (
          <div className="text-center py-5">
            <span className="spinner-border text-primary" role="status" />
            <p className="text-muted mt-2 mb-0">Loading profile...</p>
          </div>
        )}

        {error && !loading && (
          <div className="text-center py-5 px-3">
            <p className="text-danger mb-0">{error}</p>
          </div>
        )}

        {rechargeState === 'processing' && (
          <div className="text-center py-5 px-3">
            <div className="mb-3">
              <span className="avatar avatar-md avatar-rounded bg-warning" style={{ width: '5rem', height: '5rem' }}>
                <i className="bx bx-loader bx-spin" style={{ color: '#fff', fontSize: 30 }}></i>
              </span>
            </div>
            <h5 className="mb-0">Transaction Processing...</h5>
          </div>
        )}

        {rechargeState === 'success' && (
          <div className="text-center py-5 px-3">
            <div className="mb-3">
              <span className="avatar avatar-md avatar-rounded bg-success" style={{ width: '5rem', height: '5rem' }}>
                <i className="bx bx-check" style={{ color: '#fff', fontSize: 30 }}></i>
              </span>
            </div>
            <div style={{ cursor: 'pointer' }} onClick={() => loadProfile(false)}>
              <h5 className="mb-2">Transaction Successful.</h5>
              <p className="text-muted mb-0">
                <i className="bx bx-refresh"></i> Click to Refresh profile.
              </p>
            </div>
          </div>
        )}

        {sub && !loading && rechargeState === 'idle' && (
          <>
            <div className="profile-offcanvas-header">
              <span
                className={`offcanvas-status-ribbon ${sub.status === 'active' ? 'is-active' : ''}`}
              >
                {sub.status === 'active' ? 'Active' : 'Expired'}
              </span>
              <div className="d-flex align-items-center gap-3">
                <div
                  className={`profile-avatar-wrap ${
                    sub.subscriber_enable == 1 ? 'is-enabled' : 'is-disabled'
                  }`}
                >
                  <img src={pic} className="profile-offcanvas-avatar" alt="" />
                  <span id="offcanvas-enable-badge">
                    {sub.subscriber_enable == 1 ? (
                      <span className="profile-avatar-state is-enabled">
                        <i className="bx bx-check-circle"></i> Enabled
                      </span>
                    ) : (
                      <span className="profile-avatar-state is-disabled">
                        <i className="bx bx-block"></i> Disabled
                      </span>
                    )}
                  </span>
                </div>
                <div className="profile-header-content">
                  <h6 className="fw-bold mb-1">{fullName}</h6>
                  <p className="text-muted mb-2 fs-12">{sub.username}</p>
                  <div className="d-flex flex-wrap align-items-center gap-1">
                    <button
                      type="button"
                      className="offcanvas-recharge-action"
                      disabled={recharging}
                      onClick={handleRecharge}
                    >
                      <span className="offcanvas-recharge-icon">
                        <i className="bx bx-wallet"></i>
                      </span>
                      <span className="offcanvas-recharge-copy">
                        <span className="offcanvas-recharge-label">Recharge</span>
                        {rechargePreview?.amount != null && (
                          <span className="offcanvas-recharge-amount">
                            PKR {parseFloat(rechargePreview.amount).toFixed(2)}
                          </span>
                        )}
                      </span>
                      {recharging && <span className="spinner-border spinner-border-sm ms-1" />}
                    </button>
                    <Link
                      to={toPath(`/subscriber_info/${encodeURIComponent(sub.username)}`)}
                      className="offcanvas-recharge-action offcanvas-profile-action"
                    >
                      <span className="offcanvas-recharge-icon">
                        <i className="bx bx-user-circle"></i>
                      </span>
                      <span className="offcanvas-recharge-copy">
                        <span className="offcanvas-recharge-label">Open Profile</span>
                        <span className="offcanvas-recharge-amount">Full details</span>
                      </span>
                    </Link>
                  </div>
                </div>
              </div>
            </div>

            <div className="profile-detail-section">
              <div className="profile-detail-title">{isOnline(sub.onlinestatus) ? 'Online Session' : 'Session'}</div>
              <SessionBlock sub={sub} connectedFor={connectedFor} kicking={kicking} onKick={handleKick} />
            </div>

            <div className="profile-detail-section">
              <div className="profile-detail-title">Data Usage</div>
              <div className="d-flex justify-content-around align-items-start gap-2 flex-wrap py-1">
                <UsageCircle
                  pct={usageReady ? 100 : 0}
                  color="#38bf94"
                  label="Allowed"
                  value={usageReady ? `${allowedGb} GB` : allowedGb}
                  valueClass="text-success"
                />
                <UsageCircle
                  pct={usedPct}
                  color="#845adf"
                  label="Used"
                  value={usageReady ? `${usageGb} GB` : usageGb}
                  valueClass="text-primary"
                />
                <UsageCircle
                  pct={remainingPct}
                  color="#e6533c"
                  label="Remaining"
                  value={usageReady ? `${remainingGb} GB` : remainingGb}
                  valueClass="text-danger"
                />
              </div>
            </div>

            <div className="profile-detail-section px-0">
              <ul className="nav nav-tabs tab-style-2 nav-justified mb-0 d-sm-flex d-block border-bottom border-block-end-dashed">
                <li className="nav-item">
                  <button
                    type="button"
                    className={`nav-link ${activeTab === 'billing' ? 'active' : ''}`}
                    onClick={() => setActiveTab('billing')}
                  >
                    <i className="ri-bill-line me-1 align-middle"></i>Billing Info
                  </button>
                </li>
                <li className="nav-item">
                  <button
                    type="button"
                    className={`nav-link ${activeTab === 'logs' ? 'active' : ''}`}
                    onClick={() => setActiveTab('logs')}
                  >
                    <i className="ri-file-list-3-line me-1 align-middle"></i>Logs
                  </button>
                </li>
                <li className="nav-item">
                  <button
                    type="button"
                    className={`nav-link ${activeTab === 'sessions' ? 'active' : ''}`}
                    onClick={() => setActiveTab('sessions')}
                  >
                    <i className="ri-history-line me-1 align-middle"></i>Sessions
                  </button>
                </li>
              </ul>
              <div className="tab-content px-3 pt-3 pb-2">
                {activeTab === 'billing' && (
                  <div>
                    <DetailRow label="Package" value={sub.srvid?.srvname} />
                    <DetailRow label="Expiration" value={sub.expiration} />
                    <DetailRow label="Static IP" value={sub.staticIp} />
                    <DetailRow label="MAC" value={sub.macss} />
                    <DetailRow label="Billing ID" value={sub.billing_id} />
                  </div>
                )}
                {activeTab === 'logs' && (
                  <div>
                    {logsLoading && (
                      <div className="text-center py-3">
                        <span className="spinner-border spinner-border-sm text-primary" />
                      </div>
                    )}
                    {!logsLoading && logs?.length === 0 && (
                      <p className="text-muted fs-12 mb-0 py-2">No logs found.</p>
                    )}
                    {!logsLoading &&
                      logs?.slice(0, 25).map((log, i) => (
                        <div key={i} className="border-bottom py-2 mb-1">
                          <div className="d-flex justify-content-between gap-2 mb-1">
                            <span
                              className={`fw-semibold fs-12 ${
                                (log.type || '').toLowerCase().includes('wrong') ? 'text-danger' : 'text-primary'
                              }`}
                            >
                              {log.type || log.reply || '-'}
                            </span>
                            <span className="text-muted fs-11">{log.authdate || '-'}</span>
                          </div>
                          <div className="text-muted fs-11">
                            NAS: {log.nas || '-'} | MAC: {log.mac || '-'}
                          </div>
                        </div>
                      ))}
                  </div>
                )}
                {activeTab === 'sessions' && (
                  <div>
                    {sessionsLoading && (
                      <div className="text-center py-3">
                        <span className="spinner-border spinner-border-sm text-primary" />
                      </div>
                    )}
                    {!sessionsLoading && sessions?.length === 0 && (
                      <p className="text-muted fs-12 mb-0 py-2">No sessions found.</p>
                    )}
                    {!sessionsLoading && sessions?.length > 0 && (
                      <div className="table-responsive">
                        <table className="table table-bordered table-sm text-nowrap mb-0">
                          <thead>
                            <tr>
                              <th>#</th>
                              <th>Start</th>
                              <th>End</th>
                              <th>Duration</th>
                              <th>Download</th>
                              <th>Upload</th>
                              <th>IP</th>
                              <th>NAS</th>
                              <th>MAC</th>
                            </tr>
                          </thead>
                          <tbody>
                            {sessions.map((session, index) => {
                              const online =
                                !session.acctstoptime ||
                                session.acctstoptime === 'Online' ||
                                session.acctstoptime === 'Nil';
                              return (
                                <tr key={index} className={online ? 'table-success-transparent' : ''}>
                                  <td>{index + 1}</td>
                                  <td>{session.acctstarttime || '-'}</td>
                                  <td>
                                    {online ? (
                                      <span className="badge bg-success-transparent">Online</span>
                                    ) : (
                                      session.acctstoptime || '-'
                                    )}
                                  </td>
                                  <td>{session.duration || '-'}</td>
                                  <td className="text-success">{session.download || '-'}</td>
                                  <td className="text-danger">{session.upload || '-'}</td>
                                  <td>{session.framedipaddress || '-'}</td>
                                  <td>{session.nasipaddress || '-'}</td>
                                  <td>{session.callingstationid || '-'}</td>
                                </tr>
                              );
                            })}
                          </tbody>
                        </table>
                      </div>
                    )}
                  </div>
                )}
              </div>
            </div>
          </>
        )}
      </div>
    </div>
  );
}
