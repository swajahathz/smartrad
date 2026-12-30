import { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { theme } from '../../config/theme';
import { useAuth } from '../../context/AuthContext';
import { getWalletBalance } from '../../services/api';
import { toPath } from '../../config/paths';
import { managerLinksForRole } from '../../pages/ManagerList';

const subscriberLinks = [
  { label: 'All Users', path: '/subscriber' },
  { label: 'Add User', path: '/subscriber/add' },
];

/** Admin, Franchise, Dealer, Subdealer, Junior */
const MANAGER_ROLES = [2, 3, 4, 5, 6];
/** Franchise, dealer, subdealer — bulk enable / disable only */
const BULK_ACTION_ROLES = [3, 4, 5];

export default function Sidebar() {
  const location = useLocation();
  const { rolesId, logout, canCreateJunior, rememberCanCreateJunior } = useAuth();
  const role = Number(rolesId);
  const canManage = MANAGER_ROLES.includes(role);
  const canReport = canManage;
  const showCommission = role !== 6;
  const managerTypeLinks = managerLinksForRole(role, canCreateJunior);
  const canManagerModule = managerTypeLinks.length > 0;
  const canBulkAction = BULK_ACTION_ROLES.includes(role);
  const [wallet, setWallet] = useState(null);
  const [loadingWallet, setLoadingWallet] = useState(true);

  useEffect(() => {
    if (!rolesId) return;
    getWalletBalance(rolesId)
      .then(({ data }) => {
        setWallet(data.balance);
        rememberCanCreateJunior(data.can_create_junior);
      })
      .catch(() => setWallet('—'))
      .finally(() => setLoadingWallet(false));
  }, [rolesId, rememberCanCreateJunior]);

  const onUsersSection =
    location.pathname.includes('/subscriber') &&
    !location.pathname.startsWith('/subscriber/online') &&
    !location.pathname.startsWith('/subscriber/offline');
  const onManagerSection = location.pathname.startsWith('/manager');
  const onReportingSection =
    location.pathname.startsWith('/topup') ||
    location.pathname.startsWith('/commission') ||
    location.pathname.startsWith('/recharge');

  const [subscriberOpen, setSubscriberOpen] = useState(onUsersSection);
  const [managerOpen, setManagerOpen] = useState(onManagerSection);
  const [reportingOpen, setReportingOpen] = useState(onReportingSection || canReport);

  const isActive = (path) => {
    if (path === '/subscriber') {
      return location.pathname === '/subscriber' || location.pathname === '/subscriber/';
    }
    if (path === '/subscriber/online') {
      return location.pathname === '/subscriber/online';
    }
    if (path === '/subscriber/offline') {
      return location.pathname === '/subscriber/offline';
    }
    if (path === '/manager') {
      return location.pathname === '/manager' || location.pathname === '/manager/';
    }
    return location.pathname === path || location.pathname.startsWith(`${path}/`);
  };

  const handleLogout = async (e) => {
    e.preventDefault();
    await logout();
    window.location.href = toPath('/login');
  };

  return (
    <aside className="sz-sidebar">
      <div className="sz-brand">
        <Link to="/dashboard" className="sz-brand-link" title="Fiberish">
          <img src={theme.logo} alt="Fiberish" className="sz-brand-logo" />
        </Link>
      </div>

      <nav className="sz-nav">
        <div className="sz-sidebar-wallet">
          <span>Wallet</span>
          <strong>{loadingWallet ? '…' : `${wallet ?? '—'} PKR`}</strong>
        </div>
        <p className="sz-nav-label">Main Menu</p>
        <ul className="sz-nav-list">
          <li>
            <Link
              to="/dashboard"
              className={`sz-nav-item ${isActive('/dashboard') ? 'active' : ''}`}
            >
              <i className="bx bx-category-alt" />
              <span>Dashboard</span>
            </Link>
          </li>
          {canManage && (
            <li>
              <Link
                to="/subscriber/online"
                className={`sz-nav-item ${isActive('/subscriber/online') ? 'active' : ''}`}
              >
                <i className="bx bx-pulse" />
                <span>Online Users</span>
              </Link>
            </li>
          )}
          {canManage && (
            <li>
              <Link
                to="/subscriber/offline"
                className={`sz-nav-item ${isActive('/subscriber/offline') ? 'active' : ''}`}
              >
                <i className="bx bx-wifi-off" />
                <span>Offline Users</span>
              </Link>
            </li>
          )}
          {canManage && (
            <li>
              <Link
                to="/badlogs"
                className={`sz-nav-item ${isActive('/badlogs') ? 'active' : ''}`}
              >
                <i className="bx bx-bug" />
                <span>Bad Logs</span>
              </Link>
            </li>
          )}
          {canManage && (
            <li>
              <button
                type="button"
                className={`sz-nav-item ${onUsersSection ? 'active' : ''}`}
                onClick={() => setSubscriberOpen((v) => !v)}
              >
                <i className="bx bx-id-card" />
                <span>Users</span>
                <i className={`bx bx-chevron-${subscriberOpen ? 'down' : 'right'} sz-nav-chevron`} />
              </button>
              {subscriberOpen && (
                <ul className="sz-subnav">
                  {subscriberLinks.map((sub) => (
                    <li key={sub.path}>
                      <Link
                        to={sub.path}
                        className={`sz-subnav-item ${isActive(sub.path) ? 'active' : ''}`}
                      >
                        {sub.label}
                      </Link>
                    </li>
                  ))}
                  {canBulkAction && (
                    <li>
                      <Link
                        to="/subscriber/bulk-action"
                        className={`sz-subnav-item ${isActive('/subscriber/bulk-action') ? 'active' : ''}`}
                      >
                        Bulk Action
                      </Link>
                    </li>
                  )}
                </ul>
              )}
            </li>
          )}
          {canManagerModule && (
            <li>
              <button
                type="button"
                className={`sz-nav-item ${onManagerSection ? 'active' : ''}`}
                onClick={() => setManagerOpen((v) => !v)}
              >
                <i className="bx bx-store-alt" />
                <span>Manager</span>
                <i className={`bx bx-chevron-${managerOpen ? 'down' : 'right'} sz-nav-chevron`} />
              </button>
              {managerOpen && (
                <ul className="sz-subnav">
                  {managerTypeLinks.map((link) => (
                    <li key={link.slug}>
                      <Link
                        to={`/manager/${link.slug}`}
                        className={`sz-subnav-item ${isActive(`/manager/${link.slug}`) ? 'active' : ''}`}
                      >
                        {link.label}
                      </Link>
                    </li>
                  ))}
                  <li>
                    <Link
                      to="/manager/add"
                      className={`sz-subnav-item ${isActive('/manager/add') ? 'active' : ''}`}
                    >
                      Add
                    </Link>
                  </li>
                </ul>
              )}
            </li>
          )}
        </ul>

        {canReport && (
          <>
            <p className="sz-nav-label">Reporting</p>
            <ul className="sz-nav-list">
              <li>
                <button
                  type="button"
                  className={`sz-nav-item ${onReportingSection ? 'active' : ''}`}
                  onClick={() => setReportingOpen((v) => !v)}
                >
                  <i className="bx bx-pie-chart-alt-2" />
                  <span>Reports</span>
                  <i className={`bx bx-chevron-${reportingOpen ? 'down' : 'right'} sz-nav-chevron`} />
                </button>
                {reportingOpen && (
                  <ul className="sz-subnav">
                    <li>
                      <Link
                        to="/topup/invoices"
                        className={`sz-subnav-item ${isActive('/topup/invoices') ? 'active' : ''}`}
                      >
                        Topup Invoices
                      </Link>
                    </li>
                    {showCommission && (
                      <li>
                        <Link
                          to="/commission/invoices"
                          className={`sz-subnav-item ${isActive('/commission/invoices') ? 'active' : ''}`}
                        >
                          Commission Invoices
                        </Link>
                      </li>
                    )}
                    {showCommission && (
                      <li>
                        <Link
                          to="/commission"
                          className={`sz-subnav-item ${location.pathname === '/commission' ? 'active' : ''}`}
                        >
                          Commission
                        </Link>
                      </li>
                    )}
                    <li>
                      <Link
                        to="/recharge/invoices"
                        className={`sz-subnav-item ${isActive('/recharge/invoices') ? 'active' : ''}`}
                      >
                        Recharge Invoices
                      </Link>
                    </li>
                  </ul>
                )}
              </li>
            </ul>
          </>
        )}
      </nav>

      <div className="sz-sidebar-foot">
        <button type="button" className="sz-nav-item sz-logout-btn" onClick={handleLogout}>
          <i className="bx bx-power-off" />
          <span>Logout</span>
        </button>
      </div>
    </aside>
  );
}
