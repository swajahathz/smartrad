@extends('layouts.master')

@section('styles')

 <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">

 
        <!-- DATA TABLES CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
    

@endsection

@section('content')

 @php
     $hrm_perm = Session::get('hrm_perm');
@endphp

                <div class="container-fluid">

                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <h1 class="page-title fw-semibold fs-18 mb-0">MANAGERS</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Admin Manager List</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->

                @if ($roles_id == 1)
                <!-- RADIUS totals (superadmin) -->
                <div class="row" id="radius_totals_row">
                    <div class="col-xl-3 col-md-6">
                        <div class="card custom-card">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar avatar-lg bg-primary-transparent"><i class="ri-group-line fs-22"></i></span>
                                <div>
                                    <div class="text-muted fs-12">Total Users (RADIUS)</div>
                                    <div class="fw-bold fs-22" id="rt_total">...</div>
                                    <div class="text-muted fs-11">Panel: <span id="rt_panel">...</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card custom-card">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar avatar-lg bg-success-transparent"><i class="ri-wifi-line fs-22"></i></span>
                                <div>
                                    <div class="text-muted fs-12">Online Users</div>
                                    <div class="fw-bold fs-22 text-success" id="rt_online">...</div>
                                    <div class="text-muted fs-11">Offline: <span id="rt_offline">...</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card custom-card">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar avatar-lg bg-info-transparent"><i class="ri-checkbox-circle-line fs-22"></i></span>
                                <div>
                                    <div class="text-muted fs-12">Active Users</div>
                                    <div class="fw-bold fs-22 text-info" id="rt_active">...</div>
                                    <div class="text-muted fs-11">Disabled: <span id="rt_disabled">...</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card custom-card">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar avatar-lg bg-danger-transparent"><i class="ri-time-line fs-22"></i></span>
                                <div>
                                    <div class="text-muted fs-12">Expired Users</div>
                                    <div class="fw-bold fs-22 text-danger" id="rt_expired">...</div>
                                    <div class="text-muted fs-11" id="rt_note">&nbsp;</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif


                <!-- Start::row-1 -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="card-title">
                                   ALL ADMIN MANAGER LIST
                                </div>
                                <div>
                                 @if ($roles_id == 1)
                                    <button class="btn btn-warning btn-wave btn-sm superadmin-own-password" type="button">My Password</button>
                                    <button class="btn btn-primary btn-wave btn-sm" onclick="load_manager(2,{{$user_id}},{{$roles_id}});">Admin</button>
                                @elseif ($roles_id == 2)
                                    <button class="btn btn-primary btn-wave btn-sm" onclick='load_manager(3,{{$user_id}},{{$roles_id}});'>Franchise</button>
                                    <button class="btn btn-primary btn-wave btn-sm" onclick="load_manager(4,{{$user_id}},{{$roles_id}});">Dealer</button>
                                    <button class="btn btn-primary btn-wave btn-sm" onclick="load_manager(5,{{$user_id}},{{$roles_id}});">SubDealer</button>
                                    <button class="btn btn-primary btn-wave btn-sm" onclick="load_manager(6,{{$user_id}},{{$roles_id}});">Junior Dealer</button>
                                @endif   
                                
                                
                              </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <div class="loadingGif" style="display:none;"><img src="/build/assets/images/jump2.gif"></div>
                                    <table id="manager_table" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Manager</th>
                                                <th>Subscriber <br>
                                                <span class="text-mute fs-9">Total <span> | </span></span>
                                                <span class="text-mute fs-9">Active <span> | </span></span>
                                                <span class="text-mute fs-9">Expire <span> | </span></span>
                                                <span class="text-mute fs-9">Online</span></th>
                                                
                                                <th>Firstname</th>
                                                <th>Lastname</th>
                                                <th>Mobile</th>
                                                <th>Balance</th>
                                                @if ($roles_id != 1)
                                                <th>Ref. ID</th>
                                                <th>City</th>
                                                @endif
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End::row-1 -->


                </div>

@endsection

@section('scripts')

        <!-- JQUERY JS -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

       
        <!-- SWEETALERTS JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
        <!-- @vite('resources/assets/js/sweet-alerts.js') -->

        <!-- DATATABLES CDN JS -->
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>

        <script>
        
        let encrypt = "{{ $token }}";
        let baseUrl = "{{ config('app.api_base_url') }}";
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
        let loginby = "{{ $user_name }}";
        let hrm_perm = @json($hrm_perm);

        function showManagerDeleteBlockers(response) {
            const reasons = response?.reasons || [];
            if (reasons.length > 0) {
                const listHtml = '<ul style="text-align:left;margin:0;padding-left:1.25rem;">'
                    + reasons.map(function (reason) {
                        return '<li style="margin-bottom:0.35rem;">' + reason + '</li>';
                    }).join('')
                    + '</ul>';
                Swal.fire({
                    title: 'Cannot delete manager',
                    html: listHtml,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    width: 560
                });
                return;
            }
            Swal.fire('Error!', response?.message || 'There was an issue deleting the data.', 'error');
        }
        
        
        // DELETE FUNCTION
$('#manager_table').on('click', '.alert-confirm', function() {
        if (hrm_perm && (hrm_perm.perm_mng_delete ?? 0) == 0) {
                    return alert("You don't have permission to delete this data.");
                } 
   
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then(e => {
            if (e.isConfirmed) {
                // Perform AJAX request here

                let id = $(this).data("id");
                let typeid = $(this).data("typeid");
                $.ajax({
                    url: baseUrl+'/managerdelete/'+id, // replace with your API URL
                    method: 'POST',
                    data: {
                        // Add any necessary data here
                    },
                    contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                    success: function(response) {
                        if (response.status === 1) {
                            Swal.fire("Deleted!", "Your data has been deleted successfully.", "success");
                            load_manager(typeid, user_id, roles_id);
                        } else {
                            showManagerDeleteBlockers(response);
                        }
                    },
                    error: function(xhr) {
                        showManagerDeleteBlockers(xhr.responseJSON || {});
                    }
                });
            }
        });
    
});
       let roles_id = {{ $roles_id }};
        let user_id = {{ $user_id }};
        let isSuperadmin = roles_id === 1;
        let managerOnlineCounts = {};
        let managerOnlineFetchIds = {};

        function loadRadiusTotals() {
            $.ajax({
                url: baseUrl + '/superadmin/radius-totals',
                method: 'GET',
                headers: { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' },
                success: function (d) {
                    if (!d || d.status !== 1) {
                        $('#rt_total, #rt_online, #rt_active, #rt_expired').text('-');
                        return;
                    }
                    const n = function (v) { return Number(v || 0).toLocaleString(); };
                    $('#rt_total').text(n(d.total_users));
                    $('#rt_panel').text(n(d.panel_users));
                    $('#rt_online').text(n(d.online_users));
                    $('#rt_offline').text(n(Math.max(0, (d.total_users || 0) - (d.online_users || 0))));
                    $('#rt_active').text(n(d.active_users));
                    $('#rt_disabled').text(n(d.disabled_users));
                    $('#rt_expired').text(n(d.expired_users));
                    $('#rt_note').text((d.failed_servers || []).length
                        ? (d.failed_servers.length + ' RADIUS server(s) not responding')
                        : ' ').toggleClass('text-danger', (d.failed_servers || []).length > 0);
                },
                error: function () {
                    $('#rt_total, #rt_online, #rt_active, #rt_expired').text('-');
                    $('#rt_note').text('RADIUS not reachable').addClass('text-danger');
                }
            });
        }

        if (roles_id === 1) {
            loadRadiusTotals();
            setInterval(loadRadiusTotals, 60000);
            load_manager(2, user_id, roles_id);
        } else if (roles_id === 2) {
            load_manager(3, user_id, roles_id);
        }

        function applyManagerOnlineCounts() {
            $('.online-count-btn').each(function () {
                const userId = String($(this).data('user-id'));
                if (managerOnlineCounts[userId] !== undefined) {
                    $(this).text(managerOnlineCounts[userId]);
                }
            });

            // Superadmin delete: enabled only when nobody is online.
            $('.admin-delete').each(function () {
                const userId = String($(this).data('user-id'));
                const online = managerOnlineCounts[userId];
                if (online === undefined) {
                    return;
                }
                const blocked = Number(online) > 0;
                $(this).prop('disabled', blocked);
                $(this).closest('.admin-delete-wrap').attr('title', blocked
                    ? online + ' subscriber(s) online - cannot delete'
                    : 'Delete admin and all of its data');
            });
        }

        function escapeHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, function (c) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
            });
        }

        function fmtNum(v) {
            return Number(v || 0).toLocaleString();
        }

        function buildAdminPurgeHtml(data) {
            const s = data.summary || {};
            const subs = s.subscribers || {};
            const m = s.managers || {};
            const inv = s.invoices || {};
            const com = s.commission || {};
            const a = data.admin || {};

            const tile = function (label, value, cls) {
                return `<div class="col-6 col-md-3 mb-2"><div class="border rounded p-2 h-100 ${cls || ''}">
                        <div class="fs-11 text-muted">${label}</div>
                        <div class="fw-bold fs-15">${value}</div></div></div>`;
            };

            let html = `<div style="text-align:left">
                <p class="mb-2"><strong>${escapeHtml(a.name)}</strong> (${escapeHtml(a.firstname)} ${escapeHtml(a.lastname)}) &middot; ${escapeHtml(a.mobile)}</p>
                <div class="row g-2 mb-2">
                    ${tile('Subscribers', `${fmtNum(subs.total)} <span class="fs-11 text-muted">(${fmtNum(subs.active)} active / ${fmtNum(subs.expired)} expired)</span>`)}
                    ${tile('Online now', fmtNum(data.online ?? 0), Number(data.online) > 0 ? 'border-danger text-danger' : '')}
                    ${tile('Packages', fmtNum(s.packages))}
                    ${tile('NAS / Pools', `${fmtNum(s.nas)} / ${fmtNum(s.pools)}`)}
                    ${tile('Franchise / Dealer', `${fmtNum(m.franchise)} / ${fmtNum(m.dealer)}`)}
                    ${tile('SubDealer / Junior', `${fmtNum(m.subdealer)} / ${fmtNum(m.junior_dealer)}`)}
                    ${tile('HRM users', fmtNum(m.hrm_users))}
                    ${tile('Wallet balance (all)', fmtNum(s.wallet_balance))}
                    ${tile('Recharge invoices', `${fmtNum(inv.count)} <span class="fs-11 text-muted">(${fmtNum(inv.amount)})</span>`)}
                    ${tile('Commission entries', fmtNum(com.count))}
                    ${tile('Admin commission', fmtNum(com.admin))}
                    ${tile('Franchise/Dealer/Sub comm.', `${fmtNum(com.franchise)} / ${fmtNum(com.dealer)} / ${fmtNum(com.subdealer)}`)}
                </div>`;

            const details = data.details || [];
            if (details.length) {
                html += `<div style="max-height:260px;overflow:auto" class="border rounded mb-2">
                    <table class="table table-sm table-striped mb-0 fs-12">
                    <thead><tr><th>Section</th><th>What will be deleted</th><th class="text-end">Rows</th></tr></thead><tbody>`;
                details.forEach(function (d) {
                    html += `<tr><td>${escapeHtml(d.group)}</td><td>${escapeHtml(d.label)}</td><td class="text-end">${fmtNum(d.count)}</td></tr>`;
                });
                html += `</tbody></table></div>`;
            }

            html += `<div class="alert alert-danger py-2 mb-2 fs-12">
                    Everything above will be deleted permanently from this panel <strong>and from the RADIUS server</strong>,
                    as if this admin never existed. This cannot be undone.
                </div>`;

            if (!data.can_delete) {
                html += `<div class="alert alert-warning py-2 mb-0 fs-12"><strong>Delete is blocked:</strong><br>${(data.blockers || []).map(escapeHtml).join('<br>')}</div>`;
            } else {
                html += `<p class="mb-1 fs-12">Type <strong>delete</strong> below to confirm.</p>`;
            }

            return html + `</div>`;
        }

        $('#manager_table').on('click', '.admin-delete', function () {
            const adminId = $(this).data('id');
            const headers = { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' };

            Swal.fire({
                title: 'Loading admin details...',
                allowOutsideClick: false,
                didOpen: function () { Swal.showLoading(); }
            });

            $.ajax({
                url: baseUrl + '/adminpurge/preview/' + adminId,
                method: 'GET',
                headers: headers,
                success: function (data) {
                    if (data.status !== 1) {
                        Swal.fire('Error', data.message || 'Could not load admin details.', 'error');
                        return;
                    }

                    // Keep the list button in sync with the fresh online count.
                    managerOnlineCounts[String(adminId)] = Number(data.online ?? 0);
                    applyManagerOnlineCounts();

                    const opts = {
                        title: 'Delete admin ' + (data.admin?.name || ''),
                        html: buildAdminPurgeHtml(data),
                        icon: 'warning',
                        width: 820,
                        showCancelButton: true,
                        cancelButtonText: 'Cancel'
                    };

                    if (!data.can_delete) {
                        Swal.fire(Object.assign(opts, { showConfirmButton: false, cancelButtonText: 'Close' }));
                        return;
                    }

                    Swal.fire(Object.assign(opts, {
                        input: 'text',
                        inputPlaceholder: 'Type delete',
                        inputAttributes: { autocomplete: 'off', autocapitalize: 'off' },
                        confirmButtonText: 'Delete permanently',
                        confirmButtonColor: '#d33',
                        showLoaderOnConfirm: true,
                        allowOutsideClick: function () { return !Swal.isLoading(); },
                        inputValidator: function (value) {
                            if (String(value || '').trim().toLowerCase() !== 'delete') {
                                return 'Type "delete" to confirm';
                            }
                        },
                        preConfirm: function (value) {
                            return $.ajax({
                                url: baseUrl + '/adminpurge/' + adminId,
                                method: 'POST',
                                headers: headers,
                                data: { confirm: value }
                            }).then(function (res) {
                                if (res.status !== 1) {
                                    Swal.showValidationMessage(res.message || 'Delete failed.');
                                    return false;
                                }
                                return res;
                            }, function (xhr) {
                                Swal.showValidationMessage(xhr.responseJSON?.message || 'Delete failed.');
                                return false;
                            });
                        }
                    })).then(function (result) {
                        if (result.isConfirmed && result.value) {
                            Swal.fire('Deleted', result.value.message || 'Admin deleted.', 'success');
                            load_manager(2, user_id, roles_id);
                        }
                    });
                },
                error: function (xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Could not load admin details.', 'error');
                }
            });
        });

        function loadManagerOnlineCounts(managers) {
            if (!managers || managers.length === 0) {
                return;
            }

            const toFetch = managers.filter(function (row) {
                const id = String(row.user_id);
                if (managerOnlineCounts[id] !== undefined) {
                    return false;
                }
                if (managerOnlineFetchIds[id]) {
                    return false;
                }
                return true;
            });

            applyManagerOnlineCounts();

            if (!toFetch.length) {
                return;
            }

            toFetch.forEach(function (row) {
                managerOnlineFetchIds[String(row.user_id)] = true;
            });

            const payload = {
                managers: toFetch.map(function (row) {
                    return {
                        user_id: row.user_id,
                        roles_id: row.roles_id
                    };
                })
            };

            const headers = {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };

            if (hrmUserId) {
                headers['X-HRM-USER-ID'] = hrmUserId;
            }

            $.ajax({
                url: baseUrl + '/users/online-counts',
                method: 'POST',
                headers: headers,
                data: JSON.stringify(payload),
                success: function (counts) {
                    Object.assign(managerOnlineCounts, counts || {});
                    toFetch.forEach(function (row) {
                        const id = String(row.user_id);
                        if (managerOnlineCounts[id] === undefined) {
                            managerOnlineCounts[id] = 0;
                        }
                    });
                    applyManagerOnlineCounts();
                },
                error: function () {
                    toFetch.forEach(function (row) {
                        const id = String(row.user_id);
                        if (managerOnlineCounts[id] === undefined) {
                            managerOnlineCounts[id] = 0;
                        }
                    });
                    applyManagerOnlineCounts();
                },
                complete: function () {
                    toFetch.forEach(function (row) {
                        delete managerOnlineFetchIds[String(row.user_id)];
                    });
                }
            });
        }

        function load_manager(id, user_id, req_id) {
            managerOnlineCounts = {};
            managerOnlineFetchIds = {};
            if ($.fn.dataTable.isDataTable('#manager_table')) {
                $('#manager_table').DataTable().clear().destroy();
            }

            let columns = [
                { "data": null },
                {
                    "data": "managername",
                    "render": function(data, type, row) {
                        let create_by = '';
                        if (id == 3) {
                            create_by = row.admin_name || '';
                        } else if (id == 4) {
                            create_by = row.franchise_name || '';
                        } else if (id == 5) {
                            create_by = row.dealer_name || '';
                        } else if (id == 6) {
                            create_by = row.subdealer_name || '';
                        }
                        const createByHtml = create_by
                            ? `<br><span class="text-mute fs-10">Create By: ${create_by}</span>`
                            : '';
                        const pendingHtml = (Number(row.approval_status ?? 1) !== 1 && [4, 5].includes(Number(row.roles_id)))
                            ? `<br><span class="badge bg-warning-transparent">Approval required from admin</span>`
                            : '';
                        const enabled = row.enablemanager == null || Number(row.enablemanager) === 1;
                        const statusHtml = enabled
                            ? `<span class="badge bg-success-transparent ms-1">Enabled</span>`
                            : `<span class="badge bg-danger-transparent ms-1">Disabled</span>`;
                        return `
                            <a href="/manager/profile/${row.managername}" style="font-weight: 700;">${row.managername.charAt(0).toUpperCase() + row.managername.slice(1)}</a>
                            ${statusHtml}
                            ${pendingHtml}
                            ${createByHtml}
                        `;
                    }
                },
                {
                    "data": "subscriber_count",
                    "render": function(data, type, row) {
                        const total = row.subscriber_count ?? 0;
                        const active = row.active_count ?? 0;
                        const expired = row.expired_count ?? 0;
                        const cachedOnline = managerOnlineCounts[String(row.user_id)];
                        const online = cachedOnline !== undefined ? cachedOnline : '...';
                        return `
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-primary-light jump" data-user="${row.managername}">${total}</button>
                                <button type="button" class="btn btn-sm btn-secondary-light jump" data-user="${row.managername}">${active}</button>
                                <button type="button" class="btn btn-sm btn-danger-light jump" data-user="${row.managername}">${expired}</button>
                                <button type="button" class="btn btn-sm btn-success-light jump online-count-btn" data-user="${row.managername}" data-user-id="${row.user_id}">${online}</button>
                            </div>
                        `;
                    }
                },
                { "data": "firstname" },
                { "data": "lastname" },
                { "data": "mobile" },
                {
                    "data": "balance",
                    "render": function(data, type, row) {
                        return `<button class="btn btn-sm btn-warning-light"><span style="font-size: medium; font-weight: 900;">${row.balance}</span></button>`;
                    }
                }
            ];

            if (!isSuperadmin) {
                columns.push({ "data": "ref_id" });
                columns.push({ "data": "city_name" });
            }

            columns.push({ "data": null });

            $('#manager_table').DataTable({
                language: {
                    searchPlaceholder: 'Search...',
                    sSearch: '',
                },
                pageLength: 10,
                ajax: {
                    url: baseUrl + "/users/" + id + "/" + user_id + "/" + req_id,
                    type: "GET",
                    dataSrc: function(json) {
                        if (Array.isArray(json)) {
                            window._managerListData = json;
                        }
                        return json;
                    },
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader("Authorization", "Bearer " + encrypt);
                        if (hrmUserId) {
                            xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
                        }
                    }
                },
                columns: columns,
                createdRow: function (rowEl, data) {
                    if (data.enablemanager != null && Number(data.enablemanager) !== 1) {
                        $(rowEl).addClass('table-danger');
                    }
                },
                initComplete: function () {
                    try {
                        const api = this.api();
                        loadManagerOnlineCounts(api.rows({ page: 'current' }).data().toArray());
                    } catch (e) {}
                },
                drawCallback: function () {
                    try {
                        const api = this.api();
                        applyManagerOnlineCounts();
                        loadManagerOnlineCounts(api.rows({ page: 'current' }).data().toArray());
                    } catch (e) {}
                },
                columnDefs: [
                    {
                        targets: 0,
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        targets: -1,
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (isSuperadmin) {
                                const cachedOnline = managerOnlineCounts[String(row.user_id)];
                                const delDisabled = cachedOnline === undefined || Number(cachedOnline) > 0;
                                const delTitle = cachedOnline === undefined
                                    ? 'Checking online users...'
                                    : (Number(cachedOnline) > 0 ? 'Cannot delete: subscribers are online' : 'Delete admin and all of its data');
                                return `
                                    <div class="btn-list">
                                        <button class="btn btn-sm btn-primary-light reset-pass" data-id="${row.user_id}" data-user="${row.managername}">Reset Pass</button>
                                        <span title="${delTitle}" class="admin-delete-wrap" data-user-id="${row.user_id}">
                                            <button class="btn btn-sm btn-danger admin-delete" data-id="${row.user_id}" data-user="${row.managername}" data-user-id="${row.user_id}" ${delDisabled ? 'disabled' : ''}><i class="ri-delete-bin-line"></i> Delete</button>
                                        </span>
                                    </div>`;
                            }
                            let canjump = (!hrm_perm) || (hrm_perm.perm_mng_jump ?? 0) == 1;
                            return `
                                <div class="btn-list">
                                    ${canjump ? `<button class="btn btn-sm btn-danger-light jump" data-user="${row.managername}">Jump</button>` : ``}
                                    <a href="/manager/profile/${row.managername}" class="btn btn-sm btn-warning-light btn-icon"><i class="ri-eye-line"></i></a>
                                    <button class="btn btn-sm btn-danger-light btn-icon alert-confirm" data-id="${row.user_id}" data-typeid="${id}"><i class="ri-delete-bin-line"></i></button>
                                </div>
                            `;
                        }
                    }
                ],
                order: [[0, 'asc']]
            });
        }

             $('#manager_table').on('click', '.jump', function(){

             
                 
                 
                 let user = $(this).data("user");
                 
                     $.ajax({
                            url: '/jump',
                            method: 'POST',
                            data: {
                                username: user,
                                loginby: loginby,
                            },
                            success: function(response) {
                                console.log(response);
                               if(response === "1"){
                                     // Show loading GIF
                                            $(".loadingGif").show(); // Make sure this ID exists in your HTML
                                    
                                            // Wait for 1 second, then redirect
                                            setTimeout(function() {
                                                window.location.href = "/dashboard";
                                            }, 1000);
                               }
                               else if(response === "2"){
                                   alert("Incorrect Password");
                               }
                            },
                            error: function(xhr) {
                                console.error(xhr.responseText);
                            }
                        });
             })

             $('#manager_table').on('click', '.reset-pass', function() {
                let userId = $(this).data('id');
                let username = $(this).data('user');
                Swal.fire({
                    title: 'Reset Password',
                    html: '<p class="mb-2">New password for <strong>' + username + '</strong></p>',
                    input: 'text',
                    inputPlaceholder: 'Minimum 8 characters',
                    showCancelButton: true,
                    confirmButtonText: 'Reset',
                    confirmButtonColor: '#3085d6',
                    inputValidator: function (value) {
                        if (!value || String(value).trim().length < 8) {
                            return 'Password must be at least 8 characters';
                        }
                    }
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }
                    $.ajax({
                        url: baseUrl + '/managerpasswordreset/' + userId,
                        type: 'POST',
                        data: { password: result.value },
                        headers: {
                            'Authorization': 'Bearer ' + encrypt,
                            'Accept': 'application/json'
                        },
                        success: function (response) {
                            if (response.status === 1) {
                                Swal.fire('Reset', response.message || 'Password reset successfully.', 'success');
                            } else {
                                Swal.fire('Error', response.message || 'Could not reset password.', 'error');
                            }
                        },
                        error: function (xhr) {
                            let msg = xhr.responseJSON?.message || 'Could not reset password.';
                            if (xhr.responseJSON?.errors?.password) {
                                msg = xhr.responseJSON.errors.password[0];
                            }
                            Swal.fire('Error', msg, 'error');
                        }
                    });
                });
             });
              
            //   <button class="btn btn-sm btn-danger-light btn-icon alert-confirm" data-id="${row.user_id}" data-typeid="${id}"><i class="ri-delete-bin-line"></i></button>
        </script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection