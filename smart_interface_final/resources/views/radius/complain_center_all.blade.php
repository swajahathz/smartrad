@extends('layouts.master')

@section('styles')
<link rel="stylesheet" href="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<style>
    .status-badge-open { background: #fff3cd; color: #856404; }
    .status-badge-in_process { background: #cfe2ff; color: #084298; }
    .status-badge-closed { background: #d1e7dd; color: #0f5132; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">All Complaints</h1>
        <div class="ms-md-1 ms-0 d-flex align-items-center gap-2">
            <a href="{{ url('complain-center') }}" class="btn btn-secondary-light btn-sm btn-wave">
                <i class="bx bx-arrow-back"></i> Back to Dashboard
            </a>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('complain-center') }}">Complain Center</a></li>
                    <li class="breadcrumb-item active" aria-current="page">All Complaints</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card custom-card mb-4">
        <div class="card-header">
            <div class="card-title">Filters</div>
        </div>
        <div class="card-body">
            <input type="hidden" id="token" value="{{ $token }}" />
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Ticket Number</label>
                    <input type="text" class="form-control form-control-sm" id="filter_ticket_number" placeholder="e.g. CC-113-000001">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select form-select-sm" id="filter_status">
                        <option value="">All Status</option>
                        <option value="open">Open</option>
                        <option value="in_process">In Process</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control form-control-sm" id="filter_date_from">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control form-control-sm" id="filter_date_to">
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-primary btn-sm btn-wave" id="apply_filters_btn">
                        <i class="bx bx-filter-alt"></i> Apply Filters
                    </button>
                    <button type="button" class="btn btn-secondary-light btn-sm btn-wave" id="reset_filters_btn">
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-header">
            <div class="card-title">Complaints List</div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="all-complaints-datatable" class="table table-sm table-bordered text-nowrap w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ticket #</th>
                            <th>Username</th>
                            <th>Mobile</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Duration</th>
                            <th>Registered</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('radius.partials.complain_activity_modal')
@endsection

@section('scripts')
<script src="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script>
let encrypt = $('#token').val();
let baseUrl = "{{ config('app.api_base_url') }}";
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
let allDataTable = null;
let complainRows = [];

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

function statusBadge(status) {
    const labels = { open: 'Open', in_process: 'In Process', closed: 'Closed' };
    return `<span class="badge status-badge-${status}">${labels[status] || status}</span>`;
}

function truncateText(text, len) {
    if (!text) return '';
    return text.length > len ? text.substring(0, len) + '...' : text;
}

function buildActionButtons(row) {
    let btns = `<button type="button" class="btn btn-info-light btn-sm btn-wave view-activity-btn" data-id="${row.id}" data-ticket="${row.ticket_number || ''}"><i class="bx bx-history"></i> Activity</button> `;

    if (row.status === 'open') {
        btns += `<button type="button" class="btn btn-primary-light btn-sm btn-wave status-btn" data-id="${row.id}" data-status="in_process">In Process</button>`;
    } else if (row.status === 'in_process') {
        btns += `<button type="button" class="btn btn-success-light btn-sm btn-wave status-btn" data-id="${row.id}" data-status="closed">Close</button>`;
    }

    return btns;
}

function getFilterParams() {
    const params = {};
    const ticket = $('#filter_ticket_number').val().trim();
    const status = $('#filter_status').val();
    const dateFrom = $('#filter_date_from').val();
    const dateTo = $('#filter_date_to').val();

    if (ticket) params.ticket_number = ticket;
    if (status) params.status = status;
    if (dateFrom) params.date_from = dateFrom;
    if (dateTo) params.date_to = dateTo;

    return params;
}

function loadAllComplaints() {
    const params = getFilterParams();

    $.ajax({
        url: baseUrl + '/complain-center/list',
        type: 'GET',
        data: params,
        headers: apiHeaders(),
        success: function (rows) {
            complainRows = rows || [];

            if ($.fn.dataTable.isDataTable('#all-complaints-datatable')) {
                allDataTable.clear().destroy();
                allDataTable = null;
            }

            const tableData = complainRows.map(function (row, index) {
                return [
                    index + 1,
                    row.ticket_number || '-',
                    row.username,
                    row.mobile || '-',
                    row.type_name,
                    truncateText(row.description, 60),
                    statusBadge(row.status),
                    row.duration_label,
                    row.created_at || '-',
                    buildActionButtons(row)
                ];
            });

            allDataTable = $('#all-complaints-datatable').DataTable({
                data: tableData,
                language: { searchPlaceholder: 'Search ticket, username...', sSearch: '' },
                pageLength: 25,
                order: [],
                columnDefs: [
                    { targets: [5, 6, 7, 9], orderable: false }
                ]
            });
        },
        error: function () {
            Swal.fire('Error', 'Unable to load complaints.', 'error');
        }
    });
}

$('#apply_filters_btn').on('click', function () {
    loadAllComplaints();
});

$('#reset_filters_btn').on('click', function () {
    $('#filter_ticket_number').val('');
    $('#filter_status').val('');
    $('#filter_date_from').val('');
    $('#filter_date_to').val('');
    loadAllComplaints();
});

function onActivityUpdated() {
    loadAllComplaints();
}
</script>
@include('radius.partials.complain_activity_scripts')
<script>
$(document).on('click', '.status-btn', function () {
    const id = $(this).data('id');
    const status = $(this).data('status');
    promptStatusUpdate(id, status, loadAllComplaints);
});

loadAllComplaints();
</script>
@endsection
