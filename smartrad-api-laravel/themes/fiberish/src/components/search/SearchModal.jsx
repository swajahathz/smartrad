import { useCallback, useEffect, useRef, useState } from 'react';
import { useAuth } from '../../context/AuthContext';
import { dashboardSearch, dashboardSearchAllType } from '../../services/searchApi';

const SEARCH_TYPES = [
  { value: '1', label: 'User ID' },
  { value: '2', label: 'Full Name' },
  { value: '3', label: 'Mobile' },
  { value: '4', label: 'Address' },
  { value: '5', label: 'Billing Id' },
  { value: '6', label: 'Lock Mac' },
];

const ROLE_MAP = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'Sub Dealer',
  6: 'Junior Dealer',
};

function rowBg(expiration) {
  if (!expiration) return '#6fff6f1c';
  return new Date(expiration) < new Date() ? '#ff000014' : '#6fff6f1c';
}

export default function SearchModal({ show, onClose, onSelectSubscriber }) {
  const { user } = useAuth();
  const userId = user?.id;
  const inputRef = useRef(null);

  const [query, setQuery] = useState('');
  const [type, setType] = useState('1');
  const [suggestions, setSuggestions] = useState([]);
  const [showSuggestions, setShowSuggestions] = useState(false);
  const [results, setResults] = useState([]);
  const [totalFound, setTotalFound] = useState(0);
  const [loadingResults, setLoadingResults] = useState(false);
  const [showAccordion, setShowAccordion] = useState(false);

  useEffect(() => {
    if (show) {
      setTimeout(() => inputRef.current?.focus(), 100);
    } else {
      setQuery('');
      setSuggestions([]);
      setResults([]);
      setShowAccordion(false);
      setShowSuggestions(false);
    }
  }, [show]);

  useEffect(() => {
    if (!show || query.length <= 1 || !userId) {
      setSuggestions([]);
      return undefined;
    }

    const timer = setTimeout(() => {
      dashboardSearchAllType(type, query, 10, userId)
        .then(({ data }) => setSuggestions(Array.isArray(data) ? data : []))
        .catch(() => setSuggestions([]));
    }, 300);

    return () => clearTimeout(timer);
  }, [query, type, userId, show]);

  const fetchResults = useCallback(
    (username) => {
      setShowSuggestions(false);
      setQuery(username);
      setShowAccordion(true);
      setLoadingResults(true);
      setTotalFound(0);

      dashboardSearch(username, 10)
        .then(({ data }) => {
          setResults(data.results || []);
          setTotalFound(data.total_found ?? 0);
        })
        .catch(() => {
          setResults([]);
          setTotalFound(0);
        })
        .finally(() => setLoadingResults(false));
    },
    []
  );

  const handleRowClick = (username, e) => {
    if (e.target.closest('a[data-manager-link]')) return;
    onSelectSubscriber?.(username);
  };

  if (!show) return null;

  return (
    <>
      <div className="modal fade show d-block" tabIndex="-1" id="searchModal">
        <div className="modal-dialog">
          <div className="modal-content">
            <div className="modal-body">
              <div className="search-modal-box">
                <div style={{ display: 'flex' }}>
                  <span className="input-group-text">
                    <i className="fe fe-search header-link-icon fs-18"></i>
                  </span>
                  <select
                    className="form-select"
                    style={{ width: 'auto' }}
                    value={type}
                    onChange={(e) => setType(e.target.value)}
                  >
                    {SEARCH_TYPES.map((t) => (
                      <option key={t.value} value={t.value}>
                        {t.label}
                      </option>
                    ))}
                  </select>
                  <input
                    ref={inputRef}
                    type="text"
                    id="dashboard-search"
                    className="form-control form-control-lg"
                    placeholder={type === '6' ? 'Type MAC address...' : 'Type username...'}
                    autoComplete="off"
                    value={query}
                    onChange={(e) => {
                      setQuery(e.target.value);
                      setShowSuggestions(true);
                    }}
                    onFocus={() => setShowSuggestions(true)}
                  />
                </div>
                {showSuggestions && query.length > 1 && (
                  <ul className="list-group mt-1" id="results">
                    {suggestions.length === 0 ? (
                      <li className="list-group-item text-muted">No results found</li>
                    ) : (
                      suggestions.map((item) => (
                        <li
                          key={item.username}
                          className="list-group-item"
                          onClick={() => fetchResults(item.username)}
                        >
                          <strong>{item.result}</strong>
                        </li>
                      ))
                    )}
                  </ul>
                )}
              </div>

              {showAccordion && (
                <div className="row mt-4">
                  <div className="col-xl-12">
                    <div className="accordion accordion-primary" id="accordionPrimaryExample">
                      <div className="accordion-item">
                        <h2 className="accordion-header">
                          <button
                            className="accordion-button"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapsePrimaryOne"
                          >
                            Results : User Found{' '}
                            <span className="badge ms-2 bg-primary">{totalFound}</span>
                            {loadingResults && (
                              <span className="spinner-border spinner-border-sm align-middle ms-2" />
                            )}
                          </button>
                        </h2>
                        <div id="collapsePrimaryOne" className="accordion-collapse collapse show">
                          <table className="table mt-2">
                            <thead>
                              <tr>
                                <td style={{ backgroundColor: '#677aff17', padding: '0 12px' }}>USERID</td>
                                <td style={{ backgroundColor: '#677aff17', padding: '0 12px' }}>MOBILE</td>
                                <td style={{ backgroundColor: '#677aff17', padding: '0 12px' }}>OWNER</td>
                              </tr>
                            </thead>
                            <tbody>
                              {results.map((item) => {
                                const expired = item.expiration && new Date(item.expiration) < new Date();
                                const roleName = ROLE_MAP[item.owner?.roles_id] ?? '-';
                                return (
                                  <tr
                                    key={item.username}
                                    className="search-result-row"
                                    data-username={item.username}
                                    style={{ backgroundColor: rowBg(item.expiration), cursor: 'pointer' }}
                                    onClick={(e) => handleRowClick(item.username, e)}
                                  >
                                    <td>
                                      <div className="d-flex">
                                        <div className="lh-1">
                                          <span
                                            className={`avatar avatar-sm avatar-rounded bg-${
                                              item.online_status == 1 ? 'success' : 'danger'
                                            }-transparent fw-semibold`}
                                          >
                                            {item.online_status == 1 ? 'Online' : 'Offline'}
                                          </span>
                                        </div>
                                        <div className="ms-2">
                                          <p className="fw-semibold mb-0">
                                            <a
                                              href="#"
                                              onClick={(e) => {
                                                e.preventDefault();
                                                e.stopPropagation();
                                                onSelectSubscriber?.(item.username);
                                              }}
                                            >
                                              {[item.firstname, item.lastname].filter(Boolean).join(' ') || '-'}
                                            </a>
                                          </p>
                                          <p
                                            className="fs-12 text-muted mb-0"
                                            style={{ cursor: 'pointer' }}
                                            onClick={(e) => {
                                              e.stopPropagation();
                                              onSelectSubscriber?.(item.username);
                                            }}
                                          >
                                            {item.username ?? '-'}
                                          </p>
                                          <p className={`fs-12 text-${expired ? 'danger' : 'primary'} mb-0`}>
                                            {item.expiration ?? '-'}
                                          </p>
                                        </div>
                                      </div>
                                    </td>
                                    <td>{item.mobile ?? '-'}</td>
                                    <td>
                                      <div className="btn-group ms-auto">
                                        <a
                                          href="#"
                                          data-manager-link
                                          className="btn btn-sm btn-primary-light"
                                          onClick={(e) => e.stopPropagation()}
                                        >
                                          {item.owner?.managername ?? '-'}
                                        </a>
                                        <button type="button" className="btn btn-sm btn-primary">
                                          {roleName}
                                        </button>
                                      </div>
                                    </td>
                                  </tr>
                                );
                              })}
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
      </div>
      <div className="modal-backdrop fade show" onClick={onClose} />
    </>
  );
}
