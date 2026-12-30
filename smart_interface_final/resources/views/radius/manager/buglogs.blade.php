@extends('layouts.master')

@section('styles')
        <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        @if($show_manager_filter)
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
        @endif
        <style>
            .live-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                display: inline-block;
                margin-right: 6px;
            }
            .live-dot.connected { background: #15ff5e; box-shadow: 0 0 6px #15ff5e; }
            .live-dot.disconnected { background: #ff6565; }
            #managerFilterWrap { min-width: 280px; }
            #managerFilterWrap .select2-container { width: 100% !important; }
            .reject-count-btn {
                min-width: 2rem;
                font-weight: 700;
                font-size: 0.7rem;
                line-height: 1.2;
                padding: 0.15rem 0.45rem;
            }
            .reject-count-btn.count-bump {
                animation: reject-count-pulse 0.55s ease;
            }
            @keyframes reject-count-pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.15); box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.3); }
                100% { transform: scale(1); }
            }
        </style>
@endsection

@section('content')
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="dangerToast" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
        <div id="backToast" class="toast-header bg-danger text-white">
           <strong class="me-auto header">Ynex</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">Your toast message here.</div>
    </div>
</div>

<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Bug Logs</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Bug Logs</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="card-title mb-0">
                        BUG LOGS LIST <small class="text-muted">(Reject only)</small>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span id="streamStatus" class="badge bg-secondary-transparent text-muted">
                            <span class="live-dot disconnected"></span> Connecting...
                        </span>
                        @if($show_manager_filter)
                        <div id="managerFilterWrap">
                            <select id="managerFilter" class="form-select form-select-sm">
                                <option value="0:0" selected>All Managers</option>
                            </select>
                        </div>
                        @endif
                        <input type="hidden" id="token" value="{{ $token }}"/>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Owner</th>
                                    <th>Pass</th>
                                    <th>Reply</th>
                                    <th>Reason</th>
                                    <th>Mac</th>
                                    <th>Authdate</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
@if($show_manager_filter)
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endif

<script>
let encrypt = $('#token').val();
let baseUrl = "{{ config('app.api_base_url') }}";
let user_id = "{{ $user_id }}";
let roles_id = {{ (int) $roles_id }};
let user_name = @json($user_name);
let showManagerFilter = {{ $show_manager_filter ? 'true' : 'false' }};
let minChildRole = {{ (int) $min_child_role }};
let selfActype = @json($self_actype);
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
let bugLogsTable = null;
let pollTimer = null;
let pollSeq = 0;
let lastUserRejectCounts = {};

const tableColumns = [
    { data: null },
    {
        data: 'username',
        render: function (data, type, row) {
            return `<a href="/subscriber_info/${row.username}" class="text-success">${row.username}</a>`;
        }
    },
    {
        data: 'owner_label',
        render: function (data, type, row) {
            const label = data || row.owner_name || '-';
            return `<span class="text-muted fs-12">${label}</span>`;
        }
    },
    { data: 'pass' },
    {
        data: 'reply',
        render: function (data, type, row) {
            const reply = data || 'Access-Reject';
            const count = parseInt(row.reject_count, 10) || 1;
            const bump = row._countBump ? ' count-bump' : '';
            return `<div class="d-flex align-items-center gap-2">
                <span class="text-danger fw-semibold">${reply}</span>
                <button type="button" class="btn btn-danger btn-sm reject-count-btn${bump}" title="Total reject logs">${count}</button>
            </div>`;
        }
    },
    { data: null },
    { data: 'mac' },
    { data: 'authdate' },
    {
        data: 'type',
        render: function (data, type, row) {
            if (data === 'Wrong Password.') {
                return `<button data-pass="${row.pass}" data-subscriber="${row.username}" class="btn btn-danger btn-sm logs_change_pass">Set Password</button>`;
            }
            if (data === 'Account Expired') {
                return `<a href="/subscriber_info/${row.username}" class="btn btn-danger btn-sm">Recharge Account</a>`;
            }
            return data || '';
        }
    }
];

const tableColumnDefs = [
    {
        targets: 0,
        searchable: false,
        orderable: false,
        render: function(data, type, row, meta) {
            return meta.row + 1;
        }
    },
    {
        targets: 5,
        searchable: true,
        orderable: true,
        render: function(data, type, row) {
            return row.type
                ? `<div class="d-flex align-items-center gap-1"><button type="button" class="btn btn-warning btn-sm btn-wave" style="font-size: .65rem;">${row.type}</button></div>`
                : '';
        }
    }
];

function apiHeaders() {
    const headers = {
        'Authorization': 'Bearer ' + encrypt,
        'Accept': 'application/json'
    };
    if (hrmUserId) {
        headers['X-HRM-USER-ID'] = hrmUserId;
    }
    return headers;
}

function parseManagerFilter() {
    if (!showManagerFilter) {
        return { manager_id: 0, roles_id: 0 };
    }
    const raw = $('#managerFilter').val() || '0:0';
    const parts = String(raw).split(':');
    return {
        manager_id: parseInt(parts[0], 10) || 0,
        roles_id: parseInt(parts[1], 10) || 0
    };
}

function initDataTable() {
    if ($.fn.dataTable.isDataTable('#datatable-basic')) {
        $('#datatable-basic').DataTable().clear().destroy();
    }
    bugLogsTable = $('#datatable-basic').DataTable({
        language: { searchPlaceholder: 'Search...', sSearch: '' },
        pageLength: 10,
        data: [],
        columns: tableColumns,
        columnDefs: tableColumnDefs,
        order: [[7, 'desc']]
    });
}

function updateTableRows(rows) {
    rows = rows || [];

    if (!bugLogsTable) {
        initDataTable();
    }

    const freshRows = rows.map(function(row) {
        const username = row.username || '';
        const count = parseInt(row.reject_count, 10) || 1;
        const prev = lastUserRejectCounts[username];
        const next = Object.assign({}, row, {
            _countBump: prev !== undefined && count > prev
        });
        lastUserRejectCounts[username] = count;
        return next;
    });

    bugLogsTable.clear();
    if (freshRows.length) {
        bugLogsTable.rows.add(freshRows);
    }
    bugLogsTable.draw(false);
}

function setStreamStatus(connected, label) {
    const el = $('#streamStatus');
    if (connected) {
        el.removeClass('bg-secondary-transparent text-muted').addClass('bg-success-transparent text-success');
        el.html('<span class="live-dot connected"></span> ' + (label || 'Live'));
    } else {
        el.removeClass('bg-success-transparent text-success').addClass('bg-secondary-transparent text-muted');
        el.html('<span class="live-dot disconnected"></span> ' + (label || 'Disconnected'));
    }
}

function stopPolling() {
    if (pollTimer) {
        clearInterval(pollTimer);
        pollTimer = null;
    }
}

function fetchBugLogs() {
    return $.ajax({
        url: baseUrl + '/bad_logs_reject',
        type: 'GET',
        cache: false,
        data: $.extend({}, parseManagerFilter(), { _t: Date.now() }),
        headers: apiHeaders()
    });
}

function pollBugLogs() {
    const seq = ++pollSeq;

    fetchBugLogs()
        .done(function(data) {
            if (seq !== pollSeq) {
                return;
            }
            if (!Array.isArray(data)) {
                setStreamStatus(false, 'No data');
                return;
            }
            setStreamStatus(true, 'Live');
            updateTableRows(data);
        })
        .fail(function(xhr) {
            if (seq !== pollSeq) {
                return;
            }
            setStreamStatus(false, xhr.status ? ('Error ' + xhr.status) : 'Disconnected');
        });
}

function startPolling() {
    stopPolling();
    pollSeq = 0;
    lastUserRejectCounts = {};
    setStreamStatus(false, 'Connecting...');
    pollBugLogs();
    pollTimer = setInterval(pollBugLogs, 3000);
}

function appendSelfOption(select) {
    const selfLabel = user_name + ' | ' + selfActype + ' | My Logs';
    select.append(
        $('<option></option>')
            .val(user_id + ':' + roles_id)
            .text(selfLabel)
    );
}

function loadManagers() {
    if (!showManagerFilter) {
        return;
    }

    const select = $('#managerFilter');
    select.find('option:not([value="0:0"])').remove();
    appendSelfOption(select);

    $.ajax({
        url: baseUrl + '/manager/hierarchy',
        type: 'GET',
        headers: apiHeaders(),
        success: function(response) {
            if (!Array.isArray(response)) {
                return;
            }

            response.forEach(function(item) {
                const roleId = parseInt(item.roles_id, 10);
                if (roleId < minChildRole || roleId > 6) {
                    return;
                }
                if (parseInt(item.user_id, 10) === parseInt(user_id, 10)) {
                    return;
                }
                const label = item.managername + ' | ' + item.actype + ' | ' + (item.totaluser || 0) + ' Subscriber';
                select.append(
                    $('<option></option>')
                        .val(item.user_id + ':' + roleId)
                        .text(label)
                );
            });

            if (select.hasClass('select2-hidden-accessible')) {
                select.trigger('change.select2');
            }
        },
        error: function() {
            showToast('bg-danger', 'Manager list failed', 'Could not load managers');
        }
    });
}

if (showManagerFilter) {
    $('#managerFilter').on('change', function() {
        startPolling();
    });
}

$(document).on('click', '.logs_change_pass', function() {
    changepass($(this).data('subscriber'), String($(this).data('pass')));
});

function changepass(subscriber_id, pass) {
    $.ajax({
        url: baseUrl + '/subscriberpasswordupdatebyname/' + subscriber_id,
        type: 'POST',
        data: JSON.stringify({ password: pass }),
        contentType: 'application/json',
        headers: apiHeaders(),
        success: function(response) {
            if (response.status === 1) {
                showToast('bg-success', 'Password Updated.', response.message);
                pollBugLogs();
            } else if (response.status === 501) {
                showToast('bg-danger', 'Server error.', response.message);
            } else {
                showAlert(response.message || 'Error', 'danger');
            }
        },
        error: function() {
            showAlert('Something Wrong!', 'danger');
        }
    });
}

$(document).ready(function() {
    initDataTable();

    if (showManagerFilter) {
        $('#managerFilter').select2({
            width: '100%',
            placeholder: 'All Managers'
        });

        $('#managerFilter').on('select2:open', function() {
            $('.select2-search__field').attr('placeholder', 'Search Manager');
        });

        loadManagers();
    }

    startPolling();
});

$(window).on('beforeunload', function() {
    stopPolling();
});
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
@endsection
