@extends('layouts.master')

@section('styles')
<style>
    .diag-issue-critical { border-left: 4px solid #dc3545; }
    .diag-issue-high { border-left: 4px solid #fd7e14; }
    .diag-issue-medium { border-left: 4px solid #ffc107; }
    .diag-issue-low, .diag-issue-info { border-left: 4px solid #0dcaf0; }
    .diag-section-title { font-size: 0.85rem; font-weight: 600; letter-spacing: .02em; text-transform: uppercase; color: #6c757d; }
    .diag-table td, .diag-table th { font-size: 0.8125rem; vertical-align: middle; }
    #diagResults { display: none; }
    .diag-badge-ok { background: rgba(25,135,84,.12); color: #198754; }
    .diag-badge-bad { background: rgba(220,53,69,.12); color: #dc3545; }
    .diag-check-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 0.75rem;
    }
    .diag-check-item {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.75rem 0.85rem;
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 0.5rem;
        background: #fff;
        min-height: 3.25rem;
    }
    .diag-check-item.pass {
        background: rgba(25,135,84,.06);
        border-color: rgba(25,135,84,.22);
    }
    .diag-check-item.fail {
        background: rgba(220,53,69,.06);
        border-color: rgba(220,53,69,.22);
    }
    .diag-check-item.warn {
        background: rgba(255,193,7,.08);
        border-color: rgba(255,193,7,.35);
    }
    .diag-check-icon {
        width: 1.75rem;
        height: 1.75rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
        color: #fff;
    }
    .diag-check-item.pass .diag-check-icon { background: #198754; }
    .diag-check-item.fail .diag-check-icon { background: #dc3545; }
    .diag-check-item.warn .diag-check-icon { background: #fd7e14; }
    .diag-check-label {
        font-size: 0.8rem;
        font-weight: 600;
        line-height: 1.25;
        color: #343a40;
    }
    .diag-check-meta {
        font-size: 0.7rem;
        color: #6c757d;
        margin-top: 0.1rem;
    }
    .diag-match-tick {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.15rem;
        height: 1.15rem;
        border-radius: 50%;
        background: #198754;
        color: #fff;
        font-size: 0.75rem;
        margin-left: 0.45rem;
        vertical-align: middle;
    }
    .diag-issue-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .diag-issue-row .diag-issue-text { flex: 1; min-width: 0; }
    .diag-sync-btn { white-space: nowrap; flex-shrink: 0; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Diagnose Tool</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Diagnose</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title mb-0">Subscriber RADIUS Diagnose <small class="text-muted">(Admin only)</small></div>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Username</label>
                            <input type="text" id="diagUsername" class="form-control" placeholder="e.g. abc" autocomplete="off">
                        </div>
                        <div class="col-auto">
                            <button type="button" id="diagRunBtn" class="btn btn-primary">
                                <i class="bx bx-search-alt me-1"></i> Diagnose
                            </button>
                        </div>
                        <div class="col-auto">
                            <span id="diagLoading" class="text-muted d-none">Loading...</span>
                        </div>
                    </div>
                    <input type="hidden" id="token" value="{{ $token }}"/>
                    <p class="text-muted fs-12 mt-3 mb-0">
                        Diagnose user information on single page.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="diagError" class="alert alert-danger d-none" role="alert"></div>

    <div id="diagResults">
        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-body d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold fs-16" id="diagUserTitle">—</span>
                            <span id="diagHealthBadge" class="badge ms-2"></span>
                            <span class="text-muted ms-2 fs-12" id="diagIssueCount"></span>
                        </div>
                        <div class="d-flex gap-2">
                            <a id="diagOpenProfile" href="#" class="btn btn-sm btn-outline-primary" target="_blank">Open Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">Detected Issues</div></div>
                    <div class="card-body" id="diagIssues"></div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">RADIUS Checks</div></div>
                    <div class="card-body" id="diagChecks"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">Billing (API)</div></div>
                    <div class="card-body" id="diagBilling"></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">RADIUS Subscriber</div></div>
                    <div class="card-body" id="diagRadiusSub"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">radcheck</div></div>
                    <div class="card-body table-responsive" id="diagRadcheck"></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">radreply</div></div>
                    <div class="card-body table-responsive" id="diagRadreply"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">radusergroup + radgroupreply</div></div>
                    <div class="card-body" id="diagGroup"></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card custom-card">
                    <div class="card-header"><div class="card-title mb-0">Online / Recent Sessions</div></div>
                    <div class="card-body" id="diagSessions"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title mb-0">radpostauth (Auth Hits)
                            <small class="text-muted fw-normal">— truncated ~every 10 min</small>
                        </div>
                    </div>
                    <div class="card-body table-responsive" id="diagPostauth"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script>
(function () {
    const encrypt = $('#token').val();
    const baseUrl = "{{ config('app.api_base_url') }}";
    const hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";

    function apiHeaders() {
        const h = {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        };
        if (hrmUserId) h['X-HRM-USER-ID'] = hrmUserId;
        return h;
    }

    function esc(v) {
        if (v === null || v === undefined) return '—';
        return String(v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function matchTick(matched) {
        if (!matched) return '';
        return '<span class="diag-match-tick" title="Matches"><i class="bx bx-check"></i></span>';
    }

    function kvTable(obj, keys, matches) {
        if (!obj) return '<p class="text-muted mb-0">Not found</p>';
        matches = matches || {};
        let rows = '';
        (keys || Object.keys(obj)).forEach(function (k) {
            if (obj[k] === undefined) return;
            let val = obj[k];
            if (val !== null && typeof val === 'object') val = JSON.stringify(val);
            const tick = matchTick(!!matches[k]);
            rows += `<tr><th class="w-25">${esc(k)}</th><td>${esc(val)}${tick}</td></tr>`;
        });
        return `<table class="table table-sm table-bordered diag-table mb-0"><tbody>${rows}</tbody></table>`;
    }

    function attrTable(rows, passwordMatch) {
        if (!rows || !rows.length) return '<p class="text-muted mb-0">No rows</p>';
        let body = rows.map(function (r) {
            let tick = '';
            if (passwordMatch && String(r.attribute || '').toLowerCase() === 'cleartext-password') {
                tick = matchTick(true);
            }
            return `<tr>
                <td>${esc(r.attribute)}</td>
                <td>${esc(r.op)}</td>
                <td>${esc(r.value)}${tick}</td>
            </tr>`;
        }).join('');
        return `<table class="table table-sm table-bordered diag-table mb-0">
            <thead><tr><th>Attribute</th><th>Op</th><th>Value</th></tr></thead>
            <tbody>${body}</tbody></table>`;
    }

    function severityClass(sev) {
        sev = (sev || 'info').toLowerCase();
        return 'diag-issue-' + sev;
    }

    function severityBadge(sev) {
        const map = {
            critical: 'danger',
            high: 'warning',
            medium: 'primary',
            low: 'secondary',
            info: 'info'
        };
        const cls = map[(sev || 'info').toLowerCase()] || 'secondary';
        return `<span class="badge bg-${cls}">${esc(sev)}</span>`;
    }

    function issueNeedsSync(issue) {
        if (issue && issue.show_sync) return true;
        const msg = String((issue && issue.message) || '').toLowerCase();
        return msg.indexOf('sync recommended') !== -1 || msg.indexOf('sync required') !== -1;
    }

    function renderIssues(issues) {
        if (!issues || !issues.length) {
            $('#diagIssues').html('<div class="alert alert-success mb-0">No critical issues detected.</div>');
            return;
        }
        const html = issues.map(function (i) {
            const syncBtn = issueNeedsSync(i)
                ? `<button type="button" class="btn btn-sm btn-danger diag-sync-btn" data-diag-sync="1">
                        <i class="bx bx-refresh me-1"></i>Sync
                   </button>`
                : '';
            return `<div class="p-2 mb-2 bg-light rounded ${severityClass(i.severity)}">
                <div class="diag-issue-row">
                    <div class="diag-issue-text">
                        ${severityBadge(i.severity)}
                        <span class="ms-1">${esc(i.message)}</span>
                    </div>
                    ${syncBtn}
                </div>
            </div>`;
        }).join('');
        $('#diagIssues').html(html);
    }

    function syncSubscriberThenRefresh(btn) {
        const username = ($('#diagUsername').val() || '').trim();
        if (!username) {
            $('#diagError').removeClass('d-none').text('Please enter a username.');
            return;
        }

        const $btns = $('#diagIssues .diag-sync-btn');
        $btns.prop('disabled', true);
        if (btn) {
            $(btn).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Syncing...');
        }

        $.ajax({
            url: baseUrl + '/subscribersync/' + encodeURIComponent(username),
            type: 'POST',
            contentType: 'application/json',
            headers: apiHeaders(),
            success: function (response) {
                if (response && (response.status === 1 || response.status === '1')) {
                    runDiagnose();
                } else {
                    const msg = (response && (response.message || response.error)) || 'Sync failed.';
                    $('#diagError').removeClass('d-none').text(msg);
                    $btns.prop('disabled', false).html('<i class="bx bx-refresh me-1"></i>Sync');
                }
            },
            error: function (xhr) {
                let msg = 'Sync failed.';
                if (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error)) {
                    msg = xhr.responseJSON.message || xhr.responseJSON.error;
                }
                $('#diagError').removeClass('d-none').text(msg);
                $btns.prop('disabled', false).html('<i class="bx bx-refresh me-1"></i>Sync');
            }
        });
    }

    function renderChecks(checks) {
        if (!checks) {
            $('#diagChecks').html('<p class="text-muted mb-0">No checks available</p>');
            return;
        }

        const items = [
            {
                key: 'has_cleartext_password',
                label: 'Cleartext Password',
                okText: 'Present in radcheck',
                failText: 'Missing in radcheck',
                passWhen: true
            },
            {
                key: 'has_expiration',
                label: 'Expiration Attribute',
                okText: 'Present in radcheck',
                failText: 'Missing in radcheck',
                passWhen: true
            },
            {
                key: 'has_simultaneous_use',
                label: 'Simultaneous-Use',
                okText: 'Present in radcheck',
                failText: 'Missing in radcheck',
                passWhen: true
            },
            {
                key: 'has_usergroup',
                label: 'User Group',
                okText: 'Assigned in radusergroup',
                failText: 'No group assigned',
                passWhen: true
            },
            {
                key: 'password_match',
                label: 'Password Match',
                okText: 'Subscriber matches radcheck',
                failText: 'Password mismatch',
                nullText: 'Unable to compare',
                passWhen: true
            },
            {
                key: 'subscriber_enable',
                label: 'Subscriber Status',
                okText: 'Enabled',
                failText: 'Disabled',
                passWhen: 1,
                isEnable: true
            },
            {
                key: 'has_mac_lock',
                label: 'MAC Lock',
                okText: 'Calling-Station-Id set',
                failText: 'Not locked',
                infoOnly: true
            }
        ];

        const html = items.map(function (item) {
            const raw = checks[item.key];
            let state = 'fail';
            let meta = item.failText;
            let icon = 'bx-x';

            if (item.infoOnly) {
                const on = !!raw;
                state = on ? 'warn' : 'pass';
                meta = on ? item.okText : 'No MAC lock';
                icon = on ? 'bx-lock-alt' : 'bx-lock-open-alt';
            } else if (item.isEnable) {
                const enabled = parseInt(raw, 10) === 1;
                state = enabled ? 'pass' : 'fail';
                meta = enabled ? item.okText : item.failText;
                icon = enabled ? 'bx-check' : 'bx-x';
            } else if (raw === null || raw === undefined) {
                state = 'warn';
                meta = item.nullText || 'Unknown';
                icon = 'bx-minus';
            } else if (!!raw === !!item.passWhen) {
                state = 'pass';
                meta = item.okText;
                icon = 'bx-check';
            } else {
                state = 'fail';
                meta = item.failText;
                icon = 'bx-x';
            }

            return `<div class="diag-check-item ${state}">
                <span class="diag-check-icon"><i class="bx ${icon}"></i></span>
                <div>
                    <div class="diag-check-label">${esc(item.label)}</div>
                    <div class="diag-check-meta">${esc(meta)}</div>
                </div>
            </div>`;
        }).join('');

        $('#diagChecks').html(`<div class="diag-check-grid">${html}</div>`);
    }

    function render(data) {
        const u = data.username || '';
        $('#diagUserTitle').text(u);
        $('#diagOpenProfile').attr('href', '/subscriber_info/' + encodeURIComponent(u));

        const healthy = !!data.healthy;
        $('#diagHealthBadge')
            .removeClass('diag-badge-ok diag-badge-bad')
            .addClass(healthy ? 'diag-badge-ok' : 'diag-badge-bad')
            .text(healthy ? 'LOOKS OK' : 'ISSUES FOUND');
        $('#diagIssueCount').text((data.issue_count || 0) + ' issue(s)');

        renderIssues(data.issues || []);
        renderChecks((data.radius && data.radius.checks) ? data.radius.checks : null);

        const matches = data.matches || {};
        const billing = data.billing;
        $('#diagBilling').html(kvTable(billing, [
            'subscriber_id', 'username', 'password', 'subscriber_enable', 'expiration',
            'srvid'
        ], matches));

        if (data.billing_radreply && data.billing_radreply.length) {
            $('#diagBilling').append('<div class="diag-section-title mt-3 mb-2">Billing radreply</div>' + attrTable(data.billing_radreply));
        }

        const radius = data.radius || {};
        $('#diagRadiusSub').html(kvTable(radius.subscriber, [
            'username', 'password', 'subscriber_enable', 'expiration', 'srvid'
        ], matches));

        if (radius.service) {
            $('#diagRadiusSub').append('<div class="diag-section-title mt-3 mb-2">Service</div>' + kvTable(radius.service, [
                'srvid', 'pool_name', 'policy_id'
            ]));
        }

        const passwordMatch = !!(radius.checks && radius.checks.password_match);
        $('#diagRadcheck').html(attrTable(radius.radcheck, passwordMatch));
        $('#diagRadreply').html(attrTable(radius.radreply));

        let groupHtml = '';
        if (radius.radusergroup && radius.radusergroup.length) {
            groupHtml += '<div class="diag-section-title mb-2">radusergroup</div>';
            groupHtml += `<table class="table table-sm table-bordered diag-table"><thead><tr><th>Username</th><th>Group</th></tr></thead><tbody>` +
                radius.radusergroup.map(function (g) {
                    return `<tr><td>${esc(g.username)}</td><td>${esc(g.groupname)}</td></tr>`;
                }).join('') + '</tbody></table>';
        } else {
            groupHtml += '<p class="text-muted">No radusergroup</p>';
        }
        groupHtml += '<div class="diag-section-title mt-3 mb-2">radgroupreply</div>' + attrTable(radius.radgroupreply);
        $('#diagGroup').html(groupHtml);

        let sess = '';
        sess += `<p class="mb-2"><strong>Online:</strong> ${radius.is_online ? '<span class="badge bg-success">YES</span>' : '<span class="badge bg-secondary">NO</span>'}</p>`;
        if (radius.online_sessions && radius.online_sessions.length) {
            sess += '<div class="diag-section-title mb-2">Live (radacct)</div>';
            sess += `<table class="table table-sm table-bordered diag-table"><thead><tr><th>NAS</th><th>IP</th><th>MAC</th><th>Start</th></tr></thead><tbody>` +
                radius.online_sessions.map(function (s) {
                    return `<tr><td>${esc(s.nasipaddress)}</td><td>${esc(s.framedipaddress)}</td><td>${esc(s.callingstationid)}</td><td>${esc(s.acctstarttime)}</td></tr>`;
                }).join('') + '</tbody></table>';
        }
        if (radius.recent_sessions && radius.recent_sessions.length) {
            sess += '<div class="diag-section-title mt-3 mb-2">Recent (history)</div>';
            sess += `<table class="table table-sm table-bordered diag-table"><thead><tr><th>Start</th><th>Stop</th><th>Cause</th><th>NAS</th><th>IP</th></tr></thead><tbody>` +
                radius.recent_sessions.map(function (s) {
                    return `<tr><td>${esc(s.acctstarttime)}</td><td>${esc(s.acctstoptime)}</td><td>${esc(s.acctterminatecause)}</td><td>${esc(s.nasipaddress)}</td><td>${esc(s.framedipaddress)}</td></tr>`;
                }).join('') + '</tbody></table>';
        } else {
            sess += '<p class="text-muted mb-0">No recent sessions</p>';
        }
        $('#diagSessions').html(sess);

        const posts = radius.radpostauth || [];
        if (!posts.length) {
            $('#diagPostauth').html('<p class="text-muted mb-0">No auth hits (empty or truncated)</p>');
        } else {
            $('#diagPostauth').html(`<table class="table table-sm table-bordered diag-table mb-0">
                <thead><tr><th>Authdate</th><th>Reply</th><th>Pass</th><th>NAS</th><th>MAC</th><th>Type</th></tr></thead>
                <tbody>${posts.map(function (p) {
                    const rej = String(p.reply || '').toLowerCase().indexOf('reject') !== -1;
                    return `<tr class="${rej ? 'table-danger' : ''}">
                        <td>${esc(p.authdate)}</td>
                        <td>${esc(p.reply)}</td>
                        <td>${esc(p.pass)}</td>
                        <td>${esc(p.nas)}</td>
                        <td>${esc(p.mac)}</td>
                        <td>${esc(p.type)}</td>
                    </tr>`;
                }).join('')}</tbody></table>`);
        }

        if (data.radius_error) {
            $('#diagError').removeClass('d-none').text(data.radius_error);
        }

        $('#diagResults').show();
    }

    function runDiagnose() {
        const username = ($('#diagUsername').val() || '').trim();
        $('#diagError').addClass('d-none').text('');
        if (!username) {
            $('#diagError').removeClass('d-none').text('Please enter a username.');
            return;
        }

        $('#diagLoading').removeClass('d-none');
        $('#diagRunBtn').prop('disabled', true);
        $('#diagResults').hide();

        $.ajax({
            url: baseUrl + '/diagnose/' + encodeURIComponent(username),
            type: 'GET',
            headers: apiHeaders(),
            success: function (data) {
                render(data);
            },
            error: function (xhr) {
                let msg = 'Diagnose failed';
                if (xhr.status === 403) msg = 'Admin only — access denied.';
                else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                $('#diagError').removeClass('d-none').text(msg);
            },
            complete: function () {
                $('#diagLoading').addClass('d-none');
                $('#diagRunBtn').prop('disabled', false);
            }
        });
    }

    $('#diagRunBtn').on('click', runDiagnose);
    $('#diagUsername').on('keydown', function (e) {
        if (e.key === 'Enter') runDiagnose();
    });
    $(document).on('click', '#diagIssues .diag-sync-btn', function () {
        syncSubscriberThenRefresh(this);
    });

    const params = new URLSearchParams(window.location.search);
    const qUser = params.get('username');
    if (qUser) {
        $('#diagUsername').val(qUser);
        runDiagnose();
    }
})();
</script>
@endsection
