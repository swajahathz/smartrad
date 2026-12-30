import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { getManagerHierarchy, getRechargeInvoice } from '../services/api';
import { downloadExcel, downloadPdf } from '../utils/exportReport';

const PAGE_LENGTHS = [25, 50, 100, 250, 500];

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'Subdealer',
  6: 'Junior',
};

function pad(n) {
  return String(n).padStart(2, '0');
}

function toInputDate(d) {
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
}

function monthDefaults() {
  const now = new Date();
  const start = new Date(now.getFullYear(), now.getMonth(), 1);
  return { startDate: toInputDate(start), endDate: toInputDate(now) };
}

function formatCount(n) {
  return Number(n || 0).toLocaleString('en-IN');
}

function parseAmount(value) {
  if (value == null || value === '') return 0;
  const n = Number(String(value).replace(/,/g, ''));
  return Number.isFinite(n) ? n : 0;
}

function formatMoney(n) {
  return Number(n || 0).toLocaleString('en-IN', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

function rowAmounts(row, rolesId, withDownlineRate) {
  const addons = parseAmount(row.addons);
  const role = Number(rolesId);
  let base = 0;
  let commission = 0;

  if (role === 3) {
    base = parseAmount(row.franchisePrice) + addons;
    commission = parseAmount(row.franchiseCommission);
  } else if (role === 4) {
    base = parseAmount(row.dealerPrice) + addons;
    commission = parseAmount(row.dealerCommission);
  } else {
    base = parseAmount(row.ownerPrice);
  }

  return {
    base,
    commission,
    priceNum: withDownlineRate ? base + commission : base,
  };
}

function copyTranId(tranId) {
  if (!tranId) return;
  navigator.clipboard?.writeText(String(tranId)).catch(() => {});
}

function splitDateTime(datetime) {
  if (!datetime) return { date: '—', time: '' };
  const parts = String(datetime).trim().split(/\s+/);
  return { date: parts[0] || '—', time: parts.slice(1).join(' ') };
}

function fullName(sub, row) {
  const first = sub?.firstname ?? row.firstname ?? '';
  const last = sub?.lastname ?? row.lastname ?? '';
  const name = `${first} ${last}`.trim();
  return name || '—';
}

export default function RechargeInvoices() {
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const roleName = ROLE_NAMES[Number(rolesId)] || manager?.actype || 'Manager';
  const myLabel = manager?.managername || user?.name || userId;
  const defaults = useMemo(() => monthDefaults(), []);

  const [startDate, setStartDate] = useState(defaults.startDate);
  const [endDate, setEndDate] = useState(defaults.endDate);
  const [managerId, setManagerId] = useState('');

  const [applied, setApplied] = useState(null);
  const [managers, setManagers] = useState([]);
  const [managersLoading, setManagersLoading] = useState(true);
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [searched, setSearched] = useState(false);
  const [copiedId, setCopiedId] = useState('');

  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(25);
  const [quickSearch, setQuickSearch] = useState('');

  useEffect(() => {
    if (!userId) return;
    setManagerId(String(userId));
    setManagersLoading(true);
    getManagerHierarchy(false)
      .then(({ data }) => setManagers(Array.isArray(data) ? data : []))
      .catch(() => setManagers([]))
      .finally(() => setManagersLoading(false));
  }, [userId]);

  const loadRows = useCallback(async () => {
    if (!applied?.managerId) return;
    setLoading(true);
    setError('');
    try {
      const { data } = await getRechargeInvoice(
        applied.managerId,
        applied.startDate,
        applied.endDate,
      );
      if (data?.message && !Array.isArray(data)) {
        setRows([]);
      } else {
        setRows(Array.isArray(data) ? data : []);
      }
      setSearched(true);
    } catch (err) {
      setRows([]);
      setError(err.response?.data?.message || 'Failed to load recharge invoices');
      setSearched(true);
    } finally {
      setLoading(false);
    }
  }, [applied]);

  useEffect(() => {
    loadRows();
  }, [loadRows]);

  const showCommission = Boolean(
    applied?.managerId
    && String(applied.managerId) !== String(userId)
    && [3, 4].includes(Number(rolesId)),
  );

  const enriched = useMemo(
    () =>
      rows.map((row) => {
        const amounts = rowAmounts(row, rolesId, showCommission);
        return {
          ...row,
          ...amounts,
          sub: row.subscriber || {},
        };
      }),
    [rows, rolesId, showCommission],
  );

  const filteredRows = useMemo(() => {
    const q = quickSearch.trim().toLowerCase();
    if (!q) return enriched;
    return enriched.filter((row) => {
      const sub = row.sub || {};
      const hay = [
        row.datetime,
        row.tranID,
        row.tranId,
        row.username,
        sub.username,
        sub.firstname,
        sub.lastname,
        sub.address,
        sub.mobile,
        row.lastExpirationDate,
        row.newExpirationDate,
        row.invType,
        row.Invtype,
        row.srvname,
        row.qty,
        row.priceNum,
        row.commission,
        row.base,
      ]
        .map((v) => String(v ?? '').toLowerCase())
        .join(' ');
      return hay.includes(q);
    });
  }, [enriched, quickSearch]);

  const stats = useMemo(() => {
    const totalAmt = filteredRows.reduce((sum, row) => sum + row.priceNum, 0);
    const totalCommission = filteredRows.reduce((sum, row) => sum + (row.commission || 0), 0);
    return {
      total: filteredRows.length,
      totalAmt,
      totalCommission,
    };
  }, [filteredRows]);

  const managerOptions = useMemo(() => {
    const opts = [
      {
        value: String(userId),
        label: `${myLabel} | ${roleName}`,
      },
    ];
    managers.forEach((m) => {
      if (m?.user_id == null || String(m.user_id) === String(userId)) return;
      const rLabel = m.actype || ROLE_NAMES[Number(m.roles_id)] || 'Manager';
      opts.push({
        value: String(m.user_id),
        label: `${m.managername || m.username || m.user_id} | ${rLabel}`,
      });
    });
    return opts;
  }, [managers, userId, myLabel, roleName]);

  const total = filteredRows.length;
  const totalPages = pageLength > 0 ? Math.max(1, Math.ceil(total / pageLength)) : 1;
  const from = total === 0 ? 0 : page * pageLength + 1;
  const to = Math.min(total, (page + 1) * pageLength);
  const pageRows = filteredRows.slice(page * pageLength, page * pageLength + pageLength);

  const handleSearch = (e) => {
    e.preventDefault();
    setPage(0);
    setQuickSearch('');
    setApplied({
      startDate,
      endDate,
      managerId: managerId || String(userId),
    });
  };

  const handleCopy = (tranId) => {
    copyTranId(tranId);
    setCopiedId(String(tranId));
    window.setTimeout(() => {
      setCopiedId((cur) => (cur === String(tranId) ? '' : cur));
    }, 1200);
  };

  const rechargeExportColumns = useMemo(() => {
    const cols = [
      { label: 'Renew Date', value: (r) => r.datetime || '' },
      { label: 'TranID', value: (r) => r.tranID || r.tranId || '' },
      { label: 'Subscriber', value: (r) => r.sub?.username || r.username || '' },
      { label: 'FullName', value: (r) => fullName(r.sub, r) },
      { label: 'Address', value: (r) => r.sub?.address || '' },
      { label: 'Mobile', value: (r) => r.sub?.mobile || '' },
      { label: 'Last Exp.', value: (r) => r.lastExpirationDate || '' },
      { label: 'New Exp.', value: (r) => r.newExpirationDate || '' },
      { label: 'Type', value: (r) => r.invType || r.Invtype || '' },
      { label: 'Service', value: (r) => r.srvname || '' },
      { label: 'Duration', value: (r) => (r.qty != null ? `Days ${r.qty}` : '') },
    ];
    if (showCommission) {
      cols.push({ label: 'Own Rate', value: (r) => formatMoney(r.base) });
      cols.push({ label: 'Commission', value: (r) => formatMoney(r.commission) });
    }
    cols.push({ label: 'Price', value: (r) => formatMoney(r.priceNum) });
    return cols;
  }, [showCommission]);

  const exportMeta = applied
    ? `${applied.startDate} to ${applied.endDate} · ${roleName}${showCommission ? ` · Commission ${formatMoney(stats.totalCommission)}` : ''} · Total ${formatMoney(stats.totalAmt)} PKR`
    : roleName;

  const handleExcel = () => {
    if (!filteredRows.length) return;
    downloadExcel(`recharge-invoices-${applied?.startDate || 'export'}`, rechargeExportColumns, filteredRows);
  };

  const handlePdf = () => {
    if (!filteredRows.length) return;
    downloadPdf('Recharge Invoices', rechargeExportColumns, filteredRows, exportMeta);
  };

  return (
    <div className="sz-users-page is-recharge-invoices">
      <div className="sz-users-head">
        <div>
          <h2>Recharge Invoices</h2>
          <p>Subscriber recharge ledger for {roleName}</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>Recharge Invoices</strong>
        </nav>
      </div>

      <form className="sz-users-filters" onSubmit={handleSearch}>
        <div className="sz-filter-grid sz-filter-grid-recharge">
          <label className="sz-filter-field">
            <span><i className="bx bx-calendar" /> Start</span>
            <input
              type="date"
              value={startDate}
              onChange={(e) => setStartDate(e.target.value)}
            />
          </label>

          <label className="sz-filter-field">
            <span><i className="bx bx-calendar-check" /> End</span>
            <input
              type="date"
              value={endDate}
              onChange={(e) => setEndDate(e.target.value)}
            />
          </label>

          <label className="sz-filter-field">
            <span><i className="bx bx-user-circle" /> Manager</span>
            <select
              value={managerId}
              disabled={managersLoading || !userId}
              onChange={(e) => setManagerId(e.target.value)}
            >
              {managersLoading && <option value="">Loading…</option>}
              {!managersLoading && managerOptions.map((opt) => (
                <option key={opt.value} value={opt.value}>{opt.label}</option>
              ))}
            </select>
          </label>

          <button type="submit" className="sz-filter-submit">
            <i className="bx bx-search-alt-2" />
            Search
          </button>
        </div>
      </form>

      {error && <div className="sz-users-error">{error}</div>}

      {!searched && !loading ? (
        <div className="sz-topup-shell">
          <div className="sz-topup-idle">
            <div className="sz-topup-idle-icon"><i className="bx bx-refresh" /></div>
            <h3>Ready to pull recharges</h3>
            <p>Pick date range &amp; manager, then hit <strong>Search</strong>.</p>
          </div>
        </div>
      ) : (
        <div className="sz-topup-shell is-recharge">
          <div className={`sz-topup-stats sz-rch-stats${showCommission ? ' has-commission' : ''}`} aria-label="Invoice summary">
            <div className="sz-topup-stat">
              <span>Entries</span>
              <strong>{loading ? '…' : formatCount(stats.total)}</strong>
            </div>
            {showCommission && (
              <div className="sz-topup-stat is-comm">
                <span>Commission</span>
                <strong>{loading ? '…' : formatMoney(stats.totalCommission)}</strong>
                <small>PKR</small>
              </div>
            )}
            <div className="sz-topup-stat is-recv">
              <span>Total</span>
              <strong>{loading ? '…' : formatMoney(stats.totalAmt)}</strong>
              <small>PKR</small>
            </div>
            <div className="sz-topup-stat">
              <span>Showing</span>
              <strong>{loading ? '…' : `${from}–${to}`}</strong>
              <small>of {formatCount(total)}</small>
            </div>
          </div>

          <div className="sz-topup-toolbar">
            <div className="sz-topup-toolbar-left">
              <div className="sz-rows-select">
                <select
                  value={pageLength}
                  onChange={(e) => {
                    setPageLength(Number(e.target.value));
                    setPage(0);
                  }}
                  aria-label="Rows per page"
                >
                  {PAGE_LENGTHS.map((n) => (
                    <option key={n} value={n}>{n} rows</option>
                  ))}
                </select>
              </div>
              <span className="sz-users-count">
                {loading ? 'Loading…' : `${from}–${to} of ${formatCount(total)}`}
              </span>
              <div className="sz-export-btns">
                <button
                  type="button"
                  className="sz-export-btn is-excel"
                  disabled={loading || !filteredRows.length}
                  onClick={handleExcel}
                >
                  <i className="bx bx-file" /> Excel
                </button>
                <button
                  type="button"
                  className="sz-export-btn is-pdf"
                  disabled={loading || !filteredRows.length}
                  onClick={handlePdf}
                >
                  <i className="bx bxs-file-pdf" /> PDF
                </button>
              </div>
            </div>
            <div className="sz-users-search">
              <i className="bx bx-search" />
              <input
                type="search"
                placeholder="Filter user, service, tran…"
                value={quickSearch}
                onChange={(e) => {
                  setQuickSearch(e.target.value);
                  setPage(0);
                }}
              />
            </div>
          </div>

          <div className="sz-topup-ledger" role="list">
            {loading ? (
              <div className="sz-topup-empty">
                <span className="sz-users-spinner" />
                Loading invoices…
              </div>
            ) : pageRows.length === 0 ? (
              <div className="sz-topup-empty">No recharge invoices found</div>
            ) : (
              pageRows.map((row, idx) => {
                const { date, time } = splitDateTime(row.datetime);
                const sub = row.sub || {};
                const username = sub.username || row.username || '—';
                const tranId = row.tranID || row.tranId || '—';
                const invType = row.invType || row.Invtype || '—';
                const copied = copiedId && copiedId === String(tranId);
                return (
                  <article
                    key={`${tranId}-${row.datetime}-${idx}`}
                    className="sz-topup-row sz-rch-row is-recv"
                    role="listitem"
                  >
                    <div className="sz-topup-rail" aria-hidden="true" />

                    <div className="sz-topup-when">
                      <span className="sz-topup-idx">#{from + idx}</span>
                      <strong>{date}</strong>
                      <small>{time || '—'}</small>
                    </div>

                    <div className="sz-rch-user">
                      <Link
                        to={`/subscriber_info/${encodeURIComponent(username)}`}
                        className="sz-rch-user-link"
                      >
                        {username}
                      </Link>
                      <strong className="sz-rch-name">{fullName(sub, row)}</strong>
                      <small className="sz-rch-contact">
                        {[sub.mobile, sub.address].filter(Boolean).join(' · ') || '—'}
                      </small>
                    </div>

                    <div className="sz-topup-meta sz-rch-meta">
                      <button
                        type="button"
                        className={`sz-topup-tran ${copied ? 'is-copied' : ''}`}
                        title="Copy TranID"
                        onClick={() => handleCopy(tranId)}
                      >
                        <i className={`bx ${copied ? 'bx-check' : 'bx-copy'}`} />
                        <span>{tranId}</span>
                      </button>
                      <span className="sz-topup-pay">{invType}</span>
                      <span className="sz-topup-pay">{row.srvname || '—'}</span>
                      <span className="sz-topup-note">
                        Days {row.qty ?? '—'}
                      </span>
                    </div>

                    <div className="sz-rch-exp">
                      <div>
                        <span>Last Exp.</span>
                        <strong>{row.lastExpirationDate || '—'}</strong>
                      </div>
                      <div>
                        <span>New Exp.</span>
                        <strong>{row.newExpirationDate || '—'}</strong>
                      </div>
                    </div>

                    <div className="sz-topup-side">
                      <span className="sz-topup-badge is-recv">
                        <i className="bx bx-refresh" />
                        RECHARGE
                      </span>
                      {showCommission && (
                        <div className="sz-rch-commission">
                          <span>Commission</span>
                          <strong>{formatMoney(row.commission)}</strong>
                        </div>
                      )}
                      <div className="sz-topup-amount is-recv">
                        <small>PKR</small>
                        <strong>{formatMoney(row.priceNum)}</strong>
                      </div>
                    </div>
                  </article>
                );
              })
            )}
          </div>

          <div className="sz-rch-footer-total">
            {showCommission && (
              <em className="sz-rch-footer-comm">
                Commission {formatMoney(stats.totalCommission)} PKR
              </em>
            )}
            <span>Total</span>
            <strong>{formatMoney(stats.totalAmt)} PKR</strong>
          </div>

          {totalPages > 1 && (
            <div className="sz-users-pager sz-topup-pager">
              <button
                type="button"
                className="sz-pager-btn"
                disabled={page === 0}
                onClick={() => setPage((p) => p - 1)}
              >
                <i className="bx bx-chevron-left" /> Previous
              </button>
              <span>Page {page + 1} of {totalPages}</span>
              <button
                type="button"
                className="sz-pager-btn"
                disabled={page + 1 >= totalPages}
                onClick={() => setPage((p) => p + 1)}
              >
                Next <i className="bx bx-chevron-right" />
              </button>
            </div>
          )}
        </div>
      )}
    </div>
  );
}
