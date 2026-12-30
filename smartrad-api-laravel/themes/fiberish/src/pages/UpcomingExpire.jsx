import { useCallback, useEffect, useRef, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import Modal from '../components/ui/Modal';
import { bulkChargeSubscribers, getUpcomingExpire } from '../services/api';

const TYPES = [
  { value: 1, label: '3 Days Expire' },
  { value: 2, label: '5 Days Expire' },
  { value: 3, label: '7 Days Expire' },
  { value: 4, label: 'By Date' },
];

function parseType(raw) {
  const n = Number(raw);
  return [1, 2, 3, 4].includes(n) ? n : 1;
}

function daysLeft(expiration) {
  if (!expiration) return '—';
  const given = new Date(expiration);
  const now = new Date();
  const diffMs = Math.abs(now - given);
  const totalHours = Math.floor(diffMs / (1000 * 60 * 60));
  const days = Math.floor(totalHours / 24);
  const hours = totalHours % 24;
  const past = given < now;
  return past
    ? `Expired ${days}d ${hours}h ago`
    : `${days}d ${hours}h left`;
}

function todayStr() {
  return new Date().toISOString().slice(0, 10);
}

function monthEndStr() {
  const d = new Date();
  return new Date(d.getFullYear(), d.getMonth() + 1, 0).toISOString().slice(0, 10);
}

export default function UpcomingExpire() {
  const [searchParams] = useSearchParams();
  const [type, setType] = useState(() => parseType(searchParams.get('type')));
  const [startDate, setStartDate] = useState(todayStr);
  const [endDate, setEndDate] = useState(monthEndStr);
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [search, setSearch] = useState('');
  const [selected, setSelected] = useState(() => new Set());
  const [charging, setCharging] = useState(false);
  const [confirmOpen, setConfirmOpen] = useState(false);
  const [result, setResult] = useState(null);
  const selectAllRef = useRef(null);

  const load = useCallback(async (nextType = type) => {
    setLoading(true);
    setError('');
    try {
      const payload = { type: Number(nextType) };
      if (Number(nextType) === 4) {
        payload.startdate = startDate;
        payload.enddate = endDate;
      }
      const { data } = await getUpcomingExpire(payload);
      setRows(Array.isArray(data) ? data : []);
      setSelected(new Set());
    } catch (err) {
      setRows([]);
      setSelected(new Set());
      setError(err.response?.data?.message || 'Failed to load upcoming expire list');
    } finally {
      setLoading(false);
    }
  }, [type, startDate, endDate]);

  useEffect(() => {
    setType(parseType(searchParams.get('type')));
  }, [searchParams]);

  useEffect(() => {
    if (type !== 4) load(type);
  }, [type]); // eslint-disable-line react-hooks/exhaustive-deps

  useEffect(() => {
    if (type === 4) return undefined;
    load(type);
    return undefined;
  }, []); // eslint-disable-line react-hooks/exhaustive-deps

  const filtered = rows.filter((r) => {
    const q = search.trim().toLowerCase();
    if (!q) return true;
    return [r.username, r.address, r.mobile, r.srvid?.srvname, r.firstname, r.lastname]
      .filter(Boolean)
      .some((v) => String(v).toLowerCase().includes(q));
  });

  const visibleNames = filtered.map((r) => r.username).filter(Boolean);
  const selectedNames = visibleNames.filter((name) => selected.has(name));
  const allChecked = visibleNames.length > 0 && selectedNames.length === visibleNames.length;
  const someChecked = selectedNames.length > 0 && !allChecked;

  useEffect(() => {
    if (selectAllRef.current) {
      selectAllRef.current.indeterminate = someChecked;
    }
  }, [someChecked]);

  function toggleOne(username) {
    setSelected((prev) => {
      const next = new Set(prev);
      if (next.has(username)) next.delete(username);
      else next.add(username);
      return next;
    });
  }

  function toggleAll() {
    setSelected((prev) => {
      const next = new Set(prev);
      if (allChecked) visibleNames.forEach((name) => next.delete(name));
      else visibleNames.forEach((name) => next.add(name));
      return next;
    });
  }

  async function runBulkCharge() {
    if (!selectedNames.length || charging) return;
    setCharging(true);
    setError('');
    try {
      const { data } = await bulkChargeSubscribers(selectedNames);
      setResult({
        message: data?.message || 'Bulk operation completed',
        success: Array.isArray(data?.success) ? data.success : [],
        failed: Array.isArray(data?.failed) ? data.failed : [],
      });
      setConfirmOpen(false);
      setSelected(new Set());
      await load(type);
    } catch (err) {
      setConfirmOpen(false);
      setError(err.response?.data?.message || 'Bulk charge failed.');
    } finally {
      setCharging(false);
    }
  }

  return (
    <div className="sz-users-page is-upcoming">
      <div className="sz-users-head">
        <div>
          <h2>Upcoming Expire</h2>
          <p>Subscribers expiring soon — filter by window or custom dates</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>Upcoming Expire</strong>
        </nav>
      </div>

      <div className="sz-users-filters sue-filters">
        <div className="sue-filter-row">
          <label className="sz-filter-field">
            <span><i className="bx bx-calendar-exclamation" /> Type</span>
            <select
              value={type}
              onChange={(e) => {
                const v = Number(e.target.value);
                setType(v);
                setResult(null);
                setSelected(new Set());
                if (v !== 4) setSearch('');
              }}
            >
              {TYPES.map((t) => (
                <option key={t.value} value={t.value}>{t.label}</option>
              ))}
            </select>
          </label>

          {type === 4 && (
            <>
              <label className="sz-filter-field">
                <span>Start Date</span>
                <input type="date" value={startDate} onChange={(e) => setStartDate(e.target.value)} />
              </label>
              <label className="sz-filter-field">
                <span>End Date</span>
                <input type="date" value={endDate} onChange={(e) => setEndDate(e.target.value)} />
              </label>
              <button type="button" className="sz-filter-submit" onClick={() => { setResult(null); load(4); }}>
                <i className="bx bx-search-alt-2" />
                Search
              </button>
            </>
          )}

          <div className="sz-users-search sue-search">
            <i className="bx bx-search" />
            <input
              type="search"
              placeholder="Quick search…"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
            />
          </div>
        </div>
      </div>

      <div className="sz-users-panel">
        <div className="sz-users-toolbar">
          <div className="sz-users-toolbar-left">
            <span className="sz-users-count">
              {loading ? 'Loading…' : `${filtered.length} subscriber${filtered.length === 1 ? '' : 's'}`}
            </span>
            {selectedNames.length > 0 && (
              <span className="sz-selected-chip">{selectedNames.length} selected</span>
            )}
          </div>
          <button
            type="button"
            className="sue-bulk-btn"
            disabled={loading || charging || selectedNames.length === 0}
            onClick={() => setConfirmOpen(true)}
          >
            {charging ? <span className="sz-users-spinner" /> : <i className="bx bx-wallet" />}
            Bulk Charge
          </button>
        </div>

        {error && <div className="sua-error" style={{ margin: '0.75rem 1rem' }}>{error}</div>}

        {result && (
          <div className="sue-bulk-result">
            <h4>{result.message}</h4>
            {result.success.length > 0 && (
              <div className="sue-bulk-block is-ok">
                <h5>Transaction Successful ({result.success.length})</h5>
                <table>
                  <thead>
                    <tr>
                      <th>Username</th>
                      <th>Reason</th>
                    </tr>
                  </thead>
                  <tbody>
                    {result.success.map((entry) => (
                      <tr key={`ok-${entry.username}`}>
                        <td>{entry.username}</td>
                        <td>{entry.reason}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
            {result.failed.length > 0 && (
              <div className="sue-bulk-block is-fail">
                <h5>Transaction Failed ({result.failed.length})</h5>
                <table>
                  <thead>
                    <tr>
                      <th>Username</th>
                      <th>Reason</th>
                    </tr>
                  </thead>
                  <tbody>
                    {result.failed.map((entry) => (
                      <tr key={`fail-${entry.username}`}>
                        <td>{entry.username}</td>
                        <td>{entry.reason}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        <div className="sz-users-table-wrap">
          <table className="sz-users-table">
            <thead>
              <tr>
                <th className="sz-col-check">
                  <input
                    ref={selectAllRef}
                    type="checkbox"
                    className="sue-check"
                    checked={allChecked}
                    onChange={toggleAll}
                    disabled={loading || filtered.length === 0}
                    aria-label="Select all"
                  />
                </th>
                <th className="sz-col-num">#</th>
                <th>User</th>
                <th>Address</th>
                <th>Mobile</th>
                <th>Service</th>
                <th>Expiration</th>
                <th>Amount</th>
                <th>Need Topup</th>
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={9} className="sz-users-empty">
                    <span className="sz-users-spinner" />
                    Loading…
                  </td>
                </tr>
              ) : filtered.length === 0 ? (
                <tr>
                  <td colSpan={9} className="sz-users-empty">No upcoming expire users</td>
                </tr>
              ) : (
                filtered.map((row, idx) => {
                  const fullName = `${row.firstname || ''} ${row.lastname || ''}`.trim();
                  return (
                    <tr key={row.username || idx}>
                      <td className="sz-col-check">
                        <input
                          type="checkbox"
                          className="sue-check"
                          checked={selected.has(row.username)}
                          onChange={() => toggleOne(row.username)}
                          aria-label={`Select ${row.username}`}
                        />
                      </td>
                      <td className="sz-col-num">{idx + 1}</td>
                      <td>
                        <div className="sz-user-cell-stack">
                          <Link
                            to={`/subscriber_info/${encodeURIComponent(row.username)}`}
                            className="sz-user-link"
                          >
                            {row.username}
                          </Link>
                          {fullName && <strong className="sz-user-name">{fullName}</strong>}
                        </div>
                      </td>
                      <td className="sz-cell-muted">{row.address || '—'}</td>
                      <td>{row.mobile || '—'}</td>
                      <td>
                        <span className="sz-pill sz-pill-service">
                          {row.srvid?.srvname || '—'}
                        </span>
                      </td>
                      <td>
                        <div className="sz-exp-tip is-ok">
                          <span className="sz-exp-date">{row.expiration || '—'}</span>
                          <div className="sz-exp-popup" role="tooltip">{daysLeft(row.expiration)}</div>
                        </div>
                      </td>
                      <td>{row.totalPrice != null ? Number(row.totalPrice).toFixed(2) : '—'}</td>
                      <td className="fw-semibold text-danger">
                        {row.total_card_amount != null ? Number(row.total_card_amount).toFixed(2) : '—'}
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </div>

      <Modal
        show={confirmOpen}
        onClose={() => { if (!charging) setConfirmOpen(false); }}
        title="Confirm Bulk Charge"
        size="modal-dialog-centered"
        footer={(
          <>
            <button
              type="button"
              className="btn btn-light"
              disabled={charging}
              onClick={() => setConfirmOpen(false)}
            >
              No
            </button>
            <button
              type="button"
              className="btn btn-success"
              disabled={charging}
              onClick={runBulkCharge}
            >
              {charging ? 'Charging…' : 'Yes'}
            </button>
          </>
        )}
      >
        <p className="mb-0">
          Are you sure you want to bulk charge {selectedNames.length} subscriber(s)?
        </p>
      </Modal>
    </div>
  );
}
