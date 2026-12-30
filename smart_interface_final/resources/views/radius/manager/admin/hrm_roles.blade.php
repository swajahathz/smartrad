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
    $canViewRoles = is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_role_view']) && $hrm_perm['perm_hrm_role_view'] == 1);
    $canUpdateRolePerm = is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_role_update']) && $hrm_perm['perm_hrm_role_update'] == 1);
    $canDeleteRole = is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_role_delete']) && $hrm_perm['perm_hrm_role_delete'] == 1);
    $canCreateRole = is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_role_create']) && $hrm_perm['perm_hrm_role_create'] == 1);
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
                        <h1 class="page-title fw-semibold fs-18 mb-0">ROLES GROUP</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Roles Group</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->
                   

                <!-- Start::row-1 -->
                <div class="row">
                  
                    <div class="col-xl-12">
                        <div class="card custom-card">
                                <!--<div class="card-header">-->
                                <!--    <div class="card-title">-->
                                <!--        Vertical alignment with links-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="card-body">
                                    <div class="row">
                                        <input type="button" class="btn btn-primary w-100 mb-3" data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8" value="Add Role Group" @if(!$canCreateRole) disabled @endif>
                                            <div class="modal fade" id="modaldemo8" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Create Role Group</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form id="create_role_group_form">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="role-group-name" class="col-form-label">Role Group Name:</label>
                                                    <input type="text" class="form-control" id="role_group_name" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary" id="createroleBtn">Create</button>
                                                <button class="btn btn-primary-light" id="createloadingBtn"  style="display: none;" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm align-middle" role="status"
                                                        aria-hidden="true"></span>
                                                    Loading...
                                                </button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                        <div class="col-xl-2" style="background-color: #edededa6;padding: 10px;">
                                            <nav class="nav nav-tabs flex-column nav-style-5" role="tablist">
                                    
                                                
                                               <div id="role_list">
                                                
                                                
                                                </div>
                                           
                                                        
                                              
                                        
                                            </nav>
                                        </div>
                                        
                                        <div class="col-xl-10">
                                             
                                            <div class="tab-content mt-2 mt-xl-0" id="myTabContent" style="display: none;">
                                                
                                                <div class="tab-pane show active text-muted" id="serversetting"
                                                    role="tabpanel" style="padding:5px;background: #f3f3f3c4;">
                                                    
                                                    <div class="table-responsive">
                                                        <div class="input-group">
                                                                <!-- <div class="input-group-text"><i class="ri-smartphone-line"></i></div> -->
                                                                <input type="text" id="selected_role_name" class="form-control mb-2" placeholder="Role Name">
                                                                <div data-lastpass-icon-root="" style="position: relative !important; height: 0px !important; width: 0px !important; display: initial !important; float: left !important;"></div><div class="input-group-text">Role Name</div>
                                                            </div>
                                                        <h5 class="m-4" style="color: gray;">Module Permissions</h5>
                                                        
                                                        
                                                        <table class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Reseller</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_reseler_mod" type="checkbox" role="switch" >
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_subs_mod" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Import Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_import_mod" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Export Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_export_mod" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                 <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>HRM</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_hrm_mod" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        
                                                                    </th>
                                                                </tr>
                                                             
                                                           
                                                            </thead>
                                                        </table>
                                                        <h5 class="m-4" style="color: gray;">Subscriber Permissions</h5>
                                                        
                                                        
                                                        <table id="permission" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Add New</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="add_subscriber" type="checkbox" role="switch" >
                                                                                <input type="hidden" id="selected_role_id">
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Delete</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="delete_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>View Single</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="view_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Update</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="update_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Recharge</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="recharge_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Change Expire</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="chg_exp_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr><tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Reset Quota</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="reset_reset_qouta" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Create Invoice</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_create_inv" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                 <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Discount</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_subs_discount" type="checkbox" role="switch" >
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Extra Charges</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_subs_extra_charges" type="checkbox" role="switch" >
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                 <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Change Password</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="chg_pwd_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Change Service</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="chg_svc_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                 <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Change Owner</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="chg_owner_subscriber" type="checkbox" role="switch" >
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                         <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Package Upgrade</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="perm_subs_package_upgrade" type="checkbox" role="switch" >
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label>Add Days</label>
                                                                            </div>
                                                                            <div class="d-flex align-items-center gap-2">
                                                                                <label for="add_days_max" class="mb-0 text-muted" style="font-size:12px;">Max</label>
                                                                                <select id="add_days_max" class="form-select form-select-sm" style="width:72px;" title="Maximum days this role can add">
                                                                                    @for ($i = 1; $i <= 30; $i++)
                                                                                        <option value="{{ $i }}" {{ $i === 30 ? 'selected' : '' }}>{{ $i }}</option>
                                                                                    @endfor
                                                                                </select>
                                                                                <div class="form-check form-switch mb-0">
                                                                                    <input class="form-check-input" id="perm_add_days" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th></th>
                                                                </tr>
                                                           
                                                            </thead>
                                                        </table>

                                                        <h5 class="m-4" style="color: gray;">Manager Permissions</h5>
                                                        <table class="table table-bordered text-nowrap w-100"> 
                                                                <thead>
                                                                   
                                                                             <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Manager List</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_list" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Add</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Delete</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_delete" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Topup</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_topup" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Reverse Topup</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_topup_rev" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Assign Service</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_srv_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Update Service</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_srv_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>VLAN Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_vlan_rst_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Permission Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_perm_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Jump</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_jump" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Custom Package Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_cst_pck_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Password View</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_mng_pass_view" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                </th>
                                                                            </tr>
                                                                </thead>
                                                        </table>
                                                        <h5 class="m-4" style="color: gray;">HRM Permissions</h5>
                                                        <table class="table table-bordered text-nowrap w-100">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>View Branch</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_branch_view" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Branch Create</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_branch_create" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Update Branch</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_branch_update" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Delete Branch</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_branch_delete" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Assign Manager</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_assign_mgr" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>HRM User Create</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_user_create" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>View Logs</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_view_logs" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>View Roles</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_role_view" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Create Role</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_role_create" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Delete Role</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_role_delete" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>
                                                                            <div class="d-flex justify-content-between">
                                                                                <div><label>Update Permission</label></div>
                                                                                <div class="form-check form-switch mb-2">
                                                                                    <input class="form-check-input" id="perm_hrm_role_update" type="checkbox" role="switch">
                                                                                </div>
                                                                            </div>
                                                                        </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                    </tr>
                                                                </thead>
                                                        </table>
                                                          <h5 class="m-4" style="color: gray;">Subscriber List Permissions</h5>
                                                        <table class="table table-bordered text-nowrap w-100"> 
                                                                <thead>
                                                                   
                                                                             <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>All Subscriber</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_all_subs" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Static IP</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_static_subs" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Active</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_active_subs" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Expired</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_expire_subs" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Upcoming Expire</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_upcoming_subs" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Bulk Action</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_bulk_action" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                </thead>
                                                        </table>
                                                         <h5 class="m-4" style="color: gray;">Reports Permissions</h5>
                                                        <table class="table table-bordered text-nowrap w-100"> 
                                                                <thead>
                                                                   
                                                                             <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Topup Invoice</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_topup_inv" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Topup Invoice R1</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_topupr1_inv" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Commission</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_comm" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Commission Invoice</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_comm_inv" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Recharge Invoice</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_rch_inv" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Recharge Invoice R2</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_rchr2_inv" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Recharge Invoice R3</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_rchr3_inv" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Wallet Ledger</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_wallet_led" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                 
                                                                </thead>
                                                        </table>
                                                        <h5 class="m-4" style="color: gray;">Network Permissions</h5>
                                                        <table class="table table-bordered text-nowrap w-100"> 
                                                                <thead>
                                                                   
                                                                             <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>NAS List</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_nas_view" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>NAS Add</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_nas_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>NAS Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_nas_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>NAS Delete</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_nas_delete" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>POOL List</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_pool_view" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>POOL Add</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_pool_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>POOL Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_pool_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>POOL Delete</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_pool_delete" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Policy List</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_policy_view" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Policy Add</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_policy_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Policy Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_policy_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Policy Delete</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_policy_delete" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Service List</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_srv_view" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                     <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Service Add</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_srv_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                              <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Service Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_srv_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Service Delete</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_srv_delete" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                               <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Data Plan List</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_data_p_view" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                     <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Data Plan Add</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_data_p_add" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                               <tr>
                                                                                <th>
                                                                                    <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Data Plan Update</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_data_p_edit" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                    </th>
                                                                                <th></th>
                                                                                <th></th>
                                                                                <th>
                                                                                     <div class="d-flex justify-content-between">
                                                                                        <div>
                                                                                            <label>Data Plan Delete</label>
                                                                                        </div>
                                                                                        
                                                                                        <div class="form-check form-switch mb-2">
                                                                                            <input class="form-check-input" id="perm_data_p_delete" type="checkbox" role="switch" >
                                                                                
                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                </th>
                                                                            </tr>
                                                                </thead>
                                                        </table>
                                                        <input type="button" class="btn btn-primary-light w-100 mb-3 mt-2" id="updateRoleGroupPermission" value="Update" @if(!$canUpdateRolePerm) disabled @endif>
                                                        <button class="btn btn-primary-light w-100" style="display: none;" id="loadingBtn"  type="button" disabled>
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

let encrypt = '{{ $token }}';
let baseUrl = "{{ config('app.api_base_url') }}";
const canViewRoles = {{ $canViewRoles ? 'true' : 'false' }};
const canUpdateRolePerm = {{ $canUpdateRolePerm ? 'true' : 'false' }};
const canDeleteRole = {{ $canDeleteRole ? 'true' : 'false' }};
const canCreateRole = {{ $canCreateRole ? 'true' : 'false' }};

$(function() {
    if (!canUpdateRolePerm) {
        $('table .form-check-input').prop('disabled', true);
        $('#selected_role_name').prop('readonly', true);
    }
});
loadlist();

    

      document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'role_id') {
            var id = e.target.getAttribute('data-id');
            console.log(id);
                $.ajax({
                    url: baseUrl + "/role-list-single/" + id,
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt
                    },
                    success: function(response) {
                        
                        $("#loadingBtn").hide();
                        $("#myTabContent").show();
                        $("#selected_role_id").val(response.id);
                            $("#selected_role_name").val(response.name);
                        $('#add_subscriber').prop('checked', response.perm_cr_subs);
                        $('#delete_subscriber').prop('checked', response.perm_del_subs);
                        $('#view_subscriber').prop('checked', response.perm_view_subs);
                        $('#update_subscriber').prop('checked', response.perm_update_subs);
                        $('#recharge_subscriber').prop('checked', response.perm_rech_subs);
                        $('#chg_exp_subscriber').prop('checked', response.perm_chn_expire);
                        $('#chg_pwd_subscriber').prop('checked', response.perm_chn_pass);
                        $('#chg_svc_subscriber').prop('checked', response.perm_chn_srv);
                        $('#chg_owner_subscriber').prop('checked', response.perm_chn_own);
                        $('#perm_add_days').prop('checked', Number(response.perm_add_days) === 1);
                        $('#add_days_max').val(String(response.add_days_max || 30));
                        $('#perm_policy_view').prop('checked', response.perm_policy_view);
                        $('#perm_policy_add').prop('checked', response.perm_policy_add);
                        $('#perm_policy_edit').prop('checked', response.perm_policy_edit);
                        $('#perm_policy_delete').prop('checked', response.perm_policy_delete);
                        $('#perm_srv_view').prop('checked', response.perm_srv_view);
                        $('#perm_srv_add').prop('checked', response.perm_srv_add);
                        $('#perm_srv_edit').prop('checked', response.perm_srv_edit);
                        $('#perm_srv_delete').prop('checked', response.perm_srv_delete);
                        $('#perm_pool_view').prop('checked', response.perm_pool_view);
                        $('#perm_pool_add').prop('checked', response.perm_pool_add);
                        $('#perm_pool_edit').prop('checked', response.perm_pool_edit);
                        $('#perm_pool_delete').prop('checked', response.perm_pool_delete);
                        $('#perm_data_p_view').prop('checked', response.perm_data_p_view);
                        $('#perm_data_p_add').prop('checked', response.perm_data_p_add);
                        $('#perm_data_p_edit').prop('checked', response.perm_data_p_edit);
                        $('#perm_data_p_delete').prop('checked', response.perm_data_p_delete);
                        $('#perm_nas_view').prop('checked', response.perm_nas_view);
                        $('#perm_nas_add').prop('checked', response.perm_nas_add);
                        $('#perm_nas_edit').prop('checked', response.perm_nas_edit);
                        $('#perm_nas_delete').prop('checked', response.perm_nas_delete);
                        $('#perm_mng_list').prop('checked', response.perm_mng_list);
                        $('#perm_mng_add').prop('checked', response.perm_mng_add);
                        $('#perm_mng_edit').prop('checked', response.perm_mng_edit);
                        $('#perm_mng_delete').prop('checked', response.perm_mng_delete);
                        $('#perm_mng_topup').prop('checked', response.perm_mng_topup);
                        $('#perm_mng_topup_rev').prop('checked', response.perm_mng_topup_rev);
                        $('#perm_mng_jump').prop('checked', response.perm_mng_jump);
                        $('#perm_mng_vlan_rst_edit').prop('checked', response.perm_mng_vlan_rst_edit);
                        $('#perm_mng_cst_pck_edit').prop('checked', response.perm_mng_cst_pck_edit);
                        $('#perm_mng_perm_edit').prop('checked', response.perm_mng_perm_edit);
                        $('#perm_mng_pass_view').prop('checked', response.perm_mng_pass_view);
                        $('#perm_mng_srv_add').prop('checked', response.perm_mng_srv_add);
                        $('#perm_mng_srv_edit').prop('checked', response.perm_mng_srv_edit);
                        $('#perm_hrm_mod').prop('checked', response.perm_hrm_mod);
                        $('#perm_hrm_branch_create').prop('checked', response.perm_hrm_branch_create);
                        $('#perm_hrm_branch_view').prop('checked', response.perm_hrm_branch_view);
                        $('#perm_hrm_branch_update').prop('checked', response.perm_hrm_branch_update);
                        $('#perm_hrm_branch_delete').prop('checked', response.perm_hrm_branch_delete);
                        $('#perm_hrm_assign_mgr').prop('checked', response.perm_hrm_assign_mgr);
                        $('#perm_hrm_user_create').prop('checked', response.perm_hrm_user_create);
                        $('#perm_hrm_view_logs').prop('checked', response.perm_hrm_view_logs);
                        $('#perm_hrm_role_view').prop('checked', response.perm_hrm_role_view);
                        $('#perm_hrm_role_create').prop('checked', response.perm_hrm_role_create);
                        $('#perm_hrm_role_delete').prop('checked', response.perm_hrm_role_delete);
                        $('#perm_hrm_role_update').prop('checked', response.perm_hrm_role_update);
                        $('#perm_reseler_mod').prop('checked', response.perm_reseler_mod);
                        $('#perm_subs_mod').prop('checked', response.perm_subs_mod);
                        $('#perm_import_mod').prop('checked', response.perm_import_mod);
                        $('#perm_export_mod').prop('checked', response.perm_export_mod);
                        $('#perm_topup_inv').prop('checked', response.perm_topup_inv);
                        $('#perm_topupr1_inv').prop('checked', response.perm_topupr1_inv);
                        $('#perm_comm_inv').prop('checked', response.perm_comm_inv);
                        $('#perm_rch_inv').prop('checked', response.perm_rch_inv);
                        $('#perm_rchr2_inv').prop('checked', response.perm_rchr2_inv);
                        $('#perm_rchr3_inv').prop('checked', response.perm_rchr3_inv);
                        $('#perm_wallet_led').prop('checked', response.perm_wallet_led);
                        $('#perm_comm').prop('checked', response.perm_comm);
                        $('#perm_all_subs').prop('checked', response.perm_all_subs);
                        $('#perm_static_subs').prop('checked', response.perm_static_subs);
                        $('#perm_active_subs').prop('checked', response.perm_active_subs);
                        $('#perm_expire_subs').prop('checked', response.perm_expire_subs);
                        $('#perm_upcoming_subs').prop('checked', response.perm_upcoming_subs);
                        $('#perm_bulk_action').prop('checked', response.perm_bulk_action);
                        $('#reset_reset_qouta').prop('checked', response.perm_reset_qouta);
                        $('#perm_create_inv').prop('checked', response.perm_create_inv);
                        $('#perm_subs_discount').prop('checked', response.perm_subs_discount);
                        $('#perm_subs_extra_charges').prop('checked', response.perm_subs_extra_charges);
                        $('#perm_subs_package_upgrade').prop('checked', response.perm_subs_package_upgrade);

                    },
                    error: function(xhr, status, error) {   
                        console.error('Error fetching role details:', error);
                    }
                });
                        
        }

    });
        

    $("#create_role_group_form").submit(function(e) {
        e.preventDefault();

        if (!canCreateRole) {
            return showToast("bg-danger", "Permission denied.", "You don't have permission to create role groups.");
        }

        let role_group_name = $("#role_group_name").val();
        if(role_group_name.trim() === ''){
            showAlert('Role group name is required', 'error');
            return;
        }
     
        $("#createroleBtn").hide();
        $("#createloadingBtn").show();
        $.ajax({
            url: baseUrl + "/role-create",
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Content-Type': 'application/json'
            },
            data: JSON.stringify({ name: role_group_name }),
            success: function(response) {
                console.log(response);
                $("#createroleBtn").show();
                $("#createloadingBtn").hide();
                $("#loadingBtn").hide();
                if(response.status === 'success'){
                    showToast("bg-success","Role Added.","Role group created successfully.");
                    $("#modaldemo8").modal('hide');
                    loadlist();
                } else {
                    showAlert(response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                $("#createroleBtn").show();
                $("#createloadingBtn").hide();
                console.error('Error creating role group:', error);
                showAlert('An error occurred while creating the role group', 'error');
            }
        });
    });
        
        
  function loadlist(){
            $.ajax({
                url: baseUrl + "/role-list",
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + encrypt
                },
                success: function(response) {
                    let html = '';
                    $("#loadingBtn").hide();

                    if(response.length == 0){
                        html = '<p class="text-center">No Role Found</p>';
                    }
                    response.forEach(function(role) {
                        const deleteIcon = canDeleteRole
                            ? `<i class="ri-delete-bin-7-line me-2 align-middle d-inline-block" style="float: inline-end;color: #9f9f9f;" id="delete_role_${role.id}"></i>`
                            : '';
                        html += `<a class="nav-link active mb-1" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#serversetting" aria-selected="true" id="role_id" data-id="${role.id}">
                                                        <i class="ri-arrow-right-fill me-2 align-middle d-inline-block"></i>${role.name}${deleteIcon}</a>`;
                    });
                    $("#role_list").html(html);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching roles:', error);
                }
            });
      }


      $("#updateRoleGroupPermission").click(function() {
        if (!canUpdateRolePerm) {
            return showToast("bg-danger", "Permission denied.", "You don't have permission to update role permissions.");
        }

        $("#updateRoleGroupPermission").hide();
        $("#loadingBtn").show();
        let selectedRoleId = $("#selected_role_id").val();
        
        if(!selectedRoleId){
            showAlert('Please select a role group to update permissions', 'error');
            return;
        }
      let permissions = {
    perm_cr_subs: $('#add_subscriber').is(':checked') ? 1 : 0,
    perm_del_subs: $('#delete_subscriber').is(':checked') ? 1 : 0,
    perm_view_subs: $('#view_subscriber').is(':checked') ? 1 : 0,
    perm_update_subs: $('#update_subscriber').is(':checked') ? 1 : 0,
    perm_rech_subs: $('#recharge_subscriber').is(':checked') ? 1 : 0,
    perm_chn_expire: $('#chg_exp_subscriber').is(':checked') ? 1 : 0,
    perm_chn_pass: $('#chg_pwd_subscriber').is(':checked') ? 1 : 0,
    perm_chn_srv: $('#chg_svc_subscriber').is(':checked') ? 1 : 0,
    perm_chn_own: $('#chg_owner_subscriber').is(':checked') ? 1 : 0,
    perm_policy_view: $('#perm_policy_view').is(':checked') ? 1 : 0,
    perm_policy_add: $('#perm_policy_add').is(':checked') ? 1 : 0,
    perm_policy_edit: $('#perm_policy_edit').is(':checked') ? 1 : 0,
    perm_policy_delete: $('#perm_policy_delete').is(':checked') ? 1 : 0,
    perm_srv_view: $('#perm_srv_view').is(':checked') ? 1 : 0,
    perm_srv_add: $('#perm_srv_add').is(':checked') ? 1 : 0,
    perm_srv_edit: $('#perm_srv_edit').is(':checked') ? 1 : 0,
    perm_srv_delete: $('#perm_srv_delete').is(':checked') ? 1 : 0,
    perm_pool_view: $('#perm_pool_view').is(':checked') ? 1 : 0,
    perm_pool_add: $('#perm_pool_add').is(':checked') ? 1 : 0,
    perm_pool_edit: $('#perm_pool_edit').is(':checked') ? 1 : 0,
    perm_pool_delete: $('#perm_pool_delete').is(':checked') ? 1 : 0,
    perm_data_p_view: $('#perm_data_p_view').is(':checked') ? 1 : 0,
    perm_data_p_add: $('#perm_data_p_add').is(':checked') ? 1 : 0,
    perm_data_p_edit: $('#perm_data_p_edit').is(':checked') ? 1 : 0,
    perm_data_p_delete: $('#perm_data_p_delete').is(':checked') ? 1 : 0,
    perm_nas_view: $('#perm_nas_view').is(':checked') ? 1 : 0,
    perm_nas_add: $('#perm_nas_add').is(':checked') ? 1 : 0,
    perm_nas_edit: $('#perm_nas_edit').is(':checked') ? 1 : 0,
    perm_nas_delete: $('#perm_nas_delete').is(':checked') ? 1 : 0,


    perm_mng_list: $('#perm_mng_list').is(':checked') ? 1 : 0,
    perm_mng_add: $('#perm_mng_add').is(':checked') ? 1 : 0,
    perm_mng_edit: $('#perm_mng_edit').is(':checked') ? 1 : 0,
    perm_mng_delete: $('#perm_mng_delete').is(':checked') ? 1 : 0,
    perm_mng_topup: $('#perm_mng_topup').is(':checked') ? 1 : 0,
    perm_mng_topup_rev: $('#perm_mng_topup_rev').is(':checked') ? 1 : 0,
    perm_mng_jump: $('#perm_mng_jump').is(':checked') ? 1 : 0,
    perm_mng_vlan_rst_edit: $('#perm_mng_vlan_rst_edit').is(':checked') ? 1 : 0,
    perm_mng_cst_pck_edit: $('#perm_mng_cst_pck_edit').is(':checked') ? 1 : 0,
    perm_mng_perm_edit: $('#perm_mng_perm_edit').is(':checked') ? 1 : 0,
    perm_mng_pass_view: $('#perm_mng_pass_view').is(':checked') ? 1 : 0,
    perm_mng_srv_add: $('#perm_mng_srv_add').is(':checked') ? 1 : 0,
    perm_mng_srv_edit: $('#perm_mng_srv_edit').is(':checked') ? 1 : 0,

    perm_hrm_mod: $('#perm_hrm_mod').is(':checked') ? 1 : 0,
    perm_hrm_branch_create: $('#perm_hrm_branch_create').is(':checked') ? 1 : 0,
    perm_hrm_branch_view: $('#perm_hrm_branch_view').is(':checked') ? 1 : 0,
    perm_hrm_branch_update: $('#perm_hrm_branch_update').is(':checked') ? 1 : 0,
    perm_hrm_branch_delete: $('#perm_hrm_branch_delete').is(':checked') ? 1 : 0,
    perm_hrm_assign_mgr: $('#perm_hrm_assign_mgr').is(':checked') ? 1 : 0,
    perm_hrm_user_create: $('#perm_hrm_user_create').is(':checked') ? 1 : 0,
    perm_hrm_view_logs: $('#perm_hrm_view_logs').is(':checked') ? 1 : 0,
    perm_hrm_role_view: $('#perm_hrm_role_view').is(':checked') ? 1 : 0,
    perm_hrm_role_create: $('#perm_hrm_role_create').is(':checked') ? 1 : 0,
    perm_hrm_role_delete: $('#perm_hrm_role_delete').is(':checked') ? 1 : 0,
    perm_hrm_role_update: $('#perm_hrm_role_update').is(':checked') ? 1 : 0,
    perm_subs_mod: $('#perm_subs_mod').is(':checked') ? 1 : 0,
    perm_reseler_mod: $('#perm_reseler_mod').is(':checked') ? 1 : 0,
    perm_import_mod: $('#perm_import_mod').is(':checked') ? 1 : 0,
    perm_export_mod: $('#perm_export_mod').is(':checked') ? 1 : 0,

    perm_topup_inv: $('#perm_topup_inv').is(':checked') ? 1 : 0,
    perm_topupr1_inv: $('#perm_topupr1_inv').is(':checked') ? 1 : 0,
    perm_comm_inv: $('#perm_comm_inv').is(':checked') ? 1 : 0,
    perm_rch_inv: $('#perm_rch_inv').is(':checked') ? 1 : 0,
    perm_rchr2_inv: $('#perm_rchr2_inv').is(':checked') ? 1 : 0,
    perm_rchr3_inv: $('#perm_rchr3_inv').is(':checked') ? 1 : 0,
    perm_wallet_led: $('#perm_wallet_led').is(':checked') ? 1 : 0,
    perm_comm: $('#perm_comm').is(':checked') ? 1 : 0,

    perm_all_subs: $('#perm_all_subs').is(':checked') ? 1 : 0,
    perm_static_subs: $('#perm_static_subs').is(':checked') ? 1 : 0,
    perm_active_subs: $('#perm_active_subs').is(':checked') ? 1 : 0,
    perm_expire_subs: $('#perm_expire_subs').is(':checked') ? 1 : 0,
    perm_upcoming_subs: $('#perm_upcoming_subs').is(':checked') ? 1 : 0,
    perm_bulk_action: $('#perm_bulk_action').is(':checked') ? 1 : 0,

    perm_reset_qouta: $('#reset_reset_qouta').is(':checked') ? 1 : 0,
    perm_create_inv: $('#perm_create_inv').is(':checked') ? 1 : 0,
    perm_subs_discount: $('#perm_subs_discount').is(':checked') ? 1 : 0,
    perm_subs_extra_charges: $('#perm_subs_extra_charges').is(':checked') ? 1 : 0,
    perm_subs_package_upgrade: $('#perm_subs_package_upgrade').is(':checked') ? 1 : 0,

    perm_add_days: $('#perm_add_days').is(':checked') ? 1 : 0,
    add_days_max: parseInt($('#add_days_max').val(), 10) || 30,
    name: $("#selected_role_name").val()
};
   

        $.ajax({
            url: baseUrl + "/role-update/" + selectedRoleId,
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Content-Type': 'application/json'
            },
            data: JSON.stringify(permissions),
            success: function(response) {
                loadlist();
                $("#updateRoleGroupPermission").show();
                $("#loadingBtn").hide();
                if(response.status === 'success'){
                    showToast("bg-success","Permissions Updated.","Role group permissions updated successfully.");
                } else {    
                    showAlert(response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error updating permissions:', error);
                showAlert('An error occurred while updating permissions', 'error');
            }
        });
    });

    $(document).on('click', '[id^=delete_role_]', function() {
        if (!canDeleteRole) {
            return showToast("bg-danger", "Permission denied.", "You don't have permission to delete role groups.");
        }

        let roleId = $(this).attr('id').split('_')[2];
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: baseUrl + "/role-delete/" + roleId,
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt
                    },
                    success: function(response) {
                        if(response.status === 'success'){
                            showToast("bg-success","Role Deleted.","Role group deleted successfully.");
                            loadlist();
                            $("#myTabContent").hide();
                        } else {
                            showAlert(response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting role group:', error);
                        showAlert('An error occurred while deleting the role group', 'error');
                    }
                });
            }
        });
    });
        </script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection