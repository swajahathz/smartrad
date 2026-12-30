@extends('layouts.master')

@section('styles')
<link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
<style>
    .subscriber-status-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 6px;
        vertical-align: middle;
        background: #adb5bd;
    }
    .subscriber-status-dot--online { background: #26bf94; }
    .subscriber-status-dot--offline { background: #e6533c; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Extended Date</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Subscriber</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Extended Date</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Active now, but no recharge card is valid at the current time
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <label for="page-length" class="mb-0 text-muted">Show</label>
                            <select id="page-length" class="form-select form-select-sm" style="width:auto">
                                <option value="10">10</option>
                                <option value="25" selected>25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="250">250</option>
                                <option value="-1">All</option>
                            </select>
                        </div>
                        <div class="dropdown">
                            <button type="button" id="exclude-owners-btn" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                Exclude owners
                            </button>
                            <div id="exclude-owners-menu" class="dropdown-menu p-2" style="min-width:260px;max-height:320px;overflow:auto">
                                <input type="search" id="owner-search" class="form-control form-control-sm mb-2" placeholder="Search owner">
                                <div id="owner-checks" class="d-flex flex-column"></div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Owner</th>
                                    <th>Package</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Expiration</th>
                                    <th>Status</th>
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
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script>
let encrypt = '{{ $token }}';
let baseUrl = "{{ config('app.api_base_url') }}";
let onlineReqId = 0;
let ownersLoaded = false;

function esc(value) {
    return String(value == null ? '' : value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatDateTime(data) {
    if (!data) return '-';
    let d = new Date(data);
    if (isNaN(d.getTime())) return esc(data);
    let day = String(d.getDate()).padStart(2, '0');
    let month = String(d.getMonth() + 1).padStart(2, '0');
    let year = d.getFullYear();
    let hours = d.getHours();
    let minutes = String(d.getMinutes()).padStart(2, '0');
    let ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12;
    return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
}

function applyOnlineStatus(onlineUsernames) {
    const onlineSet = {};
    (onlineUsernames || []).forEach(function (u) {
        onlineSet[String(u).toLowerCase()] = true;
    });

    $('#datatable-basic tbody tr').each(function () {
        const username = String($(this).data('username') || '').toLowerCase();
        const el = $(this).find('.subscriber-status-dot');
        const label = $(this).find('.online-label');
        if (!username) return;

        if (onlineSet[username]) {
            el.removeClass('subscriber-status-dot--offline').addClass('subscriber-status-dot--online');
            label.text('Online').removeClass('text-danger').addClass('text-success');
        } else {
            el.removeClass('subscriber-status-dot--online').addClass('subscriber-status-dot--offline');
            label.text('Offline').removeClass('text-success').addClass('text-danger');
        }
    });
}

function refreshOnlineStatus(dt) {
    onlineReqId += 1;
    const reqId = onlineReqId;
    const rows = dt.rows({ page: 'current' }).data().toArray();
    const usernames = rows.map(function (r) { return r.username; }).filter(Boolean);

    if (!usernames.length) return;

    $.ajax({
        url: baseUrl + '/subscriber_online_status_batch',
        type: 'POST',
        contentType: 'application/json',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        data: JSON.stringify({
            manager: 2,
            status: 3,
            subscriber: 0,
            service: 0,
            usernames: usernames
        }),
        success: function (res) {
            if (reqId !== onlineReqId) return;
            applyOnlineStatus(res.online || []);
        }
    });
}

function selectedExcludeIds() {
    const ids = [];
    $('#owner-checks .owner-exclude-check:checked').each(function () {
        ids.push($(this).val());
    });
    return ids;
}

function updateExcludeLabel() {
    const count = selectedExcludeIds().length;
    $('#exclude-owners-btn').text(count ? ('Exclude owners (' + count + ')') : 'Exclude owners');
}

function fillOwners(owners) {
    const checked = {};
    selectedExcludeIds().forEach(function (id) { checked[String(id)] = true; });
    const box = $('#owner-checks');
    box.empty();
    (owners || []).forEach(function (owner) {
        const id = String(owner.owner_id || '');
        if (!id || id === '0') return;
        const role = owner.owner_role ? ' (' + owner.owner_role + ')' : '';
        const label = (owner.owner_name || '-') + role + ' — ' + (owner.user_count || 0);
        const row = $('<label class="d-flex align-items-center gap-2 py-1 mb-0" style="cursor:pointer"></label>');
        const input = $('<input type="checkbox" class="form-check-input m-0 owner-exclude-check">').val(id);
        if (checked[id]) input.prop('checked', true);
        row.append(input).append($('<span>').text(label));
        box.append(row);
    });
    ownersLoaded = true;
    updateExcludeLabel();
}

function load_datatable() {
    if ($.fn.dataTable.isDataTable('#datatable-basic')) {
        $('#datatable-basic').DataTable().clear().destroy();
    }

    const table = $('#datatable-basic').DataTable({
        processing: true,
        serverSide: true,
        pageLength: 25,
        language: {
            searchPlaceholder: 'Search...',
            sSearch: '',
        },
        dom: 'Bfrtip',
        buttons: ['copy', 'excel'],
        ajax: {
            url: baseUrl + '/subscriberextendeddate',
            type: 'POST',
            beforeSend: function (xhr) {
                xhr.setRequestHeader('Authorization', 'Bearer ' + encrypt);
            },
            data: function (d) {
                if (!ownersLoaded) d.with_owners = 1;
                const ownerIds = selectedExcludeIds();
                if (ownerIds.length) d.exclude_owner_ids = ownerIds;
            },
            dataSrc: function (json) {
                if (json && Object.prototype.hasOwnProperty.call(json, 'owners')) {
                    fillOwners(json.owners || []);
                }
                return (json && json.data) ? json.data : [];
            }
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1 + meta.settings._iDisplayStart;
                }
            },
            {
                data: 'username',
                render: function (data, type, row) {
                    const u = esc(data || '');
                    return '<a href="/subscriber_info/' + encodeURIComponent(data || '') + '">' + u + '</a>';
                }
            },
            {
                data: 'owner_name',
                orderable: false,
                className: 'text-wrap',
                render: function (data, type, row) {
                    const owner = row.owner_name || '-';
                    const role = row.owner_role ? ' (' + row.owner_role + ')' : '';

                    if (type !== 'display') {
                        return owner + role;
                    }

                    return '<div class="fw-semibold">' + esc(owner)
                        + (row.owner_role ? ' <span class="badge bg-primary-transparent">' + esc(row.owner_role) + '</span>' : '')
                        + '</div>';
                }
            },
            { data: 'package' },
            { data: 'firstname' },
            { data: 'lastname' },
            {
                data: 'expiration',
                render: function (data) {
                    return formatDateTime(data);
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function () {
                    return '<span class="subscriber-status-dot subscriber-status-dot--offline"></span>'
                        + '<span class="online-label text-danger">Checking...</span>';
                }
            }
        ],
        createdRow: function (row, data) {
            $(row).attr('data-username', data.username || '');
        },
        drawCallback: function () {
            refreshOnlineStatus(this.api());
        }
    });

    $('#page-length').off('change.extended').on('change.extended', function () {
        table.page.len(parseInt(this.value, 10)).draw();
    });
    $('#exclude-owners-menu').off('click.extended').on('click.extended', function (event) {
        event.stopPropagation();
    });
    $('#owner-search').off('input.extended').on('input.extended', function () {
        const query = String($(this).val() || '').toLowerCase();
        $('#owner-checks label').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(query) !== -1);
        });
    });
    $('#owner-checks').off('change.extended').on('change.extended', '.owner-exclude-check', function () {
        updateExcludeLabel();
        table.ajax.reload();
    });
}

load_datatable();
</script>
@endsection
