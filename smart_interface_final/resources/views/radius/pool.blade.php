@extends('layouts.master')

@section('styles')

  
          <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">


        <!-- DATA TABLES CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">

@endsection

@section('content')
@php
     $hrm_perm = Session::get('hrm_perm');
@endphp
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
                        <h1 class="page-title fw-semibold fs-18 mb-0">POOL CONFIGRATION</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Pool List</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->
                   

                <!-- Start::row-1 -->
                <div class="row">
                    
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="card-title">
                                    POOL LIST
                                </div>
                                <div>
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_pool_add']) && $hrm_perm['perm_pool_add'] == 1))
                                <button type="button" class="btn btn-primary btn-wave btn-sm"  data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8"><i class='bx bx-plus'></i> Add Pool</button>
                               @else
                                 <button type="button" class="btn btn-primary-light btn-wave btn-sm" disabled><i class='bx bx-plus'></i> Add Pool</button>
                                @endif

                                <div class="modal fade" id="modaldemo8" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Create POOL</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="alert-container"></div>
                                                <form id="pool_form">
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Pool Name</label>
                                                        <input type="text" id="name" class="form-control form-control-sm" placeholder="Type Pool Name" required>
                                                        <input type="hidden" id="token" value="{{ $token }}"/>
                                                    </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
                                                <button class="btn btn-primary-light" id="loadingBtn"  style="display: none;" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm align-middle" role="status"
                                                        aria-hidden="true"></span>
                                                    Loading...
                                                </button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>


                                <div class="modal fade" id="update_modal" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Update POOL</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form id="update_pool_form">
                                            <div id="update_modal_body"></div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary" id="updateBtn">Update</button>
                                                <button class="btn btn-primary-light" id="updateloadingBtn"  style="display: none;" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm align-middle" role="status"
                                                        aria-hidden="true"></span>
                                                    Loading...
                                                </button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="ip_pool_modal" tabindex="-1"
                                    aria-labelledby="ipPoolModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="ipPoolModalLabel">Pool IP Ranges</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form id="ip_pool_form">
                                            <div class="modal-body">
                                                <div class="alert-container"></div>
                                                <div class="table-responsive mb-3" style="max-height: 240px;">
                                                    <table class="table table-sm table-bordered mb-0" id="ip_range_table">
                                                        <thead>
                                                            <tr>
                                                                <th>Start IP</th>
                                                                <th>End IP</th>
                                                                <th>Total</th>
                                                                <th>NAS</th>
                                                                <th>Available</th>
                                                                <th>Used</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr><td colspan="7" class="text-center">No IP range added yet.</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <p class="text-muted fs-12 mb-3">If a removed IP is in use and that user is online, the user is disconnected and reconnects with a new IP.</p>
                                                <h6 class="mb-2" id="ipFormTitle">Add range</h6>
                                                <input type="hidden" id="ip_pool_id">
                                                <input type="hidden" id="ip_pool_user">
                                                <input type="hidden" id="ip_range_id">
                                                <div class="mb-2">
                                                    <label class="col-form-label">Pool Name</label>
                                                    <input type="text" id="ip_pool_name" class="form-control form-control-sm" readonly>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <label class="col-form-label" for="ip_start">Start IP <span class="text-danger">*</span></label>
                                                        <input type="text" id="ip_start" class="form-control form-control-sm" placeholder="10.0.0.1" required>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label class="col-form-label" for="ip_end">End IP <span class="text-danger">*</span></label>
                                                        <input type="text" id="ip_end" class="form-control form-control-sm" placeholder="10.0.0.254" required>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label class="col-form-label" for="ip_count">Total IPs</label>
                                                        <input type="text" id="ip_count" class="form-control form-control-sm" placeholder="Auto count" readonly>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="col-form-label" for="ip_nas">NAS <span class="text-danger">*</span></label>
                                                    <select id="ip_nas" class="form-select form-select-sm" required>
                                                        <option value="">Select NAS</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light d-none" id="ipCancelEdit">Cancel edit</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary" id="ipSubmitBtn">Submit</button>
                                                <button class="btn btn-primary-light" id="ipLoadingBtn" style="display: none;" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                    Loading...
                                                </button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="used_users_modal" tabindex="-1" aria-labelledby="usedUsersTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="usedUsersTitle">Used IPs</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="text" id="used_user_search" class="form-control form-control-sm mb-2" placeholder="Search username or IP">
                                                <div class="table-responsive" style="max-height: 360px;">
                                                    <table class="table table-sm table-bordered mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 60px;">#</th>
                                                                <th>Username</th>
                                                                <th>IP</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="used_users_body">
                                                            <tr><td colspan="3" class="text-center">No username found.</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                              
                            
                            </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Pool Name</th>
                                                <th>Available IPs</th>
                                                <th>Used IPs</th>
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
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        

<script>
let encrypt = $('#token').val();
let baseUrl = "{{ config('app.api_base_url') }}";
let hrm_perm = @json($hrm_perm);


$('#datatable-basic').on('click', '.update', function() {
    
if (hrm_perm && (hrm_perm.perm_pool_edit ?? 0) == 0) {
    return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
}

    $('#update_modal').modal('show');
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();

    

    let id = $(this).data("id");

            $.ajax({
            url: '/update_pool_modal/'+id, // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
        
            success: function(response) {
                $("#update_modal_body").html(response);
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
            complete: function () {
                // Hide the Loading button and show the Submit button again

                $('#updateloadingBtn').hide();
                $('#updateBtn').show();
                 }
        });
});

// DELETE FUNCTION
$('#datatable-basic').on('click', '.alert-confirm', function() {
       if (hrm_perm && (hrm_perm.perm_pool_delete ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to delete this data.");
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
                $.ajax({
                    url: baseUrl+'/pooldelete/'+id, // replace with your API URL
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
                        console.log(response);
                        if (response.status === 1) { // Check if status is 1
                            Swal.fire("Deleted!", "Your data has been deleted successfully.", "success");
                            load_datatable();
                        }else if (response.status === 3) { // Check if status is 1
                            Swal.fire(response.message, "error");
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

$('#pool_form').on('submit', function (e) {
            e.preventDefault();

               if (hrm_perm && (hrm_perm.perm_pool_add ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to add this data.");
                } 


            // Disable all inputs and buttons
          $('#pool_form input, #pool_form button').prop('disabled', true);
            $('#submitBtn').hide();
            $('#loadingBtn').show();

          
            // Prepare form data
            let formData = {
                name: $('#name').val(),
            };

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/pooladd',  // Replace with your API endpoint
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function (response) {
                    console.log(response.status);

                    if (response.status === 1) {
                        showToast("bg-success","Pool Added.",response.message)
                        $('#modaldemo8').modal('hide');
                        load_datatable();
                        $('#pool_form')[0].reset();
                    } 
                    else if (response.status === 2) {
                        // ALREADY AVALIABLE
                        showAlert(response.message,"warning");

                        // alert(response.message);
                    } 
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        showAlert(response.message,"danger");
                    }
                    else if (response.status === 500) {
                        //RADIUS SERVER ERROR
                        showAlert(response.message,"danger");
                    }
                    else if (response.status === 404) {
                        //RADIUS SERVER ERROR
                        showAlert(response.message,"danger");
                    }
                    
                    
                },
                error: function (xhr, status, error) {
                    console.error(status);
                    showAlert('Something Wrong!',"danger");
                },
                complete: function () {
                // Hide the Loading button and show the Submit button again

                $('#pool_form input, #pool_form button').prop('disabled', false);
                $('#loadingBtn').hide();
                $('#submitBtn').show();
                 }
            });
});

function escHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
    });
}

function ipv4ToInt(ip) {
    if (typeof ip !== 'string') {
        return null;
    }
    const parts = ip.trim().split('.');
    if (parts.length !== 4) {
        return null;
    }
    let value = 0;
    for (let i = 0; i < 4; i++) {
        if (!/^\d{1,3}$/.test(parts[i])) {
            return null;
        }
        const octet = Number(parts[i]);
        if (octet > 255) {
            return null;
        }
        value = (value * 256) + octet;
    }
    return value;
}

function refreshIpCount() {
    const start = ipv4ToInt($('#ip_start').val());
    const end = ipv4ToInt($('#ip_end').val());
    const $count = $('#ip_count');
    $count.removeClass('is-invalid');

    if ($('#ip_start').val().trim() === '' || $('#ip_end').val().trim() === '') {
        $count.val('');
        return null;
    }
    if (start === null || end === null) {
        $count.val('Invalid IP');
        $count.addClass('is-invalid');
        return null;
    }
    if (end < start) {
        $count.val('End IP is before Start IP');
        $count.addClass('is-invalid');
        return null;
    }

    const count = (end - start) + 1;
    $count.val(count);
    if (count > 4096) {
        $count.addClass('is-invalid');
    }
    return count;
}

let nasCache = null;

function fillNasOptions(userId) {
    const $select = $('#ip_nas');
    const current = $select.val();
    $select.empty().append('<option value="">Select NAS</option>');

    const list = Array.isArray(nasCache) ? nasCache : [];
    list.forEach(function (nas) {
        if (userId && String(nas.user_id) !== String(userId)) {
            return;
        }
        if (!nas.server_ip) {
            return;
        }
        const label = (nas.name || 'NAS') + ' (' + nas.server_ip + ')';
        $select.append($('<option>', { value: nas.server_ip, text: label }));
    });

    if ($select.find('option').length === 1) {
        $select.append('<option value="" disabled>No NAS found</option>');
    }
    if (current) {
        $select.val(current);
    }
}

function loadNasOptions(userId) {
    if (nasCache) {
        fillNasOptions(userId);
        return;
    }

    $.ajax({
        url: baseUrl + '/nas',
        type: 'GET',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function (response) {
            nasCache = Array.isArray(response) ? response : [];
            fillNasOptions(userId);
        },
        error: function () {
            nasCache = [];
            fillNasOptions(userId);
            showAlert('Could not load NAS list.', 'danger');
        }
    });
}

$('#ip_start, #ip_end').on('input', refreshIpCount);

function resetRangeForm() {
    $('#ip_range_id').val('');
    $('#ip_start').val('');
    $('#ip_end').val('');
    $('#ip_count').val('').removeClass('is-invalid');
    $('#ip_nas').val('');
    $('#ipSubmitBtn').text('Submit');
    $('#ipFormTitle').text('Add range');
    $('#ipCancelEdit').addClass('d-none');
}

function rangeDetail(response, fallback) {
    let detail = response.message || fallback;
    const ips = Array.isArray(response.used_ips) ? response.used_ips : response.existing_ips;
    const total = response.used_count || response.existing_count;
    if (Array.isArray(ips) && ips.length) {
        detail += ' ' + ips.join(', ');
        if (total > ips.length) {
            detail += ' ...';
        }
    }
    return detail;
}

function usedCountButton(count, startIp, endIp) {
    const used = Number(count || 0);
    if (used < 1) {
        return document.createTextNode('0');
    }
    return $('<button type="button" class="btn btn-link btn-sm p-0 used-range-users">')
        .text(used)
        .attr({ 'data-start': startIp, 'data-end': endIp, title: 'View usernames' });
}

let usedUserRows = [];

function renderUsedUsers(filter) {
    const query = String(filter || '').trim().toLowerCase();
    const matched = usedUserRows.filter(function (row) {
        if (!query) {
            return true;
        }
        return String(row.username || '').toLowerCase().indexOf(query) !== -1 || String(row.ip || '').indexOf(query) !== -1;
    });
    const $body = $('#used_users_body');
    $body.empty();
    if (!matched.length) {
        $body.append('<tr><td colspan="3" class="text-center">No username found.</td></tr>');
        return;
    }
    matched.forEach(function (row, index) {
        $body.append(
            $('<tr>')
                .append($('<td>').text(index + 1))
                .append($('<td>').text(row.username))
                .append($('<td>').text(row.ip))
        );
    });
}

function openUsedUsers(poolId, title, startIp, endIp) {
    $('#usedUsersTitle').text(title || 'Used IPs');
    $('#used_user_search').val('');
    $('#used_users_body').html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');
    $('#used_users_modal').modal('show');

    let url = baseUrl + '/poolused/' + poolId;
    if (startIp && endIp) {
        url += '?start_ip=' + encodeURIComponent(startIp) + '&end_ip=' + encodeURIComponent(endIp);
    }

    $.ajax({
        url: url,
        type: 'GET',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function (response) {
            usedUserRows = Array.isArray(response.users) ? response.users : [];
            renderUsedUsers($('#used_user_search').val());
        },
        error: function () {
            usedUserRows = [];
            $('#used_users_body').html('<tr><td colspan="3" class="text-center">Could not load usernames.</td></tr>');
        }
    });
}

$('#used_user_search').on('input', function () {
    renderUsedUsers($(this).val());
});

$('#used_users_modal').on('shown.bs.modal', function () {
    const backdrops = document.querySelectorAll('.modal-backdrop');
    if (backdrops.length) {
        backdrops[backdrops.length - 1].style.zIndex = '1060';
    }
    this.style.zIndex = '1065';
});

$('#used_users_modal').on('hidden.bs.modal', function () {
    if ($('#ip_pool_modal').hasClass('show')) {
        $('body').addClass('modal-open');
    }
});

$('#datatable-basic').on('click', '.used-users', function () {
    const name = $(this).attr('data-name') || 'Pool';
    openUsedUsers($(this).attr('data-id'), name + ' — Used IPs');
});

$('#ip_range_table').on('click', '.used-range-users', function () {
    const name = $('#ip_pool_name').val() || 'Pool';
    const startIp = $(this).attr('data-start');
    const endIp = $(this).attr('data-end');
    openUsedUsers($('#ip_pool_id').val(), name + ' (' + startIp + ' - ' + endIp + ') — Used IPs', startIp, endIp);
});

function loadIpRanges() {
    const poolId = $('#ip_pool_id').val();
    const $body = $('#ip_range_table tbody');
    $body.html('<tr><td colspan="7" class="text-center">Loading...</td></tr>');

    $.ajax({
        url: baseUrl + '/poolranges/' + poolId,
        type: 'GET',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function (response) {
            const rows = Array.isArray(response.ranges) ? response.ranges : [];
            if (!rows.length) {
                $body.html('<tr><td colspan="7" class="text-center">No IP range added yet.</td></tr>');
                return;
            }
            $body.empty();
            rows.forEach(function (range) {
                const $edit = $('<button type="button" class="btn btn-warning btn-sm me-1 edit-range">Edit</button>');
                const $del = $('<button type="button" class="btn btn-danger btn-sm delete-range">Delete</button>');
                $edit.attr({ 'data-id': range.id, 'data-start': range.start_ip, 'data-end': range.end_ip, 'data-nas': range.nas_ip });
                $del.attr({ 'data-id': range.id, 'data-start': range.start_ip, 'data-end': range.end_ip });
                $body.append(
                    $('<tr>')
                        .append($('<td>').text(range.start_ip))
                        .append($('<td>').text(range.end_ip))
                        .append($('<td>').text(range.total))
                        .append($('<td>').text(range.nas_ip))
                        .append($('<td>').text(range.available))
                        .append($('<td>').append(usedCountButton(range.used, range.start_ip, range.end_ip)))
                        .append($('<td>').append($edit, $del))
                );
            });
        },
        error: function () {
            $body.html('<tr><td colspan="7" class="text-center">Could not load ranges.</td></tr>');
        }
    });
}

$('#datatable-basic').on('click', '.add-ips', function () {
    if (hrm_perm && (hrm_perm.perm_pool_edit ?? 0) == 0) {
        return showToast('bg-danger', 'Permission denied.', "You don't have permission to edit this data.");
    }

    $('#ip_pool_id').val($(this).attr('data-id'));
    $('#ip_pool_user').val($(this).attr('data-user'));
    $('#ip_pool_name').val($(this).attr('data-name'));
    resetRangeForm();
    $('#ip_pool_modal .alert-container').empty();
    loadNasOptions($(this).attr('data-user'));
    loadIpRanges();
    $('#ip_pool_modal').modal('show');
});

$('#ipCancelEdit').on('click', function () {
    resetRangeForm();
});

$('#ip_range_table').on('click', '.edit-range', function () {
    const nas = $(this).attr('data-nas');
    $('#ip_range_id').val($(this).attr('data-id'));
    $('#ip_start').val($(this).attr('data-start'));
    $('#ip_end').val($(this).attr('data-end'));
    if ($('#ip_nas option').filter(function () { return $(this).val() === nas; }).length === 0) {
        $('#ip_nas').append($('<option>', { value: nas, text: nas }));
    }
    $('#ip_nas').val(nas);
    refreshIpCount();
    $('#ipSubmitBtn').text('Update');
    $('#ipFormTitle').text('Edit range');
    $('#ipCancelEdit').removeClass('d-none');
});

$('#ip_range_table').on('click', '.delete-range', function () {
    if (hrm_perm && (hrm_perm.perm_pool_edit ?? 0) == 0) {
        return showToast('bg-danger', 'Permission denied.', "You don't have permission to edit this data.");
    }

    const id = $(this).attr('data-id');
    const label = $(this).attr('data-start') + ' - ' + $(this).attr('data-end');
    Swal.fire({
        title: 'Delete this range?',
        text: label,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then(function (result) {
        if (!result.isConfirmed) {
            return;
        }
        $.ajax({
            url: baseUrl + '/poolrangedelete/' + id,
            type: 'POST',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    showToast('bg-success', 'Range Deleted.', response.message);
                    if ($('#ip_range_id').val() === String(id)) {
                        resetRangeForm();
                    }
                    loadIpRanges();
                    load_datatable();
                } else {
                    showAlert(rangeDetail(response, 'Could not delete this range.'), response.status === 2 ? 'warning' : 'danger');
                }
            },
            error: function () {
                showAlert('Something Wrong!', 'danger');
            }
        });
    });
});

$('#ip_pool_form').on('submit', function (e) {
    e.preventDefault();

    if (hrm_perm && (hrm_perm.perm_pool_edit ?? 0) == 0) {
        return showToast('bg-danger', 'Permission denied.', "You don't have permission to edit this data.");
    }

    const count = refreshIpCount();
    if (!count) {
        showAlert('Enter a valid start and end IP.', 'warning');
        return;
    }
    if (count > 4096) {
        showAlert('Maximum 4096 IPs are allowed at once.', 'warning');
        return;
    }
    if (!$('#ip_nas').val()) {
        showAlert('NAS is required.', 'warning');
        return;
    }

    const rangeId = $('#ip_range_id').val();
    const payload = {
        pool_id: Number($('#ip_pool_id').val()),
        start_ip: $('#ip_start').val().trim(),
        end_ip: $('#ip_end').val().trim(),
        nas_ip: $('#ip_nas').val()
    };

    $('#ip_pool_form input, #ip_pool_form select, #ip_pool_form button').prop('disabled', true);
    $('#ip_range_table button').prop('disabled', true);
    $('#ipSubmitBtn').hide();
    $('#ipLoadingBtn').show();

    $.ajax({
        url: rangeId ? baseUrl + '/poolrangeupdate/' + rangeId : baseUrl + '/poolipsadd',
        type: 'POST',
        data: JSON.stringify(payload),
        contentType: 'application/json',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function (response) {
            if (response.status === 1) {
                showToast('bg-success', rangeId ? 'Range Updated.' : 'IPs Added.', response.message);
                resetRangeForm();
                loadIpRanges();
                load_datatable();
            } else if (response.status === 2) {
                showAlert(rangeDetail(response, 'Could not save this range.'), 'warning');
            } else {
                showAlert(response.message || 'Something Wrong!', 'danger');
            }
        },
        error: function (xhr) {
            let message = 'Something Wrong!';
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                const first = Object.values(xhr.responseJSON.errors)[0];
                message = Array.isArray(first) ? first[0] : first;
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            showAlert(message, 'danger');
        },
        complete: function () {
            $('#ip_pool_form input, #ip_pool_form select, #ip_pool_form button').prop('disabled', false);
            $('#ip_range_table button').prop('disabled', false);
            $('#ip_pool_name').prop('readonly', true);
            $('#ip_count').prop('readonly', true);
            $('#ipLoadingBtn').hide();
            $('#ipSubmitBtn').show();
        }
    });
});

$('#update_pool_form').on('submit', function (e) {
            e.preventDefault();

               if (hrm_perm && (hrm_perm.perm_pool_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
                } 


            // Disable all inputs and buttons
          $('#update_pool_form input, #update_pool_form button').prop('disabled', true);
            $('#updateBtn').hide();
            $('#updateloadingBtn').show();

            // Prepare form data
            let formData = {
                name: $('#update_name').val(),
            };

            var id = $('#update_id').val();

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/poolupdate/'+id,  // Replace with your API endpoint
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function (response) {
                    console.log(response.status);

                    if (response.status === 1) {
                        showToast("bg-success","Pool Updated.",response.message)
                        $('#update_modal').modal('hide');
                        load_datatable();
                        $('#pool_form')[0].reset();
                    } 
                    else if (response.status === 2) {
                        // ALREADY AVALIABLE
                        showAlert(response.message,"warning");

                        // alert(response.message);
                    } 
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        showAlert(response.message,"danger");
                    }
                    else if (response.status === 500) {
                        //RADIUS SERVER ERROR
                        showAlert(response.message,"danger");
                    }
                    else if (response.status === 404) {
                        //RADIUS SERVER ERROR
                        showAlert(response.message,"danger");
                    }
                    
                    
                },
                error: function (xhr, status, error) {
                    console.error(status);
                    showAlert('Something Wrong!',"danger");
                },
                complete: function () {
                // Hide the Loading button and show the Submit button again

                $('#update_pool_form input, #update_pool_form button').prop('disabled', false);
                $('#updateloadingBtn').hide();
                $('#updateBtn').show();
                 }
            });
});



    load_datatable();
              function load_datatable(){
                // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                    $('#datatable-basic').DataTable().clear().destroy();
                }
                // basic datatable
              $('#datatable-basic').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/pool", // Replace with your API URL
                                "type": "GET",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "name" },
                                { "data": "available_ips", "defaultContent": 0 },
                                { "data": "used_ips", "defaultContent": 0 },
                                { "data": null }
                            ],
                            "columnDefs": [
                                {
                                    "targets": 0,  // Target the first column for serial number
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        return meta.row + 1; // Generate serial number based on row index
                                    }
                                },
                                {
                                    "targets": 1,
                                    "render": function(data, type, row) {
                                        if (type !== 'display') {
                                            return row.name;
                                        }
                                        return `
                                            <span>${escHtml(row.name)}</span>
                                            <button type="button" data-id="${row.pool_id}" data-user="${row.user_id}" data-name="${escHtml(row.name)}" class="btn btn-info btn-sm btn-wave ms-2 add-ips">IP Ranges</button>
                                        `;
                                    }
                                },
                                {
                                    "targets": 2,
                                    "render": function(data, type, row) {
                                        const count = Number(row.available_ips ?? 0);
                                        if (type !== 'display') {
                                            return count;
                                        }
                                        return `<span class="badge bg-success">${count}</span>`;
                                    }
                                },
                                {
                                    "targets": 3,
                                    "render": function(data, type, row) {
                                        const count = Number(row.used_ips ?? 0);
                                        if (type !== 'display') {
                                            return count;
                                        }
                                        if (count < 1) {
                                            return `<span class="badge bg-warning text-dark">0</span>`;
                                        }
                                        return `<button type="button" class="badge bg-warning text-dark border-0 used-users" style="cursor:pointer" data-id="${row.pool_id}" data-name="${escHtml(row.name)}" title="View usernames">${count}</button>`;
                                    }
                                },
                                {
                                    "targets": -1,  // Last column for action buttons
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        return `
                                            <button type="button" data-id="${row.pool_id}" class="btn btn-warning btn-sm btn-wave update">Edit</button>
                                            <button type="button" data-id="${row.pool_id}" class="btn btn-danger btn-sm btn-wave alert-confirm">Delete</button>
                                        `;
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }

    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
