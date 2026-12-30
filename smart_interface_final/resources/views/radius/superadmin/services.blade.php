@extends('layouts.master')

@section('styles')
<style>
    .svc-row td { vertical-align: middle; }
    .svc-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
    .svc-sum .card-body { padding: 14px 16px; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Services</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">Superadmin</li>
                    <li class="breadcrumb-item active" aria-current="page">Services</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="alert alert-danger d-none" id="svcError"></div>

    <div class="row svc-sum">
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card"><div class="card-body">
                <span class="text-muted fs-12">Running</span>
                <h3 class="fw-bold mb-0 text-success" id="sumRunning">-</h3>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card"><div class="card-body">
                <span class="text-muted fs-12">Required &amp; not running</span>
                <h3 class="fw-bold mb-0 text-danger" id="sumDown">-</h3>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card"><div class="card-body">
                <span class="text-muted fs-12">Not installed</span>
                <h3 class="fw-bold mb-0 text-warning" id="sumMissing">-</h3>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card custom-card"><div class="card-body">
                <span class="text-muted fs-12">Server</span>
                <h6 class="fw-semibold mb-0 mt-1" id="sumServer">-</h6>
                <small class="text-muted" id="sumTime"></small>
            </div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-header justify-content-between flex-wrap gap-2">
                    <div class="card-title">RADIUS Server Services</div>
                    <div class="d-flex gap-2 align-items-center">
                        <select class="form-select form-select-sm" id="svcServer" style="min-width:220px;"></select>
                        <button class="btn btn-primary btn-sm text-nowrap" id="svcRefresh"><i class="ri-refresh-line me-1"></i>Refresh</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Need</th>
                                    <th>Unit</th>
                                    <th>State</th>
                                    <th>On boot</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="svcBody">
                                <tr><td colspan="6" class="text-center text-muted py-4"><span class="spinner-border spinner-border-sm me-2"></span>Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card custom-card">
                <div class="card-header"><div class="card-title">Listening Ports</div></div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody id="portBody">
                            <tr><td class="text-center text-muted py-4">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card custom-card">
                <div class="card-body fs-12 text-muted">
                    <div class="mb-1"><span class="badge bg-danger-transparent">Required</span> RADIUS will not work properly without it.</div>
                    <div class="mb-1"><span class="badge bg-warning-transparent">Recommended</span> Should be running for a healthy server.</div>
                    <div><span class="badge bg-secondary-transparent">Optional</span> Only needed for some setups.</div>
                    <hr class="my-2">
                    Page refreshes automatically every 30 seconds.
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card custom-card">
                <div class="card-header justify-content-between flex-wrap gap-2">
                    <div class="card-title">PHP Requirements <small class="text-muted fw-normal fs-12 ms-1">needed for admin Server Info (CPU / RAM / HDD / FreeRADIUS controls)</small></div>
                    <span class="badge bg-light text-dark" id="phpSummary">-</span>
                </div>
                <div class="card-body p-0">
                    <div class="px-3 py-2 fs-12 text-muted border-bottom" id="phpMeta"></div>
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0">
                            <thead>
                                <tr><th>Requirement</th><th>Type</th><th>Used for</th><th>Status</th><th>Fix</th></tr>
                            </thead>
                            <tbody id="phpBody">
                                <tr><td colspan="5" class="text-center text-muted py-4">Loading...</td></tr>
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
    var apiBase = @json(config('app.api_base_url'));
    var token = @json($token);
    var busy = false;
    var LEVEL = {
        required:    '<span class="badge bg-danger-transparent">Required</span>',
        recommended: '<span class="badge bg-warning-transparent">Recommended</span>',
        optional:    '<span class="badge bg-secondary-transparent">Optional</span>'
    };

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
        });
    }

    function statusBadge(s) {
        if (!s.installed) return '<span class="badge bg-warning"><i class="ri-download-2-line me-1"></i>Install needed</span>';
        if (s.running) return '<span class="badge bg-success"><i class="ri-checkbox-circle-line me-1"></i>Running</span>';
        return '<span class="badge bg-danger"><i class="ri-close-circle-line me-1"></i>Start needed</span>';
    }

    function bootBadge(s) {
        if (s.enabled === true) return '<span class="text-success"><i class="ri-check-line"></i> Enabled</span>';
        if (s.enabled === false) return '<span class="text-danger"><i class="ri-close-line"></i> Disabled</span>';
        return '<span class="text-muted">-</span>';
    }

    function fillServers(list, current) {
        var sel = document.getElementById('svcServer');
        sel.innerHTML = (list || []).map(function (s) {
            return '<option value="' + esc(s.url) + '"' + (s.url === current ? ' selected' : '') + '>' +
                esc(s.url) + ' (' + s.admins + ' admin' + (s.admins == 1 ? '' : 's') + ')</option>';
        }).join('');
    }

    function render(res) {
        var info = res.info, rows = '', running = 0, down = 0, missing = 0;
        info.services.forEach(function (s) {
            if (s.running) running++;
            else if (!s.installed) missing++;
            else if (s.level === 'required') down++;
            var dot = s.running ? '#22c55e' : (s.installed ? '#ef4444' : '#f59e0b');
            rows += '<tr class="svc-row">' +
                '<td><span class="svc-dot me-2" style="background:' + dot + '"></span><span class="fw-semibold">' + esc(s.name) + '</span>' +
                '<div class="text-muted fs-11 ms-3 text-wrap" style="max-width:320px;">' + esc(s.desc) + '</div></td>' +
                '<td>' + (LEVEL[s.level] || esc(s.level)) + '</td>' +
                '<td><code>' + esc(s.unit || '-') + '</code></td>' +
                '<td class="text-muted fs-12">' + esc(s.state) + '</td>' +
                '<td class="fs-12">' + bootBadge(s) + '</td>' +
                '<td>' + statusBadge(s) + '</td>' +
                '</tr>';
        });
        document.getElementById('svcBody').innerHTML = rows;
        document.getElementById('portBody').innerHTML = (info.ports || []).map(function (p) {
            return '<tr><td><span class="fw-semibold">' + esc(p.label) + '</span><div class="text-muted fs-11">' +
                esc(p.port) + '/' + esc(p.proto).toUpperCase() + '</div></td><td class="text-end">' +
                (p.listening ? '<span class="badge bg-success-transparent">Listening</span>'
                             : '<span class="badge bg-danger-transparent">Closed</span>') + '</td></tr>';
        }).join('');
        document.getElementById('sumRunning').textContent = running + ' / ' + info.services.length;
        document.getElementById('sumDown').textContent = down;
        document.getElementById('sumMissing').textContent = missing;
        document.getElementById('sumServer').textContent = info.server || '-';
        document.getElementById('sumTime').textContent = 'Checked ' + (info.time || '');
        renderPhp(info.php);
    }

    var PHP_TYPE = { php: 'PHP', 'function': 'PHP function', command: 'System command', access: 'Permission', restart: 'FreeRADIUS restart' };
    var PHP_GROUP_TITLE = { restart: 'FreeRADIUS Start / Stop / Restart' };
    function renderPhp(php) {
        var body = document.getElementById('phpBody'), sum = document.getElementById('phpSummary');
        if (!php || !php.checks) {
            body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Not reported. Update the RADIUS server app.</td></tr>';
            sum.textContent = '-';
            document.getElementById('phpMeta').textContent = '';
            return;
        }
        var ok = 0, lastGroup = null, rsTotal = 0, rsOk = 0;
        php.checks.forEach(function (c) { if (c.group === 'restart') { rsTotal++; if (c.ok) rsOk++; } });
        body.innerHTML = php.checks.map(function (c) {
            if (c.ok) ok++;
            var head = '';
            if (PHP_GROUP_TITLE[c.group] && c.group !== lastGroup) {
                var ready = rsOk === rsTotal;
                head = '<tr class="table-light"><td colspan="5" class="fw-semibold">' + esc(PHP_GROUP_TITLE[c.group]) +
                    ' <span class="badge ms-2 ' + (ready ? 'bg-success' : 'bg-danger') + '">' +
                    (ready ? 'Ready' : 'Not ready (' + (rsTotal - rsOk) + ' missing)') + '</span>' +
                    '<div class="fs-11 text-muted fw-normal">Admin Settings &gt; Server Info &gt; Restart button runs: sudo systemctl stop freeradius, then sudo systemctl start freeradius</div></td></tr>';
            }
            lastGroup = c.group;
            return head + '<tr class="svc-row"><td><span class="svc-dot me-2" style="background:' + (c.ok ? '#22c55e' : '#ef4444') + '"></span>' +
                '<code>' + esc(c.name) + '</code></td>' +
                '<td class="fs-12 text-muted">' + esc(PHP_TYPE[c.group] || c.group) + '</td>' +
                '<td class="fs-12">' + esc(c.used_for) + '</td>' +
                '<td>' + (c.ok ? '<span class="badge bg-success"><i class="ri-checkbox-circle-line me-1"></i>OK</span>'
                               : '<span class="badge bg-danger"><i class="ri-close-circle-line me-1"></i>Missing</span>') + '</td>' +
                '<td class="fs-11 text-muted text-wrap" style="max-width:420px;">' + esc(c.fix || '') + '</td></tr>';
        }).join('');
        var bad = php.checks.length - ok;
        sum.textContent = ok + ' / ' + php.checks.length + ' OK';
        sum.className = 'badge ' + (bad ? 'bg-danger' : 'bg-success');
        document.getElementById('phpMeta').innerHTML = 'PHP <b>' + esc(php.version) + '</b> &middot; ' + esc(php.sapi) +
            ' &middot; user <b>' + esc(php.user) + '</b>' + (php.open_basedir ? ' &middot; open_basedir: <code>' + esc(php.open_basedir) + '</code>' : '');
    }

    function load() {
        if (busy) return;
        busy = true;
        var btn = document.getElementById('svcRefresh');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Checking...';
        var server = document.getElementById('svcServer').value || '';
        fetch(apiBase + '/superadmin/services?server=' + encodeURIComponent(server), {
            headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
        })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.servers) fillServers(res.servers, res.server);
                var err = document.getElementById('svcError');
                if (res.status !== 1) {
                    err.textContent = res.message || 'Could not load services.';
                    err.classList.remove('d-none');
                    document.getElementById('svcBody').innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No data</td></tr>';
                    document.getElementById('portBody').innerHTML = '<tr><td class="text-center text-muted py-4">No data</td></tr>';
                    document.getElementById('phpBody').innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No data</td></tr>';
                    return;
                }
                err.classList.add('d-none');
                render(res);
            })
            .catch(function () {
                var err = document.getElementById('svcError');
                err.textContent = 'API request failed.';
                err.classList.remove('d-none');
            })
            .finally(function () {
                busy = false;
                btn.disabled = false;
                btn.innerHTML = '<i class="ri-refresh-line me-1"></i>Refresh';
            });
    }

    document.getElementById('svcRefresh').addEventListener('click', load);
    document.getElementById('svcServer').addEventListener('change', load);
    setInterval(function () { if (!document.hidden) load(); }, 30000);
    load();
})();
</script>
@endsection
