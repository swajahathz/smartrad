@extends('layouts.master')

@section('styles')

  
          <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">


        <!-- DATA TABLES CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.0/css/buttons.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.0/css/buttons.dataTables.min.css"> <!-- important -->
        <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/colreorder/1.7.0/css/colReorder.dataTables.min.css"/>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .dt-button.dropdown-item.buttons-columnVisibility.active {
    background: var(--primary-color) !important;
}

div.dt-button-collection .dt-button:not(.dt-btn-split-drop) {
    min-width: auto !important;   /* ya unset bhi use kar sakte ho */
    width: auto !important;       /* taake apni content ke hisaab se chale */
}

#managerWrap {
    width: 100%;
    margin-right: 1rem;
}

#managerWrap .select2-container {
    width: 100% !important;
}

#serviceWrap {
    width: 100%;
}

#serviceWrap .select2-container {
    width: 100% !important;
}

.service-selection-small .select2-selection__rendered {
    font-size: clamp(11px, 1.1vw, 12px) !important;
}

.service-dropdown-small .select2-results__option {
    font-size: clamp(11px, 1.1vw, 12px) !important;
}

@media (max-width: 576px) {
    .service-selection-small .select2-selection__rendered,
    .service-dropdown-small .select2-results__option {
        font-size: 11px !important;
    }
}

/* Subscriber list: online only — green blink dot after username */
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
        <div class="toast-body">
            Your toast message here.
        </div>
    </div>
</div>

                <div class="container-fluid">

                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <h1 class="page-title fw-semibold fs-18 mb-0">SUBSCRIBER</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subscriber</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->
                   

                <!-- Start::row-1 -->
                <div class="row">
                    
                    <div class="col-xl-12">
                        <div class="card custom-card">
                             <div class="card-header">
                                <div class="card-titles" style="width: 100%;">
                                    <div class="row">
                                               <div class="col-sm-12 col-md-4 col-xl-4 mb-3 d-flex">
                                                   <div><label class="form-control">Manager</label></div>
                                                    <div id="managerWrap">
                                                        <select id="manager" class="form-control">
                                                            <option value="2">All</option>
                                                            @if(is_array($manager) && count($manager) > 0)
                                                                    @foreach($manager as $item)
                                                                        <option value="{{ $item['user_id'] }}" data-label="{{ $item['managername'] }} | {{ $item['actype'] }}">{{ $item['managername'] }} | {{ $item['actype'] }}</option>
                                                                    @endforeach
                                                                @else
                                                                    <p>No Manager available.</p>
                                                                @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                        <div><label class="form-control">Status</label></div>
                                                        <select id="status" class="form-control">
                                                            <option value="1">All</option>
                                                            <option value="3">Active</option>
                                                            <option value="2">Expire</option>
                                                        </select>
                                                </div>
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                     <div><label class="form-control">Subscriber</label></div>
                                                    <select id="subscriber" class="form-control">
                                                        <option value="1">All</option>
                                                        <option value="3">Enable</option>
                                                        <option value="2">Disable</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                    <div><label class="form-control">Service</label></div>
                                                    <div id="serviceWrap">
                                                        <select id="service" class="form-control">
                                                            <option value="0">All</option>
                                                            @if(is_array($service) && count($service) > 0)
                                                                    @foreach($service as $item)
                                                                        <option value="{{ $item['srvid'] }}">{{ $item['service']['srvname'] }}</option>
                                                                    @endforeach
                                                                @else
                                                                    <p>No services available.</p>
                                                                @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3">
                                                    <button id="searchBtn" class="btn btn-md btn-primary w-100" style="">Search</button>
                                                    <div>
                                        
                                                     </div>
                                                </div>
                                    </div>
                                    <!--<div><label class="form-control">Select Manager</label></div>-->
                                    <!--<div  style="margin-right:1rem;">-->
                                        
                                    <!--</div>-->
                                    <!--<div><label class="form-control">Status</label></div>-->
                                    <!--<div  style="margin-right:1rem;">-->
                                        
                                    <!--</div>-->
                                    <!--<div><label class="form-control">Subscriber</label></div>-->
                                    <!--<div  style="margin-right:1rem;">-->
                                        
                                    <!--</div>-->
                                    <!-- <div><label class="form-control">Service</label></div>-->
                                    <!--<div  style="margin-right:1rem;">-->
                                        
                                    <!--</div>-->
                                    <!--<div>-->
                                        
                                    <!--</div>-->
                                </div>
                                
                                
                            </div>
                          
                            <div class="card-body">
                                <div id="bulkChargeResult" class="mb-3"></div>
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="checkAl"></th>
                                                <th>#</th>
                                                <th>Username</th>
                                                <th>Fullname</th>
                                                <th>Owner</th>
                                                <th>Address</th>
                                                <th>Mobile</th>
                                                <th>Phone</th>
                                                <th>Cnic</th>
                                                @if (str_contains((string) config('app.api_base_url'), 'telcoapi.smartispsolutions.net'))
                                                <th>PON Name</th>
                                                <th>Area Name</th>
                                                <th>Sale Person</th>
                                                @endif
                                                <th>Service</th>
                                                <th>Expiration</th>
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

       
        <!-- SWEETALERTS JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
        <!-- @vite('resources/assets/js/sweet-alerts.js') -->

           <!-- DATATABLES CDN JS -->
                 <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
                <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
                <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.colVis.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
                <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
                <script type="text/javascript" src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="{{ asset('js/function/datatable-safe.js') }}"></script>
        <script src="{{ asset('js/function/manager-counts.js') }}"></script>

<script>
let encrypt = '{{ $token }}';
let baseUrl = "{{ config('app.api_base_url') }}";
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
let subscriberOnlineStatusReqId = 0;
let lastSubscriberFilters = { manager: 2, status: 1, subscriber: 1, service: 0 };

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

function refreshSubscriberOnlineStatus(dt, manager, status, subscriber, service) {
    subscriberOnlineStatusReqId += 1;
    const reqId = subscriberOnlineStatusReqId;
    const rows = dt.rows({ page: 'current' }).data().toArray();
    const usernames = rows.map(function (r) { return r.username; }).filter(Boolean);

    setSubscriberStatusDotsPendingOffline();

    if (!usernames.length) {
        return;
    }

    const headers = {
        'Authorization': 'Bearer ' + encrypt,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
    };
    if (hrmUserId) {
        headers['X-HRM-USER-ID'] = hrmUserId;
    }

    $.ajax({
        url: baseUrl + '/subscriber_online_status_batch',
        type: 'POST',
        headers: headers,
        data: JSON.stringify({
            manager: parseInt(manager, 10),
            status: parseInt(status, 10),
            subscriber: parseInt(subscriber, 10),
            service: parseInt(service, 10),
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

$(function () {
    $('#manager').select2({
        width: '100%'
    });

    $('#service').select2({
        width: '100%',
        dropdownCssClass: 'service-dropdown-small',
        selectionCssClass: 'service-selection-small'
    });

    $('#manager').on('select2:open', function () {
        $('.select2-search__field').attr('placeholder', 'Search Manager');
    });

    $('#service').on('select2:open', function () {
        $('.select2-search__field').attr('placeholder', 'Search Service');
    });

    loadManagerDropdownCounts({
        baseUrl: baseUrl,
        token: encrypt,
        hrmUserId: hrmUserId,
    });

    load_datatable(2, 1, 1, 0);
});


$('#datatable-basic').on('click', '.update', function() {
    $('#update_modal').modal('show');
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();

    

    let id = $(this).data("id");

            $.ajax({
            url: '/update_nas_modal/'+id, // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
        
            success: function(response) {
                $("#update_modal_body").html(response);
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
            complete: function () {
                // Hide the Loading button and show the Submit button again

                // $('#nas_form input, #nas_form button').prop('disabled', false);
                $('#updateloadingBtn').hide();
                $('#updateBtn').show();
                 }
        });
});

// DELETE FUNCTION
$('#datatable-basic').on('click', '.alert-confirm', function() {
   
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
                let deleteHeaders = {
                    'Authorization': 'Bearer '+ encrypt,
                    'Accept': 'application/json'
                };
                if (hrmUserId) {
                    deleteHeaders['X-HRM-USER-ID'] = hrmUserId;
                }
                $.ajax({
                    url: baseUrl+'/subscriberdelete/'+id,
                    method: 'POST',
                    data: {},
                    contentType: 'application/json',
                    headers: deleteHeaders,
                    success: function(response) {
                        if (response.status === 1) { // Check if status is 1
                            Swal.fire("Deleted!", "Your data has been deleted successfully.", "success");
                            load_datatable();
                        } else {
                            Swal.fire("Error!", "There was an issue deleting the data.", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error!", "An unexpected error occurred.", "error");
                    }
                });
            }
        });
    
});

$("#searchBtn").on('click',function(){
    
    let manager = $("#manager").val();
    let status = $("#status").val();
    let subscriber = $("#subscriber").val();
    let service = $("#service").val();
    
    load_datatable(manager,status,subscriber,service);
    
});

              function load_datatable(manager,status,subscriber,service){
                 let hrm_perm = @json(Session::get('hrm_perm'));
                if (typeof manager === 'undefined' || manager === null) {
                    manager = lastSubscriberFilters.manager;
                    status = lastSubscriberFilters.status;
                    subscriber = lastSubscriberFilters.subscriber;
                    service = lastSubscriberFilters.service;
                } else {
                    lastSubscriberFilters = { manager, status, subscriber, service };
                }

                const ajaxUrl = baseUrl+"/subscriber_ajax/"+manager+"/"+status+"/"+subscriber+"/"+service;

                if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                    $('#datatable-basic').DataTable().ajax.url(ajaxUrl).load();
                    return;
                }
                // basic datatable
                        $('#datatable-basic').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 10,
     colReorder: true,
    "stateSave": true,
    stateLoadParams: function (settings, data) {
        if (data.columns && settings.aoColumns && data.columns.length !== settings.aoColumns.length) {
            return false;
        }
    },
     dom: 'Bfrtip',  
    buttons: [   
        @php
            $sessionPermissions = Session::get('permissions');
            $canCopyExcel = in_array((int) $roles_id, [1, 2], true)
                || Session::get('login_type') === 'HRM'
                || (is_array($sessionPermissions) && (int) ($sessionPermissions['perm_copy_excel'] ?? 0) === 1);
        @endphp
        @if($canCopyExcel)
        "copy", "excel",
        @endif
        {
            extend: "colvis",
            className: "btn btn-primary"
        },
        {
            text: 'Page Length',
            className: "btn btn-primary",
            extend: 'collection',
            buttons: [
                {
                    text: '10 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(10).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '25 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(25).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '50 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(50).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '500 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(500).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '1000 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(1000).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: 'All',
                    action: function (e, dt, node, config) {
                        dt.page.len(-1).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                }
            ]
        },
        {
            text: 'Actions',
            className: "btn btn-danger",
            extend: 'collection',
            buttons: [
                {
                    text: 'Bulk Charge',
                    attr: {
                            id: 'bulkchargesub'
                        },
                    action: function (e, dt, node, config) {
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                }
            ]
        }
    ],
    ajax: {
        url: ajaxUrl,
        type: "GET",
        beforeSend: function(xhr) {
            xhr.setRequestHeader("Authorization", "Bearer "+encrypt);
            if (hrmUserId) {
                xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
            }
        }
    },
    columns: [
        {
            data: null,
            orderable: false,
            "render": function(data, type, row, meta) {
                                        return `
                                             <input type="checkbox" id="checkItem" name="check[]" value="${row.username}">
                                        `;
                                    }
            
        },
         { 
            data: null,
            orderable: false, // serial pe sorting nahi hogi
            // Expired = light red, active = light green background
            createdCell: function (td, cellData, rowData) {
                const bg = rowData.status === 'active' ? 'rgba(25, 135, 84, 0.07)' : 'rgba(220, 53, 69, 0.07)';
                td.style.setProperty('background-color', bg, 'important');
                td.style.setProperty('box-shadow', 'none', 'important');
            },
            render: function (data, type, row, meta) {
                // meta.row = current row index (0 se start hota hai)
                // meta.settings._iDisplayStart = current page ka start index
                return meta.row + 1 + meta.settings._iDisplayStart;
            }
        },
        { 
            data: "username",   // sorting/searching ke liye bind
            render: function(data, type, row, meta) {
                // Agar sorting ya searching ka request hai, to plain value return karo
                if (type === 'sort' || type === 'filter') {
                    return data;
                }

                const initials = (
                  (row.firstname?.charAt(0) || '') + 
                  (row.lastname?.charAt(0) || '')
                ).toUpperCase();

                const ed = row.subscriber_enable === 1 ? 'bg-success-transparent' : 'bg-danger-transparent';

                const uEsc = String(row.username).replace(/&/g, '&amp;').replace(/"/g, '&quot;');
                return `
                    <div class="d-flex align-items-center gap-1 flex-nowrap">
                        <div class="ms-0">
                            <a href="/subscriber_info/${row.username}">
                            <p class="fs-14 mb-0">${row.username}</p>
                            </a>
                        </div>
                        <span class="subscriber-status-dot d-none" data-username="${uEsc}"></span>
                    </div>
                `;
            }
        },
        { 
            data: "firstname",   // sorting/searching ke liye bind
            render: function(data, type, row, meta) {
                // Agar sorting ya searching ka request hai, to plain value return karo
                if (type === 'sort' || type === 'filter') {
                    return data;
                }

                const initials = (
                  (row.firstname?.charAt(0) || '') + 
                  (row.lastname?.charAt(0) || '')
                ).toUpperCase();

                const ed = row.subscriber_enable === 1 ? 'bg-success-transparent' : 'bg-danger-transparent';

                return `
                    <div class="d-flex">
                        <div class="ms-2">
                            <p class="fw-semibold mb-0 d-flex align-items-center">
                                <a href="/subscriber_info/${row.username}">
                                    ${row.firstname} ${row.lastname ? row.lastname : ''}
                                </a>
                            </p>
                            
                        </div>
                    </div>
                `;
            }
        },
        { data: "owner.managername",
         defaultContent: '-',
         render: function(data, type, row, meta) {
                                        const name = (row.owner && row.owner.managername) ? row.owner.managername : (data || '-');
                                        return `
                                           <div class="d-flex align-items-center gap-1">
                                                                 <span class="badge bg-warning">${name}</span>
                                                        </div>
                                        `;
                                    }},
        { data: "address", defaultContent: ''},
        { data: "mobile", defaultContent: ''},
        { data: "phone", defaultContent: ''},
        { data: "cnic", defaultContent: ''},
        @if (str_contains((string) config('app.api_base_url'), 'telcoapi.smartispsolutions.net'))
        { data: "pon_name", defaultContent: '-' },
        { data: "area_name", defaultContent: '-' },
        { data: "sale_person", defaultContent: '-' },
        @endif
        { data: "srvid.srvname",
            defaultContent: '-',
            "render": function(data, type, row, meta) {
                                        const name = (row.srvid && row.srvid.srvname) ? row.srvid.srvname : (data || '-');
                                        return `
                                            <button type="button" class="btn btn-primary-light btn-sm btn-wave" style="font-size: .65rem;">${name}</button>
                                        `;
                                    }
        },
        { data: "expiration",
        render: function(data, type, row, meta) {
                                        
                                        const givenTime = new Date(row.expiration);
                                        const now = new Date();
                                        
                                        // Difference in milliseconds
                                        let diffMilliseconds = now - givenTime;
                                        
                                        // Absolute value le lein taake negative na aaye
                                        diffMilliseconds = Math.abs(diffMilliseconds);
                                        
                                        // Calculate days and hours
                                        const totalHours = Math.floor(diffMilliseconds / (1000 * 60 * 60));
                                        const days = Math.floor(totalHours / 24);
                                        const hours = totalHours % 24;
                                        
                                        // Result string
                                        const result = `${days} day${days !== 1 ? 's' : ''} ${hours} hour${hours !== 1 ? 's' : ''}`;
                                        const badgeClass = row.status === 'active' ? 'btn-success' : 'btn-danger';
                                        const types = row.status === 'active' ? 'Left' : 'ago';
                                        
                                        return `
                                        <div class="btn-group"><button class="btn ${badgeClass} btn-sm" style="font-size: .65rem;">${row.expiration}</button><button class="btn ${badgeClass}-light btn-sm" style="font-size: .65rem;">${result} ${types}</button></div>
                                            
                                        `;
                                    }},
                                    {
                                        data:null,
                                        "render": function(data, type, row, meta) {
                                            let canUpdate = (!hrm_perm || hrm_perm.perm_del_subs == 1);
                                        return `
                                             <div class="btn-list">
                                                            <a href="/subscriber_info/${row.username}" class="btn btn-sm btn-warning-light btn-icon"><i class="ri-eye-line"></i></a>
                                                           
                ${canUpdate ? `
                    <button class="btn btn-sm btn-danger-light btn-icon alert-confirm" data-id="${row.subscriber_id}">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                ` : ``}
                                                        </div>
                                        `;
                                    }
                                    }
    ],
    drawCallback: function (settings) {
        const dt = new $.fn.dataTable.Api(settings);
        const f = lastSubscriberFilters;
        window.setTimeout(function () {
            refreshSubscriberOnlineStatus(dt, f.manager, f.status, f.subscriber, f.service);
        }, 150);
    }
});
              }
              
              
                 $("#checkAl").click(function () {
		$('input:checkbox').not(this).prop('checked', this.checked);
		});


  // ===== BULK CHARGE (Actions dropdown) =====
  function bulkChargeEsc(v) {
      return $('<div>').text(v == null ? '' : String(v)).html();
  }

  function bulkChargeTable(title, color, bg, list) {
      if (!list.length) return '';
      let rows = list.map(function (e) {
          return `<tr><td>${bulkChargeEsc(e.username)}</td><td>${bulkChargeEsc(e.reason)}</td></tr>`;
      }).join('');
      return `<h5 style="color: ${color};">${title} (${list.length})</h5>
          <table class="table table-bordered table-sm mb-3">
              <thead><tr style="background-color: ${bg};"><th>Username</th><th>Reason</th></tr></thead>
              <tbody>${rows}</tbody>
          </table>`;
  }

  function runSubscriberBulkCharge(usernames) {
      let headers = { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' };
      if (hrmUserId) {
          headers['X-HRM-USER-ID'] = hrmUserId;
      }
      $('#bulkChargeResult').html('<div class="alert alert-info mb-0"><span class="spinner-border spinner-border-sm align-middle me-2" role="status" aria-hidden="true"></span>Charging ' + usernames.length + ' subscriber(s)...</div>');

      $.ajax({
          url: baseUrl + '/bulk-charge-subscriber-add',
          type: 'POST',
          headers: headers,
          contentType: 'application/json',
          data: JSON.stringify({ usernames: usernames }),
          success: function (response) {
              const success = Array.isArray(response.success) ? response.success : [];
              const failed = Array.isArray(response.failed) ? response.failed : [];
              $('#bulkChargeResult').html(
                  `<h4>${bulkChargeEsc(response.message || 'Bulk operation completed')}</h4>` +
                  bulkChargeTable('Transaction Successful', 'green', '#e0ffe0', success) +
                  bulkChargeTable('Transaction Failed', 'red', '#ffe0e0', failed)
              );
              $('#checkAl').prop('checked', false);
              if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                  $('#datatable-basic').DataTable().ajax.reload(null, false);
              }
          },
          error: function (xhr) {
              $('#bulkChargeResult').html('');
              alert('Error: ' + (xhr.responseJSON?.message || 'Bulk charge failed.'));
          }
      });
  }

  $(document).on('click', '#bulkchargesub', function () {
      let usernames = $("input[name='check[]']:checked").map(function () {
          return $(this).val();
      }).get();

      if (!usernames.length) {
          alert('No user selected.');
          return;
      }

      const confirmText = `Are you sure you want to bulk charge ${usernames.length} subscriber(s)?`;

      if (typeof Swal === 'undefined') {
          if (confirm(confirmText)) runSubscriberBulkCharge(usernames);
          return;
      }

      Swal.fire({
          title: 'Confirm Bulk Charge',
          text: confirmText,
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, charge'
      }).then(function (r) {
          if (r.isConfirmed) runSubscriberBulkCharge(usernames);
      });
  });

</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
