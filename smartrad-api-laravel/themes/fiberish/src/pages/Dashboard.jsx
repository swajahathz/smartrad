import { Link } from 'react-router-dom';
import { memo, useCallback, useEffect, useMemo, useRef, useState } from 'react';
import ReactApexChart from 'react-apexcharts';
import { useAuth } from '../context/AuthContext';
import OnlineBgGraph from '../components/dashboard/OnlineBgGraph';
import {
  getBadLogsReject,
  getDashboardInfo,
  getOnlineCountMainTotal,
  getTopupMonthlyChart,
} from '../services/api';

const BLUE = '#006EAC';

function formatStatCount(value) {
  return Number(value || 0).toLocaleString('en-IN');
}

function countDigits(formatted) {
  return String(formatted ?? '').replace(/\D/g, '').length || 1;
}

function MetricCard({ label, value, tone, loading, percent, meta, to }) {
  const digits = loading ? 1 : Math.min(countDigits(value), 7);
  const valueClass = `sz-metric-num digits-${digits}${loading ? ' sz-shimmer' : ''}`;

  return (
    <div className={`sz-metric sz-metric-${tone} ${to ? 'is-clickable' : ''}`}>
      <div className="sz-metric-top">
        <span className="sz-metric-label">{label}</span>
        {!loading && percent != null && (
          <span className="sz-metric-pct">{percent}%</span>
        )}
      </div>
      {to ? (
        <Link to={to} className="sz-metric-value-link">
          <h3 className={valueClass}>{loading ? '—' : value}</h3>
        </Link>
      ) : (
        <h3 className={valueClass}>{loading ? '—' : value}</h3>
      )}
      {meta && meta.length > 0 && (
        <div className="sz-metric-meta">
          {meta.map((item) => (
            item.to ? (
              <Link key={item.label} to={item.to} className="sz-metric-meta-row is-link">
                <span>{item.label}</span>
                <strong>{loading ? '—' : item.value}</strong>
              </Link>
            ) : (
              <div key={item.label} className="sz-metric-meta-row">
                <span>{item.label}</span>
                <strong>{loading ? '—' : item.value}</strong>
              </div>
            )
          ))}
        </div>
      )}
      {to && (
        <Link to={to} className="sz-metric-go">
          View all <i className="bx bx-right-arrow-alt" />
        </Link>
      )}
    </div>
  );
}

function useAnimatedNumber(target, duration = 900) {
  const [display, setDisplay] = useState(0);
  const prev = useRef(0);

  useEffect(() => {
    const end = Number(target) || 0;
    const start = prev.current;
    if (start === end) {
      setDisplay(end);
      return undefined;
    }
    const frameMs = 20;
    const steps = Math.max(1, Math.floor(duration / frameMs));
    const delta = (end - start) / steps;
    let step = 0;
    let current = start;
    const timer = setInterval(() => {
      step += 1;
      current += delta;
      if (step >= steps) {
        clearInterval(timer);
        current = end;
        prev.current = end;
      }
      setDisplay(Math.round(current));
    }, frameMs);
    return () => clearInterval(timer);
  }, [target, duration]);

  return display;
}

function TopupBarChart({ rolesId }) {
  const [chartData, setChartData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [mode, setMode] = useState('monthly');

  useEffect(() => {
    if (!rolesId) return;
    getTopupMonthlyChart(rolesId)
      .then(({ data }) => setChartData(data))
      .catch(() => setChartData(null))
      .finally(() => setLoading(false));
  }, [rolesId]);

  const values = chartData?.data ?? [];
  const labels = chartData?.labels ?? [];
  const maxIdx = values.reduce((best, val, idx, arr) => (Number(val) > Number(arr[best]) ? idx : best), 0);

  const series = useMemo(
    () => [{ name: 'Topup', data: values.map(Number) }],
    [values]
  );

  const options = useMemo(() => ({
    chart: {
      type: 'bar',
      height: 240,
      toolbar: { show: false },
      fontFamily: 'Plus Jakarta Sans, system-ui, sans-serif',
      background: 'transparent',
    },
    colors: [BLUE],
    plotOptions: {
      bar: {
        borderRadius: 8,
        columnWidth: '42%',
        distributed: true,
      },
    },
    fill: {
      type: 'gradient',
      gradient: {
        type: 'vertical',
        shadeIntensity: 0.3,
        opacityFrom: 1,
        opacityTo: 0.75,
        colorStops: values.map((_, idx) => (
          idx === maxIdx
            ? [
              { offset: 0, color: '#33a0d6', opacity: 1 },
              { offset: 100, color: BLUE, opacity: 1 },
            ]
            : [
              { offset: 0, color: '#E5F1F8', opacity: 1 },
              { offset: 100, color: '#D3E6F2', opacity: 1 },
            ]
        )),
      },
    },
    dataLabels: { enabled: false },
    legend: { show: false },
    grid: {
      borderColor: '#EEF2F7',
      strokeDashArray: 4,
      xaxis: { lines: { show: false } },
    },
    xaxis: {
      categories: labels,
      labels: { style: { colors: '#94A3B8', fontSize: '12px' } },
      axisBorder: { show: false },
      axisTicks: { show: false },
    },
    yaxis: {
      labels: {
        style: { colors: '#94A3B8', fontSize: '12px' },
        formatter: (val) => Number(val).toLocaleString('en-US', { maximumFractionDigits: 0 }),
      },
    },
    tooltip: {
      y: {
        formatter: (val) => `${Number(val).toLocaleString('en-US')} PKR`,
      },
    },
  }), [labels, values, maxIdx]);

  return (
    <div className="sz-card sz-chart-card">
      <div className="sz-card-head">
        <div>
          <h3>Topup Insights</h3>
          <p>Monthly topup overview</p>
        </div>
        <div className="sz-toggle">
          <button
            type="button"
            className={mode === 'monthly' ? 'active' : ''}
            onClick={() => setMode('monthly')}
          >
            Monthly
          </button>
          <button
            type="button"
            className={mode === 'yearly' ? 'active' : ''}
            onClick={() => setMode('yearly')}
          >
            Yearly
          </button>
        </div>
      </div>
      <div className="sz-chart-body">
        {loading && <div className="sz-empty">Loading chart...</div>}
        {!loading && chartData && (
          <ReactApexChart options={options} series={series} type="bar" height={240} />
        )}
        {!loading && !chartData && <div className="sz-empty">No chart data</div>}
      </div>
    </div>
  );
}

const RING_OPTIONS = {
  chart: {
    type: 'radialBar',
    sparkline: { enabled: true },
    fontFamily: 'Plus Jakarta Sans, system-ui, sans-serif',
    animations: {
      enabled: true,
      easing: 'easeinout',
      speed: 650,
      dynamicAnimation: { enabled: false },
    },
  },
  colors: [BLUE],
  plotOptions: {
    radialBar: {
      startAngle: 0,
      endAngle: 360,
      hollow: {
        size: '68%',
        background: 'transparent',
      },
      track: {
        background: 'rgba(0,110,172,0.12)',
        strokeWidth: '100%',
        margin: 0,
      },
      dataLabels: {
        name: { show: false },
        value: {
          show: true,
          offsetY: 4,
          fontSize: '15px',
          fontWeight: 800,
          color: '#00558a',
          formatter: (v) => `${Number(v).toFixed(0)}%`,
        },
      },
    },
  },
  fill: {
    type: 'gradient',
    gradient: {
      shade: 'light',
      type: 'horizontal',
      shadeIntensity: 0.35,
      gradientToColors: ['#4fb3df'],
      inverseColors: false,
      opacityFrom: 1,
      opacityTo: 1,
      stops: [0, 100],
    },
  },
  stroke: { lineCap: 'round' },
};

const OnlineRingChart = memo(function OnlineRingChart({ percent, loading }) {
  const series = useMemo(() => [Number(percent) || 0], [percent]);

  return (
    <div className="sz-online-split-ring">
      {!loading ? (
        <ReactApexChart
          options={RING_OPTIONS}
          series={series}
          type="radialBar"
          height={104}
          width={104}
        />
      ) : (
        <div className="sz-online-ring-loading" />
      )}
    </div>
  );
});

function OnlineSessionsCard({ userId, rolesId, totalActiveUsers = 0 }) {
  const [stats, setStats] = useState(null);
  const [loading, setLoading] = useState(true);
  const [intervalMs, setIntervalMs] = useState(15000);
  const [refreshKey, setRefreshKey] = useState(0);
  const [pulse, setPulse] = useState(false);

  const load = useCallback(() => {
    if (!userId || !rolesId) return;
    getOnlineCountMainTotal(userId, rolesId)
      .then(({ data }) => {
        // API shape: { total_online: { total_online, active_users, expire_users, ... } }
        const payload = data?.total_online && typeof data.total_online === 'object'
          ? data.total_online
          : data;
        setStats(payload ?? null);
      })
      .catch(() => setStats(null))
      .finally(() => {
        setLoading(false);
        setPulse(true);
        setRefreshKey((k) => k + 1);
      });
  }, [userId, rolesId]);

  useEffect(() => {
    load();
    const t = setInterval(load, intervalMs);
    return () => clearInterval(t);
  }, [load, intervalMs]);

  useEffect(() => {
    if (!pulse) return undefined;
    const t = setTimeout(() => setPulse(false), 700);
    return () => clearTimeout(t);
  }, [pulse]);

  const totalOnlineRaw = Number(
    typeof stats?.total_online === 'object'
      ? stats?.total_online?.total_online
      : stats?.total_online
  ) || 0;
  const totalOnline = useAnimatedNumber(totalOnlineRaw);
  const active = useAnimatedNumber(Number(stats?.active_users) || 0);
  const expire = useAnimatedNumber(Number(stats?.expire_users) || 0);
  const disable = useAnimatedNumber(Number(stats?.disabled_users) || 0);
  const offline = useAnimatedNumber(Number(stats?.offline_users) || 0);

  const onlineDigits = String(Math.max(0, Math.floor(totalOnlineRaw))).length;
  const onlinePct = totalActiveUsers > 0
    ? Math.min(100, Math.round((totalOnlineRaw / totalActiveUsers) * 100))
    : 0;

  const tiles = [
    { key: 'active', label: 'Active', value: active },
    { key: 'expire', label: 'Expire', value: expire },
    { key: 'offline', label: 'Offline', value: offline },
    { key: 'disable', label: 'Disabled', value: disable },
  ];

  return (
    <div className={`sz-card sz-gauge-card${pulse ? ' is-refreshing' : ''}`}>
      <OnlineBgGraph onlineCount={totalOnlineRaw} tick={refreshKey} />
      <div
        key={`progress-${refreshKey}-${intervalMs}`}
        className="sz-refresh-progress"
        style={{ animationDuration: `${intervalMs}ms` }}
        aria-hidden="true"
      />
      <div className="sz-card-head">
        <div>
          <h3>Online Sessions</h3>
          <p>Live vs total active users</p>
        </div>
        <div className="sz-online-head-right">
          <span className="sz-live-badge">Live</span>
          <select
            className="sz-mini-select"
            value={intervalMs}
            onChange={(e) => {
              setIntervalMs(Number(e.target.value));
            }}
            aria-label="Refresh interval"
          >
            <option value={15000}>15s</option>
            <option value={30000}>30s</option>
            <option value={60000}>1m</option>
          </select>
        </div>
      </div>

      <div className="sz-online-split">
        <div className="sz-online-split-left">
          <span className="sz-online-kicker">Total Online</span>
          <strong
            className={`sz-online-hero-num digits-${Math.min(onlineDigits, 7)}`}
          >
            {loading ? '—' : formatStatCount(totalOnline)}
          </strong>
          <small>
            {loading
              ? '…'
              : `of ${formatStatCount(totalActiveUsers)} active users`}
          </small>
        </div>

        <OnlineRingChart percent={onlinePct} loading={loading || !stats} />
      </div>

      <div className="sz-online-strip-tiles">
        {tiles.map((item) => (
          <div key={item.key} className="sz-online-strip-tile">
            <span>{item.label}</span>
            <strong>{loading ? '—' : formatStatCount(item.value)}</strong>
          </div>
        ))}
      </div>
    </div>
  );
}

function BadLogsLive() {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [live, setLive] = useState(false);
  const [bumpKey, setBumpKey] = useState('');

  const load = useCallback(() => {
    getBadLogsReject()
      .then(({ data }) => {
        const list = Array.isArray(data) ? data : [];
        const sorted = [...list].sort((a, b) => {
          const ta = Date.parse(a?.authdate || '') || 0;
          const tb = Date.parse(b?.authdate || '') || 0;
          return tb - ta;
        });
        const next = sorted.slice(0, 4);
        const key = next.map((r) => `${r.username}:${r.authdate}:${r.reject_count}`).join('|');
        setBumpKey(key);
        setItems(next);
        setLive(true);
      })
      .catch(() => {
        setLive(false);
      })
      .finally(() => setLoading(false));
  }, []);

  useEffect(() => {
    load();
    const t = setInterval(load, 3000);
    return () => clearInterval(t);
  }, [load]);

  return (
    <div className="sz-card sz-table-card sz-recent-mini sz-badlogs-mini">
      <div className="sz-card-head sz-table-head">
        <div>
          <h3>
            <Link to="/badlogs" className="sz-badlogs-title-link">Bad Logs</Link>
          </h3>
          <p>Latest access rejects</p>
        </div>
        <Link to="/badlogs" className={`sz-stream-pill ${live ? 'on' : 'off'}`}>
          {live ? 'Live' : 'Offline'}
        </Link>
      </div>
      <div className="sz-recent-list" key={bumpKey}>
        {loading && <div className="sz-empty">Loading...</div>}
        {!loading && items.length === 0 && (
          <div className="sz-empty">No bad logs</div>
        )}
        {items.map((item, idx) => {
          const count = Number(item.reject_count || 1);
          return (
            <div key={`${item.username}-${item.authdate}-${idx}`} className="sz-recent-row sz-badlog-row">
              <span className="sz-recent-icon sz-badlog-icon" aria-hidden="true">
                <i className="bx bx-error-alt" />
              </span>
              <div className="sz-recent-meta">
                <strong>
                  {item.username ? (
                    <Link to={`/subscriber_info/${encodeURIComponent(item.username)}`}>
                      {item.username}
                    </Link>
                  ) : '—'}
                </strong>
                {item.type ? (
                  <span className="sz-reason-pill sz-badlog-reason">{item.type}</span>
                ) : null}
                <small>
                  {item.reply || 'Access-Reject'}
                  {item.authdate ? ` · ${item.authdate}` : ''}
                </small>
              </div>
              <div className="sz-recent-right">
                <span className="sz-badge sz-badge-mini pending">
                  x{count}
                </span>
                <em className="sz-badlog-mac">{item.mac || '—'}</em>
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
}

export default function Dashboard() {
  const { user, details, rolesId } = useAuth();
  const manager = details?.[0];
  const userId = user?.id ?? manager?.user_id;
  const firstName = manager?.firstname ?? user?.name ?? 'User';
  const lastName = manager?.lastname ?? '';
  const displayName = `${firstName} ${lastName}`.trim();

  const [info, setInfo] = useState(null);
  const [loading, setLoading] = useState(true);
  const [today, setToday] = useState('');

  useEffect(() => {
    setToday(new Date().toLocaleDateString('en-US', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    }));
  }, []);

  useEffect(() => {
    if (!rolesId) return;
    setLoading(true);
    getDashboardInfo(rolesId)
      .then(({ data }) => setInfo(data))
      .catch(() => setInfo(null))
      .finally(() => setLoading(false));
  }, [rolesId]);

  const totalUsers = Number(info?.total_users || 0);
  const pctOfTotal = (n) => (totalUsers > 0 ? Math.round((Number(n || 0) / totalUsers) * 100) : 0);

  return (
    <div className="sz-dashboard">
      <div className="sz-welcome">
        <div>
          <h2>Welcome back, {displayName}!</h2>
          <p>{today}</p>
        </div>
        <div className="sz-welcome-actions">
          <Link to="/subscriber/add" className="sz-action-btn">
            <i className="bx bx-user-plus" /> Add User
          </Link>
          <Link to="/subscriber" className="sz-action-btn sz-action-btn-dark">
            <i className="bx bx-group" /> All Users
          </Link>
        </div>
      </div>

      <div className="sz-top-half">
        <OnlineSessionsCard
          userId={userId}
          rolesId={rolesId}
          totalActiveUsers={Number(info?.active_users || 0)}
        />
        <div className="sz-metrics-stack">
          <MetricCard
            label="Total Users"
            value={formatStatCount(info?.total_users)}
            tone="blue"
            loading={loading}
            percent={100}
            to="/subscriber"
          />
          <MetricCard
            label="Active"
            value={formatStatCount(info?.active_users)}
            tone="sky"
            loading={loading}
            percent={pctOfTotal(info?.active_users)}
            to="/subscriber/active"
          />
          <MetricCard
            label="Expire"
            value={formatStatCount(info?.expired_users)}
            tone="steel"
            loading={loading}
            percent={pctOfTotal(info?.expired_users)}
            to="/subscriber/expire"
          />
          <MetricCard
            label="Disable"
            value={formatStatCount(info?.disabled_users)}
            tone="navy"
            loading={loading}
            percent={pctOfTotal(info?.disabled_users)}
            to="/subscriber/disable"
          />
          <MetricCard
            label="New Users"
            value={formatStatCount(info?.new_users)}
            tone="ice"
            loading={loading}
            percent={pctOfTotal(info?.new_users)}
            to="/subscriber"
          />
          <MetricCard
            label="Upcoming 3 Days"
            value={formatStatCount(info?.upcomingexpire3days)}
            tone="mist"
            loading={loading}
            percent={pctOfTotal(info?.upcomingexpire3days)}
            to="/subscriber/upcoming?type=1"
          />
          <MetricCard
            label="Upcoming 5 Days"
            value={formatStatCount(info?.upcomingexpire5days)}
            tone="soft"
            loading={loading}
            percent={pctOfTotal(info?.upcomingexpire5days)}
            to="/subscriber/upcoming?type=2"
          />
          <MetricCard
            label="Upcoming 7 Days"
            value={formatStatCount(info?.upcomingexpire7days)}
            tone="deep"
            loading={loading}
            percent={pctOfTotal(info?.upcomingexpire7days)}
            to="/subscriber/upcoming?type=3"
          />
        </div>
      </div>

      <div className="sz-topup-combo">
        <TopupBarChart rolesId={rolesId} />
        <BadLogsLive />
      </div>
    </div>
  );
}
