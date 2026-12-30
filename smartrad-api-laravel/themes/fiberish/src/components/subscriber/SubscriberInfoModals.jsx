import { useEffect, useState } from 'react';
import Modal from '../ui/Modal';
import {
  buyQuota,
  cardRecharge,
  changeExpire,
  changeOwner,
  changePassword,
  changeService,
  closeSession,
  enableSubscriber,
  getQuotaPackages,
  getRechargePreview,
  getUpgradePreview,
  kickSubscriber,
  resetQuota,
  submitUpgrade,
  syncSubscriber,
} from '../../services/subscriberInfoApi';
import { getAssignedServices, getManagerHierarchy } from '../../services/api';
import { genTranId, getOwnerRolesId } from '../../utils/subscriberHelpers';

export default function SubscriberInfoModals({
  sub,
  userId,
  rolesId,
  modals,
  setModals,
  tranId,
  onMessage,
  onReload,
  ownerServices,
  setOwnerServices,
  managerServices,
  setManagerServices,
}) {
  const close = (key) => setModals((m) => ({ ...m, [key]: false }));

  return (
    <>
      <ChangePasswordModal show={modals.password} onClose={() => close('password')} sub={sub} onMessage={onMessage} />
      <ChangeServiceModal
        show={modals.service}
        onClose={() => close('service')}
        sub={sub}
        userId={userId}
        rolesId={rolesId}
        services={managerServices}
        setServices={setManagerServices}
        onMessage={onMessage}
        onKick={() => sub.nas && kickSubscriber(sub.username, sub.nas)}
      />
      <UpgradeModal
        show={modals.upgrade}
        onClose={() => close('upgrade')}
        sub={sub}
        ownerServices={ownerServices}
        setOwnerServices={setOwnerServices}
        onMessage={onMessage}
        onReload={onReload}
      />
      <ChangeExpireModal show={modals.expire} onClose={() => close('expire')} sub={sub} onMessage={onMessage}
        onKick={() => sub.nas && kickSubscriber(sub.username, sub.nas)} />
      <ChangeOwnerModal show={modals.owner} onClose={() => close('owner')} sub={sub} onMessage={onMessage} onReload={onReload} />
      <BuyQuotaModal show={modals.buyQuota} onClose={() => close('buyQuota')} tranId={tranId} onMessage={onMessage} onReload={onReload} />
      <RechargeModal
        show={modals.recharge}
        onClose={() => close('recharge')}
        sub={sub}
        onMessage={onMessage}
        onReload={onReload}
      />
    </>
  );
}

function formatShortDate(value) {
  if (!value) return '—';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return String(value);
  return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}

function RechargeModal({ show, onClose, sub, onMessage, onReload }) {
  const [preview, setPreview] = useState(null);
  const [loadingPreview, setLoadingPreview] = useState(false);
  const [tranId, setTranId] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [done, setDone] = useState(false);
  const [showAmount, setShowAmount] = useState(false);

  useEffect(() => {
    if (!show || !sub?.username) return undefined;
    setDone(false);
    setShowAmount(false);
    setPreview(null);
    setTranId(genTranId());
    setLoadingPreview(true);
    let cancelled = false;
    getRechargePreview(sub.username)
      .then(({ data }) => {
        if (!cancelled) setPreview(data);
      })
      .catch(() => {
        if (!cancelled) setPreview(null);
      })
      .finally(() => {
        if (!cancelled) setLoadingPreview(false);
      });
    return () => {
      cancelled = true;
    };
  }, [show, sub?.username]);

  const submit = async () => {
    setSubmitting(true);
    try {
      const { data } = await cardRecharge(sub.username, tranId);
      if (data.status === 1) {
        setDone(true);
        onMessage?.('success', data.msg || 'Recharge successful');
        setTimeout(() => {
          onClose();
          onReload?.();
        }, 1200);
      } else {
        onMessage?.('danger', data.error || data.msg || 'Failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.error || 'Recharge failed');
    } finally {
      setSubmitting(false);
    }
  };

  const amount = preview?.amount != null ? Number(preview.amount).toFixed(2) : null;
  const days = preview?.days_added ?? null;
  const serviceName = sub?.srvid?.srvname || '—';

  return (
    <Modal
      show={show}
      onClose={onClose}
      hideHeader
      size="modal-dialog-centered modal-md"
      contentClassName="rcg-sheet"
      bodyClassName="p-0"
    >
      <div className="rcg">
        <button type="button" className="rcg-close" onClick={onClose} aria-label="Close">
          <i className="ri-close-line" />
        </button>

        {done ? (
          <div className="rcg-success">
            <div className="rcg-success-ring">
              <i className="ri-check-line" />
            </div>
            <h5>Recharge complete</h5>
            <p>Expiry updated · refreshing…</p>
          </div>
        ) : (
          <>
            <div className="rcg-head">
              <div className="rcg-badge">
                <i className="ri-wallet-3-line" />
              </div>
              <div>
                <h5>Card Recharge</h5>
                <p>
                  <strong>{sub?.username}</strong>
                  <span>·</span>
                  {serviceName}
                </p>
              </div>
            </div>

            {loadingPreview && (
              <div className="rcg-loading">
                <span className="spinner-border spinner-border-sm" />
                Loading preview…
              </div>
            )}

            {!loadingPreview && !preview && (
              <div className="rcg-error">Could not load recharge preview.</div>
            )}

            {!loadingPreview && preview && (
              <>
                <div className="rcg-amount">
                  <span className="rcg-currency">PKR</span>
                  <div className="rcg-amount-value">
                    <strong>{showAmount ? amount : '***'}</strong>
                    <button
                      type="button"
                      className="rcg-eye"
                      onClick={() => setShowAmount((v) => !v)}
                      aria-label={showAmount ? 'Hide amount' : 'Show amount'}
                      title={showAmount ? 'Hide amount' : 'Show amount'}
                    >
                      <i className={showAmount ? 'ri-eye-line' : 'ri-eye-off-line'} />
                    </button>
                  </div>
                  {days != null && (
                    <em>{days} day{Number(days) === 1 ? '' : 's'} added</em>
                  )}
                </div>

                <div className="rcg-path">
                  <div className="rcg-path-node">
                    <span>Current expire</span>
                    <strong>{formatShortDate(sub?.expiration)}</strong>
                  </div>
                  <div className="rcg-path-arrow" aria-hidden>
                    <i className="ri-arrow-right-line" />
                  </div>
                  <div className="rcg-path-node rcg-path-node-new">
                    <span>New expire</span>
                    <strong>{formatShortDate(preview.new_expiration)}</strong>
                  </div>
                </div>

                <div className="rcg-meta">
                  <div>
                    <span>Txn ID</span>
                    <strong>#{tranId}</strong>
                  </div>
                  <div>
                    <span>Renew date</span>
                    <strong>{formatShortDate(new Date())}</strong>
                  </div>
                </div>

                <button
                  type="button"
                  className="rcg-submit"
                  onClick={submit}
                  disabled={submitting}
                >
                  {submitting ? (
                    <>
                      <span className="spinner-border spinner-border-sm" />
                      Processing…
                    </>
                  ) : (
                    <>
                      <i className="ri-flashlight-line" />
                      Confirm Recharge
                    </>
                  )}
                </button>
              </>
            )}
          </>
        )}
      </div>
    </Modal>
  );
}

export function useSubscriberActions({ sub, tranId, onMessage, onReload, setSub }) {
  const [busy, setBusy] = useState('');

  const sync = async () => {
    setBusy('sync');
    try {
      const { data } = await syncSubscriber(sub.username);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      onReload?.();
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Sync failed');
    } finally {
      setBusy('');
    }
  };

  const closeSessionAction = async () => {
    if (!window.confirm('Close active session?')) return;
    setBusy('session');
    try {
      const { data } = await closeSession(sub.username);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || data.msg || 'Done');
      onReload?.();
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setBusy('');
    }
  };

  const resetQuotaAction = async () => {
    if (!tranId) {
      onMessage?.('danger', 'No active quota transaction found');
      return;
    }
    if (!window.confirm('Reset quota for this user?')) return;
    setBusy('quota');
    try {
      const { data } = await resetQuota(tranId);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      onReload?.();
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setBusy('');
    }
  };

  const kick = async () => {
    if (!sub?.nas) return;
    setBusy('kick');
    try {
      await kickSubscriber(sub.username, sub.nas);
      onReload?.();
    } finally {
      setBusy('');
    }
  };

  const toggleEnable = async (checked) => {
    setBusy('enable');
    try {
      const { data } = await enableSubscriber(sub.subscriber_id, checked ? 1 : 0);
      if (data.status === 1) {
        setSub?.((s) => ({ ...s, subscriber_enable: checked ? 1 : 0 }));
        onMessage?.('success', data.message || 'Updated');
        setTimeout(() => kick(), 2000);
      } else {
        onMessage?.('danger', data.message || 'Failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setBusy('');
    }
  };

  return { busy, sync, closeSessionAction, resetQuotaAction, kick, toggleEnable };
}

function ChangePasswordModal({ show, onClose, sub, onMessage }) {
  const [password, setPassword] = useState(sub?.password ?? '');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (show) setPassword(sub?.password ?? '');
  }, [show, sub?.password]);

  const submit = async () => {
    setLoading(true);
    try {
      const { data } = await changePassword(sub.subscriber_id, password);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      if (data.status === 1) onClose();
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Modal show={show} onClose={onClose} title="Change Password" size="modal-sm">
      <div className="input-group mb-3">
        <div className="input-group-text"><i className="ri-lock-password-line" /></div>
        <input type="text" className="form-control" value={password} onChange={(e) => setPassword(e.target.value)} />
      </div>
      <div className="d-grid gap-2">
        <button type="button" className="btn btn-primary btn-sm" onClick={submit} disabled={loading}>
          {loading ? 'Loading...' : 'Change'}
        </button>
      </div>
    </Modal>
  );
}

function ChangeServiceModal({ show, onClose, sub, userId, rolesId, services, setServices, onMessage, onKick }) {
  const [srvid, setSrvid] = useState('');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (!show || !userId || !rolesId) return;
    if (services.length) return;
    getAssignedServices(userId, rolesId).then(({ data }) => {
      setServices(Array.isArray(data) ? data : []);
    });
  }, [show, userId, rolesId, services.length, setServices]);

  const options = services
    .map((item) => ({
      id: item.srvid ?? item.service?.srvid,
      name: item.service?.srvname ?? item.srvname ?? item.srvid,
    }))
    .filter((o) => o.id && String(o.id) !== String(sub.srvid?.srvid));

  const submit = async () => {
    if (!srvid) return;
    setLoading(true);
    try {
      const { data } = await changeService(sub.subscriber_id, srvid);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      if (data.status === 1) {
        onClose();
        onKick?.();
        window.location.reload();
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Modal show={show} onClose={onClose} title="Change Service" size="modal-sm">
      <select className="form-control mb-3" value={srvid} onChange={(e) => setSrvid(e.target.value)}>
        <option value="">{sub.srvid?.srvname} (current)</option>
        {options.map((o) => (
          <option key={o.id} value={o.id}>{o.name}</option>
        ))}
      </select>
      <div className="d-grid gap-2">
        <button type="button" className="btn btn-primary btn-sm" onClick={submit} disabled={loading || !srvid}>
          {loading ? 'Loading...' : 'Change'}
        </button>
      </div>
    </Modal>
  );
}

function UpgradeModal({ show, onClose, sub, ownerServices, setOwnerServices, onMessage, onReload }) {
  const [srvid, setSrvid] = useState('');
  const [preview, setPreview] = useState(null);
  const [loading, setLoading] = useState(false);
  const [previewLoading, setPreviewLoading] = useState(false);
  const [err, setErr] = useState('');

  useEffect(() => {
    if (!show || ownerServices.length) return;
    const ownerRolesId = getOwnerRolesId(sub);
    getAssignedServices(sub.owner_id, ownerRolesId).then(({ data }) => {
      setOwnerServices(Array.isArray(data) ? data : []);
    });
  }, [show, sub, ownerServices.length, setOwnerServices]);

  useEffect(() => {
    if (!show || !srvid) {
      setPreview(null);
      return;
    }
    setPreviewLoading(true);
    setErr('');
    getUpgradePreview(sub.username, srvid)
      .then(({ data }) => {
        if (data.eligible === false) setErr(data.message || 'Not eligible');
        else setPreview(data);
      })
      .catch((e) => setErr(e.response?.data?.message || 'Preview failed'))
      .finally(() => setPreviewLoading(false));
  }, [show, srvid, sub.username]);

  const cardHint = Number(sub.card_amount ?? 0);
  const currentSrv = Number(sub.srvid?.srvid ?? 0);
  const options = ownerServices
    .filter((item) => {
      const sid = Number(item.srvid ?? item.service?.srvid);
      const pt = Number(item.total ?? item.totalPrice ?? 0);
      return sid && sid !== currentSrv && pt > cardHint;
    })
    .map((item) => ({
      id: item.srvid ?? item.service?.srvid,
      name: item.service?.srvname ?? item.srvid,
      price: item.total ?? item.totalPrice,
    }));

  const submit = async () => {
    setLoading(true);
    try {
      const { data } = await submitUpgrade(sub.username, srvid);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      if (data.status === 1) {
        onClose();
        onReload?.();
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Modal show={show} onClose={onClose} title="Upgrade package (preview)" size="modal-dialog-scrollable">
      <p className="text-muted fs-12 mb-2">Higher packages only. Extra amount is for days left until expiry.</p>
      <label className="form-label">Upgrade to</label>
      <select className="form-select mb-3" value={srvid} onChange={(e) => setSrvid(e.target.value)}>
        <option value="">— Select service —</option>
        {options.map((o) => (
          <option key={o.id} value={o.id}>{o.name} — {Number(o.price).toFixed(2)}</option>
        ))}
      </select>
      {previewLoading && <p className="text-muted fs-12">Calculating…</p>}
      {err && <div className="alert alert-warning py-2 px-2 fs-12">{err}</div>}
      {preview && (
        <div className="fs-13">
          <div className="mb-1">Days left: <strong>{preview.remaining_days ?? '—'}</strong></div>
          <div className="mb-1">Current period: <strong>{preview.sum_owner_price}</strong> / <strong>{preview.sum_qty}</strong> days</div>
          <div className="mb-1">Current value for remaining days: <strong>{preview.old_remaining_value}</strong></div>
          <div className="mb-1">Upgrade value for remaining days: <strong>{preview.new_remaining_value}</strong></div>
          <hr className="my-2" />
          <div className="fw-semibold">Extra payment: <span className="text-success">{preview.extra_payment}</span></div>
          <div className="d-grid gap-2 mt-3">
            <button type="button" className="btn btn-success btn-sm" onClick={submit} disabled={loading}>
              {loading ? 'Processing...' : 'Upgrade & Pay'}
            </button>
          </div>
        </div>
      )}
    </Modal>
  );
}

function ChangeExpireModal({ show, onClose, sub, onMessage, onKick }) {
  const [expiration, setExpiration] = useState('');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (show && sub?.expiration) {
      const d = new Date(sub.expiration);
      if (!Number.isNaN(d.getTime())) {
        setExpiration(d.toISOString().slice(0, 16));
      }
    }
  }, [show, sub?.expiration]);

  const submit = async () => {
    setLoading(true);
    try {
      const { data } = await changeExpire(sub.subscriber_id, expiration.replace('T', ' '));
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      if (data.status === 1) {
        onClose();
        onKick?.();
        window.location.reload();
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Modal show={show} onClose={onClose} title="Change Expire" size="modal-sm">
      <input type="datetime-local" className="form-control mb-3" value={expiration} onChange={(e) => setExpiration(e.target.value)} />
      <div className="d-grid gap-2">
        <button type="button" className="btn btn-primary btn-sm" onClick={submit} disabled={loading}>
          {loading ? 'Loading...' : 'Update'}
        </button>
      </div>
    </Modal>
  );
}

function ChangeOwnerModal({ show, onClose, sub, onMessage, onReload }) {
  const [owners, setOwners] = useState([]);
  const [ownerId, setOwnerId] = useState('');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (!show) return;
    getManagerHierarchy().then(({ data }) => setOwners(Array.isArray(data) ? data : []));
  }, [show]);

  const submit = async () => {
    if (!ownerId) return;
    setLoading(true);
    try {
      const { data } = await changeOwner(sub.subscriber_id, ownerId);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      if (data.status === 1) {
        onClose();
        onReload?.();
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Modal show={show} onClose={onClose} title="Change Owner" size="modal-sm">
      <label className="mb-2">Select owner</label>
      <select className="form-select mb-3" value={ownerId} onChange={(e) => setOwnerId(e.target.value)}>
        <option value="">Select...</option>
        {owners.map((o) => (
          <option key={o.user_id} value={o.user_id}>{o.managername}</option>
        ))}
      </select>
      <div className="d-grid gap-2">
        <button type="button" className="btn btn-primary btn-sm" onClick={submit} disabled={loading || !ownerId}>
          {loading ? 'Loading...' : 'Change'}
        </button>
      </div>
    </Modal>
  );
}

function BuyQuotaModal({ show, onClose, tranId, onMessage, onReload }) {
  const [packages, setPackages] = useState([]);
  const [selected, setSelected] = useState('');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (!show) return;
    getQuotaPackages().then(({ data }) => setPackages(Array.isArray(data) ? data : []));
  }, [show]);

  const submit = async () => {
    if (!selected || !tranId) return;
    setLoading(true);
    try {
      const { data } = await buyQuota(selected, tranId);
      onMessage?.(data.status === 0 ? 'success' : 'warning', data.msg || 'Done');
      onClose();
      onReload?.();
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Modal show={show} onClose={onClose} title="Buy Data" size="modal-sm">
      <p className="fs-12 text-muted">Data will be added in active invoice.</p>
      <label className="mb-2">Select Data Package</label>
      <select className="form-select mb-3" value={selected} onChange={(e) => setSelected(e.target.value)}>
        <option value="">Select...</option>
        {packages.map((p) => (
          <option key={p.qouta_id ?? p.id} value={p.qouta_id ?? p.id}>{p.name} — {p.price}</option>
        ))}
      </select>
      <div className="d-grid gap-2">
        <button type="button" className="btn btn-primary btn-sm" onClick={submit} disabled={loading || !selected}>
          {loading ? 'Loading...' : 'Buy'}
        </button>
      </div>
    </Modal>
  );
}
