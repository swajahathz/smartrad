import { useCallback, useEffect, useState } from 'react';
import Modal from '../ui/Modal';
import { useAuth } from '../../context/AuthContext';
import {
  addAddon,
  cardRecharge,
  cardRechargeAddDays,
  cardRefund,
  deleteAddon,
  getActivityLogs,
  getAddons,
  getAuthLogs,
  getDataUsageSingle,
  getInvoiceList,
  getLedger,
  getRechargePreview,
  getSessions,
  updateExtras,
  updateLocation,
  uploadCnicBack,
  uploadCnicFront,
} from '../../services/subscriberInfoApi';
import { STORAGE_BASE_URL, formatCreatedAt, genTranId, readonlyStyle, toGb } from '../../utils/subscriberHelpers';

function FieldRow({ col = 'col-xl-6', prefix, value, label, editable = false, type = 'text', onChange, name }) {
  return (
    <div className={col}>
      <div className="input-group">
        {prefix}
        <input
          type={type}
          name={name}
          className="form-control"
          value={value ?? ''}
          readOnly={!editable}
          style={!editable ? readonlyStyle : undefined}
          onChange={editable && onChange ? (e) => onChange(name, e.target.value) : undefined}
        />
        <div className="input-group-text">{label}</div>
      </div>
    </div>
  );
}

function TableLoader({ loading, empty, colSpan }) {
  if (loading) {
    return (
      <tr>
        <td colSpan={colSpan} className="text-center py-4">
          <span className="spinner-border spinner-border-sm text-primary" />
        </td>
      </tr>
    );
  }
  if (empty) {
    return (
      <tr>
        <td colSpan={colSpan} className="text-center text-muted py-4">
          No records found
        </td>
      </tr>
    );
  }
  return null;
}

export function EditInfoTab({ sub, form, setForm, onSave, saving, onClearMac }) {
  const serviceName = sub.srvid?.srvname ?? '—';
  const ownerName = sub.owner?.managername ?? '—';

  return (
    <form
      onSubmit={(e) => {
        e.preventDefault();
        onSave();
      }}
    >
      <div className="card-body" style={{ padding: '10px' }}>
        <div className="row gy-4 mb-4">
          <FieldRow value={sub.username} label="Username" />
          <FieldRow value={serviceName} label="Service" />
          <FieldRow value={sub.staticIp ?? 'Not Assign.'} label="Static IP" />
          <FieldRow
            prefix={
              <button type="button" className="btn btn-danger-light btn-sm" onClick={onClearMac}>
                Clear Mac
              </button>
            }
            value={sub.macss ?? 'Not Set.'}
            label="Mac Address"
          />
          <FieldRow value={formatCreatedAt(sub.created_at)} label="Created On" />
          <FieldRow value={ownerName} label="Owner" />
          <FieldRow value={form.firstname} name="firstname" label="Firstname" editable onChange={setForm} />
          <FieldRow value={form.lastname} name="lastname" label="Lastname" editable onChange={setForm} />
          <FieldRow
            col="col-xl-12"
            prefix={<div className="input-group-text"><i className="ri-map-pin-user-fill" /></div>}
            value={form.address}
            name="address"
            label="Home Address"
            editable
            onChange={setForm}
          />
          <FieldRow
            col="col-xl-12"
            prefix={<div className="input-group-text"><i className="ri-map-pin-user-fill" /></div>}
            value={form.address2}
            name="address2"
            label="Office Address"
            editable
            onChange={setForm}
          />
          <FieldRow
            prefix={<div className="input-group-text"><i className="ri-smartphone-line" /></div>}
            value={form.mobile}
            name="mobile"
            label="Mobile"
            editable
            type="tel"
            onChange={setForm}
          />
          <FieldRow
            prefix={<div className="input-group-text"><i className="ri-whatsapp-line" /></div>}
            value={form.phone}
            name="phone"
            label="Whatsapp"
            editable
            type="tel"
            onChange={setForm}
          />
          <FieldRow
            prefix={<div className="input-group-text"><i className="ri-mail-line" /></div>}
            value={form.email}
            name="email"
            label="Email"
            editable
            onChange={setForm}
          />
          <FieldRow value={form.cnic} name="cnic" label="ID Card" editable onChange={setForm} />
          <div className="col-xl-6">
            <div className="input-group">
              <select
                className="form-control"
                value={form.main_type}
                onChange={(e) => setForm('main_type', e.target.value)}
              >
                <option value="residential">Residential</option>
                <option value="corporate">Corporate</option>
              </select>
              <div className="input-group-text">Main Type</div>
            </div>
          </div>
          <div className="col-xl-12">
            <label className="form-label">Description :</label>
            <textarea
              className="form-control"
              rows={2}
              value={form.remarks}
              onChange={(e) => setForm('remarks', e.target.value)}
            />
          </div>
        </div>
      </div>
      <div className="card-footer text-end pt-0">
        <button type="submit" className="btn btn-primary btn-wave" style={{ width: '100%' }} disabled={saving}>
          {saving ? 'Updating...' : 'Update'}
        </button>
      </div>
    </form>
  );
}

function ProField({ label, value, name, editable, type = 'text', onChange, icon, action }) {
  return (
    <div className="sip-field">
      <label className="sip-field-label">{label}</label>
      <div className={`sip-field-input-wrap ${editable ? 'is-editable' : ''}`}>
        {icon && <i className={`sip-field-icon ${icon}`} />}
        <input
          type={type}
          name={name}
          className="sip-field-input"
          value={value ?? ''}
          readOnly={!editable}
          onChange={editable && onChange ? (e) => onChange(name, e.target.value) : undefined}
        />
        {action}
      </div>
    </div>
  );
}

export function EditInfoTabPro({ sub, form, setForm, onSave, saving, onClearMac, hideAccountMeta = false }) {
  const serviceName = sub.srvid?.srvname ?? '—';
  const ownerName = sub.owner?.managername ?? '—';

  return (
    <form
      className="sip-edit-form"
      onSubmit={(e) => {
        e.preventDefault();
        onSave();
      }}
    >
      {!hideAccountMeta && (
        <div className="sip-form-section">
          <h4><i className="ri-shield-user-line" /> Account Details</h4>
          <div className="sip-form-grid">
            <ProField label="Username" value={sub.username} />
            <ProField label="Service" value={serviceName} />
            <ProField label="Static IP" value={sub.staticIp ?? 'Not Assigned'} />
            <ProField
              label="Mac Address"
              value={sub.macss ?? 'Not Set'}
              action={
                <button type="button" className="sip-field-action" onClick={onClearMac}>
                  Clear Mac
                </button>
              }
            />
            <ProField label="Created On" value={formatCreatedAt(sub.created_at)} />
            <ProField label="Owner" value={ownerName} />
          </div>
        </div>
      )}

      <div className="sip-form-section">
        <h4><i className="ri-user-line" /> Personal Info</h4>
        <div className="sip-form-grid">
          <ProField label="First Name" name="firstname" value={form.firstname} editable onChange={setForm} />
          <ProField label="Last Name" name="lastname" value={form.lastname} editable onChange={setForm} />
          <ProField label="Mobile" name="mobile" value={form.mobile} editable type="tel" onChange={setForm} icon="ri-smartphone-line" />
          <ProField label="Whatsapp" name="phone" value={form.phone} editable type="tel" onChange={setForm} icon="ri-whatsapp-line" />
          <ProField label="Email" name="email" value={form.email} editable onChange={setForm} icon="ri-mail-line" />
          <ProField label="ID Card" name="cnic" value={form.cnic} editable onChange={setForm} />
          <div className="sip-field">
            <label className="sip-field-label">Main Type</label>
            <div className="sip-field-input-wrap is-editable">
              <select
                className="sip-field-input"
                value={form.main_type}
                onChange={(e) => setForm('main_type', e.target.value)}
              >
                <option value="residential">Residential</option>
                <option value="corporate">Corporate</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <div className="sip-form-section">
        <h4><i className="ri-map-pin-line" /> Addresses</h4>
        <div className="sip-form-grid sip-form-grid-full">
          <ProField label="Home Address" name="address" value={form.address} editable onChange={setForm} icon="ri-home-4-line" />
          <ProField label="Office Address" name="address2" value={form.address2} editable onChange={setForm} icon="ri-building-line" />
        </div>
      </div>

      <div className="sip-form-section">
        <h4><i className="ri-file-text-line" /> Notes</h4>
        <div className="sip-field sip-field-full">
          <label className="sip-field-label">Description</label>
          <textarea
            className="sip-field-textarea"
            rows={3}
            value={form.remarks}
            onChange={(e) => setForm('remarks', e.target.value)}
          />
        </div>
      </div>

      <div className="sip-form-footer">
        <button type="submit" className="sip-submit-btn" disabled={saving}>
          {saving ? (
            <><span className="sip-btn-spinner" /> Updating...</>
          ) : (
            <><i className="ri-save-3-line" /> Save Changes</>
          )}
        </button>
      </div>
    </form>
  );
}

export function AddonsTab({ username, onMessage }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [form, setForm] = useState({ name: 'Static IP', addonPrice: '0.00', staticip: '' });
  const [submitting, setSubmitting] = useState(false);

  const load = useCallback(() => {
    setLoading(true);
    getAddons(username)
      .then(({ data }) => setRows(Array.isArray(data) ? data : []))
      .catch(() => setRows([]))
      .finally(() => setLoading(false));
  }, [username]);

  useEffect(() => { load(); }, [load]);

  const submit = async () => {
    setSubmitting(true);
    try {
      const { data } = await addAddon({ ...form, username, addonPrice: Number(form.addonPrice) });
      if (data.status === 1) {
        onMessage?.('success', data.message || 'Addon added');
        setShowModal(false);
        load();
      } else {
        onMessage?.('danger', data.message || 'Failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setSubmitting(false);
    }
  };

  const remove = async (id) => {
    if (!window.confirm('Delete this addon?')) return;
    try {
      const { data } = await deleteAddon(id);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
      load();
    } catch {
      onMessage?.('danger', 'Delete failed');
    }
  };

  return (
    <div style={{ padding: 5 }}>
      <button type="button" className="btn btn-primary-light btn-sm mb-3 w-100" onClick={() => setShowModal(true)}>
        Add Addon
      </button>
      <div className="table-responsive">
        <table className="table table-bordered text-nowrap w-100">
          <thead>
            <tr><th>#</th><th>Addon Name</th><th>Price</th><th>Action</th></tr>
          </thead>
          <tbody>
            <TableLoader loading={loading} empty={!loading && rows.length === 0} colSpan={4} />
            {rows.map((r, i) => (
              <tr key={r.id || i}>
                <td>{i + 1}</td>
                <td>{r.name}</td>
                <td>{r.addonPrice}</td>
                <td>
                  <button type="button" className="btn btn-danger btn-sm" onClick={() => remove(r.id)}>Delete</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {showModal && (
        <>
          <div className="modal fade show d-block" tabIndex="-1">
            <div className="modal-dialog">
              <div className="modal-content">
                <div className="modal-header">
                  <h6 className="modal-title">Create Addon</h6>
                  <button type="button" className="btn-close" onClick={() => setShowModal(false)} />
                </div>
                <div className="modal-body">
                  <div className="mb-2">
                    <label className="col-form-label">Username</label>
                    <input className="form-control form-control-sm" value={username} readOnly />
                  </div>
                  <div className="mb-2">
                    <label className="col-form-label">Addon type</label>
                    <input className="form-control form-control-sm" value={form.name} readOnly />
                  </div>
                  <div className="mb-2">
                    <label className="col-form-label">Price</label>
                    <input className="form-control form-control-sm" value={form.addonPrice}
                      onChange={(e) => setForm((f) => ({ ...f, addonPrice: e.target.value }))} />
                  </div>
                  <div className="mb-2">
                    <label className="col-form-label">IP Address</label>
                    <input className="form-control form-control-sm" placeholder="192.XXX.XXX.XXX"
                      value={form.staticip} onChange={(e) => setForm((f) => ({ ...f, staticip: e.target.value }))} />
                  </div>
                </div>
                <div className="modal-footer">
                  <button type="button" className="btn btn-secondary" onClick={() => setShowModal(false)}>Close</button>
                  <button type="button" className="btn btn-primary" onClick={submit} disabled={submitting}>
                    {submitting ? 'Saving...' : 'Submit'}
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div className="modal-backdrop fade show" onClick={() => setShowModal(false)} />
        </>
      )}
    </div>
  );
}

export function ExtrasTab({ sub, onMessage }) {
  const [discount, setDiscount] = useState(sub.discount ?? 0);
  const [extraCharges, setExtraCharges] = useState(sub.extra_charges ?? 0);
  const [saving, setSaving] = useState(false);

  const save = async () => {
    setSaving(true);
    try {
      const { data } = await updateExtras(sub.subscriber_id, { discount, extra_charges: extraCharges });
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Done');
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setSaving(false);
    }
  };

  return (
    <div style={{ padding: 10 }}>
      <div className="row gy-3">
        <div className="col-xl-6">
          <label className="form-label">Discount</label>
          <input type="number" className="form-control" value={discount} onChange={(e) => setDiscount(e.target.value)} />
        </div>
        <div className="col-xl-6">
          <label className="form-label">Extra Charges</label>
          <input type="number" className="form-control" value={extraCharges} onChange={(e) => setExtraCharges(e.target.value)} />
        </div>
      </div>
      <button type="button" className="btn btn-primary mt-3 w-100" onClick={save} disabled={saving}>
        {saving ? 'Saving...' : 'Update Extras'}
      </button>
    </div>
  );
}

export function DataUsageTab({ username }) {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    getDataUsageSingle(username)
      .then(({ data: d }) => setData(d))
      .catch(() => setData(null))
      .finally(() => setLoading(false));
  }, [username]);

  if (loading) return <div className="text-center py-5"><span className="spinner-border text-primary" /></div>;
  if (!data || data.message) return <p className="text-muted p-3">Data usage not found.</p>;

  const fields = [
    ['Today', toGb(data.today)],
    ['Yesterday', toGb(data.yesterday)],
    ['This Week', toGb(data.thisweak)],
    ['This Month', toGb(data.thismonth)],
    ['Last Month', toGb(data.lastmonth)],
    ['Allow', toGb(data.allow)],
  ];

  return (
    <div style={{ padding: 10 }}>
      <div className="row g-3">
        {fields.map(([label, val]) => (
          <div key={label} className="col-xl-4 col-md-6">
            <div className="card custom-card mb-0">
              <div className="card-body py-3">
                <p className="text-muted mb-1">{label}</p>
                <h5 className="mb-0">{val} GB</h5>
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

function RechargeInvoice({ preview, sub, tranId, onSubmit, submitting, daysSelect, onDaysChange, mode }) {
  if (!preview) return <div className="text-center py-4"><span className="spinner-border text-primary" /></div>;

  const perDay = preview.card_amount / 30;
  const days = mode === 'adddays' ? Number(daysSelect) : preview.days_added;
  const total = mode === 'adddays' ? perDay * days : preview.amount;

  return (
    <div className="card custom-card">
      {mode === 'adddays' && (
        <div className="card-header d-md-flex d-block align-items-center">
          <div className="h6 fw-semibold mb-0">Recharge Type : <span className="text-primary">Add Days</span></div>
          <div className="ms-auto mt-md-0 mt-2 d-flex">
            <label className="form-control mb-0">SELECT</label>
            <select className="form-control" value={daysSelect} onChange={(e) => onDaysChange(e.target.value)}>
              {Array.from({ length: 30 }, (_, i) => i + 1).map((d) => (
                <option key={d} value={d}>{d} Day{d > 1 ? 's' : ''}</option>
              ))}
            </select>
          </div>
        </div>
      )}
      <div className="card-body">
        <div className="row gy-3">
          <div className="col-xl-3"><p className="fw-semibold text-muted mb-1">Transaction ID :</p><p className="fs-15 mb-1">#{tranId}</p></div>
          <div className="col-xl-3"><p className="fw-semibold text-muted mb-1">Renew Date :</p><p className="fs-15 mb-1">{new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })}</p></div>
          <div className="col-xl-3"><p className="fw-semibold text-muted mb-1">Last Expire :</p><p className="fs-15 mb-1">{sub.expiration}</p></div>
          <div className="col-xl-3"><p className="fw-semibold text-muted mb-1">New Expire :</p><p className="fs-16 mb-1 fw-semibold">{preview.new_expiration}</p></div>
          <div className="col-xl-12">
            <div className="table-responsive">
              <table className="table nowrap text-nowrap border mt-2">
                <thead><tr><th>Type</th><th>DESCRIPTION</th><th>QUANTITY</th><th>TOTAL</th></tr></thead>
                <tbody>
                  <tr>
                    <td><div className="fw-semibold">{mode === 'adddays' ? 'Add Days' : 'Card Recharge'}</div></td>
                    <td><div className="text-muted">Service: {sub.srvid?.srvname}</div></td>
                    <td>{mode === 'adddays' ? days : 1}</td>
                    <td>{Number(total).toFixed(2)}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div className="card-footer text-end">
        <button type="button" className="btn btn-success" onClick={onSubmit} disabled={submitting}>
          {submitting ? 'Processing...' : 'Submit'}
        </button>
      </div>
    </div>
  );
}

export function RechargeTab({ sub, onMessage, onReload }) {
  const [preview, setPreview] = useState(null);
  const [tranId] = useState(() => genTranId());
  const [submitting, setSubmitting] = useState(false);
  const [done, setDone] = useState(false);

  useEffect(() => {
    getRechargePreview(sub.username).then(({ data }) => setPreview(data)).catch(() => setPreview(null));
  }, [sub.username]);

  const submit = async () => {
    setSubmitting(true);
    try {
      const { data } = await cardRecharge(sub.username, tranId);
      if (data.status === 1) {
        setDone(true);
        onMessage?.('success', data.msg || 'Recharge successful');
      } else {
        onMessage?.('danger', data.error || data.msg || 'Failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.error || 'Recharge failed');
    } finally {
      setSubmitting(false);
    }
  };

  if (done) {
    return (
      <div className="text-center py-5">
        <span className="avatar avatar-md avatar-rounded bg-success mb-3 d-inline-flex align-items-center justify-content-center" style={{ width: '5rem', height: '5rem' }}>
          <i className="bx bx-check text-white" style={{ fontSize: 30 }} />
        </span>
        <h5>Transaction Successful.</h5>
        <button type="button" className="btn btn-link" onClick={onReload}>Refresh page</button>
      </div>
    );
  }

  return (
    <div style={{ padding: 5 }}>
      <RechargeInvoice preview={preview} sub={sub} tranId={tranId} onSubmit={submit} submitting={submitting} mode="recharge" />
    </div>
  );
}

export function AddDaysTab({ sub, onMessage, onReload }) {
  const [preview, setPreview] = useState(null);
  const [days, setDays] = useState(1);
  const [tranId] = useState(() => genTranId());
  const [submitting, setSubmitting] = useState(false);
  const [done, setDone] = useState(false);

  useEffect(() => {
    getRechargePreview(sub.username).then(({ data }) => setPreview(data)).catch(() => setPreview(null));
  }, [sub.username]);

  const submit = async () => {
    setSubmitting(true);
    try {
      const { data } = await cardRechargeAddDays(sub.username, tranId, days);
      if (data.status === 1) {
        setDone(true);
        onMessage?.('success', data.msg || 'Days added');
      } else {
        onMessage?.('danger', data.error || data.msg || 'Failed');
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.error || 'Failed');
    } finally {
      setSubmitting(false);
    }
  };

  if (done) {
    return (
      <div className="text-center py-5">
        <h5>Transaction Successful.</h5>
        <button type="button" className="btn btn-link" onClick={onReload}>Refresh page</button>
      </div>
    );
  }

  return (
    <div style={{ padding: 5 }}>
      <RechargeInvoice preview={preview} sub={sub} tranId={tranId} onSubmit={submit} submitting={submitting}
        daysSelect={days} onDaysChange={setDays} mode="adddays" />
    </div>
  );
}

export function LedgerTab({ username }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    getLedger(username).then(({ data }) => setRows(Array.isArray(data) ? data : [])).catch(() => setRows([])).finally(() => setLoading(false));
  }, [username]);

  return (
    <div className="table-responsive" style={{ padding: 5 }}>
      <table className="table table-bordered text-nowrap w-100">
        <thead><tr><th>#</th><th>TranID</th><th>Particular</th><th>Debit</th><th>Credit</th><th>Balance</th></tr></thead>
        <tbody>
          <TableLoader loading={loading} empty={!loading && rows.length === 0} colSpan={6} />
          {rows.map((r, i) => (
            <tr key={r.tranId || i}>
              <td>{i + 1}</td><td>{r.tranId}</td><td>{r.particular}</td><td>{r.debit}</td><td>{r.credit}</td><td>{r.balance}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function getIsolationDiffMs(createdAt) {
  if (!createdAt) return 0;
  const created = new Date(String(createdAt).replace(' ', 'T'));
  if (Number.isNaN(created.getTime())) return 0;
  return created.getTime() + 24 * 60 * 60 * 1000 - Date.now();
}

function formatIsolationRemaining(createdAt) {
  const diffMs = getIsolationDiffMs(createdAt);
  if (diffMs <= 0) return '00h 00m';
  const hours = Math.floor(diffMs / (1000 * 60 * 60));
  const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
  return `${hours}h ${minutes}m`;
}

function invoiceIsRefundable(row) {
  if (Number(row.isolate) === 1) return false;
  return getIsolationDiffMs(row.commission_created_at) > 0;
}

function invoiceUsage(row) {
  const totalMB = Number(row.allowed || 0) + Number(row.extra || 0);
  const allowed = parseFloat((totalMB / 1024).toFixed(1));
  const usage = parseFloat((Number(row.usage || 0) / 1024).toFixed(1));
  const remaining = parseFloat((Number(row.remaining || 0) / 1024).toFixed(1));
  const usagePercent = allowed > 0 ? Math.min(100, Math.floor((usage / allowed) * 100)) : 0;
  return { allowed, usage, remaining, usagePercent };
}

function InvoiceCard({ row, index, isLatest, onRefund, tick, canRefund }) {
  void tick;
  const refundable = canRefund && invoiceIsRefundable(row);
  const { allowed, usage, remaining, usagePercent } = invoiceUsage(row);
  const amount = Number(row.ownerPrice ?? 0).toFixed(2);

  return (
    <article className={`invc ${refundable ? 'is-open' : 'is-used'} ${isLatest ? 'is-latest' : ''}`}>
      <div className="invc-rail" aria-hidden>
        <span className="invc-rail-num">{String(index + 1).padStart(2, '0')}</span>
      </div>

      <div className="invc-body">
        <div className="invc-main">
          <div className="invc-id">
            <strong>#{row.tranID}</strong>
            <em>{row.renewDate || '—'}</em>
          </div>

          <div className="invc-pkg">
            <span className="invc-pkg-name">{row.srvname || 'Service'}</span>
            {row.qty != null && <span className="invc-days">{row.qty}d</span>}
            <span className="invc-type">{row.invType || 'Invoice'}</span>
          </div>

          <div className="invc-expire">
            <strong className="is-old">{row.lastExpirationDate || '—'}</strong>
            <i className="ri-arrow-right-s-line" aria-hidden />
            <strong className="is-new">{row.newExpirationDate || '—'}</strong>
          </div>

          <div className="invc-usage" title={`${usage}/${allowed} GB · ${remaining} left`}>
            <div className="invc-usage-bar">
              <span style={{ width: `${usagePercent}%` }} />
            </div>
            <em>{usage}/{allowed} GB</em>
          </div>

          <div className="invc-amount">
            <strong>{amount}</strong>
            <span>PKR</span>
          </div>
        </div>
      </div>

      <aside className="invc-side">
        {!refundable ? (
          <span className="invc-used">Used</span>
        ) : (
          <>
            <button
              type="button"
              className="invc-refund"
              disabled={!isLatest}
              title={!isLatest ? 'Only the latest invoice can be refunded' : 'Refund this invoice'}
              onClick={() => onRefund(row)}
            >
              Refund
            </button>
            <span className="invc-timer">{formatIsolationRemaining(row.commission_created_at)}</span>
          </>
        )}
      </aside>
    </article>
  );
}

export function InvoicesTab({ username, onMessage }) {
  const { rolesId } = useAuth();
  const canRefund = Number(rolesId) === 2;
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [refundRow, setRefundRow] = useState(null);
  const [refunding, setRefunding] = useState(false);
  const [tick, setTick] = useState(0);

  const load = useCallback(() => {
    setLoading(true);
    getInvoiceList(username)
      .then(({ data }) => setRows(Array.isArray(data) ? data : []))
      .catch(() => setRows([]))
      .finally(() => setLoading(false));
  }, [username]);

  useEffect(() => { load(); }, [load]);

  useEffect(() => {
    const hasTimer = canRefund && rows.some(invoiceIsRefundable);
    if (!hasTimer) return undefined;
    const id = setInterval(() => setTick((t) => t + 1), 1000);
    return () => clearInterval(id);
  }, [rows, canRefund]);

  const refund = async () => {
    if (!refundRow?.tranID) return;
    setRefunding(true);
    try {
      const { data } = await cardRefund(username, refundRow.tranID);
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.msg || data.message || data.error || 'Done');
      if (data.status === 1) {
        setRefundRow(null);
        load();
      }
    } catch (err) {
      onMessage?.('danger', err.response?.data?.error || err.response?.data?.message || 'Refund failed');
    } finally {
      setRefunding(false);
    }
  };

  const lastIndex = rows.length - 1;
  const totalAmount = rows.reduce((sum, r) => sum + Number(r.ownerPrice || 0), 0);

  return (
    <div className="invc-wrap">
      <div className="invc-summary">
        <div>
          <em>Invoices</em>
          <strong>{loading ? '…' : rows.length}</strong>
        </div>
        <div>
          <em>Billed</em>
          <strong>PKR {totalAmount.toFixed(2)}</strong>
        </div>
      </div>

      {loading && (
        <div className="invc-empty">
          <span className="spinner-border spinner-border-sm text-primary" />
          Loading invoices…
        </div>
      )}

      {!loading && rows.length === 0 && (
        <div className="invc-empty">No invoices found for this subscriber.</div>
      )}

      {!loading && rows.length > 0 && (
        <div className="invc-list">
          {[...rows].reverse().map((r, revI) => {
            const i = rows.length - 1 - revI;
            return (
              <InvoiceCard
                key={r.tranID || i}
                row={r}
                index={i}
                isLatest={i === lastIndex}
                onRefund={setRefundRow}
                canRefund={canRefund}
                tick={tick}
              />
            );
          })}
        </div>
      )}

      {canRefund && refundRow && (
        <Modal
          show
          onClose={() => setRefundRow(null)}
          title="Refund Invoice"
          size="modal-md"
        >
          <div className="sid-inv-refund">
            <div className="sid-inv-refund-grid">
              <div>
                <span>Transaction ID</span>
                <strong>{refundRow.tranID}</strong>
              </div>
              <div>
                <span>Refund Date</span>
                <strong>{new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })}</strong>
              </div>
              <div>
                <span>Current Expire</span>
                <strong>{refundRow.newExpirationDate || '—'}</strong>
              </div>
              <div>
                <span>Revert To</span>
                <strong className="text-success">{refundRow.lastExpirationDate || '—'}</strong>
              </div>
            </div>
            <div className="sid-inv-refund-sum">
              <div>
                <em>Full Refund</em>
                <span>Service: {refundRow.srvname || '—'}</span>
              </div>
              <strong>{Number(refundRow.ownerPrice ?? 0).toFixed(2)}</strong>
            </div>
            <p className="sid-inv-refund-note">
              Full refund within isolation period. Wallet will be credited, expiry reverted, and invoice removed.
            </p>
            <div className="sid-inv-refund-actions">
              <button type="button" className="btn btn-secondary btn-sm" onClick={() => setRefundRow(null)}>Cancel</button>
              <button type="button" className="btn btn-success btn-sm" onClick={refund} disabled={refunding}>
                {refunding ? 'Processing…' : 'Refund Submit'}
              </button>
            </div>
          </div>
        </Modal>
      )}
    </div>
  );
}

export function DocumentsTab({ sub, onMessage }) {
  const [frontSrc, setFrontSrc] = useState(
    sub.cnicfront ? `${STORAGE_BASE_URL}/storage/${String(sub.cnicfront).replace(/^\//, '')}` : ''
  );
  const [backSrc, setBackSrc] = useState(
    sub.cnicback ? `${STORAGE_BASE_URL}/storage/${String(sub.cnicback).replace(/^\//, '')}` : ''
  );

  const upload = async (type, file) => {
    if (!file) return;
    try {
      const fn = type === 'front' ? uploadCnicFront : uploadCnicBack;
      const { data } = await fn(sub.username, file);
      if (data.status || data.image) {
        const url = data.image || `${STORAGE_BASE_URL}/storage/${data.path}`;
        if (type === 'front') setFrontSrc(url);
        else setBackSrc(url);
        onMessage?.('success', 'Uploaded');
      }
    } catch {
      onMessage?.('danger', 'Upload failed');
    }
  };

  return (
    <div className="row" style={{ padding: 5 }}>
      <div className="col-xl-6 mb-2">CNIC FRONT</div>
      <div className="col-xl-6 mb-2">CNIC BACK</div>
      <div className="col-xl-6 mb-4">
        <input type="file" className="form-control" accept="image/*" onChange={(e) => upload('front', e.target.files?.[0])} />
      </div>
      <div className="col-xl-6 mb-4">
        <input type="file" className="form-control" accept="image/*" onChange={(e) => upload('back', e.target.files?.[0])} />
      </div>
      <div className="col-xl-6">
        {frontSrc ? <img src={frontSrc} alt="CNIC Front" style={{ width: '100%' }} /> : <p className="text-muted">No image</p>}
      </div>
      <div className="col-xl-6">
        {backSrc ? <img src={backSrc} alt="CNIC Back" style={{ width: '100%' }} /> : <p className="text-muted">No image</p>}
      </div>
    </div>
  );
}

export function GeoTab({ sub, onMessage }) {
  const [lat, setLat] = useState(sub.latitude ?? '');
  const [lng, setLng] = useState(sub.longitude ?? '');
  const [saving, setSaving] = useState(false);

  const save = async () => {
    setSaving(true);
    try {
      const { data } = await updateLocation(sub.subscriber_id, { latitude: lat, longitude: lng });
      onMessage?.(data.status === 1 ? 'success' : 'danger', data.message || 'Saved');
    } catch (err) {
      onMessage?.('danger', err.response?.data?.message || 'Failed');
    } finally {
      setSaving(false);
    }
  };

  const myLocation = () => {
    navigator.geolocation?.getCurrentPosition((pos) => {
      setLat(pos.coords.latitude.toFixed(6));
      setLng(pos.coords.longitude.toFixed(6));
    });
  };

  const mapUrl = lat && lng
    ? `https://www.openstreetmap.org/export/embed.html?bbox=${Number(lng) - 0.01}%2C${Number(lat) - 0.01}%2C${Number(lng) + 0.01}%2C${Number(lat) + 0.01}&layer=mapnik&marker=${lat}%2C${lng}`
    : null;

  return (
    <div style={{ padding: 5 }}>
      <div className="row mb-3">
        <div className="col-md-6">
          <label className="form-label">Latitude</label>
          <input className="form-control" value={lat} onChange={(e) => setLat(e.target.value)} />
        </div>
        <div className="col-md-6">
          <label className="form-label">Longitude</label>
          <input className="form-control" value={lng} onChange={(e) => setLng(e.target.value)} />
        </div>
      </div>
      <button type="button" className="btn btn-outline-primary btn-sm mb-3 me-2" onClick={myLocation}>
        <i className="ri-crosshair-line me-1" /> My Location
      </button>
      {mapUrl && (
        <iframe title="map" src={mapUrl} style={{ width: '100%', height: 350, border: 0, borderRadius: 6 }} />
      )}
      <div className="text-end mt-3">
        <button type="button" className="btn btn-success" onClick={save} disabled={saving}>{saving ? 'Saving...' : 'Save Location'}</button>
      </div>
    </div>
  );
}

export function SessionsTab({ username }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    setLoading(true);
    getSessions(username, { start: 0, length: 50, draw: 1 })
      .then(({ data }) => setRows(data?.data ?? []))
      .catch(() => setRows([]))
      .finally(() => setLoading(false));
  }, [username]);

  return (
    <div className="sid-sess">
      <div className="table-responsive">
        <table className="table table-bordered text-nowrap w-100 sid-sess-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Start</th>
              <th>End</th>
              <th>Duration</th>
              <th>Download</th>
              <th>Upload</th>
              <th>IP</th>
              <th>VLAN</th>
              <th>NAS</th>
              <th>MAC</th>
            </tr>
          </thead>
          <tbody>
            <TableLoader loading={loading} empty={!loading && rows.length === 0} colSpan={10} />
            {rows.map((r, i) => (
              <tr key={`${r.acctstarttime}-${i}`}>
                <td>{i + 1}</td>
                <td>
                  <div className="sid-sess-time">
                    <strong>{r.acctstarttime || '—'}</strong>
                  </div>
                </td>
                <td>
                  <div className="sid-sess-time">
                    <strong className={r.acctstoptime ? '' : 'text-success'}>
                      {r.acctstoptime || 'Online'}
                    </strong>
                  </div>
                </td>
                <td><span className="sid-sess-pill">{r.duration || '—'}</span></td>
                <td className="text-success fw-semibold">{r.download || '—'}</td>
                <td className="text-primary fw-semibold">{r.upload || '—'}</td>
                <td><code className="sid-sess-code">{r.framedipaddress || '—'}</code></td>
                <td><span className="sid-sess-vlan">{r.nasportid || '—'}</span></td>
                <td><code className="sid-sess-code">{r.nasipaddress || '—'}</code></td>
                <td><code className="sid-sess-code">{r.callingstationid || '—'}</code></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}

export function LogsTab({ username }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);

  const load = useCallback(() => {
    getAuthLogs(username).then(({ data }) => setRows(Array.isArray(data) ? data : [])).catch(() => setRows([])).finally(() => setLoading(false));
  }, [username]);

  useEffect(() => {
    load();
    const t = setInterval(load, 3000);
    return () => clearInterval(t);
  }, [load]);

  return (
    <div className="table-responsive" style={{ padding: 5 }}>
      <table className="table table-bordered text-nowrap w-100">
        <thead><tr><th>Date</th><th>Reply</th><th>Type</th><th>NAS</th><th>MAC</th></tr></thead>
        <tbody>
          <TableLoader loading={loading && rows.length === 0} empty={!loading && rows.length === 0} colSpan={5} />
          {rows.map((r, i) => (
            <tr key={i}>
              <td>{r.authdate}</td><td>{r.reply}</td><td>{r.type}</td><td>{r.nas}</td><td>{r.mac}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export function ActivityTab({ username }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    getActivityLogs(username).then(({ data }) => setRows(Array.isArray(data) ? data : [])).catch(() => setRows([])).finally(() => setLoading(false));
  }, [username]);

  return (
    <div className="table-responsive" style={{ padding: 5 }}>
      <table className="table table-bordered text-nowrap w-100">
        <thead><tr><th>#</th><th>Action By</th><th>Particular</th><th>Date</th></tr></thead>
        <tbody>
          <TableLoader loading={loading} empty={!loading && rows.length === 0} colSpan={4} />
          {rows.map((r, i) => (
            <tr key={r.id || i}>
              <td>{i + 1}</td><td>{r.managername || r.actionBy}</td><td>{r.particular}</td><td>{r.created_at}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
