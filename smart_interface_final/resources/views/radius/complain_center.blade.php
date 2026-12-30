@extends('layouts.master')

@section('styles')
<link rel="stylesheet" href="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<style>
    .complain-stat-card .stat-value { font-size: 1.5rem; font-weight: 600; }
    .complain-stat-card .stat-label { font-size: 0.78rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.03em; }
    .status-badge-open { background: #fff3cd; color: #856404; }
    .status-badge-in_process { background: #cfe2ff; color: #084298; }
    .status-badge-closed { background: #d1e7dd; color: #0f5132; }
    #username_results { max-height: 220px; overflow-y: auto; z-index: 1050; }
    #username_results .list-group-item { cursor: pointer; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Complain Center</h1>
        <div class="ms-md-1 ms-0 d-flex align-items-center gap-2">
            <a href="{{ url('complain-center/all') }}" class="btn btn-primary-light btn-sm btn-wave">
                <i class="bx bx-list-ul"></i> View All Complaints
            </a>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Complain Center</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card custom-card complain-stat-card mb-0">
                <div class="card-body py-3">
                    <div class="stat-label">Open</div>
                    <div class="stat-value text-warning" id="stat_open">-</div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card custom-card complain-stat-card mb-0">
                <div class="card-body py-3">
                    <div class="stat-label">In Process</div>
                    <div class="stat-value text-primary" id="stat_in_process">-</div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card custom-card complain-stat-card mb-0">
                <div class="card-body py-3">
                    <div class="stat-label">Closed</div>
                    <div class="stat-value text-success" id="stat_closed">-</div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card custom-card complain-stat-card mb-0">
                <div class="card-body py-3">
                    <div class="stat-label">Today</div>
                    <div class="stat-value" id="stat_today">-</div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card custom-card complain-stat-card mb-0">
                <div class="card-body py-3">
                    <div class="stat-label">Yesterday</div>
                    <div class="stat-value" id="stat_yesterday">-</div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card custom-card complain-stat-card mb-0">
                <div class="card-body py-3">
                    <div class="stat-label">This Month</div>
                    <div class="stat-value" id="stat_this_month">-</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-7">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Register Complain</div>
                </div>
                <div class="card-body">
                    <form id="complain_form">
                        <input type="hidden" id="token" value="{{ $token }}" />
                        <div class="row g-3">
                            <div class="col-md-6 position-relative">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control form-control-sm" id="complain_username" placeholder="Search username..." autocomplete="off" required>
                                <div id="username_results" class="list-group position-absolute w-100 shadow-sm" style="display:none;"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control form-control-sm" id="complain_mobile" placeholder="Mobile number" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Complain Type</label>
                                <select class="form-select form-select-sm" id="complain_type_id" required>
                                    <option value="">Select type</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control form-control-sm" id="complain_description" rows="3" placeholder="Describe the issue..." required></textarea>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-sm" id="complain_submit_btn">
                                    <i class="bx bx-plus"></i> Register Complain
                                </button>
                                <button class="btn btn-primary-light btn-sm" id="complain_loading_btn" type="button" style="display:none;" disabled>
                                    <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                    Loading...
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title mb-0">Complain Types</div>
                    <button type="button" class="btn btn-primary btn-sm btn-wave" data-bs-toggle="modal" data-bs-target="#typeModal">
                        <i class="bx bx-plus"></i> Add Type
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Type Name</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody id="types_table_body">
                                <tr><td colspan="3" class="text-center text-muted py-3">Loading...</td></tr>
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
                    <div class="card-title">Recent Complaints</div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="recent-datatable" class="table table-sm table-bordered text-nowrap w-100">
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
    </div>
</div>

@include('radius.partials.complain_activity_modal')

<div class="modal fade" id="typeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Add Complain Type</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="type_form">
                <div class="modal-body">
                    <label class="form-label">Type Name</label>
                    <input type="text" class="form-control form-control-sm" id="type_name" placeholder="e.g. Internet Down" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="type_submit_btn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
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
let searchTimer = null;
let selectedUsername = '';
let recentDataTable = null;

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

function loadStats() {
    $.ajax({
        url: baseUrl + '/complain-center/stats',
        type: 'GET',
        headers: apiHeaders(),
        success: function (data) {
            $('#stat_open').text(data.open ?? 0);
            $('#stat_in_process').text(data.in_process ?? 0);
            $('#stat_closed').text(data.closed ?? 0);
            $('#stat_today').text(data.today ?? 0);
            $('#stat_yesterday').text(data.yesterday ?? 0);
            $('#stat_this_month').text(data.this_month ?? 0);
        }
    });
}

function loadTypes(selectAfterLoad) {
    $.ajax({
        url: baseUrl + '/complain-center/types',
        type: 'GET',
        headers: apiHeaders(),
        success: function (types) {
            const $select = $('#complain_type_id');
            const current = $select.val();
            $select.find('option:not(:first)').remove();

            let rows = '';
            if (!types.length) {
                rows = '<tr><td colspan="3" class="text-center text-muted py-3">No types added yet.</td></tr>';
            } else {
                types.forEach(function (type, index) {
                    $select.append(`<option value="${type.id}">${type.name}</option>`);
                    rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${type.name}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-danger-light btn-sm btn-wave delete-type-btn" data-id="${type.id}">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }

            $('#types_table_body').html(rows);

            if (selectAfterLoad) {
                $select.val(selectAfterLoad);
            } else if (current) {
                $select.val(current);
            }
        }
    });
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

function loadRecentTable() {
    $.ajax({
        url: baseUrl + '/complain-center/recent',
        type: 'GET',
        headers: apiHeaders(),
        success: function (rows) {
            if ($.fn.dataTable.isDataTable('#recent-datatable')) {
                recentDataTable.clear().destroy();
                recentDataTable = null;
            }

            const tableData = (rows || []).map(function (row, index) {
                return [
                    index + 1,
                    row.ticket_number || '-',
                    row.username,
                    row.mobile || '-',
                    row.type_name,
                    truncateText(row.description, 50),
                    statusBadge(row.status),
                    row.duration_label,
                    row.created_at || '-',
                    buildActionButtons(row)
                ];
            });

            recentDataTable = $('#recent-datatable').DataTable({
                data: tableData,
                language: { searchPlaceholder: 'Search...', sSearch: '' },
                pageLength: 10,
                order: [],
                columnDefs: [
                    { targets: [5, 6, 7, 9], orderable: false },
                    { targets: 5, render: function (data, type, row, meta) {
                        if (type === 'display') return data;
                        return rows[meta.row]?.description || data;
                    }}
                ]
            });
        }
    });
}

function refreshAll() {
    loadStats();
    loadRecentTable();
}

$('#complain_username').on('input', function () {
    const query = $(this).val().trim();
    selectedUsername = '';

    if (searchTimer) {
        clearTimeout(searchTimer);
    }

    if (query.length < 2) {
        $('#username_results').hide().empty();
        return;
    }

    searchTimer = setTimeout(function () {
        $.ajax({
            url: baseUrl + '/dashboard_search/' + encodeURIComponent(query) + '/8',
            type: 'POST',
            headers: apiHeaders(),
            success: function (response) {
                const results = response.results || [];
                if (!results.length) {
                    $('#username_results').html('<div class="list-group-item text-muted small">No subscriber found</div>').show();
                    return;
                }

                let html = '';
                results.forEach(function (item) {
                    const mobile = item.mobile || item.phone || '';
                    html += `<button type="button" class="list-group-item list-group-item-action username-pick" data-username="${item.username}" data-mobile="${mobile}">
                        <strong>${item.username}</strong>
                        <small class="text-muted d-block">${item.firstname || ''} ${item.lastname || ''} ${mobile ? '· ' + mobile : ''}</small>
                    </button>`;
                });
                $('#username_results').html(html).show();
            }
        });
    }, 300);
});

$(document).on('click', '.username-pick', function () {
    selectedUsername = $(this).data('username');
    $('#complain_username').val(selectedUsername);
    $('#complain_mobile').val($(this).data('mobile') || '');
    $('#username_results').hide().empty();
});

$(document).on('click', function (e) {
    if (!$(e.target).closest('#complain_username, #username_results').length) {
        $('#username_results').hide();
    }
});

$('#complain_form').on('submit', function (e) {
    e.preventDefault();

    const username = selectedUsername || $('#complain_username').val().trim();
    if (!username) {
        Swal.fire('Required', 'Please select a valid username from search results.', 'warning');
        return;
    }

    const payload = {
        username: username,
        mobile: $('#complain_mobile').val().trim(),
        complain_type_id: $('#complain_type_id').val(),
        description: $('#complain_description').val().trim()
    };

    $('#complain_submit_btn').hide();
    $('#complain_loading_btn').show();

    $.ajax({
        url: baseUrl + '/complain-center/add',
        type: 'POST',
        data: JSON.stringify(payload),
        contentType: 'application/json',
        headers: apiHeaders(),
        success: function (response) {
            if (response.status === 1) {
                Swal.fire('Success', response.message, 'success');
                $('#complain_form')[0].reset();
                selectedUsername = '';
                refreshAll();
            } else {
                Swal.fire('Error', response.message || 'Unable to register complain.', 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
        },
        complete: function () {
            $('#complain_loading_btn').hide();
            $('#complain_submit_btn').show();
        }
    });
});

$('#type_form').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: baseUrl + '/complain-center/types/add',
        type: 'POST',
        data: JSON.stringify({ name: $('#type_name').val().trim() }),
        contentType: 'application/json',
        headers: apiHeaders(),
        success: function (response) {
            if (response.status === 1) {
                $('#typeModal').modal('hide');
                $('#type_name').val('');
                loadTypes(response.type?.id);
                Swal.fire('Success', response.message, 'success');
            } else {
                Swal.fire('Error', response.message || 'Unable to add type.', 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
        }
    });
});

$(document).on('click', '.delete-type-btn', function () {
    const id = $(this).data('id');

    Swal.fire({
        title: 'Delete type?',
        text: 'This cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete'
    }).then(function (result) {
        if (!result.isConfirmed) return;

        $.ajax({
            url: baseUrl + '/complain-center/types/delete/' + id,
            type: 'POST',
            headers: apiHeaders(),
            success: function (response) {
                if (response.status === 1) {
                    loadTypes();
                    Swal.fire('Deleted', response.message, 'success');
                } else {
                    Swal.fire('Error', response.message || 'Unable to delete type.', 'error');
                }
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
            }
        });
    });
});

function onActivityUpdated() {
    refreshAll();
}
</script>
@include('radius.partials.complain_activity_scripts')
<script>
$(document).on('click', '.status-btn', function () {
    const id = $(this).data('id');
    const status = $(this).data('status');
    promptStatusUpdate(id, status, refreshAll);
});

loadStats();
loadTypes();
loadRecentTable();
</script>
@endsection
