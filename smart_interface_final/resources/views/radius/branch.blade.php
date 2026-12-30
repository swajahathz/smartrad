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
                        <h1 class="page-title fw-semibold fs-18 mb-0">BRANCH</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Branch List</li>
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
                                    BRANCH LIST
                                </div>
                                <div>
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_branch_create']) && $hrm_perm['perm_hrm_branch_create'] == 1))
                                <button type="button" class="btn btn-primary btn-wave btn-sm"  data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8"><i class='bx bx-plus'></i> Add Branch</button>
                                @else
                                <button type="button" class="btn btn-primary btn-wave btn-sm" disabled><i class='bx bx-plus'></i> Add Branch</button>
                                @endif
                                <div class="modal fade" id="modaldemo8" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Create Branch</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                             
                                            <div class="modal-body">
                                                
                                                <div class="alert-container"></div>
                                                <form id="branch_form">
                                                    
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Branch Name</label>
                                                        <input type="text" id="name" class="form-control form-control-sm" placeholder="Type Branch Name" required>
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

                                <!-- <div class="modal fade" id="assignmodel" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Assign Manager</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            
                                            <div class="modal-body">
                                            </div>
                                            <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div> -->
                                <!-- Assign / Unassign Modal -->
<!-- Assign Manager Modal -->
<div class="modal fade" id="assignManagerModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" style="color: #fff;">
                    Assign Managers
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <input type="hidden" id="branch_id" value=""/>
                <div class="row align-items-center">

                    <!-- LEFT SIDE -->
                    <div class="col-md-6">

                        <div class="d-flex justify-content-between mb-2">
                            <label class="fw-bold">
                                Available Managers
                            </label>

                            <span class="badge bg-secondary">
                                Unassigned
                            </span>
                        </div>

                        <!-- Search -->
                        <!-- <input type="text"
                               class="form-control mb-3"
                               id="search_available"
                               placeholder="Search manager..."> -->

                        <!-- List -->
                        <div class="border rounded p-2 manager-list">

                           

                          <div id="m_list" class="unassigned_container"></div>

                        </div>

                    </div>

         

                    <!-- RIGHT SIDE -->
                    <div class="col-md-6">

                        <div class="d-flex justify-content-between mb-2">
                            <label class="fw-bold">
                                Assigned Managers
                            </label>

                            <span class="badge bg-success">
                                Assigned
                            </span>
                        </div>

                        <!-- Search -->
                        <!-- <input type="text"
                               class="form-control mb-3"
                               id="search_assigned"
                               placeholder="Search manager..."> -->

                        <!-- Assigned List -->
                        <div class="border rounded p-2 manager-list"
                             id="assigned_container">

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>
    </div>
</div>

<style>
.manager-list{
    height: 420px;
    overflow-y: auto;
    background: #fafafa;
}

.manager-item{
    padding: 10px;
    border-radius: 8px;
    transition: 0.2s;
    border: 1px solid #8080800f;
}

.manager-item:hover{
    background: #f1f1f1;
}
</style>







                                <div class="modal fade" id="update_modal" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Update Branch</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form id="update_branch_form">
                                            <div class="modal-body">
                                                
                                                <div class="alert-container"></div>
                                                <form id="branch_form">
                                                    
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Branch Name</label>
                                                        <input type="text" id="update_name" class="form-control form-control-sm" placeholder="Type Branch Name" required>
                                                        <input type="hidden" id="update_id" />
                                                    </div>
                                           
                                              
                                                
                                            
                                            </div>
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



                              
                            
                            </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Branch Name</th>
                                                <th>HRM Users</th>
                                                <th>Selected Managers</th>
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
const hrmPermData = @json($hrm_perm);
const canAssignManagerAction = !hrmPermData || (hrmPermData.perm_hrm_assign_mgr ?? 0) == 1;

$(document).ready(function(){


$(document).on('click', '.assign_modal', function () {

    $('#assigned_container').empty();
    $('#m_list').empty();

    let b_id = $(this).data('id');

    $("#branch_id").val(b_id);

    loadassignedManagers(b_id);
    

});



function loadassignedManagers(b_id){
    $.ajax({
            url: baseUrl+'/branchmanagers/'+b_id, // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
             contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
        
            success: function(response) {
                console.log(response);
                    let assignedManagerIds = [];

                
                 // Assuming response is an array of managers
                response.branch_managers.forEach(function(manager) {
                     assignedManagerIds.push(Number(manager.m_id));
                    $('#assigned_container').append(` <div class="manager-item">
                             

                                  

                                    <div>
                                    <div class="d-flex align-items-center" style="justify-content: space-between;">
                                                <div  class="d-flex align-items-center">
                                                    <input type="checkbox"
                                                        class="manager-checkbox me-2"
                                                        value="1" data-m-id="${manager.m_id}" data-b-id="${manager.b_id}" checked>
                                                        <div class="fw-semibold">
                                                            ${manager.manager.managername} ( <small class="text-muted">
                                            ${manager.m_role === 1 ? 'Super Admin' : manager.m_role === 2 ? 'Admin' : manager.m_role === 3 ? 'Franchise Manager' : manager.m_role === 4 ? 'Dealer Manager' : manager.m_role === 5 ? 'Sub Dealer Manager' : 'Manager'}
                                        </small> )
                                                        </div>
                                                </div>
                                        <div class="small text-muted include-status mt-1">
                                            ${manager.all ? 'Included all sub managers' : 'Not Include all sub managers'}
                                        </div>
                                    </div>
                                       

                                        <!-- Include Sub -->
                                        
                                    </div>

                               
                            </div>

                            
                    `);
                });

                 loadavailableManagers(b_id, assignedManagerIds);
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
            complete: function () {
               
                 }
        });
           
    }

function loadavailableManagers(b_id, assignedManagerIds){




     $.ajax({
            url: baseUrl+'/manager/hierarchy', // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
             contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
        
            success: function(response) {

            
                // console.log(response);
                 // Assuming response is an array of managers
                response.forEach(function(manager) {
                  // Assigned managers skip
                if (assignedManagerIds.includes(Number(manager.user_id))) {
                    return;
                }

                    $('#m_list').append(` <div class="manager-item">
                            

                        <div class="d-flex align-items-center" style="justify-content: space-between;">
                                    <div  class="d-flex align-items-center">

                                            <input type="checkbox"
                                                class="manager-checkbox me-2 m_checkbox""
                                                value="1" data-manager-id="${manager.user_id}" data-roles-id="${manager.roles_id}" data-m-id="${manager.user_id}" data-b-id="${b_id}" >
                                            <div class="fw-semibold">
                                                    ${manager.managername} (<small class="text-muted">
                                                    ${manager.roles_id === 1 ? 'Super Admin' : manager.roles_id === 2 ? 'Admin' : manager.roles_id === 3 ? 'Franchise Manager' : manager.roles_id === 4 ? 'Dealer Manager' : manager.roles_id === 5 ? 'Sub Dealer Manager' : 'Manager'}
                                                </small>)
                                            </div>
                                    </div>
                                        
                                         <!-- Include Sub -->
                                        <div class="form-check mt-1">
                                            <input class="form-check-input include-child"
                                                   type="checkbox">

                                            <label class="form-check-label small">
                                                Include all sub managers
                                            </label>
                                        </div>

                                      </div>
                                     

                                       
                                    </div>

                               
                            </div>

                           
                    `);
                });
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
        });
}           

    document.addEventListener('change', function(e){
        if(e.target.classList.contains('include-child')){
            let isChecked = e.target.checked;
            let parentCheckbox = e.target.closest('.manager-item').querySelector('.manager-checkbox');
            parentCheckbox.checked = isChecked;
            // Bubble the synthetic change event so document-level handler runs.
            parentCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });


document.addEventListener('change', function(e){

    if(e.target.classList.contains('manager-checkbox')){


     if(e.target.checked){

        if (!canAssignManagerAction) {
            e.target.checked = false;
            return showToast("bg-danger", "Permission denied.", "You don't have permission to assign managers.");
        }

        let managerItem  = e.target.closest('.manager-item');
       let includeChildChecked = managerItem.querySelector('.include-child')?.checked ? 1 : 0;

        let m_id = e.target.getAttribute('data-manager-id');
        let roles_id = e.target.getAttribute('data-roles-id');
       
        let b_idd = $("#branch_id").val();

        // Keep IDs in sync so immediate unassign works without reload.
        e.target.setAttribute('data-m-id', m_id);
        e.target.setAttribute('data-b-id', b_idd);



        $.ajax({
            url: baseUrl+'/assignmanagerbranch', // Your API endpoint
            method: 'POST', // Use GET since the route is defined with Route::get
             contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
            data: JSON.stringify({
                m_id: m_id,
                m_role: roles_id,
                all: includeChildChecked,
                b_id: b_idd
            }),
            success: function(response) {
                if (response.status === 1) {
                    showToast("bg-success", "Assigned", response.message || "Manager assigned successfully.");
                }
            },
            error: function() {
                // Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
        });

        // ASSIGN
       
            

            // Assigned side: show text status, not checkbox.
            let includeStatusNode = managerItem.querySelector('.include-status');
            if (!includeStatusNode) {
                let formCheck = managerItem.querySelector('.form-check');
                if (formCheck) {
                    formCheck.outerHTML = `<div class="small text-muted include-status mt-1">${includeChildChecked ? 'Included all sub managers' : 'Not Include all sub managers'}</div>`;
                }
            } else {
                includeStatusNode.textContent = includeChildChecked ? 'Included all sub managers' : 'Not Include all sub managers';
            }

            // Move to assigned container
            document.getElementById('assigned_container')
                    .appendChild(managerItem);

            // Include child checked
            let includeChild = managerItem.querySelector('.include-child');
            if(includeChild && includeChild.checked){

                let managerId = e.target.getAttribute('data-manager-id');

                // Auto select all child managers
                document.querySelectorAll(
                    `.manager-checkbox[data-parent-id="${managerId}"]`
                ).forEach(function(childCheckbox){

                    childCheckbox.checked = true;

                    let childItem = childCheckbox.closest('.manager-item');

                
                            document.getElementById('m_list')
        .prepend(childItem);

                     // For testing;   

                });
                // alert(childCheckbox.getAttribute('data-manager-id')+" checked"+childCheckbox.getAttribute('data-roles-id')+" roles"+childCheckbox.getAttribute('data-parent-id')); // For testing;   
            }

        }

    }
    

});
    
document.addEventListener('change', function(e){
        if(e.target.classList.contains('manager-checkbox')){
    
         if(!e.target.checked){

            if (!canAssignManagerAction) {
                e.target.checked = true;
                return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign managers.");
            }

             let managerItem  = e.target.closest('.manager-item');
            let b_id = $("#branch_id").val();
            let m_id = e.target.getAttribute('data-m-id');

            // Available side: restore include-child checkbox UI.
            let includeStatusNode = managerItem.querySelector('.include-status');
            if (includeStatusNode) {
                includeStatusNode.outerHTML = `
                    <div class="form-check mt-1">
                        <input class="form-check-input include-child" type="checkbox">
                        <label class="form-check-label small">
                            Include all sub managers
                        </label>
                    </div>
                `;
            }
    
            
    
            $.ajax({
                url: baseUrl+'/unassignmanagerbranch/'+m_id+'/'+b_id, // Your API endpoint
                method: 'POST', // Use GET since the route is defined with the route definition
                contentType: 'application/json',
                        headers: {
                        'Authorization': 'Bearer '+ encrypt, // Include token if needed
                        'Accept': 'application/json'
                    },
                success: function(response) {
                    if (response.status === 1) {
                        showToast("bg-success", "Unassigned", response.message || "Manager removed successfully.");
                    }
                },
                error: function() {
                    // Swal.fire("Error!", "An unexpected error occurred.", "error");
                },
            });

            
          document.getElementById('m_list')
        .prepend(managerItem);


    
          
                
            }
    
        }
});



});
</script>
<script>
let encrypt = $('#token').val();
let baseUrl = "{{ config('app.api_base_url') }}";
 let hrm_perm = @json($hrm_perm);
 const canBranchView = !hrm_perm || (hrm_perm.perm_hrm_branch_view ?? 0) == 1;
 const canBranchCreate = !hrm_perm || (hrm_perm.perm_hrm_branch_create ?? 0) == 1;
 const canBranchUpdate = !hrm_perm || (hrm_perm.perm_hrm_branch_update ?? 0) == 1;
 const canBranchDelete = !hrm_perm || (hrm_perm.perm_hrm_branch_delete ?? 0) == 1;
 const canAssignManager = !hrm_perm || (hrm_perm.perm_hrm_assign_mgr ?? 0) == 1;


$('#datatable-basic').on('click', '.update', function() {
    if (hrm_perm && (hrm_perm.perm_hrm_branch_update ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
                } 

                
    $('#update_modal').modal('show');
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();

       

    

    let id = $(this).data("id");

            $.ajax({
            url: baseUrl+'/branch/'+id, // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
             contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
        
            success: function(response) {
                $('#update_name').val(response.name);
                $('#update_id').val(response.id);
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
            complete: function () {
                // Hide the Loading button and show the Submit button again

                // $('#nas_form input, #nas_form button').prop('disabled', false);
             
                $('#updateBtn').show();
                $('#updateloadingBtn').hide();
                 }
        });
});

// DELETE FUNCTION
$('#datatable-basic').on('click', '.alert-confirm', function() {

   if (hrm_perm && (hrm_perm.perm_hrm_branch_delete ?? 0) == 0) {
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
                    url: baseUrl+'/branchdelete/'+id, // replace with your API URL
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
                            Swal.fire("Error!", response.message || "There was an issue deleting the data.", "error");
                        }
                    },
                    error: function(xhr) {
                        const message = xhr?.responseJSON?.message || "An unexpected error occurred.";
                        Swal.fire("Error!", message, "error");
                    }
                });
            }
        });
    
});

$('#branch_form').on('submit', function (e) {
            e.preventDefault();

             if (hrm_perm && (hrm_perm.perm_hrm_branch_create ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to add this data.");
                } 


            // Disable all inputs and buttons
          $('#branch_form input, #branch_form button').prop('disabled', true);
            $('#submitBtn').hide();
            $('#loadingBtn').show();

          
            // Prepare form data
            let formData = {
                name: $('#name').val(),
            };

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/branchadd',  // Replace with your API endpoint
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function (response) {
                    // console.log(response.status);

                    if (response.status === 1) {
                        showToast("bg-success","Branch Added.",response.message)
                        $('#modaldemo8').modal('hide');
                        load_datatable();
                        $('#branch_form')[0].reset();
                    } 
                    else if (response.status === 2) {
                        // ALREADY BRANCH AVALIABLE
                        // showToast("bg-warning","BRANCH IP Already Found.",response.message);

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
                    // console.error(status);
                    showAlert('Something Wrong!',"danger");
                },
                complete: function () {
                // Hide the Loading button and show the Submit button again

                $('#branch_form input, #branch_form button').prop('disabled', false);
                $('#loadingBtn').hide();
                $('#submitBtn').show();
                 }
            });
});

$('#update_branch_form').on('submit', function (e) {
            e.preventDefault();

          if (hrm_perm && (hrm_perm.perm_hrm_branch_update ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
                } 


            // Disable all inputs and buttons
          $('#update_branch_form input, #update_branch_form button').prop('disabled', true);
            $('#updateBtn').hide();
            $('#updateloadingBtn').show();

            // Prepare form data
            let formData = {
                name: $('#update_name').val(),
            };

            var id = $('#update_id').val();

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/branchupdate/'+id,  // Replace with your API endpoint
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function (response) {
                    // console.log(response.status);

                    if (response.status === 1) {
                        showToast("bg-success","Branch Updated.",response.message)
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
                    // console.error(status);
                    showAlert('Something Wrong!',"danger");
                },
                complete: function () {
                // Hide the Loading button and show the Submit button again

                $('#update_branch_form input, #update_branch_form button').prop('disabled', false);   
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
                                "url": baseUrl+"/branches", // Replace with your API URL
                                "type": "GET",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "name" },
                                { "data": "hrm_users_count", "defaultContent": 0 },
                                { "data": "selected_managers_count", "defaultContent": 0 },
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
                                    "targets": -1,  // Last column for action buttons
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        let buttons = '';
                                        if (canAssignManager) {
                                            buttons += `<button type="button" data-id="${row.id}" class="btn btn-primary-light btn-sm btn-wave assign_modal" data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#assignManagerModal">Assign Manager</button> `;
                                        }
                                        if (canBranchUpdate) {
                                            buttons += `<button type="button" data-id="${row.id}" class="btn btn-warning btn-sm btn-wave update">Edit</button> `;
                                        }
                                        if (canBranchDelete) {
                                            buttons += `<button type="button" data-id="${row.id}" class="btn btn-danger btn-sm btn-wave alert-confirm">Delete</button>`;
                                        }
                                        return buttons || '-';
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
