import { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import {
  createSubscriber,
  getAssignedServices,
  getManagerHierarchy,
} from '../services/api';
import { normalizeManagerPermission } from '../utils/subscriberPermissions';

const INITIAL = {
  username: '',
  password: '',
  firstname: '',
  lastname: '',
  address: '',
  address2: '',
  mobile: '',
  phone: '',
  email: '@',
  cnic: '',
  srvid: '',
  main_type: 'residential',
  remarks: '',
  owner_id: '',
};

function Field({
  label,
  icon,
  name,
  value,
  onChange,
  type = 'text',
  required,
  placeholder,
  full,
}) {
  return (
    <label className={`sua-field ${full ? 'is-full' : ''}`}>
      <span>{label}{required ? ' *' : ''}</span>
      <div className="sua-input">
        {icon && <i className={icon} />}
        <input
          type={type}
          name={name}
          value={value}
          required={required}
          placeholder={placeholder}
          onChange={(e) => onChange(name, e.target.value)}
        />
      </div>
    </label>
  );
}

export default function SubscriberAdd() {
  const navigate = useNavigate();
  const { user, rolesId, permissions, hrmPerm } = useAuth();
  const userId = user?.id;
  const isHrm = localStorage.getItem('login_type') === 'HRM';
  const mgrPerm = normalizeManagerPermission(permissions);
  const canAdd = Number(mgrPerm?.perm_addsubs) === 1
    && (!isHrm || hrmPerm == null || Number(hrmPerm?.perm_cr_subs) === 1);

  const [form, setForm] = useState(INITIAL);
  const [services, setServices] = useState([]);
  const [owners, setOwners] = useState([]);
  const [loadingMeta, setLoadingMeta] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [toast, setToast] = useState(null);
  const [error, setError] = useState('');

  const setField = (name, value) => setForm((f) => ({ ...f, [name]: value }));

  useEffect(() => {
    if (!toast) return undefined;
    const t = setTimeout(() => setToast(null), 3500);
    return () => clearTimeout(t);
  }, [toast]);

  useEffect(() => {
    if (!userId || !rolesId) return undefined;
    let cancelled = false;
    setLoadingMeta(true);

    const jobs = [getAssignedServices(userId, rolesId)];
    if (isHrm) jobs.push(getManagerHierarchy(false));

    Promise.all(jobs)
      .then(([svcRes, ownerRes]) => {
        if (cancelled) return;
        const list = Array.isArray(svcRes.data) ? svcRes.data : [];
        setServices(list);
        if (ownerRes) {
          setOwners(Array.isArray(ownerRes.data) ? ownerRes.data : []);
        }
      })
      .catch(() => {
        if (!cancelled) {
          setServices([]);
          setOwners([]);
        }
      })
      .finally(() => {
        if (!cancelled) setLoadingMeta(false);
      });

    return () => {
      cancelled = true;
    };
  }, [userId, rolesId, isHrm]);

  const showMessage = (type, message) => setToast({ type, message });

  const onSubmit = async (e) => {
    e.preventDefault();
    setError('');

    if (!canAdd) {
      setError("You don't have permission to create user");
      return;
    }
    if (isHrm && !form.owner_id) {
      setError('Please select an owner before creating subscriber.');
      return;
    }
    if (!form.srvid) {
      setError('Please select a service package.');
      return;
    }

    const payload = {
      username: form.username.trim(),
      password: form.password,
      firstname: form.firstname.trim(),
      lastname: form.lastname.trim(),
      address: form.address.trim(),
      address2: form.address2.trim(),
      mobile: String(form.mobile).trim(),
      phone: String(form.phone).trim(),
      email: form.email.trim() || '@',
      cnic: form.cnic.trim(),
      srvid: Number(form.srvid),
      main_type: form.main_type || 'residential',
      remarks: form.remarks.trim(),
    };

    if (isHrm) {
      payload.owner_id = Number(form.owner_id);
    }

    setSubmitting(true);
    try {
      const { data } = await createSubscriber(payload);
      if (data.status === 1) {
        showMessage('success', data.message || 'Subscriber added');
        const uname = data.subscriber?.username || payload.username;
        setTimeout(() => navigate(`/subscriber_info/${encodeURIComponent(uname)}`), 900);
      } else {
        setError(data.message || data.error || 'Could not create subscriber');
        showMessage('danger', data.message || data.error || 'Failed');
      }
    } catch (err) {
      const msg = err.response?.data?.message
        || err.response?.data?.error
        || (err.response?.data?.errors && Object.values(err.response.data.errors).flat()[0])
        || 'Create failed';
      setError(String(msg));
      showMessage('danger', String(msg));
    } finally {
      setSubmitting(false);
    }
  };

  if (!canAdd && !loadingMeta) {
    return (
      <div className="sua-page">
        <div className="sua-denied">
          <i className="ri-lock-2-line" />
          <h2>Permission required</h2>
          <p>You don&apos;t have permission to create users.</p>
          <Link to="/subscriber" className="sua-back">Back to Users</Link>
        </div>
      </div>
    );
  }

  return (
    <div className="sua-page">
      {toast && (
        <div className={`sua-toast is-${toast.type}`}>
          {toast.message}
        </div>
      )}

      <header className="sua-head">
        <div>
          <nav className="sua-crumb">
            <Link to="/subscriber">Users</Link>
            <span>/</span>
            <strong>Add User</strong>
          </nav>
          <h1>Create Subscriber</h1>
          <p>Fill details to add a new user on your network.</p>
        </div>
        <Link to="/subscriber" className="sua-ghost">
          <i className="ri-arrow-left-line" /> All Users
        </Link>
      </header>

      <div className="sua-grid">
        <form className="sua-card sua-form" onSubmit={onSubmit}>
          {error && <div className="sua-error">{error}</div>}

          <section>
            <h3><i className="ri-shield-keyhole-line" /> Account</h3>
            <div className="sua-fields">
              <Field
                label="Username"
                icon="ri-user-line"
                name="username"
                value={form.username}
                onChange={setField}
                required
                placeholder="unique username"
              />
              <Field
                label="Password"
                icon="ri-lock-line"
                name="password"
                type="password"
                value={form.password}
                onChange={setField}
                required
                placeholder="password"
              />
              <Field
                label="First name"
                name="firstname"
                value={form.firstname}
                onChange={setField}
                required
                placeholder="First name"
              />
              <Field
                label="Last name"
                name="lastname"
                value={form.lastname}
                onChange={setField}
                required
                placeholder="Last name"
              />
            </div>
          </section>

          <section>
            <h3><i className="ri-map-pin-user-line" /> Contact</h3>
            <div className="sua-fields">
              <Field
                label="Home address"
                icon="ri-home-4-line"
                name="address"
                value={form.address}
                onChange={setField}
                required
                placeholder="Home address"
                full
              />
              <Field
                label="Office address"
                icon="ri-building-line"
                name="address2"
                value={form.address2}
                onChange={setField}
                required
                placeholder="Office address"
                full
              />
              <Field
                label="Mobile"
                icon="ri-smartphone-line"
                name="mobile"
                type="tel"
                value={form.mobile}
                onChange={setField}
                required
                placeholder="03XX XXXXXXX"
              />
              <Field
                label="WhatsApp"
                icon="ri-whatsapp-line"
                name="phone"
                type="tel"
                value={form.phone}
                onChange={setField}
                required
                placeholder="03XX XXXXXXX"
              />
              <Field
                label="Email"
                icon="ri-mail-line"
                name="email"
                value={form.email}
                onChange={setField}
                placeholder="email@domain.com"
              />
              <Field
                label="ID Card"
                icon="ri-bank-card-line"
                name="cnic"
                value={form.cnic}
                onChange={setField}
                required
                placeholder="CNIC / ID number"
              />
            </div>
          </section>

          <section>
            <h3><i className="ri-box-3-line" /> Package</h3>
            <div className="sua-fields">
              {isHrm && (
                <label className="sua-field is-full">
                  <span>Owner *</span>
                  <div className="sua-input">
                    <i className="ri-user-shared-line" />
                    <select
                      value={form.owner_id}
                      required
                      onChange={(e) => setField('owner_id', e.target.value)}
                    >
                      <option value="">Select Owner</option>
                      {owners.map((o) => (
                        <option key={o.user_id} value={o.user_id}>
                          {o.managername} | {o.actype}
                        </option>
                      ))}
                    </select>
                  </div>
                </label>
              )}

              <label className="sua-field">
                <span>Service *</span>
                <div className="sua-input">
                  <i className="ri-wifi-line" />
                  <select
                    value={form.srvid}
                    required
                    disabled={loadingMeta}
                    onChange={(e) => setField('srvid', e.target.value)}
                  >
                    <option value="">Select Service</option>
                    {services.map((s) => (
                      <option key={s.srvid} value={s.srvid}>
                        {s.service?.srvname || s.srvname || s.srvid}
                      </option>
                    ))}
                  </select>
                </div>
              </label>

              <label className="sua-field">
                <span>Main type</span>
                <div className="sua-input">
                  <i className="ri-building-2-line" />
                  <select
                    value={form.main_type}
                    onChange={(e) => setField('main_type', e.target.value)}
                  >
                    <option value="residential">Residential</option>
                    <option value="corporate">Corporate</option>
                  </select>
                </div>
              </label>

              <label className="sua-field is-full">
                <span>Remarks</span>
                <textarea
                  rows={3}
                  value={form.remarks}
                  placeholder="Optional notes…"
                  onChange={(e) => setField('remarks', e.target.value)}
                />
              </label>
            </div>
          </section>

          <footer className="sua-actions">
            <button type="button" className="sua-ghost" onClick={() => setForm(INITIAL)} disabled={submitting}>
              Reset
            </button>
            <button type="submit" className="sua-submit" disabled={submitting || loadingMeta}>
              {submitting ? (
                <>
                  <span className="spinner-border spinner-border-sm" />
                  Creating…
                </>
              ) : (
                <>
                  <i className="ri-user-add-line" />
                  Create Subscriber
                </>
              )}
            </button>
          </footer>
        </form>
      </div>
    </div>
  );
}
