@extends('layouts.master')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">HRM Activity Logs</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">HRM</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Activity Logs</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title mb-0">Logs</div>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-primary log-filter active" data-type="all">All</button>
                        <button type="button" class="btn btn-outline-primary log-filter" data-type="auth">Login / Logout</button>
                        <button type="button" class="btn btn-outline-primary log-filter" data-type="activity">Activity</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-3 col-sm-6">
                            <label for="hrmUserFilter" class="form-label mb-1">HRM User</label>
                            <select id="hrmUserFilter" class="form-select form-select-sm">
                                <option value="">All HRM Users</option>
                                @foreach($hrm_users as $hrmUser)
                                    <option value="{{ $hrmUser['managername'] ?? '' }}">{{ $hrmUser['managername'] ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label for="actionFilter" class="form-label mb-1">Action</label>
                            <select id="actionFilter" class="form-select form-select-sm">
                                <option value="">All Actions</option>
                                @foreach($log_actions as $logAction)
                                    <option value="{{ $logAction }}">{{ $logAction }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label for="dateFrom" class="form-label mb-1">From Date</label>
                            <input type="date" id="dateFrom" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label for="dateTo" class="form-label mb-1">To Date</label>
                            <input type="date" id="dateTo" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 col-sm-12 d-flex gap-2 flex-wrap">
                            <button type="button" class="btn btn-primary btn-sm" id="applyDateFilter">Filter</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clearDateFilter">Clear</button>
                            <button type="button" class="btn btn-outline-info btn-sm" id="todayDateFilter">Today</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap w-100" id="hrmLogsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>HRM User</th>
                                    <th>Action</th>
                                    <th>Subscriber / Target</th>
                                    <th>IP</th>
                                    <th>Time</th>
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
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script>
let baseUrl = "{{ config('app.api_base_url') }}";
let token = "{{ $token }}";
let currentType = 'all';
let dateFrom = '';
let dateTo = '';
let hrmUser = '';
let actionFilter = '';
let logsTable = null;

function getLogFilters() {
    return {
        type: currentType,
        per_page: 500,
        date_from: dateFrom,
        date_to: dateTo,
        hrm_name: hrmUser,
        action: actionFilter
    };
}

function loadLogs() {
    if (logsTable) {
        logsTable.destroy();
        $('#hrmLogsTable tbody').empty();
    }

    logsTable = $('#hrmLogsTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: baseUrl + '/hrm-logs',
            type: 'GET',
            headers: { 'Authorization': 'Bearer ' + token },
            data: function () {
                return getLogFilters();
            },
            dataSrc: function (json) {
                return json.data || [];
            }
        },
        columns: [
            { data: 'id' },
            { data: 'hrm_name' },
            { data: 'action' },
            { data: 'target', defaultContent: '-' },
            { data: 'ip', defaultContent: '-' },
            {
                data: 'created_at',
                render: function (data) {
                    if (!data) return '-';
                    return new Date(data).toLocaleString();
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 50
    });
}

$('.log-filter').on('click', function () {
    $('.log-filter').removeClass('btn-primary active').addClass('btn-outline-primary');
    $(this).removeClass('btn-outline-primary').addClass('btn-primary active');
    currentType = $(this).data('type');
    loadLogs();
});

$('#applyDateFilter').on('click', function () {
    hrmUser = $('#hrmUserFilter').val();
    actionFilter = $('#actionFilter').val();
    dateFrom = $('#dateFrom').val();
    dateTo = $('#dateTo').val();
    loadLogs();
});

$('#clearDateFilter').on('click', function () {
    $('#hrmUserFilter').val('');
    $('#actionFilter').val('');
    $('#dateFrom').val('');
    $('#dateTo').val('');
    hrmUser = '';
    actionFilter = '';
    dateFrom = '';
    dateTo = '';
    loadLogs();
});

$('#hrmUserFilter, #actionFilter').on('change', function () {
    hrmUser = $('#hrmUserFilter').val();
    actionFilter = $('#actionFilter').val();
    loadLogs();
});

$('#todayDateFilter').on('click', function () {
    const today = new Date().toISOString().slice(0, 10);
    $('#dateFrom').val(today);
    $('#dateTo').val(today);
    dateFrom = today;
    dateTo = today;
    loadLogs();
});

$(document).ready(function () {
    loadLogs();
});
</script>
@endsection
