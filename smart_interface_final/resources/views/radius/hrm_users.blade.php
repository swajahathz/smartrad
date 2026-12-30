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
                        <h1 class="page-title fw-semibold fs-18 mb-0">USER LIST</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">User List</li>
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
                                    USER LIST
                                </div>
                                <div>
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_user_create']) && $hrm_perm['perm_hrm_user_create'] == 1))
                                <button type="button" class="btn btn-primary btn-wave btn-sm"  data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8"><i class='bx bx-plus'></i> Add User</button>
                                @else
                                <button type="button" class="btn btn-primary btn-wave btn-sm" disabled><i class='bx bx-plus'></i> Add User</button>
                                @endif
                                <div class="modal fade" id="modaldemo8" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Create User</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="alert-container"></div>
                                                <form id="hrm_form">
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Username</label>
                                                        <input type="text" id="name" class="form-control form-control-sm" placeholder="Type Username" required>
                                                        <input type="hidden" id="token" value="{{ $token }}"/>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Email</label>
                                                        <input type="text" id="email" class="form-control form-control-sm" placeholder="Type Email" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">First Name</label>
                                                        <input type="text" id="firstname" class="form-control form-control-sm" placeholder="Type First Name" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Last Name</label>
                                                        <input type="text" id="lastname" class="form-control form-control-sm" placeholder="Type Last Name" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Password</label>
                                                        <input type="password" id="password" class="form-control form-control-sm" placeholder="Type password" required autocomplete="new-password">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Roles Group</label>
                                                        <select class="form-select form-select-sm" id="hrm-roles-id" required>
                                                            <option value="" selected disabled>Select Roles Group</option>
                                                            @if(is_array($roles) && count($roles) > 0)
                                                                    @foreach($roles as $item)
                                                                        <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                                                    @endforeach
                                                                @else
                                                                    <p>No services available.</p>
                                                                @endif
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Branch</label>
                                                        <select class="form-select form-select-sm" id="branch-id">
                                                        </select>
                                                        <small class="text-muted">Only your branches are shown.</small>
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
                                                <h6 class="modal-title" id="exampleModalLabel">Update User</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form id="update_nas_form">
                                               <div class="modal-body">
                                            <div class="alert-container"></div>
                                               
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Username</label>
                                                        <input type="text" id="update_managername" class="form-control form-control-sm" disable readonly>
                                                        <input type="hidden" id="update_id"/>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Email</label>
                                                        <input type="text" id="update_email" class="form-control form-control-sm" placeholder="Type Email" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">First Name</label>
                                                        <input type="text" id="update_firstname" class="form-control form-control-sm" placeholder="Type First Name" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Last Name</label>
                                                        <input type="text" id="update_lastname" class="form-control form-control-sm" placeholder="Type Last Name" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Password</label>
                                                        <input type="password" id="update_password" class="form-control form-control-sm" placeholder="Leave blank to keep current" autocomplete="new-password">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Roles Group</label>
                                                        <select class="form-select form-select-sm" id="update_hrm-roles-id" required>
                                                            <option value="" selected disabled>Select Roles Group</option>
                                                            @if(is_array($roles) && count($roles) > 0)
                                                                    @foreach($roles as $item)
                                                                        <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                                                    @endforeach
                                                                @else
                                                                    <p>No services available.</p>
                                                                @endif
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Branch</label>
                                                        <select class="form-select form-select-sm" id="update_branch-id">
                                                        </select>
                                                    </div>
                                                
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary" id="userupdateBtn">Update</button>
                                                <button class="btn btn-primary-light" id="updateloadingBtn"  style="display: none;" type="button" disabled>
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
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Username</th>
                                                <th>Password</th>
                                                <th>Roles Group</th>
                                                <th>Branch</th>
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
const canHrmUserManage = !hrm_perm || (hrm_perm.perm_hrm_user_create ?? 0) == 1;

function loadBranchesForCreateUser() {
    $.ajax({
        url: baseUrl + '/branches',
        method: 'GET',
        contentType: 'application/json',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function(response) {
            const $branchSelect = $('#branch-id');
            $branchSelect.empty();

            if (Array.isArray(response) && response.length > 0) {
                $branchSelect.append('<option value="" selected disabled>Select Branch</option>');
                response.forEach(function(branch) {
                    $branchSelect.append(`<option value="${branch.id}">${branch.name}</option>`);
                });
            } else {
                $branchSelect.append('<option value="" disabled>No branch available</option>');
            }
        },
        error: function() {
            const $branchSelect = $('#branch-id');
            $branchSelect.empty();
            $branchSelect.append('<option value="" disabled>Failed to load branches</option>');
        }
    });
}

function loadBranchesForUpdateUser(selectedBranchId = null) {
    $.ajax({
        url: baseUrl + '/branches',
        method: 'GET',
        contentType: 'application/json',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function(response) {
            const $branchSelect = $('#update_branch-id');
            $branchSelect.empty();

            if (Array.isArray(response) && response.length > 0) {
                $branchSelect.append('<option value="" selected>Select Branch</option>');
                response.forEach(function(branch) {
                    const selected = selectedBranchId && String(selectedBranchId) === String(branch.id) ? 'selected' : '';
                    $branchSelect.append(`<option value="${branch.id}" ${selected}>${branch.name}</option>`);
                });
            } else {
                $branchSelect.append('<option value="" disabled>No branch available</option>');
            }
        },
        error: function() {
            const $branchSelect = $('#update_branch-id');
            $branchSelect.empty();
            $branchSelect.append('<option value="" disabled>Failed to load branches</option>');
        }
    });
}

$('#modaldemo8').on('shown.bs.modal', function() {
    loadBranchesForCreateUser();
});


$('#datatable-basic').on('click', '.update', function() {
    if (hrm_perm && (hrm_perm.perm_hrm_user_create ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to update HRM users.");
    }

    $('#update_modal').modal('show');
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();

    

    let id = $(this).data("id");

           $.ajax({
                url: baseUrl+'/hrmuserssingle/'+id, // replace with your API URL
                method: 'GET',
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function(response) {
                    console.log(response);
                    $('#update_managername').val(response.hrmuser.managername);
                    $('#update_email').val(response.hrmuser.email);
                    $('#update_firstname').val(response.hrmuser.firstname);
                    $('#update_lastname').val(response.hrmuser.lastname);
                    $('#update_password').val('');
                    $('#update_hrm-roles-id').val(response.hrmuser.hrm_roles_id);
                    $('#update_id').val(response.hrmuser.user_id);
                    loadBranchesForUpdateUser(response.hrmuser.branch_id);
                    $('#updateloadingBtn').hide();
                    $('#updateBtn').show();
                },
                error: function() {
                    showAlert('Failed to fetch user details.',"danger");
                    $('#update_modal').modal('hide');
                } 
               });
});

// DELETE FUNCTION
$('#datatable-basic').on('click', '.alert-confirm', function() {

    if (hrm_perm && (hrm_perm.perm_hrm_user_create ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to delete HRM users.");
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
                    url: baseUrl+'/hrmuserdelete/'+id, // replace with your API URL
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

$('#hrm_form').on('submit', function (e) {
            e.preventDefault();

            if (hrm_perm && (hrm_perm.perm_hrm_user_create ?? 0) == 0) {
                return showToast("bg-danger", "Permission denied.", "You don't have permission to create HRM users.");
            }

            // Disable all inputs and buttons
          $('#hrm_form input, #hrm_form button').prop('disabled', true);
            $('#submitBtn').hide();
            $('#loadingBtn').show();

          
            // Prepare form data
            let formData = {
                name: $('#name').val(),
                email: $('#email').val(),
                firstname: $('#firstname').val(),
                lastname: $('#lastname').val(),
                password: $('#password').val(),
                password_confirmation: $('#password').val(),
                hrm_roles_id: $('#hrm-roles-id').val(),
                branch_id: $('#branch-id').val() || null,
            };

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/hrmregister',  // Replace with your API endpoint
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
                        showToast("bg-success","HRM User Added.",response.message);
                        $('#modaldemo8').modal('hide');
                        load_datatable();
                        $('#hrm_form')[0].reset();
                    } 
                    else if (response.status === 2) {
                        // ALREADY HRM USER AVALIABLE
                        // showToast("bg-warning","HRM User Already Found.",response.message);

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

                $('#hrm_form input, #hrm_form button').prop('disabled', false);
                $('#loadingBtn').hide();
                $('#submitBtn').show();
                 }
            });
});

$('#userupdateBtn').on('click', function (e) {
            e.preventDefault();

            if (hrm_perm && (hrm_perm.perm_hrm_user_create ?? 0) == 0) {
                return showToast("bg-danger", "Permission denied.", "You don't have permission to update HRM users.");
            }

            // Disable all inputs and buttons
          $('#hrm_form_update input, #hrm_form_update button').prop('disabled', true);
            $('#updateBtn').hide();
            $('#updateloadingBtn').show();

            // Prepare form data
            let formData = {
                email: $('#update_email').val(),
                firstname: $('#update_firstname').val(),
                lastname: $('#update_lastname').val(),
                password: $('#update_password').val(),
                password_confirmation: $('#update_password').val(),
                hrm_roles_id: $('#update_hrm-roles-id').val(),
                branch_id: $('#update_branch-id').val() || null,
            };

            var id = $('#update_id').val();

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/hrmuserupdate/'+id,  // Replace with your API endpoint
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
                        showToast("bg-success","HRM User Updated.",response.message)
                        $('#update_modal').modal('hide');
                        load_datatable();
                    } 
                    else if (response.status === 2) {
                        // ALREADY NAS AVALIABLE
                        // showToast("bg-warning","NAS IP Already Found.",response.message);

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

                $('#hrm_form_update input, #hrm_form_update button').prop('disabled', false);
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
                                "url": baseUrl+"/hrmusers", // Replace with your API URL
                                "type": "GET",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                    
                                },
                                dataSrc: function(json){
    console.log(json);
    return json.hrmusers;
}
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "managername" },
                                { "data": "token", "defaultContent": "" },
                                { "data": "hrm_roles.name" },
                                { "data": "branch.name", "defaultContent": "-" },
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
                                    "targets": 2,
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        return '********';
                                    }
                                },
                                {
                                    "targets": -1,  // Last column for action buttons
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        if (!canHrmUserManage) {
                                            return '-';
                                        }
                                        return `
                                            <button type="button" data-id="${row.user_id}" class="btn btn-warning btn-sm btn-wave update">Edit</button>
                                            <button type="button" data-id="${row.user_id}" class="btn btn-danger btn-sm btn-wave alert-confirm">Delete</button>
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
