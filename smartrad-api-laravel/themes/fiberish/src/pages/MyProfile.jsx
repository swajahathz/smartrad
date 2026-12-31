import { useEffect, useMemo, useState } from 'react';
import { useAuth } from '../context/AuthContext';
import { getAssignedServices, getManagerSingleById } from '../services/api';
import { toAsset } from '../config/paths';
import { capitalizeName, roleLabel } from '../utils/subscriberHelpers';
import '../styles/manager-profile.css';
import '../styles/my-profile.css';

const PAGE_SIZE = 10;

const TABS = [
  { id: 'profile', label: 'Profile', icon: 'ri-profile-line' },
  { id: 'services', label: 'Services', icon: 'ri-price-tag-3-line' },
];

function money(value) {
  return Number(value || 0).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

function ProfileTab({ manager }) {
  const fields = [
    ['Username', manager.managername],
    ['Account Type', roleLabel(manager.roles_id)],
    ['First Name', manager.firstname],
    ['Last Name', manager.lastname],
    ['Email', manager.email],
    ['Mobile', manager.mobile],
    ['Phone', manager.phone],
    ['CNIC', manager.cnic],
    ['City', manager.cty_id?.name],
    ['Address', manager.address],
  ];

  return (
    <div className="myp-fields">
      {fields.map(([label, value]) => (
        <div key={label}>
          <em>{label}</em>
          <strong>{value || '—'}</strong>
        </div>
      ))}
    </div>
  );
}

function ServicesTab({ rows, loading, error }) {
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((r) => String(r.service?.srvname || '').toLowerCase().includes(q));
  }, [rows, search]);

  const pages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
  const start = (page - 1) * PAGE_SIZE;
  const visible = filtered.slice(start, start + PAGE_SIZE);

  let message = null;
  if (loading) message = <><span className="sz-users-spinner" /> Loading…</>;
  else if (error) message = error;
  else if (filtered.length === 0) message = search ? 'No matching services' : 'No services assigned';

  return (
    <div className="mip-tab">
      <div className="mip-toolbar">
        <div className="mip-search">
          <i className="ri-search-line" />
          <input
            value={search}
            onChange={(e) => {
              setSearch(e.target.value);
              setPage(1);
            }}
            placeholder="Search service…"
            aria-label="Search service"
          />
        </div>
        <div className="mip-pager">
          <button type="button" disabled={page <= 1} onClick={() => setPage((p) => p - 1)}>Prev</button>
          <span>{page} / {pages}</span>
          <button type="button" disabled={page >= pages} onClick={() => setPage((p) => p + 1)}>Next</button>
        </div>
      </div>

      <div className="mip-table-wrap">
        <table className="mip-table myp-services">
          <thead>
            <tr>
              <th>#</th>
              <th>Service Name</th>
              <th>Price (PKR)</th>
            </tr>
          </thead>
          <tbody>
            {message ? (
              <tr><td colSpan={3} className="mip-empty">{message}</td></tr>
            ) : visible.map((row, idx) => (
              <tr key={row.srvid}>
                <td>{start + idx + 1}</td>
                <td>{row.service?.srvname || '—'}</td>
                {/* total = base + applicable tax + commissions assigned to this manager */}
                <td><strong>{money(row.total)}</strong></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}

/** The logged-in manager's own profile (read-only). */
export default function MyProfile() {
  const { user, details, rolesId } = useAuth();
  const userId = user?.id ?? details?.[0]?.user_id;

  const [activeTab, setActiveTab] = useState('profile');
  const [info, setInfo] = useState(null);
  const [error, setError] = useState('');
  const [services, setServices] = useState([]);
  const [servicesLoading, setServicesLoading] = useState(true);
  const [servicesError, setServicesError] = useState('');

  useEffect(() => {
    if (!userId) return undefined;
    let alive = true;
    setInfo(null);
    setError('');
    setServices([]);
    setServicesError('');
    setServicesLoading(true);

    getManagerSingleById(userId)
      .then(({ data }) => {
        if (!alive) return;
        if (data?.manager) setInfo(data);
        else setError(data?.message || 'Profile not found');
      })
      .catch((err) => {
        if (alive) setError(err.response?.data?.message || 'Failed to load profile');
      });

    // The API answers with a { message } object instead of a list when nothing is assigned.
    getAssignedServices(userId, rolesId)
      .then(({ data }) => {
        if (alive) setServices(Array.isArray(data) ? data : []);
      })
      .catch(() => {
        if (alive) setServicesError('Failed to load services');
      })
      .finally(() => {
        if (alive) setServicesLoading(false);
      });

    return () => { alive = false; };
  }, [userId, rolesId]);

  if (error || !info) {
    return (
      <div className="sid6-page mip-page">
        <div className={`mip-empty-page ${error ? 'is-error' : ''}`}>
          {error || <span><span className="sz-users-spinner" /> Loading profile…</span>}
        </div>
      </div>
    );
  }

  const { manager } = info;
  const role = Number(manager.roles_id);
  const enabled = manager.enablemanager == null || Number(manager.enablemanager) === 1;
  const stats = [
    { label: 'Services', value: servicesLoading ? '…' : servicesError ? '—' : services.length },
    { label: 'Subscribers', value: info.total_users },
    role < 4 && { label: 'Dealers', value: info.total_d },
    role < 5 && { label: 'SubDealers', value: info.total_sd },
  ].filter(Boolean);

  return (
    <div className="sid6-page mip-page">
      <div className="sid6-grid">
        <aside className="sid6-col-left">
          <div className="sid6-card sid6-profile mip-profile-card">
            <div className="mip-role-ribbon"><span>{roleLabel(role)}</span></div>
            <div className={`sid6-avatar ${enabled ? 'on' : 'off'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" />
            </div>
            <h1>{capitalizeName(manager.firstname)} {capitalizeName(manager.lastname)}</h1>
            <p className="sid6-handle">@{manager.managername}</p>
            <div className="sid6-flags">
              <span className={`sid6-flag ${enabled ? 'live' : 'bad'}`}>{enabled ? 'Active' : 'Disabled'}</span>
            </div>

            <div className="mip-balance-box">
              <div className="mip-balance-main">
                <em>Wallet Balance</em>
                <strong>{money(manager.balance)}</strong>
                <small>PKR</small>
              </div>
            </div>

            <div className="myp-stats">
              {stats.map((s) => (
                <div key={s.label}>
                  <strong>{typeof s.value === 'number' ? s.value.toLocaleString('en-US') : s.value ?? 0}</strong>
                  <span>{s.label}</span>
                </div>
              ))}
            </div>
          </div>
        </aside>

        <section className="sid6-col-right">
          <div className="sid6-card sid6-workspace">
            <div className="sid6-tabs">
              {TABS.map((tab) => (
                <button
                  key={tab.id}
                  type="button"
                  className={activeTab === tab.id ? 'active' : ''}
                  onClick={() => setActiveTab(tab.id)}
                >
                  <i className={tab.icon} />
                  {tab.label}
                </button>
              ))}
            </div>
            <div className="sid6-panel">
              {activeTab === 'profile'
                ? <ProfileTab manager={manager} />
                : <ServicesTab rows={services} loading={servicesLoading} error={servicesError} />}
            </div>
          </div>
        </section>
      </div>
    </div>
  );
}
