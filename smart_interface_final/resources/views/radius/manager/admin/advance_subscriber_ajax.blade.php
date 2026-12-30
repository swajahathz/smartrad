@extends('layouts.master')
@php($limitedBulk = in_array((int) $roles_id, [3, 4, 5], true))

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
<style>
    .dt-button.dropdown-item.buttons-columnVisibility.active {
    background: var(--primary-color) !important;
}

div.dt-button-collection .dt-button:not(.dt-btn-split-drop) {
    min-width: auto !important;   /* ya unset bhi use kar sakte ho */
    width: auto !important;       /* taake apni content ke hisaab se chale */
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
                        <h1 class="page-title fw-semibold fs-18 mb-0">ADVANCE SUBSCRIBER FILTER</h1>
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
                                                <div class="col-sm-12 col-md-12 col-xl-12 mb-3 mb-3">
                                                            <button class="btn btn-md btn-primary w-100"  data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8">ADVANCE FILTER</button>
                                                            <div>
                                                
                                                             </div>
                                                </div>
                                                <div class="modal fade" id="modaldemo8" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                             <div class="modal-dialog">
                                                    <div class="modal-content">
                                                   
                                              
                                                            <div class="modal-header">
                                                                <h6 class="modal-title" id="exampleModalLabel">Filter</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                            <div class="alert-container"></div>
                                                                
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Search</label></div>
                                                                         <div class="col-xl-8"><input type="text" id="s" class="form-control form-control-sm" placeholder="Search username"></div>
                                                                    </div>
                                                                     <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Manager</label></div>
                                                                         <div class="col-xl-8"> 
                                                                         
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
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="include_sub"
                                                                            class="col-form-label">Include all sub manager users</label></div>
                                                                         <div class="col-xl-8"> 
                                                                                    <select id="include_sub" class="form-control">
                                                                                            <option value="0" selected>No</option>
                                                                                            <option value="1">Yes</option>
                                                                                        </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Status</label></div>
                                                                         <div class="col-xl-8"> 
                                                                         
                                                                                    <select id="status" class="form-control">
                                                                                            <option value="1">All</option>
                                                                                            <option value="3">Active</option>
                                                                                            <option value="2">Expire</option>
                                                                                        </select>
                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Enable / Disable</label></div>
                                                                         <div class="col-xl-8"> 
                                                                         
                                                                                    <select id="subscriber" class="form-control">
                                                                        <option value="1">All</option>
                                                                        <option value="3">Enable</option>
                                                                        <option value="2">Disable</option>
                                                                    </select>
                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Service</label></div>
                                                                         <div class="col-xl-8"> 
                                                                         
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
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Created at</label></div>
                                                                         <div class="col-xl-4"> 
                                                                             <input type="text" id="sd_create" class="form-control form-control-sm" placeholder="From Date">
                                                                        
                                                                        </div>
                                                                        <div class="col-xl-4"> 
                                                                             <input type="text" id="ed_create" class="form-control form-control-sm" placeholder="To Date">
                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-2">
                                                                        <div class="col-xl-4"><label for="recipient-name"
                                                                            class="col-form-label">Expiration at</label></div>
                                                                         <div class="col-xl-4"> 
                                                                             <input type="text" id="sd_expire" class="form-control form-control-sm" placeholder="From Date">


                                                                        
                                                                        </div>
                                                                        <div class="col-xl-4"> 
                                                                             <input type="text" id="ed_expire" class="form-control form-control-sm" placeholder="To Date">
                                                                        
                                                                        </div>
                                                                    </div>
                                                                   
                                                                
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary" id="searchBtn">Submit</button>
                                                                <button class="btn btn-primary-light" id="loadingBtn"  style="display: none;" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm align-middle" role="status"
                                                                        aria-hidden="true"></span>
                                                                    Loading...
                                                                </button>
                                                            </div>
                                           
                                                </div>
                                            </div>
                                                        </div>
        
        
                               
        
        
        
                                      
                                    
                                            </div>
                                                       
                                                    
                                                      
                                          </div>
                                        </div>
                                        
                                        <div class="modal fade" id="modaldemo9" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title" id="exampleModalLabel">Bulk Action</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                       <select id="action" class="form-select">
                                                                        <option value="1">Subscriber Enable</option>
                                                                        <option value="2">Subscriber Disable</option>
                                                                        @if(empty($limitedBulk))
                                                                        <option value="3">Subscriber Delete</option>
                                                                        <option value="4">Subscriber Expire</option>
                                                                        <option value="5">Subscriber Move</option>
                                                                        <option value="6">Change Service</option>
                                                                        @endif
                                                        </select>
                                                        <input type="text" id="expire_date" class="form-control form-control-sm mt-2" value="{{ date('Y-m-d') }} 12:00" placeholder="YYYY-MM-DD HH:MM" style="display: none;">
                                                        <select id="bulk_change_service" class="form-select mt-2" style="display: none;">
                                                            @if(is_array($service) && count($service) > 0)
                                                                @foreach($service as $item)
                                                                    <option value="{{ $item['srvid'] }}">{{ $item['service']['srvname'] }}</option>
                                                                @endforeach
                                                            @else
                                                                <option value="">No services available</option>
                                                            @endif
                                                        </select>
                                                        <select id="move_owner" class="form-select mt-2" style="display: none;">
                                                            @if(is_array($manager) && count($manager) > 0)
                                                                @foreach($manager as $item)
                                                                    <option value="{{ $item['user_id'] }}">{{ $item['managername'] }} | {{ $item['actype'] }}</option>
                                                                @endforeach
                                                            @else
                                                                <p>No Manager available.</p>
                                                            @endif
                                                        </select>

                                                        <button class="btn btn-primary mt-3 w-100" id="actionsubmit">Apply Action</button>
                                                        
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    
                                  
                                         <div class="card-body">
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
                                                        <th>City</th>
                                                        <th>Mobile</th>
                                                        <th>Phone</th>
                                                        <th>Cnic</th>
                                                        <th>Service</th>
                                                        <th>Rate</th>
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
                    </div>
                <!--End::row-1 -->



@endsection

@section('scripts')
<!-- Flatpickr CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    // Bulk Expire: date + time, 24-hour clock (no AM/PM)
    flatpickr("#expire_date", {
        enableTime: true,
        time_24hr: true,
        dateFormat: "Y-m-d H:i"
    });
    flatpickr("#sd_expire", {
        dateFormat: "Y-m-d"
    });
    flatpickr("#ed_expire", {
        dateFormat: "Y-m-d"
    });
    flatpickr("#sd_create", {
        dateFormat: "Y-m-d"
    });
    flatpickr("#ed_create", {
        dateFormat: "Y-m-d"
    });
</script>
        <!-- JQUERY JS -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

       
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
        <script src="{{ asset('js/function/datatable-safe.js') }}"></script>
        <script src="{{ asset('js/function/manager-counts.js') }}"></script>

<script>
let encrypt = '{{ $token }}';
let baseUrl = "{{ config('app.api_base_url') }}";
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
let limitedBulk = @json($limitedBulk);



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
    let include_sub = $("#include_sub").val();
    let status = $("#status").val();
    let subscriber = $("#subscriber").val();
    let service = $("#service").val();
    let sd_create = $("#sd_create").val();
    let ed_create = $("#ed_create").val();
    let sd_expire = $("#sd_expire").val();
    let ed_expire = $("#ed_expire").val();
    let s = $("#s").val();
    
     
    if (s === "") {
            s = "null_val";   // ✅ Correct assignment
        }
        
    if (sd_create === "") {
            sd_create = 0;   // ✅ Correct assignment
        }
        if (ed_create === "") {
        ed_create = 0;   // ✅ Correct assignment
    }
    if (sd_expire === "") {
    sd_expire = 0;   // ✅ Correct assignment
    }
    if (ed_expire === "") {
        ed_expire = 0;   // ✅ Correct assignment
    }
    

    
    load_datatable(manager,status,subscriber,service,sd_create,ed_create,sd_expire,ed_expire,s,include_sub);
    $('#modaldemo8').modal('hide');
    
});

    let lastAdvanceFilters = {
        manager: 1, status: 1, subscriber: 1, service: 0,
        sd_create: '0', ed_create: '0', sd_expire: '0', ed_expire: '0',
        s: 'null_val', include_sub: 0
    };

    load_datatable(1,1,1,0,'0','0','0','0','null_val',0);
    loadManagerDropdownCounts({ baseUrl: baseUrl, token: encrypt });

              function load_datatable(manager,status,subscriber,service,sd_create,ed_create,sd_expire,ed_expire,s,include_sub){
                                    if (typeof manager === 'undefined' || manager === null) {
                                        manager = lastAdvanceFilters.manager;
                                        status = lastAdvanceFilters.status;
                                        subscriber = lastAdvanceFilters.subscriber;
                                        service = lastAdvanceFilters.service;
                                        sd_create = lastAdvanceFilters.sd_create;
                                        ed_create = lastAdvanceFilters.ed_create;
                                        sd_expire = lastAdvanceFilters.sd_expire;
                                        ed_expire = lastAdvanceFilters.ed_expire;
                                        s = lastAdvanceFilters.s;
                                        include_sub = lastAdvanceFilters.include_sub;
                                    } else {
                                        lastAdvanceFilters = {
                                            manager, status, subscriber, service,
                                            sd_create, ed_create, sd_expire, ed_expire, s, include_sub
                                        };
                                    }

                                    const ajaxUrl = baseUrl+"/advance_subscriber_ajax/"+manager+"/"+status+"/"+subscriber+"/"+service+"/"+sd_create+"/"+ed_create+"/"+sd_expire+"/"+ed_expire+"/"+s+"/"+(include_sub || 0);

                                    if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                                        $('#datatable-basic').DataTable().ajax.url(ajaxUrl).load();
                                        return;
                                    }
                                            // basic datatable
                                                    $('#datatable-basic').DataTable({
                                processing: true,
                                serverSide: true,
                                pageLength: 100,
                                colReorder: true,
                                "stateSave": true,
                                stateLoadParams: function (settings, data) {
                                    if (data.columns && settings.aoColumns && data.columns.length !== settings.aoColumns.length) {
                                        return false;
                                    }
                                },
                                dom: 'Bfrtip',  
                                buttons: [   
                                    "copy", "excel",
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
                                                text: '100 rows',
                                                action: function (e, dt, node, config) {
                                                    dt.page.len(100).draw();
                                                    $('.dt-button-collection').fadeOut(200); // dropdown close
                                                    $('div.dt-button-background').css('display', 'none');
                                                }
                                            },
                                            {
                                                text: '200 rows',
                                                action: function (e, dt, node, config) {
                                                    dt.page.len(200).draw();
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
                                                text: '3000 rows',
                                                action: function (e, dt, node, config) {
                                                    dt.page.len(3000).draw();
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
                                    id: 'bulkdelete',
                                    action: function (e, dt, node, config) {
                                        // Open the modal
                                        $('#modaldemo9').modal('show'); // For Bootstrap 4

                                        // If you are using Bootstrap 5, use the following instead:
                                        // var modal = new bootstrap.Modal(document.getElementById('modaldemo9'));
                                        // modal.show();
                                    }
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

                                            return `
                                                <div class="d-flex">
                                                
                                                    <div class="ms-2">
                                                        <a href="/subscriber_info/${row.username}">
                                                        <p class="fs-14 mb-0">${row.username}</p>
                                                        </a>
                                                    </div>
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
                                    {
                                        data: "city",
                                        visible: false,
                                        defaultContent: "",
                                        render: function(data) {
                                            return data || '';
                                        }
                                    },
                                    { data: "mobile"},
                                    { data: "phone"},
                                    { data: "cnic"},
                                    { data: "srvid.srvname",
                                        defaultContent: '-',
                                        "render": function(data, type, row, meta) {
                                                                    const name = (row.srvid && row.srvid.srvname) ? row.srvid.srvname : (data || '-');
                                                                    return `
                                                                        <button type="button" class="btn btn-primary-light btn-sm btn-wave" style="font-size: .65rem;">${name}</button>
                                                                    `;
                                                                }
                                    },
                                    {
                                        data: "user_charge",
                                        visible: false,
                                        orderable: false,
                                        defaultContent: "0",
                                        render: function(data, type, row) {
                                            const amount = Number(row.user_charge ?? data ?? 0).toFixed(2);
                                            if (type !== 'display') {
                                                return amount;
                                            }
                                            return `<span class="badge bg-success-transparent">${amount}</span>`;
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
                                                                    const deleteBtn = limitedBulk ? '' : `<button class="btn btn-sm btn-danger-light btn-icon alert-confirm" data-id="${row.subscriber_id}"><i class="ri-delete-bin-line"></i></button>`;
                                                                    return `
                                                                        <div class="btn-list">
                                                                                        <a href="/subscriber_info/${row.username}" class="btn btn-sm btn-warning-light btn-icon"><i class="ri-eye-line"></i></a>
                                                                                        ${deleteBtn}
                                                                                    </div>
                                                                    `;
                                                                }
                                                                }
                                ]
                            });
              }
              
              
        $("#checkAl").click(function () {
		$('input:checkbox').not(this).prop('checked', this.checked);
		});

$("#action").on('change', function() {
    if ($(this).val() == '5') {
        $('#move_owner').show();
        $('#expire_date').hide();
        $('#bulk_change_service').hide();
    } else if ($(this).val() == '4') {
        $('#expire_date').show();
        $('#move_owner').hide();
        $('#bulk_change_service').hide();
    } else if ($(this).val() == '6') {
        $('#bulk_change_service').show();
        $('#expire_date').hide();
        $('#move_owner').hide();
    } else {
        $('#move_owner').hide();
        $('#expire_date').hide();
        $('#bulk_change_service').hide();
    }
});

$(document).on('click', '#actionsubmit', function(){

    let selectedUsernames = [];
      // Loop through each checked checkbox with name="check[]"
                $("input[name='check[]']:checked").each(function () {
                    selectedUsernames.push($(this).val());
                });


                // Show alert with selected usernames
                if (selectedUsernames.length > 0) {
                                let usernames = selectedUsernames;

                                Swal.fire({
            title: "Are you sure?",
            text: "You want to do this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, do it!"
        }).then(e => {
            if (e.isConfirmed) 
            {
                // Perform AJAX request here  

                     let action = $("#action").val();
                     if (limitedBulk && action !== '1' && action !== '2') {
                        Swal.fire("Not allowed", "Only enable and disable are available.", "error");
                        return;
                     }
                     let expire_date = $("#expire_date").val();
                     let move_owner = $("#move_owner").val();
    
                     
                     

                     if(action == '3'){
                        let data = JSON.stringify({
                        usernames: usernames,
                        expire_date: expire_date,
                        move_owner: move_owner
                     });
                        let url = baseUrl+'/subscriberbulkdeletenew';
                        submitdata(url,data);

                     }
                        else if(action == '1'){
                         
                            let data = JSON.stringify({
                                usernames: usernames
                            });
                            let url = baseUrl+'/subscriberbulkenablenew';
                            submitdata(url, data, "Enabled!", "Subscribers enabled successfully.");
    
                         }
                         else if(action == '2'){

                            let data = JSON.stringify({
                                usernames: usernames
                            });
                            let url = baseUrl+'/subscriberbulkdisablenew';
                            submitdata(url, data, "Disabled!", "Subscribers disabled successfully.");
    
                         }
                         else if(action == '4'){
                              let data = JSON.stringify({
                                        usernames: usernames,
                                        expiration: expire_date
                                    });
                            let url = baseUrl+'/subscriberbulkexpirenew';
                            submitdata(url,data);
    
                         }
                         else if(action == '5'){
                             let data = JSON.stringify({
                                        usernames: usernames,
                                        owner_id: move_owner
                                    });
                            let url = baseUrl+'/subscriberbulkmovenew';
                            submitdata(url,data);
    
                         }
                         else if(action == '6'){
                            let srvid = $("#bulk_change_service").val();
                            if(!srvid){
                                Swal.fire("Error!", "Please select a service.", "error");
                                return;
                            }
                            let data = JSON.stringify({
                                usernames: usernames,
                                srvid: srvid
                            });
                            let url = baseUrl+'/subscriberbulkservicechangenew';
                            submitdata(url,data);
                         }


                function submitdata(url, data, successTitle, successText){
                        successTitle = successTitle || "Deleted!";
                        successText = successText || "Your change has been saved successfully."; 
                        let bulkHeaders = {
                            'Authorization': 'Bearer '+ encrypt,
                            'Accept': 'application/json'
                        };
                        if (hrmUserId) {
                            bulkHeaders['X-HRM-USER-ID'] = hrmUserId;
                        }
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: data,
                            contentType: 'application/json',
                            headers: bulkHeaders,
                            success: function(response) {

                            console.log(response);
                                if (response.status === 1) {
                                    Swal.fire(successTitle, successText, "success");
                                    
                                    $('#modaldemo9').modal('hide');
                                   load_datatable();
                                    
                                } else {
                                    Swal.fire("Error!", response.message || "There was an issue.", "error");
                                }
                            },
                            error: function(xhr) {
                                Swal.fire("Error!", (xhr.responseJSON && xhr.responseJSON.message) || "An unexpected error occurred.", "error");
                            }
                        });

                  }

               
                    
                             
                            
                } else {
                    
                }

});

   
                            
                } else {
                    alert("No user selected.");
                    
                }
                
        });

  $(document).on('click', '#bulkdelete', function(){
            
                 $("#bulkdelete").html('<span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>');
            
            
                let selectedUsernames = [];
            
                // Loop through each checked checkbox with name="check[]"
                $("input[name='check[]']:checked").each(function () {
                    selectedUsernames.push($(this).val());
                });
            
                // Show alert with selected usernames
                if (selectedUsernames.length > 0) {
                                let usernames = selectedUsernames;
                    
                                $.ajax({
                                    url: baseUrl+'/subscriberbulkdelete', // Replace with your actual URL
                                    type: 'POST',
                                    headers: {
                                        'Authorization':  "Bearer " + encrypt, // Replace with actual token
                                        'Accept': 'application/json'
                                    },
                                    contentType: 'application/json',
                                    data: JSON.stringify({
                                        usernames: usernames
                                    }),
                                    success: function (response) {
                                        // console.log("Success:", response);
                                         $("#bulkdelete").hide();
                                         load_datatable(1,1,1,0);
                                        //  $("#bulkdelete").html('Bulk Delete');
                                    },
                                    error: function (xhr) {
                                        console.error("Error:", xhr.responseJSON);
                                        alert("Error: " + xhr.responseJSON.message);
                                    }
                                });
                            
                } else {
                    alert("No user selected.");
                     $("#bulkdelete").html('Bulk Delete');
                     
                }
                
        });   
        
          $(document).on('click', '#bulksrvchange', function(){
            
                //  $("#bulksrvchange").html('<span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>');
            
            
                let selectedUsernames = [];
            
                // Loop through each checked checkbox with name="check[]"
                $("input[name='check[]']:checked").each(function () {
                    selectedUsernames.push($(this).val());
                });
            
                // Show alert with selected usernames
                if (selectedUsernames.length > 0) {
                                let usernames = selectedUsernames;
                                
                                
                                alert(usernames);
                    
                                // $.ajax({
                                //     url: baseUrl+'/subscriberbulkdelete', // Replace with your actual URL
                                //     type: 'POST',
                                //     headers: {
                                //         'Authorization':  "Bearer " + encrypt, // Replace with actual token
                                //         'Accept': 'application/json'
                                //     },
                                //     contentType: 'application/json',
                                //     data: JSON.stringify({
                                //         usernames: usernames
                                //     }),
                                //     success: function (response) {
                                //         // console.log("Success:", response);
                                //          $("#bulkdelete").hide();
                                //          load_datatable(1,1,1,0);
                                //         //  $("#bulkdelete").html('Bulk Delete');
                                //     },
                                //     error: function (xhr) {
                                //         console.error("Error:", xhr.responseJSON);
                                //         alert("Error: " + xhr.responseJSON.message);
                                //     }
                                // });
                            
                } else {
                    alert("No user selected.");
                }
                
        });  
          
    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
