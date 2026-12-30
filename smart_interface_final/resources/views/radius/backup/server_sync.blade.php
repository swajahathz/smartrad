@extends('layouts.master')

@section('styles')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Server Sync</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">Superadmin</li>
                    <li class="breadcrumb-item active" aria-current="page">Server Sync</li>
                </ol>
            </nav>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (!empty($error))
        <div class="alert alert-danger">{{ $error }}</div>
    @endif

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">{{ !empty($edit) ? 'Edit Server' : 'Add Server' }}</div>
                </div>
                <div class="card-body">
                    <p class="fs-13 text-muted mb-3">
                        The local SQL dump <strong>{{ $database ?: '-' }}</strong> will be sent over SSH to each remote server
                        and restored into a database with the same name.
                        DB Host <code>127.0.0.1</code> means MySQL on the remote machine itself.
                    </p>
                    <form method="post" action="{{ url('backup/sync/servers') }}">
                        @if (!empty($edit))
                            <input type="hidden" name="id" value="{{ $edit['id'] }}">
                        @endif
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $edit['name'] ?? '' }}" placeholder="Server 1">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">SSH IP</label>
                                <input type="text" name="ssh_host" class="form-control" value="{{ $edit['ssh_host'] ?? '' }}" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">SSH Port</label>
                                <input type="number" name="ssh_port" class="form-control" min="1" max="65535" value="{{ $edit['ssh_port'] ?? 22 }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">SSH User</label>
                                <input type="text" name="ssh_user" class="form-control" value="{{ $edit['ssh_user'] ?? 'root' }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">SSH Password</label>
                                <input type="password" name="ssh_password" class="form-control" autocomplete="new-password" @if (empty($edit)) required @endif placeholder="{{ !empty($edit) ? 'blank = same' : '' }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Database</label>
                                <input type="text" name="db_name" class="form-control" value="{{ $edit['db_name'] ?? $database }}" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">DB User</label>
                                <input type="text" name="db_user" class="form-control" value="{{ $edit['db_user'] ?? 'root' }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">DB Password</label>
                                <input type="password" name="db_password" class="form-control" autocomplete="new-password" @if (empty($edit)) required @endif placeholder="{{ !empty($edit) ? 'blank = same' : '' }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">DB Host</label>
                                <input type="text" name="db_host" class="form-control" value="{{ $edit['db_host'] ?? '127.0.0.1' }}">
                            </div>
                            <div class="col-md-1 mb-3">
                                <label class="form-label">DB Port</label>
                                <input type="number" name="db_port" class="form-control" min="1" max="65535" value="{{ $edit['db_port'] ?? 3306 }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Minutes</label>
                                <input type="number" name="interval_minutes" class="form-control" min="1" max="1440" value="{{ $edit['interval_minutes'] ?? 30 }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="cron_enabled" value="1" id="cronEnabled" @checked(!empty($edit['cron_enabled']))>
                                    <label class="form-check-label" for="cronEnabled">Enable auto sync</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button class="btn btn-primary btn-sm" type="submit">{{ !empty($edit) ? 'Update Server' : 'Add Server' }}</button>
                                @if (!empty($edit))
                                    <a href="{{ url('backup/sync') }}" class="btn btn-light btn-sm">Cancel</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Servers</div>
                </div>
                <div class="card-body">
                    <div class="mt-2 mb-3" id="syncProgressWrap" style="display:none;">
                        <div class="d-flex justify-content-between fs-13 mb-1">
                            <span id="syncProgressLabel">Starting sync...</span>
                            <span id="syncProgressPct">0%</span>
                        </div>
                        <div class="progress" style="height: 18px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="syncProgressBar" role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <div class="mt-2 fs-13" id="syncProgressMsg"></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>SSH</th>
                                    <th>Database</th>
                                    <th>Minutes</th>
                                    <th>Auto</th>
                                    <th>Last</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($servers as $server)
                                    <tr>
                                        <td>{{ $server['id'] ?? '' }}</td>
                                        <td>{{ $server['name'] ?: '-' }}</td>
                                        <td>{{ ($server['ssh_user'] ?? 'root').'@'.($server['ssh_host'] ?? '').':'.($server['ssh_port'] ?? 22) }}</td>
                                        <td>{{ $server['db_name'] ?? '-' }}</td>
                                        <td>{{ $server['interval_minutes'] ?? '-' }}</td>
                                        <td>{{ !empty($server['cron_enabled']) ? 'On' : 'Off' }}</td>
                                        <td>
                                            @if (!empty($server['last_run_at']))
                                                {{ $server['last_run_at'] }}
                                                ({{ $server['last_status'] }})
                                                <div class="text-muted fs-12">{{ $server['last_message'] }}</div>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-sm sync-now-btn" data-id="{{ $server['id'] }}">Sync Now</button>
                                            <form method="post" action="{{ url('backup/sync/servers/'.$server['id'].'/test') }}" class="d-inline">
                                                <button class="btn btn-info btn-sm" type="submit">Test</button>
                                            </form>
                                            <a href="{{ url('backup/sync?edit='.$server['id']) }}" class="btn btn-primary btn-sm">Edit</a>
                                            <form method="post" action="{{ url('backup/sync/servers/'.$server['id'].'/delete') }}" class="d-inline" onsubmit="return confirm('Delete this server?');">
                                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No servers yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Sync History</div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>SSH IP</th>
                                    <th>SQL Database</th>
                                    <th>File</th>
                                    <th>Size</th>
                                    <th>Status</th>
                                    <th>Message</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td>{{ $log['id'] ?? '' }}</td>
                                        <td>{{ $log['ssh_host'] ?? '-' }}</td>
                                        <td>{{ $log['db_name'] ?? '-' }}</td>
                                        <td>{{ $log['file_name'] ?? '-' }}</td>
                                        <td>
                                            @if (!empty($log['file_size']))
                                                {{ number_format(($log['file_size'] / 1048576), 2) }} MB
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $log['status'] ?? '' }}</td>
                                        <td>{{ $log['message'] ?? '' }}</td>
                                        <td>{{ $log['created_at'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No syncs yet.</td>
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
    const barWrap = document.getElementById('syncProgressWrap');
    const bar = document.getElementById('syncProgressBar');
    const pctEl = document.getElementById('syncProgressPct');
    const label = document.getElementById('syncProgressLabel');
    const msg = document.getElementById('syncProgressMsg');
    const buttons = document.querySelectorAll('.sync-now-btn');
    if (!bar || !buttons.length) return;

    const setProgress = (pct, text, cls) => {
        const n = Math.max(0, Math.min(100, Math.round(pct)));
        bar.style.width = n + '%';
        bar.textContent = n + '%';
        pctEl.textContent = n + '%';
        if (text) label.textContent = text;
        bar.className = 'progress-bar progress-bar-striped' + (n < 100 ? ' progress-bar-animated' : '') + (cls ? ' ' + cls : ' bg-primary');
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', async function () {
            const id = btn.getAttribute('data-id');
            buttons.forEach((b) => { b.disabled = true; });
            barWrap.style.display = '';
            msg.textContent = '';
            msg.className = 'mt-2 fs-13';
            setProgress(5, 'MySQL dump start...', 'bg-primary');

            let pct = 8;
            const tick = setInterval(() => {
                if (pct < 88) {
                    pct += Math.max(1, (90 - pct) * 0.06);
                    const text = pct < 35 ? 'Creating MySQL dump...' : (pct < 70 ? 'SSH upload...' : 'Remote restore...');
                    setProgress(pct, text, 'bg-primary');
                }
            }, 400);

            try {
                const res = await fetch('{{ url('backup/sync/servers') }}/' + id + '/now', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json().catch(() => ({}));
                clearInterval(tick);
                if (res.ok && (data.status === 1 || data.status === true)) {
                    setProgress(100, 'Sync complete', 'bg-success');
                    msg.className = 'mt-2 fs-13 text-success';
                    msg.textContent = data.msg || 'Synced.';
                    setTimeout(() => location.reload(), 1200);
                } else {
                    setProgress(100, 'Sync fail', 'bg-danger');
                    msg.className = 'mt-2 fs-13 text-danger';
                    msg.textContent = data.msg || 'Sync fail.';
                    buttons.forEach((b) => { b.disabled = false; });
                }
            } catch (e) {
                clearInterval(tick);
                setProgress(100, 'Sync fail', 'bg-danger');
                msg.className = 'mt-2 fs-13 text-danger';
                msg.textContent = e.message || 'Network error.';
                buttons.forEach((b) => { b.disabled = false; });
            }
        });
    });
})();
</script>
@endsection
