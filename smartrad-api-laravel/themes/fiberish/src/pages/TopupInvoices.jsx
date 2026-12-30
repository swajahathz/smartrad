import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { getManagerHierarchy, getTopupInvoice } from '../services/api';
import { STORAGE_BASE_URL } from '../config/api';
import { downloadExcel, downloadPdf } from '../utils/exportReport';

const PAGE_LENGTHS = [25, 50, 100, 250, 500];

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'Subdealer',
  6: 'Junior',
};

const TYPE_OPTIONS = [
  { value: '1', label: 'All' },
  { value: '3', label: 'Topup Received' },
  { value: '2', label: 'Topup Send' },
];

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

function topupProofUrl(row) {
  const path = String(row?.proof_image || '').trim();
  if (!path) return '';
  return `${STORAGE_BASE_URL}/storage/${path.replace(/^\//, '')}`;
}

function splitDateTime(datetime) {
  if (!datetime) return { date: '—', time: '' };
  const parts = String(datetime).trim().split(/\s+/);
  return { date: parts[0] || '—', time: parts.slice(1).join(' ') };
}

export default function TopupInvoices() {
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const roleName = ROLE_NAMES[Number(rolesId)] || manager?.actype || 'Manager';
  const defaults = useMemo(() => monthDefaults(), []);

  const [startDate, setStartDate] = useState(defaults.startDate);
  const [endDate, setEndDate] = useState(defaults.endDate);
  const [type, setType] = useState('1');
  const [receiverId, setReceiverId] = useState('0');

  const [applied, setApplied] = useState(null);
  const [managers, setManagers] = useState([]);
  const [managersLoading, setManagersLoading] = useState(true);
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [searched, setSearched] = useState(false);
  const [copiedId, setCopiedId] = useState('');
  const [proofPreview, setProofPreview] = useState('');

  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(100);
  const [quickSearch, setQuickSearch] = useState('');

  useEffect(() => {
    if (!userId) return;
    setManagersLoading(true);
    getManagerHierarchy(false)
      .then(({ data }) => setManagers(Array.isArray(data) ? data : []))
      .catch(() => setManagers([]))
      .finally(() => setManagersLoading(false));
  }, [userId]);

  const loadRows = useCallback(async () => {
    if (!userId || !applied) return;
    setLoading(true);
    setError('');
    try {
      const { data } = await getTopupInvoice(
        userId,
        applied.startDate,
        applied.endDate,
        applied.type,
        applied.receiverId,
      );
      if (data?.message && !Array.isArray(data)) {
        setRows([]);
      } else {
        setRows(Array.isArray(data) ? data : []);
      }
      setSearched(true);
    } catch (err) {
      setRows([]);
      setError(err.response?.data?.message || 'Failed to load topup invoices');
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
    setApplied({
      startDate,
      endDate,
      type,
      receiverId,
    });
  };

  const handleCopy = (tranId) => {
    copyTranId(tranId);
    setCopiedId(String(tranId));
    window.setTimeout(() => {
      setCopiedId((cur) => (cur === String(tranId) ? '' : cur));
    }, 1200);
  };

  const topupExportColumns = useMemo(() => [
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
    downloadExcel(`topup-invoices-${applied?.startDate || 'export'}`, topupExportColumns, filteredRows);
  };

  const handlePdf = () => {
    if (!filteredRows.length) return;
    downloadPdf('Topup Invoices', topupExportColumns, filteredRows, exportMeta);
  };

  return (
    <div className="sz-users-page is-topup-invoices">
      <div className="sz-users-head">
        <div>
          <h2>Topup Invoices</h2>
          <p>Wallet topup ledger for {roleName}</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>Topup Invoices</strong>
        </nav>
      </div>

      <form className="sz-users-filters" onSubmit={handleSearch}>
        <div className="sz-filter-grid sz-filter-grid-topup">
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
            <span><i className="bx bx-filter-alt" /> Type</span>
            <select value={type} onChange={(e) => setType(e.target.value)}>
              {TYPE_OPTIONS.map((opt) => (
                <option key={opt.value} value={opt.value}>{opt.label}</option>
              ))}
            </select>
          </label>

          <label className="sz-filter-field">
            <span><i className="bx bx-user-circle" /> Receiver</span>
            <select
              value={receiverId}
              disabled={managersLoading}
              onChange={(e) => setReceiverId(e.target.value)}
            >
              <option value="0">All</option>
              {managers.map((m) => {
                const rLabel = m.actype || ROLE_NAMES[Number(m.roles_id)] || 'Manager';
                return (
                  <option key={m.user_id} value={String(m.user_id)}>
                    {m.managername || m.username || m.user_id} | {rLabel}
                  </option>
                );
              })}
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
            <div className="sz-topup-idle-icon"><i className="bx bx-receipt" /></div>
            <h3>Ready to pull ledger</h3>
            <p>Pick date range, type &amp; receiver, then hit <strong>Search</strong>.</p>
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
                placeholder="Filter tran, names, remarks…"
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
              <div className="sz-topup-empty">No topup invoices found</div>
            ) : (
              pageRows.map((row, idx) => {
                const { date, time } = splitDateTime(row.datetime);
                const isRecv = row.isReceived;
                const copied = copiedId && copiedId === String(row.tranID);
                const proofUrl = topupProofUrl(row);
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
                      {proofUrl ? (
                        <button
                          type="button"
                          className="sz-topup-proof"
                          title="View payment proof"
                          onClick={() => setProofPreview(proofUrl)}
                        >
                          <i className="bx bx-image" />
                        </button>
                      ) : null}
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

      {proofPreview ? (
        <div className="sz-proof-lightbox" onClick={() => setProofPreview('')} role="dialog" aria-modal="true">
          <button type="button" className="sz-proof-lightbox-close" aria-label="Close">
            <i className="bx bx-x" />
          </button>
          <img src={proofPreview} alt="Payment proof" onClick={(e) => e.stopPropagation()} />
        </div>
      ) : null}
    </div>
  );
}
