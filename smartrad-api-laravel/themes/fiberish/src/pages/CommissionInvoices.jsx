import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { getCommissionTopupInvoice } from '../services/api';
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
  return Number(n || 0).toLocaleString('en-IN');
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

export default function CommissionInvoices() {
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const roleName = ROLE_NAMES[Number(rolesId)] || manager?.actype || 'Manager';
  const defaults = useMemo(() => monthDefaults(), []);

  const [startDate, setStartDate] = useState(defaults.startDate);
  const [endDate, setEndDate] = useState(defaults.endDate);

  const [applied, setApplied] = useState(null);
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [searched, setSearched] = useState(false);
  const [copiedId, setCopiedId] = useState('');

  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(100);
  const [quickSearch, setQuickSearch] = useState('');

  const loadRows = useCallback(async () => {
    if (!userId || !applied) return;
    setLoading(true);
    setError('');
    try {
      const { data } = await getCommissionTopupInvoice(
        userId,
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
      setError(err.response?.data?.message || 'Failed to load commission invoices');
      setSearched(true);
    } finally {
      setLoading(false);
    }
  }, [userId, applied]);

  useEffect(() => {
    loadRows();
  }, [loadRows]);

  const enriched = useMemo(
    () =>
      rows.map((row) => ({
        ...row,
        isReceived: String(row.senderId) !== String(userId),
        amountNum: parseAmount(row.amount),
      })),
    [rows, userId],
  );

  const filteredRows = useMemo(() => {
    const q = quickSearch.trim().toLowerCase();
    if (!q) return enriched;
    return enriched.filter((row) => {
      const hay = [
        row.datetime,
        row.tranID,
        row.senderName,
        row.recevierName,
        row.payment_type,
        row.Invtype,
        row.amount,
        row.remarks,
      ]
        .map((v) => String(v ?? '').toLowerCase())
        .join(' ');
      return hay.includes(q);
    });
  }, [enriched, quickSearch]);

  const stats = useMemo(() => {
    let received = 0;
    let sent = 0;
    let receivedAmt = 0;
    let sentAmt = 0;
    filteredRows.forEach((row) => {
      if (row.isReceived) {
        received += 1;
        receivedAmt += row.amountNum;
      } else {
        sent += 1;
        sentAmt += row.amountNum;
      }
    });
    return {
      total: filteredRows.length,
      received,
      sent,
      receivedAmt,
      sentAmt,
      net: receivedAmt - sentAmt,
    };
  }, [filteredRows]);

  const total = filteredRows.length;
  const totalPages = pageLength > 0 ? Math.max(1, Math.ceil(total / pageLength)) : 1;
  const from = total === 0 ? 0 : page * pageLength + 1;
  const to = Math.min(total, (page + 1) * pageLength);
  const pageRows = filteredRows.slice(page * pageLength, page * pageLength + pageLength);

  const handleSearch = (e) => {
    e.preventDefault();
    setPage(0);
    setQuickSearch('');
    setApplied({ startDate, endDate });
  };

  const handleCopy = (tranId) => {
    copyTranId(tranId);
    setCopiedId(String(tranId));
    window.setTimeout(() => {
      setCopiedId((cur) => (cur === String(tranId) ? '' : cur));
    }, 1200);
  };

  const exportColumns = useMemo(() => [
    { label: 'DateTime', value: (r) => r.datetime || '' },
    { label: 'TranID', value: (r) => r.tranID || '' },
    { label: 'Sender', value: (r) => r.senderName || '' },
    { label: 'Receiver', value: (r) => r.recevierName || '' },
    { label: 'Payment Type', value: (r) => r.payment_type || '' },
    { label: 'Type', value: (r) => (r.isReceived ? 'RECEIVED' : 'SEND') },
    { label: 'Amount', value: (r) => r.amount ?? '' },
    { label: 'Remarks', value: (r) => r.remarks || '' },
  ], []);

  const exportMeta = applied
    ? `${applied.startDate} to ${applied.endDate} · ${roleName}`
    : roleName;

  const handleExcel = () => {
    if (!filteredRows.length) return;
    downloadExcel(`commission-invoices-${applied?.startDate || 'export'}`, exportColumns, filteredRows);
  };

  const handlePdf = () => {
    if (!filteredRows.length) return;
    downloadPdf('Commission Topup Invoices', exportColumns, filteredRows, exportMeta);
  };

  return (
    <div className="sz-users-page is-topup-invoices is-commission-invoices">
      <div className="sz-users-head">
        <div>
          <h2>Commission Topup Invoices</h2>
          <p>Commission wallet topup ledger for {roleName}</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>Commission Topup Invoices</strong>
        </nav>
      </div>

      <form className="sz-users-filters" onSubmit={handleSearch}>
        <div className="sz-filter-grid sz-filter-grid-commission">
          <label className="sz-filter-field">
            <span><i className="bx bx-calendar" /> Start Date</span>
            <input
              type="date"
              value={startDate}
              onChange={(e) => setStartDate(e.target.value)}
            />
          </label>

          <label className="sz-filter-field">
            <span><i className="bx bx-calendar-check" /> End Date</span>
            <input
              type="date"
              value={endDate}
              onChange={(e) => setEndDate(e.target.value)}
            />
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
            <div className="sz-topup-idle-icon"><i className="bx bx-wallet-alt" /></div>
            <h3>Ready to pull commission ledger</h3>
            <p>Pick start &amp; end date, then hit <strong>Search</strong>.</p>
          </div>
        </div>
      ) : (
        <div className="sz-topup-shell">
          <div className="sz-topup-stats" aria-label="Invoice summary">
            <div className="sz-topup-stat">
              <span>Entries</span>
              <strong>{loading ? '…' : formatCount(stats.total)}</strong>
            </div>
            <div className="sz-topup-stat is-recv">
              <span>Received</span>
              <strong>{loading ? '…' : formatCount(stats.received)}</strong>
              <small>+{formatMoney(stats.receivedAmt)} PKR</small>
            </div>
            <div className="sz-topup-stat is-send">
              <span>Sent</span>
              <strong>{loading ? '…' : formatCount(stats.sent)}</strong>
              <small>−{formatMoney(stats.sentAmt)} PKR</small>
            </div>
            <div className={`sz-topup-stat is-net ${stats.net >= 0 ? 'is-up' : 'is-down'}`}>
              <span>Net</span>
              <strong>{loading ? '…' : `${stats.net >= 0 ? '+' : ''}${formatMoney(stats.net)}`}</strong>
              <small>PKR</small>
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
                placeholder="Filter tran, receiver, remarks…"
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
              <div className="sz-topup-empty">No commission invoices found</div>
            ) : (
              pageRows.map((row, idx) => {
                const { date, time } = splitDateTime(row.datetime);
                const isRecv = row.isReceived;
                const copied = copiedId && copiedId === String(row.tranID);
                return (
                  <article
                    key={`${row.tranID}-${row.datetime}-${idx}`}
                    className={`sz-topup-row ${isRecv ? 'is-recv' : 'is-send'}`}
                    role="listitem"
                  >
                    <div className="sz-topup-rail" aria-hidden="true" />

                    <div className="sz-topup-when">
                      <span className="sz-topup-idx">#{from + idx}</span>
                      <strong>{date}</strong>
                      <small>{time || '—'}</small>
                    </div>

                    <div className="sz-topup-flow">
                      <div className="sz-topup-party">
                        <span>From</span>
                        <strong title={row.senderName || ''}>{row.senderName || '—'}</strong>
                      </div>
                      <div className="sz-topup-arrow" aria-hidden="true">
                        <i className={`bx ${isRecv ? 'bx-down-arrow-alt' : 'bx-right-arrow-alt'}`} />
                      </div>
                      <div className="sz-topup-party">
                        <span>To</span>
                        <strong title={row.recevierName || ''}>{row.recevierName || '—'}</strong>
                      </div>
                    </div>

                    <div className="sz-topup-meta">
                      <button
                        type="button"
                        className={`sz-topup-tran ${copied ? 'is-copied' : ''}`}
                        title="Copy TranID"
                        onClick={() => handleCopy(row.tranID)}
                      >
                        <i className={`bx ${copied ? 'bx-check' : 'bx-copy'}`} />
                        <span>{row.tranID || '—'}</span>
                      </button>
                      <span className="sz-topup-pay">{row.payment_type || '—'}</span>
                      {row.remarks ? (
                        <span className="sz-topup-note" title={row.remarks}>{row.remarks}</span>
                      ) : null}
                    </div>

                    <div className="sz-topup-side">
                      <span className={`sz-topup-badge ${isRecv ? 'is-recv' : 'is-send'}`}>
                        <i className={`bx ${isRecv ? 'bx-log-in-circle' : 'bx-log-out-circle'}`} />
                        {isRecv ? 'RECEIVED' : 'SEND'}
                      </span>
                      <div className={`sz-topup-amount ${isRecv ? 'is-recv' : 'is-send'}`}>
                        <small>PKR</small>
                        <strong>{isRecv ? '+' : '−'}{row.amount ?? '0'}</strong>
                      </div>
                    </div>
                  </article>
                );
              })
            )}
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
