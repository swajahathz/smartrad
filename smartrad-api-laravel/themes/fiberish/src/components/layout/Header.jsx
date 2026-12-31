import { useEffect, useRef, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import { getWalletBalance } from '../../services/api';
import { dashboardSearchAllType } from '../../services/searchApi';
import { toPath } from '../../config/paths';
import { roleLabel } from '../../utils/subscriberHelpers';

const pageTitles = {
  '/dashboard': 'Overview',
  '/profile': 'My Profile',
  '/subscriber/add': 'Add User',
  '/subscriber/active': 'Active Users',
  '/subscriber/expire': 'Expired Users',
  '/subscriber/disable/active': 'Active Disable',
  '/subscriber/disable/expire': 'Expire Disable',
  '/subscriber/disable': 'Disabled Users',
  '/subscriber/upcoming': 'Upcoming Expire',
  '/subscriber/online': 'Online Users',
  '/subscriber/offline': 'Offline Users',
  '/badlogs': 'Bad Logs',
  '/buglogs': 'Bad Logs',
  '/topup/invoices': 'Topup Invoices',
  '/commission/invoices': 'Commission Topup Invoices',
  '/commission': 'Commission',
  '/recharge/invoices': 'Recharge Invoices',
  '/manager/add': 'Create Manager',
  '/manager/profile': 'Manager Profile',
  '/manager/franchise': 'Franchise Managers',
  '/manager/dealer': 'Dealer Managers',
  '/manager/subdealer': 'SubDealer Managers',
  '/manager/admin': 'Admin Managers',
  '/manager/junior': 'Junior Dealers',
  '/manager': 'Managers',
  '/subscriber/bulk-action': 'Bulk Action',
  '/subscriber': 'Users',
};

const SEARCH_TYPES = [
  { value: '1', label: 'User ID' },
  { value: '2', label: 'Full Name' },
  { value: '3', label: 'Mobile' },
  { value: '4', label: 'Address' },
  { value: '5', label: 'Billing Id' },
  { value: '6', label: 'Lock Mac' },
];

function HeaderSearch({ onSelectSubscriber }) {
  const { user } = useAuth();
  const userId = user?.id;
  const wrapRef = useRef(null);
  const [query, setQuery] = useState('');
  const [type, setType] = useState('1');
  const [suggestions, setSuggestions] = useState([]);
  const [open, setOpen] = useState(false);
  const [typeOpen, setTypeOpen] = useState(false);
  const [loading, setLoading] = useState(false);
  const typeLabel = SEARCH_TYPES.find((t) => t.value === type)?.label || 'User ID';

  useEffect(() => {
    if (query.length <= 1 || !userId) {
      setSuggestions([]);
      return undefined;
    }

    setLoading(true);
    const timer = setTimeout(() => {
      dashboardSearchAllType(type, query, 10, userId)
        .then(({ data }) => setSuggestions(Array.isArray(data) ? data : []))
        .catch(() => setSuggestions([]))
        .finally(() => setLoading(false));
    }, 300);

    return () => clearTimeout(timer);
  }, [query, type, userId]);

  useEffect(() => {
    const onDocClick = (e) => {
      if (!wrapRef.current?.contains(e.target)) {
        setOpen(false);
        setTypeOpen(false);
      }
    };
    document.addEventListener('mousedown', onDocClick);
    return () => document.removeEventListener('mousedown', onDocClick);
  }, []);

  const pick = (username) => {
    setQuery(username || '');
    setOpen(false);
    setTypeOpen(false);
    setSuggestions([]);
    if (username) onSelectSubscriber?.(username);
  };

  const resultsOpen = open && query.length > 1 && !typeOpen;

  return (
    <div className={`sz-search-box${resultsOpen || typeOpen ? ' is-open' : ''}`} ref={wrapRef}>
      <div className="sz-search-inner">
        <i className="bx bx-search" />
        <button
          type="button"
          className={`sz-search-type${typeOpen ? ' is-active' : ''}`}
          aria-label="Search type"
          aria-expanded={typeOpen}
          onClick={() => {
            setTypeOpen((v) => !v);
            setOpen(false);
          }}
        >
          <span>{typeLabel}</span>
          <i className="bx bx-chevron-down" />
        </button>
        <input
          type="text"
          value={query}
          placeholder={type === '6' ? 'Search lock MAC...' : 'Search user...'}
          autoComplete="off"
          onChange={(e) => {
            setQuery(e.target.value);
            setTypeOpen(false);
            setOpen(true);
          }}
          onFocus={() => {
            setTypeOpen(false);
            setOpen(true);
          }}
          onKeyDown={(e) => {
            if (e.key === 'Enter' && suggestions[0]?.username) {
              e.preventDefault();
              pick(suggestions[0].username);
            }
            if (e.key === 'Escape') {
              setOpen(false);
              setTypeOpen(false);
            }
          }}
        />
      </div>

      {typeOpen && (
        <ul className="sz-search-type-menu" role="listbox">
          {SEARCH_TYPES.map((t) => (
            <li key={t.value}>
              <button
                type="button"
                role="option"
                aria-selected={t.value === type}
                className={t.value === type ? 'is-selected' : ''}
                onClick={() => {
                  setType(t.value);
                  setTypeOpen(false);
                  setOpen(true);
                }}
              >
                {t.label}
              </button>
            </li>
          ))}
        </ul>
      )}

      {resultsOpen && (
        <ul className="sz-search-dropdown">
          {loading && <li className="sz-search-empty">Searching...</li>}
          {!loading && suggestions.length === 0 && (
            <li className="sz-search-empty">No results found</li>
          )}
          {!loading && suggestions.map((item) => (
            <li key={item.username}>
              <button type="button" onClick={() => pick(item.username)}>
                <strong>{item.result || item.username}</strong>
                {item.username && item.result !== item.username && (
                  <small>{item.username}</small>
                )}
              </button>
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}

export default function Header({ onSelectSubscriber }) {
  const { user, rolesId, details, logout, jumpUsername, jumpBack, rememberCanCreateJunior } = useAuth();
  const location = useLocation();
  const manager = details?.[0];
  const displayName = manager?.managername || user?.name || 'User';
  const accountType = roleLabel(rolesId) || (manager?.actype && String(manager.actype).trim()) || 'Manager';
  const [wallet, setWallet] = useState(null);
  const [loadingWallet, setLoadingWallet] = useState(true);
  const [jumpingBack, setJumpingBack] = useState(false);

  const title = Object.entries(pageTitles).find(([path]) =>
    location.pathname === path || location.pathname.startsWith(`${path}/`)
  )?.[1] || 'Fiberish';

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

  const handleLogout = async (e) => {
    e.preventDefault();
    await logout();
    window.location.href = toPath('/login');
  };

  const handleJumpBack = async () => {
    if (jumpingBack) return;
    setJumpingBack(true);
    const result = await jumpBack();
    setJumpingBack(false);
    if (result.success) {
      window.location.href = toPath('/dashboard');
    } else {
      window.alert(result.message || 'Jump back failed');
    }
  };

  return (
    <header className="sz-header">
      <div className="sz-header-left">
        <button
          type="button"
          className="sz-menu-toggle"
          aria-label="Toggle menu"
          onClick={() => document.body.classList.toggle('sz-sidebar-open')}
        >
          <i className="bx bx-menu" />
        </button>
        <h1 className="sz-page-title">{title}</h1>
      </div>

      <HeaderSearch onSelectSubscriber={onSelectSubscriber} />

      <div className="sz-header-right">
        {jumpUsername ? (
          <button
            type="button"
            className="sz-jump-back"
            onClick={handleJumpBack}
            disabled={jumpingBack}
            title={`Back to ${jumpUsername}`}
          >
            <i className="bx bx-undo" />
            {jumpingBack ? 'Returning…' : `Back · ${jumpUsername}`}
          </button>
        ) : null}
        <div className="sz-wallet">
          <span>Wallet</span>
          <strong>
            {loadingWallet ? '…' : `${wallet ?? '—'} PKR`}
          </strong>
        </div>

        <div className="dropdown">
          <button
            type="button"
            className="sz-profile-btn"
            data-bs-toggle="dropdown"
            aria-expanded="false"
          >
            <span className="sz-avatar">{displayName.charAt(0).toUpperCase()}</span>
            <span className="sz-profile-meta">
              <strong>{displayName}</strong>
              <small>{accountType}</small>
            </span>
            <i className="bx bx-chevron-down" />
          </button>
          <ul className="dropdown-menu dropdown-menu-end sz-dropdown">
            <li>
              <span className="dropdown-item-text">
                <strong>{displayName}</strong>
                <br />
                <small className="text-muted">{accountType}</small>
              </span>
            </li>
            <li><hr className="dropdown-divider" /></li>
            <li>
              <Link className="dropdown-item" to="/profile">Profile</Link>
            </li>
            <li>
              <a className="dropdown-item" href="#" onClick={handleLogout}>Log Out</a>
            </li>
          </ul>
        </div>
      </div>
    </header>
  );
}
