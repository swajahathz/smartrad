@extends('layouts.master')

@section('styles')
<style>
.backup-stat .avatar { width: 42px; height: 42px; }
.backup-action-tile {
    border: 1px solid var(--default-border);
    border-radius: 10px;
    padding: 16px;
    height: 100%;
    background: var(--custom-white);
}
.backup-step {
    width: 26px;
    height: 26px;
    min-width: 26px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}
.backup-progress .progress { height: 10px; }
</style>
@endsection

@section('content')
@php
    $driveConnected = !empty($gdrive['connected']);
    $lastStatus = strtolower((string) ($gdrive['last_status'] ?? ''));
    $lastBadge = $lastStatus === 'ok' ? 'bg-success-transparent' : ($lastStatus === 'fail' ? 'bg-danger-transparent' : 'bg-secondary-transparent');
@endphp
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-1">Google Drive Backup</h1>
            <span class="text-muted fs-13">SQL dump and storage files in Drive folder <strong>{{ $gdrive['folder_name'] ?? 'smartrad' }}</strong>.</span>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-md-0 mt-3">
            <a href="{{ url('backup/sync') }}" class="btn btn-light btn-sm"><i class="bx bx-server me-1"></i>Server Sync</a>
            <a href="{{ url('backup/restore') }}" class="btn btn-light btn-sm"><i class="bx bx-reset me-1"></i>Restore</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (!empty($error))
        <div class="alert alert-danger alert-dismissible fade show">{{ $error }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card backup-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-md {{ $driveConnected ? 'bg-success-transparent' : 'bg-warning-transparent' }} me-3">
                            <i class="bx {{ $driveConnected ? 'bx-check-circle' : 'bx-cloud' }} fs-18"></i>
                        </span>
                        <div>
                            <p class="text-muted mb-0 fs-12">Drive</p>
                            <h6 class="fw-semibold mb-0">{{ $driveConnected ? 'Connected' : 'Not connected' }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card backup-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-md bg-primary-transparent me-3">
                            <i class="bx bx-folder fs-18"></i>
                        </span>
                        <div>
                            <p class="text-muted mb-0 fs-12">Folder</p>
                            <h6 class="fw-semibold mb-0 text-truncate" style="max-width:160px">{{ $gdrive['folder_name'] ?? 'smartrad' }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card backup-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-md bg-info-transparent me-3">
                            <i class="bx bx-data fs-18"></i>
                        </span>
                        <div>
                            <p class="text-muted mb-0 fs-12">SQL Database</p>
                            <h6 class="fw-semibold mb-0 text-truncate" style="max-width:160px">{{ $gdrive['database'] ?? '-' }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card backup-stat">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-md bg-secondary-transparent me-3">
                            <i class="bx bx-time-five fs-18"></i>
                        </span>
                        <div>
                            <p class="text-muted mb-0 fs-12">Last backup</p>
                            <h6 class="fw-semibold mb-0">{{ $gdrive['last_run_at'] ?? '—' }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title mb-0"><i class="bx bxl-google me-1 text-primary"></i>Google Drive</div>
                    @if ($driveConnected)
                        <span class="badge bg-success-transparent">{{ $gdrive['email'] ?: 'Google account' }}</span>
                    @else
                        <span class="badge bg-warning-transparent">Setup required</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($driveConnected)
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
                            <div>
                                <p class="mb-1 fs-13"><span class="text-muted">Account:</span> <strong>{{ $gdrive['email'] ?: 'Google account' }}</strong></p>
                                <p class="mb-0 fs-13"><span class="text-muted">Folder:</span> <strong>{{ $gdrive['folder_name'] ?: 'smartrad' }}</strong></p>
                            </div>
                            <form method="post" action="{{ url('backup/gdrive/disconnect') }}">
                                <button class="btn btn-outline-danger btn-sm" type="submit" onclick="return confirm('Disconnect Google Drive?');">Disconnect</button>
                            </form>
                        </div>

                        <p class="text-muted fs-12 mb-3">Logos, login images, and subscriber documents. Runs in the background — you can close this page.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="backup-action-tile">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="avatar avatar-sm bg-primary-transparent me-2"><i class="bx bx-upload"></i></span>
                                        <h6 class="fw-semibold mb-0">Sync</h6>
                                    </div>
                                    <p class="text-muted fs-12 mb-3">Copy missing files from this server to Drive.</p>
                                    <button type="button" class="btn btn-primary btn-sm w-100" id="storageSyncBtn">Start Sync</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="backup-action-tile">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="avatar avatar-sm bg-success-transparent me-2"><i class="bx bx-download"></i></span>
                                        <h6 class="fw-semibold mb-0">Copy from Drive</h6>
                                    </div>
                                    <p class="text-muted fs-12 mb-3">Copy files from Drive back to this server.</p>
                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" id="storageCopyBtn">Start Copy</button>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 backup-progress" id="storageProgressWrap" style="display:none;">
                            <div class="d-flex justify-content-between fs-13 mb-1">
                                <span id="storageProgressLabel">Working...</span>
                                <span class="fw-semibold" id="storageProgressPct">0%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" id="storageProgressBar" role="progressbar" style="width: 0%">0%</div>
                            </div>
                        </div>
                        <div class="mt-2 fs-13" id="storageProgressMsg"></div>
                    @else
                        <div class="d-flex mb-3">
                            <span class="backup-step bg-primary-transparent text-primary me-2">1</span>
                            <p class="mb-0 fs-13"><strong>Open Link</strong> — a new tab will open</p>
                        </div>
                        <div class="d-flex mb-3">
                            <span class="backup-step bg-primary-transparent text-primary me-2">2</span>
                            <p class="mb-0 fs-13">Sign in with Gmail, then click <strong>Allow / Continue</strong></p>
                        </div>
                        <div class="d-flex mb-3">
                            <span class="backup-step bg-primary-transparent text-primary me-2">3</span>
                            <p class="mb-0 fs-13">Copy the <strong>full URL</strong> of the page that opens (even if it shows an error)</p>
                        </div>
                        <div class="d-flex mb-3">
                            <span class="backup-step bg-primary-transparent text-primary me-2">4</span>
                            <p class="mb-0 fs-13">Paste it below and click <strong>Confirm</strong></p>
                        </div>
                        <a href="{{ url('backup/gdrive/connect') }}" class="btn btn-success mb-3" target="_blank" rel="noopener"><i class="bx bx-link-external me-1"></i>Open Link</a>
                        <form method="post" action="{{ url('backup/gdrive/paste') }}">
                            <label class="form-label">Google Drive Verification URL</label>
                            <textarea name="google_url" class="form-control mb-2" rows="3" placeholder="https://drive.aapanel.com/?code=...." required></textarea>
                            <button class="btn btn-primary btn-sm" type="submit">Confirm</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title mb-0"><i class="bx bx-time me-1 text-primary"></i>Auto Backup</div>
                    @if (!empty($gdrive['cron_enabled']))
                        <span class="badge bg-success-transparent">Enabled</span>
                    @else
                        <span class="badge bg-secondary-transparent">Disabled</span>
                    @endif
                </div>
                <div class="card-body">
                    <form method="post" action="{{ url('backup/gdrive/schedule') }}">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="cron_enabled" value="1" id="cronEnabled" @checked(!empty($gdrive['cron_enabled']))>
                            <label class="form-check-label" for="cronEnabled">Enable auto backup</label>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Frequency</label>
                                <select name="frequency" id="backupFrequency" class="form-control">
                                    <option value="daily" @selected(($gdrive['frequency'] ?? '') === 'daily')>Daily</option>
                                    <option value="hourly" @selected(($gdrive['frequency'] ?? '') === 'hourly')>Hour</option>
                                    <option value="minutely" @selected(($gdrive['frequency'] ?? '') === 'minutely')>Minute</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3" id="intervalHoursWrap">
                                <label class="form-label">Every how many hours</label>
                                <input type="number" name="interval_hours" class="form-control" min="1" max="24" value="{{ $gdrive['interval_hours'] ?? 1 }}">
                            </div>
                            <div class="col-md-6 mb-3" id="intervalMinutesWrap">
                                <label class="form-label">Every how many minutes</label>
                                <input type="number" name="interval_minutes" class="form-control" min="1" max="60" value="{{ $gdrive['interval_minutes'] ?? 5 }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Keep last files</label>
                                <input type="number" name="keep_last" class="form-control" min="1" max="30" value="{{ $gdrive['keep_last'] ?? 7 }}">
                            </div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Save Schedule</button>
                    </form>

                    <div class="border rounded p-3 mt-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <div>
                                <p class="mb-0 fs-13 text-muted">Upload an SQL dump to Drive now</p>
                                <p class="mb-0 fw-semibold">{{ $gdrive['database'] ?? '-' }}</p>
                            </div>
                            <button type="button" class="btn btn-warning btn-sm" id="executeBackupBtn" @disabled(!$driveConnected)>
                                <i class="bx bx-play me-1"></i>Execute
                            </button>
                        </div>
                        @if (!$driveConnected)
                            <p class="text-warning fs-12 mb-0">Connect Google Drive first.</p>
                        @endif
                        <div class="mt-3 backup-progress" id="backupProgressWrap" style="display:none;">
                            <div class="d-flex justify-content-between fs-13 mb-1">
                                <span id="backupProgressLabel">Starting backup...</span>
                                <span class="fw-semibold" id="backupProgressPct">0%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" id="backupProgressBar" role="progressbar" style="width: 0%">0%</div>
                            </div>
                        </div>
                        <div class="mt-2 fs-13" id="backupProgressMsg"></div>
                        @if (!empty($gdrive['last_run_at']))
                            <p class="text-muted mt-3 mb-0 fs-12">
                                Last: {{ $gdrive['last_run_at'] }}
                                <span class="badge {{ $lastBadge }} ms-1">{{ $gdrive['last_status'] }}</span>
                                {{ $gdrive['last_message'] }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title mb-0">Backup History</div>
                    <span class="text-muted fs-12">{{ count($logs ?? []) }} records</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>SQL Database</th>
                                    <th>File</th>
                                    <th>Size</th>
                                    <th>Status</th>
                                    <th>Message</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    @php
                                        $st = strtolower((string) ($log['status'] ?? ''));
                                        $stClass = $st === 'ok' ? 'bg-success-transparent' : ($st === 'fail' ? 'bg-danger-transparent' : 'bg-secondary-transparent');
                                    @endphp
                                    <tr>
                                        <td class="text-muted">{{ $log['id'] ?? '' }}</td>
                                        <td>{{ $log['db_name'] ?? '-' }}</td>
                                        <td>{{ $log['file_name'] ?? '-' }}</td>
                                        <td>
                                            @if (!empty($log['file_size']))
                                                {{ number_format(($log['file_size'] / 1048576), 2) }} MB
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td><span class="badge {{ $stClass }}">{{ $log['status'] ?? '' }}</span></td>
                                        <td class="text-wrap" style="max-width:280px; white-space:normal;">{{ $log['message'] ?? '' }}</td>
                                        <td class="text-muted">{{ $log['created_at'] ?? '-' }}</td>
                                        <td>
                                            @if (!empty($log['drive_file_id']) && ($log['status'] ?? '') === 'ok')
                                                <a href="{{ url('backup/download/'.$log['id']) }}" class="btn btn-success-light btn-sm">Download</a>
                                            @endif
                                            <form method="post" action="{{ url('backup/delete/'.$log['id']) }}" class="d-inline" onsubmit="return confirm('Delete this backup?');">
                                                <button class="btn btn-danger-light btn-sm" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No backups yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    const freq = document.getElementById('backupFrequency');
    const hoursWrap = document.getElementById('intervalHoursWrap');
    const minsWrap = document.getElementById('intervalMinutesWrap');
    if (freq) {
        const toggle = () => {
            if (hoursWrap) hoursWrap.style.display = freq.value === 'hourly' ? '' : 'none';
            if (minsWrap) minsWrap.style.display = freq.value === 'minutely' ? '' : 'none';
        };
        freq.addEventListener('change', toggle);
        toggle();
    }

    const btn = document.getElementById('executeBackupBtn');
    const barWrap = document.getElementById('backupProgressWrap');
    const bar = document.getElementById('backupProgressBar');
    const pctEl = document.getElementById('backupProgressPct');
    const label = document.getElementById('backupProgressLabel');
    const msg = document.getElementById('backupProgressMsg');
    if (!btn || !bar) return;

    const setProgress = (pct, text, cls) => {
        const n = Math.max(0, Math.min(100, Math.round(pct)));
        bar.style.width = n + '%';
        bar.textContent = n + '%';
        pctEl.textContent = n + '%';
        if (text) label.textContent = text;
        bar.className = 'progress-bar progress-bar-striped' + (n < 100 ? ' progress-bar-animated' : '') + (cls ? ' ' + cls : ' bg-primary');
    };

    btn.addEventListener('click', async function () {
        btn.disabled = true;
        barWrap.style.display = '';
        msg.textContent = '';
        msg.className = 'mt-2 fs-13';
        setProgress(5, 'MySQL dump start...', 'bg-primary');

        let pct = 8;
        const tick = setInterval(() => {
            if (pct < 88) {
                pct += Math.max(1, (90 - pct) * 0.06);
                const text = pct < 40 ? 'Creating MySQL dump...' : (pct < 70 ? 'Uploading to Google Drive...' : 'Finalize...');
                setProgress(pct, text, 'bg-primary');
            }
        }, 400);

        try {
            const res = await fetch('{{ url('backup/now') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json().catch(() => ({}));
            clearInterval(tick);
            if (res.ok && (data.status === 1 || data.status === true)) {
                setProgress(100, 'Backup complete', 'bg-success');
                msg.className = 'mt-2 fs-13 text-success';
                msg.textContent = data.msg || ('Uploaded: ' + (data.file_name || ''));
                setTimeout(() => location.reload(), 1200);
            } else {
                setProgress(100, 'Backup fail', 'bg-danger');
                msg.className = 'mt-2 fs-13 text-danger';
                msg.textContent = data.msg || 'Backup fail.';
                btn.disabled = false;
            }
        } catch (e) {
            clearInterval(tick);
            setProgress(100, 'Backup fail', 'bg-danger');
            msg.className = 'mt-2 fs-13 text-danger';
            msg.textContent = e.message || 'Network error.';
            btn.disabled = false;
        }
    });
})();

(function () {
    const syncBtn = document.getElementById('storageSyncBtn');
    const copyBtn = document.getElementById('storageCopyBtn');
    const barWrap = document.getElementById('storageProgressWrap');
    const bar = document.getElementById('storageProgressBar');
    const pctEl = document.getElementById('storageProgressPct');
    const label = document.getElementById('storageProgressLabel');
    const msg = document.getElementById('storageProgressMsg');
    if (!bar || (!syncBtn && !copyBtn)) return;

    const initialJob = @json($storageJob ?? []);
    const csrf = document.querySelector('meta[name="csrf-token"]');
    let pollTimer = null;

    const setBusy = (busy) => {
        if (syncBtn) syncBtn.disabled = busy;
        if (copyBtn) copyBtn.disabled = busy;
    };

    const setProgress = (pct, text, cls) => {
        const n = Math.max(0, Math.min(100, Math.round(pct)));
        bar.style.width = n + '%';
        bar.textContent = n + '%';
        pctEl.textContent = n + '%';
        if (text) label.textContent = text;
        bar.className = 'progress-bar progress-bar-striped' + (n < 100 ? ' progress-bar-animated' : '') + (cls ? ' ' + cls : ' bg-primary');
    };

    const applyStatus = (data) => {
        if (!data || (data.status !== 1 && data.status !== true && data.status !== '1' && data.queued !== true && !data.running && !data.done && !data.msg)) {
            return false;
        }
        const total = Number(data.total || 0);
        const processed = Number(data.processed || 0);
        const running = !!data.running || !!data.busy;
        const done = !!data.done;
        const error = !!data.error;
        const pct = total > 0 ? (processed / total) * 100 : (done ? 100 : (running ? 5 : 0));

        barWrap.style.display = '';
        if (error) {
            setProgress(Math.max(pct, 5), data.msg || 'Fail', 'bg-danger');
            msg.className = 'mt-2 fs-13 text-danger';
            msg.textContent = data.msg || 'Fail';
            setBusy(false);
            return true;
        }
        if (done) {
            setProgress(100, data.msg || 'Complete', 'bg-success');
            msg.className = 'mt-2 fs-13 text-success';
            msg.textContent = data.msg || 'Complete';
            setBusy(false);
            return true;
        }
        if (running) {
            setProgress(pct || 3, data.msg || 'Running in the background...', 'bg-primary');
            msg.className = 'mt-2 fs-13 text-muted';
            msg.textContent = 'You can close this page. Sync will keep running in the background.';
            setBusy(true);
            return true;
        }
        return false;
    };

    const stopPoll = () => {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    };

    const poll = async (direction) => {
        try {
            const res = await fetch('{{ url('backup/storage-job') }}' + (direction ? ('?direction=' + encodeURIComponent(direction)) : ''), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json().catch(() => ({}));
            applyStatus(data);
            if (data.done || data.error || (!data.running && !data.busy)) {
                stopPoll();
                setBusy(false);
            }
        } catch (e) {
            // keep polling if page still open
        }
    };

    const startPoll = (direction) => {
        stopPoll();
        poll(direction);
        pollTimer = setInterval(() => poll(direction), 2000);
    };

    const startJob = async (url, direction, startText, failText) => {
        setBusy(true);
        barWrap.style.display = '';
        msg.textContent = '';
        msg.className = 'mt-2 fs-13';
        setProgress(2, startText, 'bg-primary');
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf.getAttribute('content') } : {})
                },
                body: JSON.stringify({})
            });
            const data = await res.json().catch(() => ({}));
            const ok = res.ok && (data.status === 1 || data.status === true || data.status === '1' || data.queued);
            if (!ok) {
                setProgress(100, failText, 'bg-danger');
                msg.className = 'mt-2 fs-13 text-danger';
                msg.textContent = data.msg || failText;
                setBusy(false);
                return;
            }
            applyStatus(data);
            startPoll(direction);
        } catch (e) {
            setProgress(100, failText, 'bg-danger');
            msg.className = 'mt-2 fs-13 text-danger';
            msg.textContent = e.message || 'Network error.';
            setBusy(false);
        }
    };

    if (syncBtn) {
        syncBtn.addEventListener('click', function () {
            startJob('{{ url('backup/storage-sync') }}', 'push', 'Starting background sync...', 'Sync fail');
        });
    }
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            startJob('{{ url('backup/storage-copy') }}', 'pull', 'Starting background copy...', 'Copy fail');
        });
    }

    if (initialJob && (initialJob.running || initialJob.busy) && !initialJob.done) {
        applyStatus(initialJob);
        startPoll(initialJob.job || '');
    }
})();
</script>
@endsection
