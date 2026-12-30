@extends('layouts.master')

@section('styles')
        <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        @if($show_manager_filter)
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
        @endif
        <style>
            #managerFilterWrap { min-width: 280px; }
            #managerFilterWrap .select2-container { width: 100% !important; }
            .subscriber-status-dot {
                display: inline-block;
                width: 8px;
                height: 8px;
                min-width: 8px;
                border-radius: 50%;
                vertical-align: middle;
                flex-shrink: 0;
            }
            .subscriber-status-dot--online {
                background-color: #198754;
                animation: subscriber-status-dot-blink 1.1s ease-in-out infinite;
            }
            @keyframes subscriber-status-dot-blink {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.28; }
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
        <h1 class="page-title fw-semibold fs-18 mb-0">SUBSCRIBER</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbLabel }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="card-title mb-0">{{ $listTitle }}</div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @if($show_manager_filter)
                        <div id="managerFilterWrap">
                            <select id="managerFilter" class="form-select form-select-sm">
                                <option value="0:0" selected>All Managers</option>
                            </select>
                        </div>
                        @endif
                        @if(!empty($bulkCharge))
                        <button type="button" id="bulkChargeBtn" class="btn btn-primary btn-sm">
                            <i class="ri-wallet-3-line me-1"></i>Bulk Charge
                        </button>
                        @endif
                        <input type="hidden" id="token" value="{{ $token }}"/>
                    </div>
                </div>
                <div class="card-body">
                    @if(!empty($bulkCharge))
                    <div id="bulkChargeResult" class="mb-3"></div>
                    @endif
                    <div class="table-responsive">
                        <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    @if(!empty($bulkCharge))
                                    <th style="width: 30px;"><input type="checkbox" id="bulkChargeAll" class="form-check-input" title="Select all"></th>
                                    @endif
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Owner</th>
                                    <th>Status</th>
                                    <th>Address</th>
                                    <th>Mobile</th>
                                    <th>Service</th>
                                    <th>Expiration</th>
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
let fixedStatus = {{ (int) $fixedStatus }};
let fixedSubscriber = {{ (int) $fixedSubscriber }};
let bulkCharge = {{ !empty($bulkCharge) ? 'true' : 'false' }};
let subscriberOnlineStatusReqId = 0;

function setSubscriberStatusDotsPendingOffline() {
    $('#datatable-basic .subscriber-status-dot').each(function () {
        const el = $(this);
        el.removeClass('subscriber-status-dot--online').addClass('d-none').removeAttr('title');
    });
}

function applySubscriberOnlineStatusDots(onlineList) {
    const set = {};
    for (let i = 0; i < onlineList.length; i++) {
        set[String(onlineList[i])] = true;
    }
    $('#datatable-basic .subscriber-status-dot').each(function () {
        const el = $(this);
        const u = String(el.attr('data-username') || '');
        el.removeClass('subscriber-status-dot--online');
        if (u && set[u]) {
            el.removeClass('d-none').addClass('subscriber-status-dot--online').attr('title', 'Online');
        } else {
            el.addClass('d-none').removeAttr('title');
        }
    });
}

function refreshSubscriberOnlineStatus(dt, manager) {
    subscriberOnlineStatusReqId += 1;
    const reqId = subscriberOnlineStatusReqId;
    const rows = dt.rows({ page: 'current' }).data().toArray();
    const usernames = rows.map(function (r) { return r.username; }).filter(Boolean);

    setSubscriberStatusDotsPendingOffline();

    if (!usernames.length) {
        return;
    }

    $.ajax({
        url: baseUrl + '/subscriber_online_status_batch',
        type: 'POST',
        headers: Object.assign(apiHeaders(), { 'Content-Type': 'application/json' }),
        data: JSON.stringify({
            manager: parseInt(manager, 10),
            status: fixedStatus,
            subscriber: fixedSubscriber,
            service: 0,
            usernames: usernames
        }),
        success: function (res) {
            if (reqId !== subscriberOnlineStatusReqId) {
                return;
            }
            applySubscriberOnlineStatusDots(res.online || []);
        },
        error: function () {
            if (reqId !== subscriberOnlineStatusReqId) {
                return;
            }
            setSubscriberStatusDotsPendingOffline();
        }
    });
}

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

function parseManagerForApi() {
    if (!showManagerFilter) {
        return 2;
    }
    const raw = $('#managerFilter').val() || '0:0';
    const managerId = parseInt(String(raw).split(':')[0], 10) || 0;
    return managerId === 0 ? 2 : managerId;
}

function load_datatable() {
    const manager = parseManagerForApi();
    const bc = bulkCharge ? 1 : 0; // extra checkbox column shifts the others

    if ($.fn.dataTable.isDataTable('#datatable-basic')) {
        $('#datatable-basic').DataTable().clear().destroy();
    }

    $('#datatable-basic').DataTable({
        language: {
            searchPlaceholder: 'Search...',
            sSearch: '',
        },
        pageLength: 10,
        ajax: {
            url: baseUrl + '/subscriber/' + manager + '/' + fixedStatus + '/' + fixedSubscriber + '/0',
            type: 'GET',
            dataSrc: '',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + encrypt);
                if (hrmUserId) {
                    xhr.setRequestHeader('X-HRM-USER-ID', hrmUserId);
                }
            }
        },
        columns: [
            ...(bulkCharge ? [{ data: null }] : []),
            { data: null },
            { data: 'username' },
            { data: null },
            { data: null },
            { data: 'address' },
            { data: 'mobile' },
            { data: null },
            { data: null },
            { data: null }
        ],
        columnDefs: [
            ...(bulkCharge ? [{
                targets: 0,
                searchable: false,
                orderable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    const uEsc = String(row.username || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                    return `<input type="checkbox" class="form-check-input bulk-charge-check" value="${uEsc}">`;
                }
            }] : []),
            {
                targets: 0 + bc,
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            {
                targets: 7 + bc,
                searchable: false,
                orderable: true,
                render: function(data, type, row) {
                    if (type === 'sort' || type === 'type') {
                        return row.expiration;
                    }
                    const givenTime = new Date(row.expiration);
                    const now = new Date();
                    let diffMilliseconds = Math.abs(now - givenTime);
                    const totalHours = Math.floor(diffMilliseconds / (1000 * 60 * 60));
                    const days = Math.floor(totalHours / 24);
                    const hours = totalHours % 24;
                    const result = `${days} day${days !== 1 ? 's' : ''} ${hours} hour${hours !== 1 ? 's' : ''}`;
                    const badgeClass = row.status === 'active' ? 'btn-success' : 'btn-danger';
                    const types = row.status === 'active' ? 'Left' : 'ago';
                    return `<div class="btn-group"><button class="btn ${badgeClass} btn-sm" style="font-size: .65rem;">${row.expiration}</button><button class="btn ${badgeClass}-light btn-sm" style="font-size: .65rem;">${result} ${types}</button></div>`;
                }
            },
            {
                targets: 6 + bc,
                searchable: false,
                orderable: false,
                render: function(data, type, row) {
                    const srvname = row.srvid && row.srvid.srvname ? row.srvid.srvname : '-';
                    return `<button type="button" class="btn btn-primary-light btn-sm btn-wave" style="font-size: .65rem;">${srvname}</button>`;
                }
            },
            {
                targets: 1 + bc,
                searchable: true,
                orderable: false,
                render: function(data, type, row) {
                    const initials = ((row.firstname?.charAt(0) || '') + (row.lastname?.charAt(0) || '')).toUpperCase();
                    const ed = row.subscriber_enable === 1 ? 'bg-success-transparent' : 'bg-danger-transparent';
                    const uEsc = String(row.username).replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                    return `<div class="d-flex">
                        <div class="lh-1">
                            <span class="avatar avatar-sm avatar-rounded ${ed} fw-semibold">${initials}</span>
                        </div>
                        <div class="ms-2">
                            <p class="fw-semibold mb-0 d-flex align-items-center"><a href="/subscriber_info/${row.username}">${row.firstname} ${row.lastname || ''}</a></p>
                            <p class="fs-12 text-muted mb-0 d-flex align-items-center gap-1 flex-nowrap">${row.username}<span class="subscriber-status-dot d-none" data-username="${uEsc}"></span></p>
                        </div>
                    </div>`;
                }
            },
            {
                targets: 2 + bc,
                searchable: false,
                orderable: false,
                render: function(data, type, row) {
                    return `<span class="badge bg-warning">${row.owner_name || '-'}</span>`;
                }
            },
            {
                targets: 3 + bc,
                searchable: false,
                orderable: false,
                render: function(data, type, row) {
                    const oClass = row.subscriber_enable === 1
                        ? '<span class="badge bg-success-transparent">Enable</span>'
                        : '<span class="badge bg-danger-transparent">Disable</span>';
                    return `<div class="d-flex align-items-center gap-1">${oClass}</div>`;
                }
            },
            {
                targets: -1,
                searchable: false,
                orderable: false,
                render: function(data, type, row) {
                    return `<div class="btn-list"><a href="/subscriber_info/${row.username}" class="btn btn-sm btn-warning-light btn-icon"><i class="ri-eye-line"></i></a></div>`;
                }
            }
        ],
        order: fixedStatus === 2 ? [[7 + bc, 'desc']] : [[0 + bc, 'asc']],
        drawCallback: function (settings) {
            const dt = new $.fn.dataTable.Api(settings);
            refreshSubscriberOnlineStatus(dt, parseManagerForApi());
        }
    });
}

function appendSelfOption(select) {
    const selfLabel = user_name + ' | ' + selfActype + ' | My Subscribers';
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

$(document).ready(function() {
    if (showManagerFilter) {
        $('#managerFilter').select2({
            width: '100%',
            placeholder: 'All Managers'
        });

        $('#managerFilter').on('select2:open', function() {
            $('.select2-search__field').attr('placeholder', 'Search Manager');
        });

        $('#managerFilter').on('change', function() {
            load_datatable();
        });

        loadManagers();
    }

    load_datatable();
});
</script>
@if(!empty($bulkCharge))
@include('radius.partials.bulk_charge_script')
@endif
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
@endsection
