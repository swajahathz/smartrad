import { useEffect, useState } from 'react';
import { Link, Navigate, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { registerManager } from '../services/api';
import { normalizeManagerPermission } from '../utils/subscriberPermissions';
import { defaultManagerSlug } from './ManagerList';
import '../styles/subscriber-add.css';

const CREATE_TYPE = {
  1: 'Admin',
  2: 'Franchise',
  3: 'Dealer',
  4: 'SubDealer',
  5: 'JuniorDealer',
};

const INITIAL = {
  name: '',
  password: '',
  firstname: '',
  lastname: '',
  address: '',
  mobile: '',
  phone: '',
  email: '',
  cnic: '',
  remarks: '',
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
  readOnly,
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
          readOnly={readOnly}
          onChange={(e) => onChange(name, e.target.value)}
        />
      </div>
    </label>
  );
}

export default function ManagerAdd() {
  const navigate = useNavigate();
  const { user, details, rolesId, permissions, hrmPerm, canCreateJunior } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const userName = user?.name || manager?.managername || '';
  const role = Number(rolesId);
  const createLabel = CREATE_TYPE[role] || 'Manager';
  const mgrPerm = normalizeManagerPermission(permissions);
  const isHrm = localStorage.getItem('login_type') === 'HRM';
  const hrmCanAdd = !isHrm || hrmPerm == null || Number(hrmPerm?.perm_mng_add) === 1;
  const canAdd = hrmCanAdd && (
    (role === 5 && canCreateJunior) || Number(mgrPerm?.perm_addmanager) === 1
  );
  const blocked = role === 6 || (role === 5 && !canCreateJunior);

  const [form, setForm] = useState(INITIAL);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');
  const [toast, setToast] = useState(null);

  const setField = (name, value) => setForm((f) => ({ ...f, [name]: value }));

  useEffect(() => {
    if (!toast) return undefined;
    const t = setTimeout(() => setToast(null), 3500);
    return () => clearTimeout(t);
  }, [toast]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!canAdd) {
      setError("You don't have permission to add managers.");
      return;
    }
    setSubmitting(true);
    setError('');
    try {
      const { data } = await registerManager({
        user_id: userId,
        user_name: userName,
        roles_id: role,
        name: form.name.trim(),
        password: form.password,
        password_confirmation: form.password,
        firstname: form.firstname.trim(),
        lastname: form.lastname.trim(),
        address: form.address.trim(),
        mobile: form.mobile.trim(),
        phone: form.phone.trim(),
        email: form.email.trim(),
        cnic: form.cnic.trim(),
        remarks: form.remarks.trim(),
      });

      if (data?.status === 1) {
        setToast({ type: 'success', text: data.message || 'Manager Added.' });
        setForm(INITIAL);
        window.setTimeout(() => navigate(`/manager/${defaultManagerSlug(role, canCreateJunior)}`), 1200);
      } else if (data?.status === 3 && data.errors) {
        const msg = Object.values(data.errors).flat().join(' ');
        setError(msg || 'Validation failed');
        setToast({ type: 'danger', text: msg || 'Validation Error' });
      } else if (data?.status === 4) {
        setError(data.message || 'Permission denied');
        setToast({ type: 'danger', text: data.message || 'Permission denied' });
      } else {
        setError(data?.message || 'Failed to create manager');
      }
    } catch (err) {
      const body = err.response?.data;
      if (body?.errors) {
        const msg = Object.values(body.errors).flat().join(' ');
        setError(msg);
      } else {
        setError(body?.message || 'Failed to create manager');
      }
    } finally {
      setSubmitting(false);
    }
  };

  if (blocked) {
    return <Navigate to="/dashboard" replace />;
  }

  return (
    <div className="sua-page is-manager-add">
      {toast && (
        <div className={`sua-toast is-${toast.type}`}>{toast.text}</div>
      )}

      <div className="sua-head">
        <div>
          <h1>Create Manager</h1>
          <p>Create a new {createLabel} under your account</p>
        </div>
        <nav className="sua-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <Link to="/manager">Managers</Link>
          <span>/</span>
          <strong>Create Manager</strong>
        </nav>
      </div>

      <div className="sua-grid is-single">
        <form className="sua-card sua-form" onSubmit={handleSubmit}>
          <section>
            <h3>Create New Manager</h3>
            {error && <div className="sua-error">{error}</div>}
            {!canAdd && (
              <div className="sua-error">
                You don&apos;t have permission to create managers.
              </div>
            )}

            <div className="sua-fields">
              <Field
                label="Type"
                icon="bx bx-badge"
                name="type"
                value={createLabel}
                onChange={() => {}}
                readOnly
                full
              />
              <Field
                label="Managername"
                icon="bx bx-user"
                name="name"
                value={form.name}
                onChange={setField}
                required
                placeholder="Type unique username"
              />
              <Field
                label="Password"
                icon="bx bx-lock-alt"
                name="password"
                value={form.password}
                onChange={setField}
                type="password"
                required
                placeholder="Min 8 characters"
              />
              <Field
                label="Firstname"
                icon="bx bx-id-card"
                name="firstname"
                value={form.firstname}
                onChange={setField}
                required
                placeholder="Type firstname"
              />
              <Field
                label="Lastname"
                icon="bx bx-id-card"
                name="lastname"
                value={form.lastname}
                onChange={setField}
                required
                placeholder="Type lastname"
              />
              <Field
                label="Address"
                icon="bx bx-map"
                name="address"
                value={form.address}
                onChange={setField}
                required
                placeholder="Type address"
                full
              />
              <Field
                label="Mobile"
                icon="bx bx-mobile"
                name="mobile"
                value={form.mobile}
                onChange={setField}
                type="tel"
                required
                placeholder="9X XXX XXXXXXX"
              />
              <Field
                label="Whatsapp"
                icon="bx bxl-whatsapp"
                name="phone"
                value={form.phone}
                onChange={setField}
                type="tel"
                required
                placeholder="9X XXX XXXXXXX"
              />
              <Field
                label="Email"
                icon="bx bx-envelope"
                name="email"
                value={form.email}
                onChange={setField}
                type="email"
                required
                placeholder="abc@gmail.com"
              />
              <Field
                label="ID Card"
                icon="bx bx-credit-card"
                name="cnic"
                value={form.cnic}
                onChange={setField}
                required
                placeholder="Type national id card #"
              />
              <label className="sua-field is-full">
                <span>Description</span>
                <textarea
                  name="remarks"
                  rows={4}
                  value={form.remarks}
                  placeholder="Optional remarks"
                  onChange={(e) => setField('remarks', e.target.value)}
                />
              </label>
            </div>
          </section>

          <div className="sua-actions">
            <Link to="/manager" className="sua-ghost">Cancel</Link>
            {canAdd && (
              <button type="submit" className="sua-submit" disabled={submitting}>
                {submitting ? (
                  <>
                    <span className="sz-users-spinner" /> Creating…
                  </>
                ) : (
                  <>
                    <i className="bx bx-plus-circle" /> Create Manager
                  </>
                )}
              </button>
            )}
          </div>
        </form>
      </div>
    </div>
  );
}
