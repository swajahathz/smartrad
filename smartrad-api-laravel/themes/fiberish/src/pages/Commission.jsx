import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import {
  collectCommission,
  getCommissionDashboard,
  getCommissionReport,
} from '../services/api';
import { downloadExcel, downloadPdf } from '../utils/exportReport';
import Modal from '../components/ui/Modal';

const PAGE_LENGTHS = [25, 50, 100, 250, 500];

const ROLE_NAMES = {
  2: 'Admin',
  3: 'Franchise',
  4: 'Dealer',
  5: 'Subdealer',
  6: 'Junior',
};

const STATUS_OPTIONS = [
  { value: '0', label: 'All' },
  { value: '1', label: 'Received' },
  { value: '2', label: 'Pending' },
  { value: '3', label: 'Isolate' },
];

const COMM_FIELDS = {
  2: { amount: 'adminCommission', status: 'admincStatus' },
  3: { amount: 'franchiseCommission', status: 'franchisecStatus' },
  4: { amount: 'dealerCommission', status: 'dealercStatus' },
  5: { amount: 'subdealerCommission', status: 'subdealercStatus' },
  6: { amount: 'juniordealerCommission', status: 'juniordealercStatus' },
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

function makeTranId() {
  const bytes = new Uint8Array(6);
  crypto.getRandomValues(bytes);
  return Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join('');
}

function copyTranId(tranId) {
  if (!tranId) return;
  navigator.clipboard?.writeText(String(tranId)).catch(() => {});
}

function formatRowDate(row) {
  if (row.date) return String(row.date);
  if (!row.created_at) return '—';
  const d = new Date(String(row.created_at).replace(' ', 'T'));
  if (Number.isNaN(d.getTime())) return String(row.created_at);
  return `${pad(d.getDate())}-${pad(d.getMonth() + 1)}-${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
}

function isolationRemaining(createdAt, nowMs) {
  if (!createdAt) return '00h 00m';
  const created = new Date(String(createdAt).replace(' ', 'T'));
  const release = created.getTime() + 24 * 60 * 60 * 1000;
  const diff = release - nowMs;
  if (diff <= 0) return '00h 00m';
  const hours = Math.floor(diff / (1000 * 60 * 60));
  const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
  return `${hours}h ${minutes}m`;
}

function rowStatus(row, statusKey) {
  const st = row[statusKey];
  if (st === 'P') return 'received';
  if (Number(row.isolate) === 0) return 'isolate';
  return 'pending';
}

export default function Commission() {
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const role = Number(rolesId);
  const roleName = ROLE_NAMES[role] || manager?.actype || 'Manager';
  const fields = COMM_FIELDS[role] || COMM_FIELDS[2];
  const defaults = useMemo(() => monthDefaults(), []);

  const [stats, setStats] = useState({
    thismonth: 0,
    lastmonth: 0,
    alltime: 0,
    pending: 0,
    isolated: 0,
  });
  const [statsLoading, setStatsLoading] = useState(true);
  const [statsError, setStatsError] = useState('');

  const [startDate, setStartDate] = useState(defaults.startDate);
  const [endDate, setEndDate] = useState(defaults.endDate);
  const [status, setStatus] = useState('0');
  const [applied, setApplied] = useState(null);

  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [searched, setSearched] = useState(false);
  const [copiedId, setCopiedId] = useState('');
  const [nowMs, setNowMs] = useState(() => Date.now());

  const [page, setPage] = useState(0);
  const [pageLength, setPageLength] = useState(100);
  const [quickSearch, setQuickSearch] = useState('');

  const [collectOpen, setCollectOpen] = useState(false);
  const [collectTranId, setCollectTranId] = useState('');
  const [collectPhase, setCollectPhase] = useState('ready'); // ready | processing | success | error
  const [collectError, setCollectError] = useState('');
  const [collecting, setCollecting] = useState(false);

  const loadStats = useCallback(async () => {
    setStatsLoading(true);
    setStatsError('');
    try {
      const { data } = await getCommissionDashboard();
      setStats({
        thismonth: parseAmount(data?.thismonth),
        lastmonth: parseAmount(data?.lastmonth),
        alltime: parseAmount(data?.alltime),
        pending: parseAmount(data?.pending),
        isolated: parseAmount(data?.isolated),
      });
    } catch (err) {
      setStatsError(err.response?.data?.message || 'Failed to load commission stats');
    } finally {
      setStatsLoading(false);
    }
  }, []);

  useEffect(() => {
    loadStats();
  }, [loadStats]);

  useEffect(() => {
    const hasIsolate = rows.some(
      (r) => rowStatus(r, fields.status) === 'isolate',
    );
    if (!hasIsolate) return undefined;
    const id = window.setInterval(() => setNowMs(Date.now()), 60000);
    return () => window.clearInterval(id);
  }, [rows, fields.status]);

  const loadRows = useCallback(async () => {
    if (!applied) return;
    setLoading(true);
    setError('');
    try {
      const { data } = await getCommissionReport(
        applied.startDate,
        applied.endDate,
        applied.status,
      );
      if (data?.message && !Array.isArray(data)) {
        setRows([]);
      } else {
        setRows(Array.isArray(data) ? data : []);
      }
      setSearched(true);
    } catch (err) {
      setRows([]);
      setError(err.response?.data?.message || 'Failed to load commission report');
      setSearched(true);
    } finally {
      setLoading(false);
    }
  }, [applied]);

  useEffect(() => {
    loadRows();
  }, [loadRows]);

  const enriched = useMemo(
    () =>
      rows.map((row, idx) => {
        const amountNum = parseAmount(row[fields.amount]);
        return {
          ...row,
          amountNum,
          statusKind: rowStatus(row, fields.status),
          displayDate: formatRowDate(row),
          tranKey: row.tranId || row.tranID || '',
          runningTotal: parseAmount(row.total_commission_amount),
          _idx: idx,
        };
      }),
    [rows, fields.amount, fields.status],
  );

  const filteredRows = useMemo(() => {
    const q = quickSearch.trim().toLowerCase();
    if (!q) return enriched;
    return enriched.filter((row) => {
      const hay = [
        row.displayDate,
        row.tranKey,
        row.user_id_name,
        row.actype,
        row.username,
        row.amountNum,
        row.runningTotal,
        row.statusKind,
      ]
        .map((v) => String(v ?? '').toLowerCase())
        .join(' ');
      return hay.includes(q);
    });
  }, [enriched, quickSearch]);

  const reportTotal = useMemo(
    () => filteredRows.reduce((sum, r) => sum + r.amountNum, 0),
    [filteredRows],
  );

  const total = filteredRows.length;
  const totalPages = pageLength > 0 ? Math.max(1, Math.ceil(total / pageLength)) : 1;
  const from = total === 0 ? 0 : page * pageLength + 1;
  const to = Math.min(total, (page + 1) * pageLength);
  const pageRows = filteredRows.slice(page * pageLength, page * pageLength + pageLength);

  const handleSearch = (e) => {
    e.preventDefault();
    setPage(0);
    setQuickSearch('');
    setApplied({ startDate, endDate, status });
  };

  const handleCopy = (tranId) => {
    copyTranId(tranId);
    setCopiedId(String(tranId));
    window.setTimeout(() => {
      setCopiedId((cur) => (cur === String(tranId) ? '' : cur));
    }, 1200);
  };

  const openCollect = () => {
    setCollectTranId(makeTranId());
    setCollectPhase('ready');
    setCollectError('');
    setCollectOpen(true);
  };

  const closeCollect = () => {
    if (collecting) return;
    setCollectOpen(false);
    if (collectPhase === 'success') {
      loadStats();
      if (applied) loadRows();
    }
  };

  const handleCollect = async () => {
    if (!userId || collecting) return;
    setCollecting(true);
    setCollectPhase('processing');
    setCollectError('');
    try {
      const { data } = await collectCommission(userId, collectTranId);
      if (data?.status === 1) {
        setCollectPhase('success');
      } else {
        setCollectPhase('error');
        setCollectError(data?.error || data?.msg || 'Bad transaction');
      }
    } catch (err) {
      setCollectPhase('error');
      setCollectError(
        err.response?.data?.error
        || err.response?.data?.message
        || 'Something went wrong',
      );
    } finally {
      setCollecting(false);
    }
  };

  const exportColumns = useMemo(() => [
    { label: 'DateTime', value: (r) => r.displayDate || '' },
    { label: 'TranID', value: (r) => r.tranKey || '' },
    { label: 'Owner', value: (r) => r.user_id_name || '' },
    { label: 'Account Type', value: (r) => r.actype || '' },
    { label: 'Subscriber', value: (r) => r.username || '' },
    { label: 'Commission', value: (r) => formatMoney(r.amountNum) },
    { label: 'Commission Total', value: (r) => formatMoney(r.runningTotal) },
    {
      label: 'Status',
      value: (r) => {
        if (r.statusKind === 'received') return 'RECEIVED';
        if (r.statusKind === 'isolate') return 'ISOLATE';
        return 'PENDING';
      },
    },
  ], []);

  const exportMeta = applied
    ? `${applied.startDate} to ${applied.endDate} · Status ${STATUS_OPTIONS.find((s) => s.value === applied.status)?.label || 'All'} · ${roleName}`
    : roleName;

  const handleExcel = () => {
    if (!filteredRows.length) return;
    downloadExcel(`commission-${applied?.startDate || 'export'}`, exportColumns, filteredRows);
  };

  const handlePdf = () => {
    if (!filteredRows.length) return;
    downloadPdf('Commission Report', exportColumns, filteredRows, exportMeta);
  };

  const invoiceDate = useMemo(() => {
    const d = new Date();
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }, [collectOpen]);

  return (
    <div className="sz-users-page is-commission-page">
      <div className="sz-users-head">
        <div>
          <h2>Commission</h2>
          <p>Track, filter & collect commission for {roleName}</p>
        </div>
        <nav className="sz-users-crumb" aria-label="Breadcrumb">
          <Link to="/dashboard">Dashboard</Link>
          <span>/</span>
          <strong>Commission</strong>
        </nav>
      </div>

      {statsError && <div className="sz-users-error">{statsError}</div>}

      <div className="sz-comm-stats" aria-label="Commission summary">
        <div className="sz-comm-stat">
          <span>This Month</span>
          <strong>{statsLoading ? '…' : formatMoney(stats.thismonth)}</strong>
        </div>
        <div className="sz-comm-stat">
          <span>Last Month</span>
          <strong>{statsLoading ? '…' : formatMoney(stats.lastmonth)}</strong>
        </div>
        <div className="sz-comm-stat">
          <span>All Time</span>
          <strong>{statsLoading ? '…' : formatMoney(stats.alltime)}</strong>
        </div>
        <div className="sz-comm-stat is-isolate">
          <span>Isolated Commission</span>
          <strong>{statsLoading ? '…' : formatMoney(stats.isolated)}</strong>
        </div>
        <div className="sz-comm-stat is-pending">
          <div className="sz-comm-pending-row">
            <div>
              <span>Pending Commission</span>
              <strong>{statsLoading ? '…' : formatMoney(stats.pending)}</strong>
            </div>
            <button
              type="button"
              className="sz-comm-collect-btn"
              disabled={statsLoading || stats.pending <= 0}
              onClick={openCollect}
            >
              Collect
            </button>
          </div>
        </div>
      </div>

      <form className="sz-users-filters" onSubmit={handleSearch}>
        <div className="sz-filter-grid sz-filter-grid-commission-page">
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
          <label className="sz-filter-field">
            <span><i className="bx bx-filter-alt" /> Status</span>
            <select value={status} onChange={(e) => setStatus(e.target.value)}>
              {STATUS_OPTIONS.map((opt) => (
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
            <div className="sz-topup-idle-icon"><i className="bx bx-dollar-circle" /></div>
            <h3>Ready to pull commission report</h3>
            <p>Pick dates &amp; status, then hit <strong>Search</strong>.</p>
          </div>
        </div>
      ) : (
        <div className="sz-topup-shell">
          <div className="sz-topup-stats" aria-label="Report summary">
            <div className="sz-topup-stat">
              <span>Entries</span>
              <strong>{loading ? '…' : formatCount(total)}</strong>
            </div>
            <div className="sz-topup-stat is-recv">
              <span>Total Commission</span>
              <strong>{loading ? '…' : formatMoney(reportTotal)}</strong>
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
                placeholder="Filter owner, user, tran…"
                value={quickSearch}
                onChange={(e) => {
                  setQuickSearch(e.target.value);
                  setPage(0);
                }}
              />
            </div>
          </div>

          <div className="sz-topup-ledger sz-comm-ledger" role="list">
            {loading ? (
              <div className="sz-topup-empty">
                <span className="sz-users-spinner" />
                Loading report…
              </div>
            ) : pageRows.length === 0 ? (
              <div className="sz-topup-empty">No commission records found</div>
            ) : (
              pageRows.map((row, idx) => {
                const copied = copiedId && copiedId === String(row.tranKey);
                return (
                  <article
                    key={`${row.tranKey}-${row.created_at}-${row._idx}`}
                    className={`sz-topup-row sz-comm-row is-${row.statusKind}`}
                    role="listitem"
                  >
                    <div className="sz-topup-rail" aria-hidden="true" />

                    <div className="sz-topup-when">
                      <span className="sz-topup-idx">#{from + idx}</span>
                      <strong>{row.displayDate}</strong>
                    </div>

                    <div className="sz-comm-main">
                      <div className="sz-comm-owner">
                        <strong title={row.user_id_name || ''}>{row.user_id_name || '—'}</strong>
                        <span className="sz-comm-actype">{row.actype || '—'}</span>
                      </div>
                      <div className="sz-comm-sub">
                        <span>Subscriber</span>
                        <strong title={row.username || ''}>{row.username || '—'}</strong>
                      </div>
                    </div>

                    <div className="sz-topup-meta">
                      <button
                        type="button"
                        className={`sz-topup-tran ${copied ? 'is-copied' : ''}`}
                        title="Copy TranID"
                        onClick={() => handleCopy(row.tranKey)}
                      >
                        <i className={`bx ${copied ? 'bx-check' : 'bx-copy'}`} />
                        <span>{row.tranKey || '—'}</span>
                      </button>
                      <span className="sz-topup-pay">Running {formatMoney(row.runningTotal)}</span>
                    </div>

                    <div className="sz-topup-side">
                      {row.statusKind === 'received' && (
                        <span className="sz-topup-badge is-recv">
                          <i className="bx bx-check-circle" /> RECEIVED
                        </span>
                      )}
                      {row.statusKind === 'pending' && (
                        <span className="sz-topup-badge is-send">
                          <i className="bx bx-time-five" /> PENDING
                        </span>
                      )}
                      {row.statusKind === 'isolate' && (
                        <span className="sz-comm-isolate-badge">
                          <span className="sz-topup-badge is-isolate">
                            <i className="bx bx-lock-alt" /> ISOLATE
                          </span>
                          <small>{isolationRemaining(row.created_at, nowMs)} left</small>
                        </span>
                      )}
                      <div className="sz-topup-amount is-recv">
                        <small>PKR</small>
                        <strong>{formatMoney(row.amountNum)}</strong>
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

      <Modal
        show={collectOpen}
        onClose={closeCollect}
        title="Create Invoice"
        size="modal-dialog-centered"
        footer={
          collectPhase === 'ready' || collectPhase === 'error' ? (
            <>
              <button type="button" className="btn btn-light" onClick={closeCollect}>
                Cancel
              </button>
              <button
                type="button"
                className="btn btn-success"
                disabled={collecting}
                onClick={handleCollect}
              >
                Collect Commission
              </button>
            </>
          ) : collectPhase === 'success' ? (
            <button type="button" className="btn btn-primary" onClick={closeCollect}>
              Done
            </button>
          ) : null
        }
      >
        {collectPhase === 'processing' ? (
          <div className="sz-comm-modal-state">
            <span className="sz-users-spinner" />
            <p>Transaction Processing…</p>
          </div>
        ) : collectPhase === 'success' ? (
          <div className="sz-comm-modal-state is-ok">
            <i className="bx bx-check-circle" />
            <h5>Transaction Successful</h5>
            <p>Pending commission credited to wallet.</p>
            <button type="button" className="sz-comm-refresh-link" onClick={() => window.location.reload()}>
              <i className="bx bx-refresh" /> Refresh page
            </button>
          </div>
        ) : (
          <div className="sz-comm-modal-body">
            {collectError && <div className="sz-users-error">{collectError}</div>}
            <div className="sz-comm-modal-meta">
              <div>
                <span>Transaction ID</span>
                <strong>#{collectTranId}</strong>
              </div>
              <div>
                <span>Invoice Date</span>
                <strong>{invoiceDate}</strong>
              </div>
            </div>
            <div className="sz-comm-modal-note">
              This action will collect all pending commissions (released after 24 hours).
              Isolated commissions are not collectable until the isolation period ends.
            </div>
            <div className="sz-comm-modal-amount">
              <span>Pending amount</span>
              <strong>{formatMoney(stats.pending)} PKR</strong>
            </div>
          </div>
        )}
      </Modal>
    </div>
  );
}
