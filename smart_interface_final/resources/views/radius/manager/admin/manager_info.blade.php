@extends('layouts.master')


@section('styles')

        <!-- PRISM CSS -->
        <link rel="stylesheet" href="{{asset('build/assets/libs/prismjs/themes/prism-coy.min.css')}}">
        
         <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
        <style>
            #syncLogBox {
                max-height: 220px;
                overflow-y: auto;
                background: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 6px;
                padding: 10px;
                font-size: 13px;
            }
            #syncLogBox .log-fail {
                color: #dc3545;
                margin-bottom: 4px;
            }
            .manager-action-bar {
                display: flex;
                align-items: center;
                flex-wrap: nowrap;
                gap: 0.35rem;
            }
            .manager-action-bar .kick-dropdown {
                position: static;
            }
            .manager-action-bar .kick-dropdown .dropdown-menu {
                z-index: 1055;
            }
        </style>
      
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

<div class="modal fade" id="update_modal" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Update Commission</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="alert-container"></div>
                                            <form id="commission_update_form">
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Service ID</label>
                                                        <input type="text" name="update_srvid" id="update_srvid" value="" class="form-control form-control-sm" readonly>
                                                    </div>
                                                
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Commission</label>
                                                        <input type="text" name="update_commission" id="update_commission" value="" class="form-control form-control-sm" placeholder="Type Commmission" required>
                                                         <input type="hidden"  name="update_user_id" id="update_user_id" value="">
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

@if ((int) $roles_id === 2 && in_array((int) $manager['roles_id'], [4, 5], true))
<div class="modal fade" id="dealerMoveModal" tabindex="-1" aria-labelledby="dealerMoveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="dealerMoveModalLabel">
                    Move {{ (int) $manager['roles_id'] === 5 ? 'Sub-Dealer to Dealer' : 'Dealer to Franchise' }}
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="dealerMoveSummary" class="mb-3 small text-muted"></div>
                <div id="dealerMovePackages" class="mb-3"></div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr id="dealerMoveTableHead">
                                <th>Franchise</th>
                                <th>Status</th>
                                <th>Missing Packages</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="dealerMoveFranchiseBody">
                            <tr>
                                <td colspan="4" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif

                <div class="container-fluid">

                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-2 page-header-breadcrumb">
                        <!-- <h1 class="page-title fw-semibold fs-18 mb-0">SUBSCRIBER</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subscriber</li>
                                </ol>
                            </nav>
                        </div> -->
                    </div>
                    <!-- Page Header Close -->
          
                    <div class="row">
                            <div class="col-xl-12">
                                <div class="card custom-card">
                                    <div class="card-body">
                                        <div class="d-flex flex-wrap align-items-top justify-content-between gap-2">
                                            <div>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <div>
                                                        <span class="avatar avatar-rounded avatar-lg" style="width: 5rem;
                                                                                            height: 5rem;">
                                                            <img src="{{asset('build/assets/images/user.jpg')}}" alt="">
                                                        </span>
                                                        
                                                    </div> 
                                                    <div>
                                                        <h5 class="fw-bold mb-0 d-flex align-items-center"><a href="javascript:void(0);"><span id="firstname_info">{{ ucfirst($manager['firstname']) }}</span> <span id="lastname_info">{{ ucfirst($manager['lastname']) }}</span></a></h5>
                                                        
                                                        <div class="d-flex fs-14 mt-2">
                                                            <div>
                                                                <p class="mb-0" style="font-size:12px;">Managername: <span id="username_info">{{ $manager['managername'] }}</span></p>
                                                                <p class="mb-{{ !empty($allowed_domains) ? '0' : '2' }}" style="font-size:12px;">Balance: <span id="mobile_info">{{$manager['balance']}}</span></p>
                                                                @if (!empty($allowed_domains))
                                                                    <p class="mb-2" style="font-size:12px;">
                                                                        Allowed Domains:
                                                                        @foreach ($allowed_domains as $allowedDomain)
                                                                            @if (!empty($allowedDomain['restricted']))
                                                                                <span class="badge bg-danger-transparent" title="Restricted">
                                                                                    {{ $allowedDomain['domain'] }}
                                                                                    <i class="ri-forbid-line ms-1"></i>
                                                                                </span>
                                                                            @else
                                                                                <span class="badge bg-primary-transparent">{{ $allowedDomain['domain'] }}</span>
                                                                            @endif
                                                                        @endforeach
                                                                    </p>
                                                                @endif
                                                                @if ((int) ($manager['approval_status'] ?? 1) !== 1 && in_array((int) ($manager['roles_id'] ?? 0), [4, 5], true))
                                                                    <p class="mb-0"><span class="badge bg-warning-transparent">Approval required from admin</span></p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="popular-tags">
                                                    
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <div class="form-check form-switch mb-2">
                                                            <input class="form-check-input" id="enable_subscriber" type="checkbox" role="switch"
                                                                @if($manager['enablemanager'] == 1) checked
                                                                    @endif> Enable / Disable
                                                        </div>
                                                    <div class="form-check form-switch mb-2">
                                                            <input class="form-check-input" id="enable_maclock" type="checkbox" role="switch"
                                                                id="switch-primary"@if($manager['mac_lock'] == 1) checked
                                                                    @endif> Mac Lock
                                                        </div>
                                                        
                                                        
                                                        
                                                </div>
                                                
                                            </div>
                                            
                                            <div class="d-flex">
                                                    <div class="flex-grow-1 ms-2 me-2" id="sync_mismatch_box" role="button" title="Click to show users with sync issues" style="cursor: pointer; min-width: 110px;">
                                                        <p class="mb-0 text-danger"><b>Sync Issues</b> <span class="spinner-border spinner-border-sm align-middle" id="sync_status_loading" style="display:none;width:0.85rem;height:0.85rem;" role="status"></span></p>
                                                        <h4 class="text-danger mb-0" id="sync_mismatch_count" style="font-weight: 600; text-shadow: 1px 1px 1px #b5b4b4;">-</h4>
                                                        <small class="text-muted" id="sync_mismatch_hint" style="font-size:11px;">click to filter</small>
                                                    </div>
                                            </div>
                                        </div>
                                        <hr style="border-color:#d3cccc;">
                                        
                                        <div class="loadingGif" style="display:none;"><img src="/build/assets/images/jump2.gif"></div>
                                        <div class="manager-action-bar">
                                            <button class="btn btn-primary btn-sm" onclick="location.reload();">
  <i class='bx bx-refresh fs-15'></i>
</button>
@if(!$hrm_perm || (!empty($hrm_perm['perm_mng_jump']) && (int)$hrm_perm['perm_mng_jump'] === 1))
<button class="btn btn-danger-light btn-sm jump" data-user="{{ $manager['managername'] }}">Jump</button>
@endif

<button id="syncall" class="btn btn-danger btn-raised-shadow btn-wave btn-sm">Sync all <span class="spinner-border spinner-border-sm align-middle sync_loading" style="display:none;" role="status" aria-hidden="true"></span> </button>
<div class="btn-group kick-dropdown">
<button type="button" class="btn btn-warning btn-raised-shadow btn-wave btn-sm dropdown-toggle" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">Kick <span class="spinner-border spinner-border-sm align-middle kickall_loading" style="display:none;" role="status" aria-hidden="true"></span></button>
<ul class="dropdown-menu dropdown-menu-end shadow">
<li><a class="dropdown-item kick-option" href="#" data-type="all">Kick all</a></li>
<li><a class="dropdown-item kick-option" href="#" data-type="expire">Kick expire</a></li>
<li><a class="dropdown-item kick-option" href="#" data-type="active_disable">Kick active disable</a></li>
</ul>
</div>
@if ((int) $roles_id === 2 && in_array((int) $manager['roles_id'], [4, 5], true))
<button id="moveDealerBtn" class="btn btn-info btn-raised-shadow btn-wave btn-sm">Move <span class="spinner-border spinner-border-sm align-middle move_loading" style="display:none;" role="status" aria-hidden="true"></span> </button>
@endif
@if ((int) $roles_id === 2 && (int) ($manager['approval_status'] ?? 1) !== 1 && in_array((int) ($manager['roles_id'] ?? 0), [4, 5], true))
<button id="approveManagerBtn" class="btn btn-success btn-raised-shadow btn-wave btn-sm" data-user-id="{{ $manager['user_id'] }}">
    Approve <span class="spinner-border spinner-border-sm align-middle approve_loading" style="display:none;" role="status" aria-hidden="true"></span>
</button>
<button id="deletePendingManagerBtn" class="btn btn-danger btn-raised-shadow btn-wave btn-sm" data-user-id="{{ $manager['user_id'] }}" data-managername="{{ $manager['managername'] }}">
    Delete <span class="spinner-border spinner-border-sm align-middle delete_pending_loading" style="display:none;" role="status" aria-hidden="true"></span>
</button>
@endif
                                        <!--<button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas"-->
                                        <!--data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Realtime Subscriber</button>-->
                                       
                                        
                                      </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <div class="card custom-card">
                                <!--<div class="card-header">-->
                                <!--    <div class="card-title">-->
                                <!--        Vertical alignment with links-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xl-2" style="background-color: #edededa6;padding: 10px;">
                                            <nav class="nav nav-tabs flex-column nav-style-5" role="tablist">
                                                
                                                <a class="nav-link active" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#home-vertical-link" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Edit Info</a>
                                                        
                                                <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#subscriber" id="subscriber_btn"  data-userId="{{ $manager['user_id'] }}"  data-username="{{ $manager['managername'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Subscriber</a>
                                                        
                                                <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#service" id="service_btn"  data-userId="{{ $manager['user_id'] }}" data-rolesId="{{ $manager['roles_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Service</a>
                                                        
                                                        
                                             
                                                                        <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#recharge" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Topup</a>
                                                <a class="nav-link" style="color:red;" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#reverse_recharge" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Reverse Topup</a>
                                                                  
                                                        
                                                
                                                        
                                               
                                                        
                                                    <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#invoice" id="invoice_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Topup Invoices</a>       
                                                        
                                                <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#ledger" id="ledger_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Wallet Ledger</a>
                                                        
                                                 <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#managerledger" id="managerledger_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Manager Ledger</a> 
                                                        
                                                 <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#commission_report" id="mgr_commission_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-percent-line me-2 align-middle d-inline-block"></i>Commission Report</a>
                                                        
                                                 <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#vlan_tab" id="vlan_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>VLAN Restriction</a>       
                                                
                                               <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#payment_type_tab" id="custom_payment_type_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Custom Package Type</a> 
                                                        
                                                <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                aria-current="page" href="#permission" id="permission_btn"  data-username="{{ $manager['user_id'] }}" aria-selected="false"><i
                                                        class="ri-bank-line me-2 align-middle d-inline-block"></i>Permissions</a>
                                                        
                                                        
                                                <!--        <a class="nav-link" data-bs-toggle="tab" role="tab"-->
                                                <!--aria-current="page" href="#session" id="session_btn" data-username="{{ $manager['managername'] }}" aria-selected="false"><i-->
                                                <!--        class="ri-contacts-book-2-line me-2 align-middle d-inline-block"></i>Sessions</a>-->
                                                        
                                                <!--        <a class="nav-link" data-bs-toggle="tab" role="tab"-->
                                                <!--aria-current="page" href="#activity" id="activity_btn"  data-username="{{ $manager['managername'] }}" aria-selected="false"><i-->
                                                <!--        class="ri-contacts-book-2-line me-2 align-middle d-inline-block"></i>Activity</a>-->
                                            </nav>
                                        </div>
                                        <div class="col-xl-10">
                                            <div class="tab-content mt-2 mt-xl-0">
                                                <div class="tab-pane show active text-muted" id="home-vertical-link"
                                                    role="tabpanel" style="border: 0;">
                                                    <form id="subscriber_form" method="POST">
                                                            <div class="card-body" style="padding:0;">
                                                            <div class="alert-container"></div>
                                                                <div class="row gy-4 mb-4">
                                                                    <div class="col-xl-6">
                                                                        <!-- <label for="mobile" class="form-label">Mobile</label> -->
                                                                        <div class="input-group">
                                                                                <!-- <div class="input-group-text"><i class="ri-smartphone-line"></i></div> -->
                                                                                <input type="text" class="form-control" value="{{ $manager['managername'] }}" readonly required>
                                                                                <input type="hidden" id="managerid" value="{{ $manager['user_id'] }}"/>
                                                                                <div class="input-group-text">Managername</div>
                                                                            </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-xl-6">
                                                                        <!-- <label for="mobile" class="form-label">Mobile</label> -->
                                                                        <div class="input-group">
                                                                                <!-- <div class="input-group-text"><i class="ri-smartphone-line"></i></div> -->
                                                                                 @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_mng_pass_view']) && $hrm_perm['perm_mng_pass_view'] == 1))
                                                                                <input type="password" class="form-control" id="password" value="" placeholder="Leave blank to keep current password" autocomplete="new-password">
                                                                                @else
                                                                                <input type="password" class="form-control" value="" readonly placeholder="********">
                                                                                <input type="hidden" class="form-control" id="password" value="">
                                                                                @endif
                                                                                <div class="input-group-text">Password</div>
                                                                            </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-xl-6">
                                                                        <!-- <label for="mobile" class="form-label">Mobile</label> -->
                                                                        <div class="input-group">
                                                                                <!-- <div class="input-group-text"><i class="ri-smartphone-line"></i></div> -->
                                                                                <input type="text" class="form-control" id="firstname" value="{{ $manager['firstname'] }}" placeholder="Type firstname" required>
                                                                                <input type="hidden" class="form-control" id="user_id" value="{{ $manager['user_id'] }}" required>
                                                                                <input type="hidden" class="form-control" id="token" value="{{$token}}" required>
                                                                                <div class="input-group-text">Firstname</div>
                                                                            </div>
                                                                    </div><div class="col-xl-6">
                                                                        <!-- <label for="mobile" class="form-label">Mobile</label> -->
                                                                        <div class="input-group">
                                                                                <!-- <div class="input-group-text"><i class="ri-smartphone-line"></i></div> -->
                                                                                <input type="text" class="form-control" id="lastname" value="{{ $manager['lastname'] }}" placeholder="Type lastname" required>
                                                                                <div class="input-group-text">Lastname</div>
                                                                            </div>
                                                                    </div>
                                                                    <div class="col-xl-12">
                                                                        <!-- <label for="address" class="form-label">Address</label> -->
                                                                        <div class="input-group">
                                                                                <div class="input-group-text"><i class="ri-map-pin-user-fill"></i></div>
                                                                                <input type="text" class="form-control" id="address" value="{{ $manager['address'] }}" placeholder="Type address" required>
                                                                                <div class="input-group-text">Address</div>
                                                                            </div>
                                                                    </div>
                                                                    <div class="col-xl-6">
                                                                        <!-- <label for="mobile" class="form-label">Mobile</label> -->
                                                                        <div class="input-group">
                                                                                <div class="input-group-text"><i class="ri-smartphone-line"></i></div>
                                                                                <input type="number" class="form-control" id="mobile" value="{{ $manager['mobile'] }}" placeholder="9X XXX XXXXXXX" required>
                                                                                <div class="input-group-text">Mobile</div>
                                                                            </div>
                                                                    </div>
                                                                    <div class="col-xl-6">
                                                                        <!-- <label for="phone" class="form-label">Whatsapp</label> -->
                                                                        <div class="input-group">
                                                                                <div class="input-group-text"><i class="ri-whatsapp-line"></i></div>
                                                                                <input type="number" class="form-control" id="phone" value="{{ $manager['phone'] }}" placeholder="9X XXX XXXXXXX" required>
                                                                                <div class="input-group-text">Whatsapp</div>
                                                                                
                                                                            </div>
                                                                    </div>
                                                                    <div class="col-xl-6">
                                                                        <!-- <label for="phone" class="form-label">Whatsapp</label> -->
                                                                        <div class="input-group">
                                                                                <div class="input-group-text"><i class="ri-mail-line"></i></div>
                                                                                <input type="text" class="form-control" id="email" value="{{ $manager['email'] }}" placeholder="abc@gmail.com" required>
                                                                                <div class="input-group-text">Email</div>
                                                                                
                                                                            </div>
                                                                    </div>
                                                                     <div class="col-xl-6">
                                                                        <!-- <label for="phone" class="form-label">Whatsapp</label> -->
                                                                        <div class="input-group">
                                                                                <div class="input-group-text"><i class="ri-mail-line"></i></div>
                                                                                <input type="text" class="form-control" id="cnic" value="{{ $manager['cnic'] }}" placeholder="Type national id card #" required>
                                                                                <div class="input-group-text">ID Card</div>
                                                                                
                                                                            </div>
                                                                    </div>
                                                                    <div class="col-xl-6">
                                                                                <!-- <label for="phone" class="form-label">Whatsapp</label> -->
                                                                                <div class="input-group">
                                                                                        <input type="text" class="form-control" id="ref_id" value="{{ $manager['ref_id'] }}">
                                                                                        <div class="input-group-text">Ref. ID</div>
                                                                                        
                                                                                    </div>
                                                                            </div>
                                                                    <div class="col-xl-6">
                                                                                <!-- <label for="phone" class="form-label">Whatsapp</label> -->
                                                                                <div class="input-group">
                                                                                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($manager['created_at'])->format('d F, Y h:i A') }}">
                                                                                        <div class="input-group-text">Created at</div>
                                                                                        
                                                                                    </div>
                                                                            </div>
                                                                     @php
                                                                            $apiUrll = config('app.api_base_url');
                                                                        @endphp
                                                                        
                                                                         @if ($apiUrll === 'https://primeapi.smartispsolutions.net/api')
                                                                        
                                                                           
                                                                            <div class="col-xl-6">
                                                                                <div class="input-group">
                                                                                    <select id="cty_id" class="form-control">
                                                                                        <option value="{{ $manager['cty_id']['cty_id'] ?? '' }}">{{ $manager['cty_id']['name'] ?? 'Not Set' }}</option>

                                                                                        @if(is_array($city) && count($city) > 0)
                                                                                                @foreach($city as $item)
                                                                                                    <option value="{{ $item['cty_id'] }}">{{ $item['name'] }}</option>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <p>No city available.</p>
                                                                                            @endif
                                                                                    </select>
                                                                                    <div class="input-group-text">City</div>
                                                                                     </div>
                                                                            </div>
                                                                        @endif
                                                                        
                                                                        @if ($apiUrll === 'https://rdsapi.smartispsolutions.net/api')
                                                                        
                                                                           
                                                                            <div class="col-xl-6">
                                                                                <div class="input-group">
                                                                                    <select id="cty_id" class="form-control">
                                                                                        <option value="{{ $manager['cty_id']['cty_id'] ?? '' }}">{{ $manager['cty_id']['name'] ?? 'Not Set' }}</option>

                                                                                        @if(is_array($city) && count($city) > 0)
                                                                                                @foreach($city as $item)
                                                                                                    <option value="{{ $item['cty_id'] }}">{{ $item['name'] }}</option>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <p>No city available.</p>
                                                                                            @endif
                                                                                    </select>
                                                                                    <div class="input-group-text">City</div>
                                                                                     </div>
                                                                            </div>
                                                                            <div class="col-xl-6">
                                                                                <div class="input-group">
                                                                                    <select id="aggr_id" class="form-control">
                                                                                        <option value="{{ $manager['aggr_id']['cty_id'] ?? '' }}">{{ $manager['aggr_id']['name'] ?? 'Not Set' }}</option>
                                                                                        @if(is_array($city) && count($city) > 0)
                                                                                                @foreach($city as $item)
                                                                                                    <option value="{{ $item['cty_id'] }}">{{ $item['name'] }}</option>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <p>No city available.</p>
                                                                                            @endif
                                                                                    </select>
                                                                                    <div class="input-group-text">Aggregation</div>
                                                                                     </div>
                                                                            </div>
                                                                            <div class="col-xl-6">
                                                                                <div class="input-group">
                                                                                    <select id="dplc_id" class="form-control">
                                                                                        <option value="{{ $manager['dplc_id']['id'] ?? '' }}">{{ $manager['dplc_id']['dplc_name'] ?? 'Not Set' }}</option>
                                                                                        @if(is_array($dplc) && count($dplc) > 0)
                                                                                                @foreach($dplc as $item)
                                                                                                    <option value="{{ $item['id'] }}">{{ $item['dplc_name'] }}</option>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <p>No dplc available.</p>
                                                                                            @endif
                                                                                    </select>
                                                                                    <div class="input-group-text">DPLC</div>
                                                                                     </div>
                                                                            </div>
                                                                        @endif
                                                                   
                                                                  
                                                                    <div class="col-xl-12">
                                                                        <label for="job-description" class="form-label">Description :</label>
                                                                        <textarea class="form-control" id="remarks" rows="2">{{ $manager['remarks'] }}</textarea>
                                                                    </div>
                                                                    
                                                                </div>
                                                            </div>
                                                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_mng_edit']) && $hrm_perm['perm_mng_edit'] == 1))
                                                            <div class="card-footer text-end pt-0">
                                                                            <button type="submit" id="submitBtn" href="javascript:void(0);" class="btn btn-primary btn-wave waves-effect waves-light" style="width:100%;">
                                                                                Update
                                                                            </button>
                                                                            <button class="btn btn-primary-light loadingBtn" style="display:none;" type="button" disabled="" style="width:100%;">
                                                                                <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                                                Loading...
                                                                            </button>
                                                            </div>
                                                            @else
                                                            <div class="card-footer text-end pt-0">
                                                                <button class="btn btn-secondary" disabled style="width:100%;">No Permission to Update</button>
                                                            </div>
                                                            @endif
                                                            </form>
                                                </div>
                                                <div class="tab-pane text-muted" id="addons"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="addons_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Addon Name</th>
                                                                    <th>Price</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="service"
                                                    role="tabpanel" style="border: 0;">
                                                    @if ((int) $roles_id === 2 && (int) $manager['roles_id'] === 3)
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <label class="form-label">Unused Services</label>
                                                                <select id="serviceDropdown" id="srvid" class="form-select">
                                                                    <option value="">Select Service</option>
                                                                </select>
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="form-label">Set Commission</label>
                                                            <input type="number" class="form-control" id="commission_amount" value="0">
                                                            <input type="hidden" id="userid" value="{{ $manager['user_id'] }}">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Action</label>
                                                           <button class="btn btn-primary btn-wave waves-effect waves-light assign" style="width: 100%;">Assign</button>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    
                                                    <div class="table-responsive mt-3">
                                                        <table id="service_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Service</th>
                                                                    @if ($manager['roles_id'] == 3)
                                                                        <th>A.Price</th>
                                                                    @elseif ($manager['roles_id'] == 4)
                                                                        <th>F.Price</th>
                                                                    @elseif ($manager['roles_id'] == 5)
                                                                        <th>D.Price</th>
                                                                    @elseif ($manager['roles_id'] == 6)
                                                                        <th>SD.Price</th>
                                                                    @endif
                                                                    <th>Commission</th>
                                                                    @if ($manager['roles_id'] == 3)
                                                                        <th>F.Price</th>
                                                                    @elseif ($manager['roles_id'] == 4)
                                                                        <th>D.Price</th>
                                                                    @elseif ($manager['roles_id'] == 5)
                                                                        <th>SD.Price</th>
                                                                    @elseif ($manager['roles_id'] == 6)
                                                                        <th>JD.Price</th>
                                                                    @endif
                                                                    <th>T.Users</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                  
                                                </div>
                        @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_mng_topup']) && $hrm_perm['perm_mng_topup'] == 1))
                                                <div class="tab-pane text-muted" id="recharge"
                                                    role="tabpanel" style="padding:5px;">
                                                    <div class="col-xl-12 tran_card_success" style="display:none;height: 50vh;justify-content: center;
                                                                align-items: center;flex-direction: column;">

                                                       <div class="mb-3">
                                                           <span class="avatar avatar-md avatar-rounded bg-success" style="width: 5rem;height: 5rem;">
                                                              <i class='bx bx-check' style="    color:rgb(255, 255, 255);font-size: 30px;"></i>
                                                            </span>
                                                        </div>
                                                       <div style="text-align:center;cursor: pointer;" onclick="location.reload();"><h5>Transaction Successful.</h5><br><i class='bx bx-refresh'></i> Click for Refresh your page.</div>
                                                        
                                                    </div>
                                                    <div class="col-xl-12 tran_card" style="display:none;height: 50vh;justify-content: center;
                                                                align-items: center;flex-direction: column;">

                                                       <div class="mb-3">
                                                           <span class="avatar avatar-md avatar-rounded bg-warning" style="width: 5rem;height: 5rem;">
                                                              <i class='bx bx-loader bx-spin' style="    color:rgb(255, 255, 255);font-size: 30px;"></i>
                                                            </span>
                                                        </div>
                                                       <div>Transaction Processing...</div>
                                                        
                                                    </div>
                                                    <div class="col-xl-12 recharge_card">
                                                    <div class="card custom-card">
                                                        <!-- <div class="card-header d-md-flex d-block">
                                                            <div class="h5 mb-0 d-sm-flex d-bllock align-items-center">
                                                                <div class="avatar avatar-sm">
                                                                    <img src="{{asset('build/assets/images/brand-logos/toggle-logo.png')}}" alt="">
                                                                </div>
                                                                <div class="ms-sm-2 ms-0 mt-sm-0 mt-2">
                                                                    <div class="h6 fw-semibold mb-0">SHOPPING INVOICE : <span class="text-primary">#8140-2099</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="ms-auto mt-md-0 mt-2">
                                                                <button class="btn btn-sm btn-secondary me-1" onclick="javascript:window.print();">Print<i class="ri-printer-line ms-1 align-middle d-inline-block"></i></button>
                                                                <button class="btn btn-sm btn-primary">Save As PDF<i class="ri-file-pdf-line ms-1 align-middle d-inline-block"></i></button>
                                                            </div>
                                                        </div> -->
                                                        <div class="card-body">
                                                            <div class="row gy-3">
                                                                <!-- <div class="col-xl-12">
                                                                    <div class="row">
                                                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                                                            <p class="text-muted mb-2">
                                                                                Billing From :
                                                                            </p>
                                                                            <p class="fw-bold mb-1">
                                                                                SPRUKO TECHNOLOGIES
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                Mig-1-11,Manroe street
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                Georgetown,Washington D.C,USA,200071
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                sprukotrust.ynex@gmail.com
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                (555) 555-1234
                                                                            </p>
                                                                            <p class="text-muted">For more information check for <a href="javascript:void(0);" class="text-primary fw-semibold"><u>GSTIN</u></a> Details.</p>
                                                                        </div>
                                                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 ms-auto mt-sm-0 mt-3">
                                                                            <p class="text-muted mb-2">
                                                                                Billing To :
                                                                            </p>
                                                                            <p class="fw-bold mb-1">
                                                                                Json Taylor
                                                                            </p>
                                                                            <p class="text-muted mb-1">
                                                                                Lig-22-1,20 Covington Place
                                                                            </p>
                                                                            <p class="text-muted mb-1">
                                                                                New Castle,de, United States,19320
                                                                            </p>
                                                                            <p class="text-muted mb-1">
                                                                                jsontaylor2134@gmail.com
                                                                            </p>
                                                                            <p class="text-muted">
                                                                                +1 202-918-2132
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div> -->
                                                                <div class="col-xl-12"> <div class="alert-container"></div></div>
                                                                <div class="col-xl-3">
                                                                    
                                                                    <p class="fw-semibold text-muted mb-1">Transaction ID :</p>
                                                                    <p class="fs-15 mb-1">#@php
    $tranID = bin2hex(random_bytes(6));
@endphp

{{ $tranID }}</p>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <p class="fw-semibold text-muted mb-1">Date :</p>
                                                                    <p class="fs-15 mb-1">{{ $currentDateTime->format('d,M Y') }}</p>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <p class="fw-semibold text-muted mb-1">Sender :</p>
                                                                    <p class="fs-15 mb-1">{{ $user_name }}</p>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <p class="fw-semibold text-muted mb-1">Receiver :</p>
                                                                    <p class="fs-16 mb-1 fw-semibold">{{ $manager['managername'] }}</p>
                                                                </div>
                                                                <div class="col-xl-12">
                                                                    <div class="table-responsive">
                                                                        <table class="table nowrap text-nowrap border mt-4">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Type</th>
                                                                                    <th>Remarks</th>
                                                                                    <th>Payment Type</th>
                                                                                    <th>Amount</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>
                                                                                        <div class="fw-semibold">
                                                                                            TOPUP
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="text-muted">
                                                                                            <input type="text" class="form-control" id="topup_remarks" placeholder="Type Remarks.." required>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="product-quantity-container">
                                                                                        <select class="form-control" name="payment_type" id="payment_type">
                                                                                                <option value="" selected disabled>Select Type..</option>
                                                                                                <option>Cash</option>
                                                                                                <option>Online Transfer</option>
                                                                                                <option>Cheque</option>
                                                                                            </select>
                                                                                    </td>
                                                                                    <td>
                                                                                       <input type="number" class="form-control" id="topup_amount" placeholder="0.00" required>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr id="topup_proof_row" style="display:none;">
                                                                                    <td colspan="4">
                                                                                        <label class="form-label mb-1">Payment Proof <span class="text-danger">*</span></label>
                                                                                        <input type="file" class="form-control" id="topup_proof" accept="image/jpeg,image/png,image/webp">
                                                                                        <small class="text-muted">Required for Online Transfer and Cheque.</small>
                                                                                    </td>
                                                                                </tr>
                                                                              
                                                                                <tr>
                                                                                    <td colspan="2"></td>
                                                                                    <td colspan="2">
                                                                                        <table class="table table-sm text-nowrap mb-0 table-borderless">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <th scope="row">
                                                                                                        <p class="mb-0 fs-14">Total :</p>
                                                                                                    </th>
                                                                                                    <td>
                                                                                                        <p class="mb-0 fw-semibold fs-16 text-success topup_amount_total">0.00</p>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <!-- <div class="col-xl-12">
                                                                    <div>
                                                                        <label for="invoice-note" class="form-label">Note:</label>
                                                                        <textarea class="form-control form-control-light" id="invoice-note" rows="3">Once the invoice has been verified by the accounts payable team and recorded, the only task left is to send it for approval before releasing the payment</textarea>
                                                                    </div>
                                                                </div> -->
                                                            </div>
                                                        </div>
                                                        <div class="card-footer text-end">
                                                            <button class="btn btn-success topup_send" data-sender="{{ $user_id }}" data-receiver="{{ $manager['user_id'] }}" data-tranId="{{$tranID}}">Topup Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                    
                                                    
                                                </div>
                                                   @else
                                                <div class="tab-pane text-muted" id="recharge"
                                                    role="tabpanel" style="border: 0;">
                                                    <div class="alert alert-info">You don't have permission to access this tab.</div>
                                                </div>                         
                                                @endif
                                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_mng_topup_rev']) && $hrm_perm['perm_mng_topup_rev'] == 1))
                                                <div class="tab-pane text-muted" id="reverse_recharge"
                                                    role="tabpanel" style="padding:5px;">
                                                    <div class="col-xl-12 tran_card_success" style="display:none;height: 50vh;justify-content: center;
                                                                align-items: center;flex-direction: column;">

                                                       <div class="mb-3">
                                                           <span class="avatar avatar-md avatar-rounded bg-success" style="width: 5rem;height: 5rem;">
                                                              <i class='bx bx-check' style="    color:rgb(255, 255, 255);font-size: 30px;"></i>
                                                            </span>
                                                        </div>
                                                       <div style="text-align:center;cursor: pointer;" onclick="location.reload();"><h5>Transaction Successful.</h5><br><i class='bx bx-refresh'></i> Click for Refresh your page.</div>
                                                        
                                                    </div>
                                                    <div class="col-xl-12 tran_card" style="display:none;height: 50vh;justify-content: center;
                                                                align-items: center;flex-direction: column;">

                                                       <div class="mb-3">
                                                           <span class="avatar avatar-md avatar-rounded bg-warning" style="width: 5rem;height: 5rem;">
                                                              <i class='bx bx-loader bx-spin' style="    color:rgb(255, 255, 255);font-size: 30px;"></i>
                                                            </span>
                                                        </div>
                                                       <div>Transaction Processing...</div>
                                                        
                                                    </div>
                                                    <div class="col-xl-12 recharge_card">
                                                    <div class="card custom-card">
                                                        <!-- <div class="card-header d-md-flex d-block">
                                                            <div class="h5 mb-0 d-sm-flex d-bllock align-items-center">
                                                                <div class="avatar avatar-sm">
                                                                    <img src="{{asset('build/assets/images/brand-logos/toggle-logo.png')}}" alt="">
                                                                </div>
                                                                <div class="ms-sm-2 ms-0 mt-sm-0 mt-2">
                                                                    <div class="h6 fw-semibold mb-0">SHOPPING INVOICE : <span class="text-primary">#8140-2099</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="ms-auto mt-md-0 mt-2">
                                                                <button class="btn btn-sm btn-secondary me-1" onclick="javascript:window.print();">Print<i class="ri-printer-line ms-1 align-middle d-inline-block"></i></button>
                                                                <button class="btn btn-sm btn-primary">Save As PDF<i class="ri-file-pdf-line ms-1 align-middle d-inline-block"></i></button>
                                                            </div>
                                                        </div> -->
                                                        <div class="card-body">
                                                            <div class="row gy-3" style="background-color: #ffd5d58f;
    border-radius: 10px;">
                                                                <!-- <div class="col-xl-12">
                                                                    <div class="row">
                                                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                                                            <p class="text-muted mb-2">
                                                                                Billing From :
                                                                            </p>
                                                                            <p class="fw-bold mb-1">
                                                                                SPRUKO TECHNOLOGIES
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                Mig-1-11,Manroe street
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                Georgetown,Washington D.C,USA,200071
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                sprukotrust.ynex@gmail.com
                                                                            </p>
                                                                            <p class="mb-1 text-muted">
                                                                                (555) 555-1234
                                                                            </p>
                                                                            <p class="text-muted">For more information check for <a href="javascript:void(0);" class="text-primary fw-semibold"><u>GSTIN</u></a> Details.</p>
                                                                        </div>
                                                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 ms-auto mt-sm-0 mt-3">
                                                                            <p class="text-muted mb-2">
                                                                                Billing To :
                                                                            </p>
                                                                            <p class="fw-bold mb-1">
                                                                                Json Taylor
                                                                            </p>
                                                                            <p class="text-muted mb-1">
                                                                                Lig-22-1,20 Covington Place
                                                                            </p>
                                                                            <p class="text-muted mb-1">
                                                                                New Castle,de, United States,19320
                                                                            </p>
                                                                            <p class="text-muted mb-1">
                                                                                jsontaylor2134@gmail.com
                                                                            </p>
                                                                            <p class="text-muted">
                                                                                +1 202-918-2132
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div> -->
                                                                <div class="col-xl-12"> <div class="alert-container"></div></div>
                                                                <div class="col-xl-3">
                                                                    
                                                                    <p class="fw-semibold text-muted mb-1">Transaction ID :</p>
                                                                    <p class="fs-15 mb-1">#@php
    $tranID = bin2hex(random_bytes(6));
@endphp

{{ $tranID }}</p>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <p class="fw-semibold text-muted mb-1">Date :</p>
                                                                    <p class="fs-15 mb-1">{{ $currentDateTime->format('d,M Y') }}</p>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <p class="fw-semibold text-muted mb-1">Action By :</p>
                                                                    <p class="fs-15 mb-1">{{ $user_name }}</p>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <p class="fw-semibold text-muted mb-1">Reverse From :</p>
                                                                    <p class="fs-16 mb-1 fw-semibold">{{ $manager['managername'] }}</p>
                                                                </div>
                                                                <div class="col-xl-12">
                                                                    <div class="table-responsive">
                                                                        <table class="table nowrap text-nowrap border mt-4">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Type</th>
                                                                                    <th>Remarks</th>
                                                                                    <th>Amount</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>
                                                                                        <div class="fw-semibold">
                                                                                            REVERSE TOPUP
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="text-muted">
                                                                                            <input type="text" class="form-control" id="refund_remarks" placeholder="Type Remarks.." required>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                       <input type="number" class="form-control" id="refund_amount" placeholder="0.00" required>
                                                                                    </td>
                                                                                </tr>
                                                                              
                                                                                <tr>
                                                                                    <td colspan="2"></td>
                                                                                    <td colspan="2">
                                                                                        <table class="table table-sm text-nowrap mb-0 table-borderless">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <th scope="row">
                                                                                                        <p class="mb-0 fs-14">Total :</p>
                                                                                                    </th>
                                                                                                    <td>
                                                                                                        <p class="mb-0 fw-semibold fs-16 text-success topup_amount_total">0.00</p>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                <!-- <div class="col-xl-12">
                                                                    <div>
                                                                        <label for="invoice-note" class="form-label">Note:</label>
                                                                        <textarea class="form-control form-control-light" id="invoice-note" rows="3">Once the invoice has been verified by the accounts payable team and recorded, the only task left is to send it for approval before releasing the payment</textarea>
                                                                    </div>
                                                                </div> -->
                                                            </div>
                                                        </div>
                                                        <div class="card-footer text-end">
                                                            <button class="btn btn-danger topup_reverse" data-sender="{{ $manager['user_id'] }}" data-receiver="{{ $user_id }}" data-tranId="{{$tranID}}">Reverse Topup Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                    
                                                    
                                                </div>
                                                @else
                                                <div class="tab-pane text-muted" id="reverse_recharge"
                                                    role="tabpanel" style="padding:5px;">
                                                    <div class="alert alert-info">You don't have permission to access this tab.</div>
                                                </div>
                                                @endif
                                                <div class="tab-pane text-muted" id="managerledger"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="managerledger_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>TranID</th>
                                                                    <th>DateTime</th>
                                                                    <th>Particular</th>
                                                                    <th>Debit</th>
                                                                    <th>Credit</th>
                                                                    <th>Balance</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>

                                                <div class="tab-pane text-muted" id="commission_report"
                                                    role="tabpanel" style="padding:5px;">
                                                    <p class="text-muted mb-2" id="mgr_comm_from">Commission earned from downline</p>
                                                    <div class="row">
                                                        <div class="col-xl-3 col-md-6">
                                                            <div class="card custom-card overflow-hidden">
                                                                <div class="card-body" style="padding:1rem;">
                                                                    <p class="text-muted mb-0">Earned</p>
                                                                    <h4 id="mgr_comm_earned" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-3 col-md-6">
                                                            <div class="card custom-card overflow-hidden">
                                                                <div class="card-body" style="padding:1rem;">
                                                                    <p class="text-muted mb-0">Isolated</p>
                                                                    <h4 id="mgr_comm_isolated" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-3 col-md-6">
                                                            <div class="card custom-card overflow-hidden">
                                                                <div class="card-body" style="padding:1rem;">
                                                                    <p class="text-muted mb-0">Pending</p>
                                                                    <h4 id="mgr_comm_pending" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-3 col-md-6">
                                                            <div class="card custom-card overflow-hidden">
                                                                <div class="card-body" style="padding:1rem;">
                                                                    <p class="text-muted mb-0">Received</p>
                                                                    <h4 id="mgr_comm_received" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <form id="mgr_comm_form" class="row g-2 align-items-end mb-3">
                                                        <div class="col-md-3">
                                                            <label class="form-label mb-1">Start Date</label>
                                                            <input type="date" class="form-control" id="mgr_comm_sd" value="{{ date('Y-m-01') }}">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label mb-1">End Date</label>
                                                            <input type="date" class="form-control" id="mgr_comm_ed" value="{{ date('Y-m-d') }}">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label mb-1">Type</label>
                                                            <select class="form-control" id="mgr_comm_status">
                                                                <option value="0">All</option>
                                                                <option value="1">Received</option>
                                                                <option value="2">Pending</option>
                                                                <option value="3">Isolate</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button type="submit" class="btn btn-primary" id="mgr_comm_submit">Submit</button>
                                                        </div>
                                                    </form>
                                                    <div class="table-responsive">
                                                        <table id="mgr_comm_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Username</th>
                                                                    <th>Type</th>
                                                                    <th>Owner</th>
                                                                    <th>Date</th>
                                                                    <th>TranID</th>
                                                                    <th>Commission</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                
                                                
                                                <div class="tab-pane text-muted" id="ledger"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="ledger_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>TranID</th>
                                                                    <th>DateTime</th>
                                                                    <th>Particular</th>
                                                                    <th>Type</th>
                                                                    <th>Debit</th>
                                                                    <th>Credit</th>
                                                                    <th>Balance</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="subscriber"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="subscriber_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Username</th>
                                                                    <th>Sync</th>
                                                                    <th>Address</th>
                                                                    <th>Mobile</th>
                                                                    <th>Service</th>
                                                                    <th>Expiration</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="invoice"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="invoice_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>TranID</th>
                                                                    <th>DateTime</th>
                                                                    <th>Type</th>
                                                                    <th>Payment Type</th>
                                                                    <th>Amount</th>
                                                                    <th>Remarks</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="session"
                                                    role="tabpanel"  style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="session_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Start</th>
                                                                    <th>End</th>
                                                                    <th>Duration</th>
                                                                    <th>Download</th>
                                                                    <th>Upload</th>
                                                                    <th>IP</th>
                                                                    <th>Nas</th>
                                                                    <th>Mac</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                                
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="auth_logs"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="auth_logs_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Auth Date</th>
                                                                    <th>Pass</th>
                                                                    <th>Reply</th>
                                                                    <th>Reason</th>
                                                                    <th>Nas</th>
                                                                    <th>Mac</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                
                                                <div class="tab-pane text-muted" id="activity"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="activity_table" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Date</th>
                                                                    <th>Activiy</th>
                                                                    <th>Action By</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                 <div class="tab-pane text-muted" id="vlan_tab"
                                                    role="tabpanel" style="border: 0;">
                                                    <form id="subscriber_vlan_form" method="POST">
                                                            <div class="card-body" style="padding:0;">
                                                            <div class="alert-container"></div>
                                                                <div class="row gy-4 mb-4">
                                                              
                                                                   
                                                                   <div class="col-xl-12">
                                                                                <div class="input-group">
                                                                                    <input type="text" class="form-control" id="vlan" value="{{ $manager['vlan'] }}" placeholder="Leave blank for disable.  Example 401, 402, 403">
                                                                                    <div class="input-group-text">VLAN ALLOWED</div>
                                                                                     </div>
                                                                            </div>
                                                                  
                                                                    
                                                                </div>
                                                            </div>
                                                           @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_mng_vlan_rst_edit']) && $hrm_perm['perm_mng_vlan_rst_edit'] == 1))
                                                            <div class="card-footer text-end pt-0">
                                                                            <button type="submit" id="submitvlanBtn" href="javascript:void(0);" class="btn btn-primary btn-wave waves-effect waves-light" style="width:100%;">
                                                                                Update
                                                                            </button>
                                                                            <button class="btn btn-primary-light loadingBtn" style="display:none;" type="button" disabled="" style="width:100%;">
                                                                                <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                                                Loading...
                                                                            </button>
                                                            </div>
                                                            @else
                                                            <div class="card-footer text-end pt-0">
                                                                <button type="button" class="btn btn-primary btn-wave waves-effect waves-light" style="width:100%;" disabled>
                                                                    You don't have permission to update VLAN.
                                                                </button>
                                                            </div>
                                                            @endif
                                                            </form>
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="permission"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="permission" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Add Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_addsubs" type="checkbox" role="switch" @if($permission['perm_addsubs'] == 1) checked
                                                                    @endif>
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Add Manager</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_addmanager" type="checkbox" role="switch" @if($permission['perm_addmanager'] == 1) checked
                                                                    @endif>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Update Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_updateSubscriber" type="checkbox" role="switch" @if($permission['perm_updateSubscriber'] == 1) checked
                                                                    @endif>
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Recharge Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_CardRecharge" type="checkbox" role="switch" @if($permission['perm_CardRecharge'] == 1) checked
                                                                    @endif>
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
                                                                                <label for="edit_AddDaysMax" class="mb-0 text-muted" style="font-size:12px;">Max</label>
                                                                                <select id="edit_AddDaysMax" class="form-select form-select-sm" style="width:72px;" title="Maximum days this manager can add">
                                                                                    @for ($i = 1; $i <= 30; $i++)
                                                                                        <option value="{{ $i }}" {{ (int) ($permission['add_days_max'] ?? 30) === $i ? 'selected' : '' }}>{{ $i }}</option>
                                                                                    @endfor
                                                                                </select>
                                                                                <div class="form-check form-switch mb-0">
                                                                                    <input class="form-check-input" id="edit_AddDays" type="checkbox" role="switch" @if($permission['perm_AddDays'] == 1) checked
                                                                    @endif>
                                                                                </div>
                                                                                <label for="edit_AddDaysExpired" class="mb-0 text-muted" style="font-size:12px;" title="Allow Add Days on expired accounts">Expired</label>
                                                                                <div class="form-check form-switch mb-0">
                                                                                    <input class="form-check-input" id="edit_AddDaysExpired" type="checkbox" role="switch" title="Allow Add Days on expired accounts" @if(($permission['perm_AddDaysExpired'] ?? 0) == 1) checked @endif>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Edit Expire</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_expire" type="checkbox" role="switch" @if($permission['perm_ExpireEdit'] == 1) checked
                                                                    @endif>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Expire Service Change</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_expireservicechng" type="checkbox" role="switch" @if($permission['perm_ExpireServiceChng'] == 1) checked
                                                                    @endif>
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Active Service Change</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_service" type="checkbox" role="switch" @if($permission['perm_RolesEdit'] == 1) checked
                                                                    @endif>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    
                                                                </tr>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Topup Reverse</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_revtopupchng" type="checkbox" role="switch" @if($permission['perm_revtopup'] == 1) checked
                                                                                         @endif>
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                </tr>
                                                                @if ((int) ($manager['roles_id'] ?? 0) === 3)
                                                                <tr>
                                                                    <th>
                                                                          <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Make Junior Dealer</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_create_junior" type="checkbox" role="switch" @if(($permission['perm_create_junior'] ?? 0) == 1) checked
                                                                                         @endif>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="small text-muted">Sub-dealers under this franchise can create junior dealers only when this is on.</div>
                                                                    </th>
                                                                </tr>
                                                                @endif
                                                                @if (in_array((int) ($manager['roles_id'] ?? 0), [3, 4, 5, 6], true))
                                                                <tr>
                                                                    <th>
                                                                          <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Copy &amp; Excel</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_copy_excel" type="checkbox" role="switch" @if(($permission['perm_copy_excel'] ?? 0) == 1) checked
                                                                                         @endif>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="small text-muted">Subscriber list Copy and Excel buttons. Off until this is enabled.</div>
                                                                    </th>
                                                                </tr>
                                                                @endif
                                                                <tr>
                                                                    <th>
                                                                          <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Import Subscriber</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_importchng" type="checkbox" role="switch" @if(($permission['perm_import'] ?? 0) == 1) checked
                                                                                         @endif>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                          <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Skip Commission Isolate</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="edit_skip_commission_isolate" type="checkbox" role="switch" @if(($permission['perm_skip_commission_isolate'] ?? 0) == 1) checked
                                                                                         @endif>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </th>
                                                                    
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                                <div class="tab-pane text-muted" id="payment_type_tab"
                                                    role="tabpanel" style="padding:5px;">
                                                    <form id="manager_package_type_form" method="POST">
                                                  
                                                        <div class="row p-3">
                                                            <div class="col-6" style="border: 1px solid #80808017;
    padding: 10px;
    border-radius: 5px;">
                                                                <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label style="font-weight: 600;
    font-size: .85rem;color: black;">Custom Package Type</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <select class="form-select-sm" data-trigger name="update_custom_recharge_type" id="update_custom_recharge_type">
                                                                                    <option value="{{ $manager['custom_recharge'] }}" selected>
                                                                                            @if ($manager['custom_recharge'] == 0)
                                                                                                Disable
                                                                                            @elseif ($manager['custom_recharge'] == 1)
                                                                                                Enable
                                                                                            @endif
                                                                                        </option>
                                                                                    <option value="1">Enable</option>
                                                                                    <option value="0">Disable</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                            </div>
                                                            <div class="col-6" style="border: 1px solid #80808017;
    padding: 10px;
    border-radius: 5px;">
                                                            </div>
                                                            <div class="col-6 p-3" style="border: 1px solid #80808017;
    padding: 10px;
    border-radius: 5px;">
                                                                <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label style="font-weight: 600;
    font-size: .85rem;color: black;">Package Type</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <select class="form-select-sm" data-trigger name="update_recharge_type" id="update_recharge_type">
                                                                                    <option value="{{ $manager['recharge_type'] }}" selected>
                                                                                            @if ($manager['recharge_type'] == 0)
                                                                                                Add Month (Fix Price)
                                                                                            @elseif ($manager['recharge_type'] == 1)
                                                                                                Add Days (Fix Price)
                                                                                            @elseif ($manager['recharge_type'] == 2)
                                                                                                Add Month (Per Day Price)
                                                                                            @elseif ($manager['recharge_type'] == 4)
                                                                                                  Billing Cycle (Fix Date) 
                                                                                            @endif
                                                                                        </option>
                                                                                    <option value="0">Add Month (Fix Price)</option>
                                                                                    <option value="1">Add Days (Fix Price)</option>
                                                                                    <option value="2">Add Month (Per Day Price)</option>
                                                                                    <option value="4">Billing Cycle (Fix Date)</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                            </div>
                                                            <div class="col-6 p-3" style="border: 1px solid #80808017;
    padding: 10px;
    border-radius: 5px;">
                                                                <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label style="font-weight: 600;
    font-size: .85rem;color: black;">Qty.</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input name="update_qty" id="update_qty" type="number" class="form-control" value="{{$manager['qty']}}" />
                                                                            </div>
                                                                        </div>
                                                            </div>
                                                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_mng_cst_pck_edit']) && $hrm_perm['perm_mng_cst_pck_edit'] == 1))
                                                            <div class="col-12" style="padding-top:10px;">
                                                                <button type="submit" id="submitpackagetypeBtn" href="javascript:void(0);" class="btn btn-primary btn-wave waves-effect waves-light" style="width:100%;">
                                                                                Update
                                                                            </button>
                                                                            <button class="btn btn-primary-light loadingBtn" style="display:none;" type="button" disabled="" style="width:100%;">
                                                                                <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                                                Loading...
                                                                            </button>
                                                            </div>

                                                            @else
                                                            <div class="col-12" style="padding-top:10px;">
                                                                <button type="button" class="btn btn-primary btn-wave waves-effect waves-light" style="width:100%;" disabled>
                                                                    You don't have permission to update package type.
                                                                </button>
                                                                        </div>
                                                            @endif
                                                        </div>
                                                  
                                                    </form>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    <!-- Start::row -->
               
                        
                        
                       <div class="modal fade" id="changePassword" tabindex="-1"
                                                        aria-labelledby="changePasswordLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-sm">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title" id="changePasswordLabel">Change Password
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-text"><i class="ri-lock-password-line"></i></div>
                                                                        <input type="text" id="passwordValue" class="form-control" id="mobile" value="" min="1" required>
                                                                        
                                                                    </div>
                                                                    <div class="d-grid gap-2 mb-4">
                                                                        <button class="btn btn-primary btn-sm" id="change_password">Change</button>
                                                                        <button class="btn btn-primary-light loadingBtn" style="display:none;" type="button" disabled="">
                                                                            <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                                            Loading...
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </div>
                      <div class="modal fade" id="changeService" tabindex="-1"
                                                        aria-labelledby="changePasswordLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-sm">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title" id="changePasswordLabel">Change Service
                                                                    </h6>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <select class="form-control" data-trigger name="service" id="service">
                                                                      
                                                                    </select>
                                                                    <div class="d-grid gap-2 mb-4">
                                                                        <button class="btn btn-primary btn-sm" id="change_service">Change</button>
                                                                        <button class="btn btn-primary-light loadingBtn" style="display:none;" type="button" disabled="">
                                                                            <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                                            Loading...
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </div>
                 
               
                    <!--End::row- -->

                </div>




 <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight"
                                        aria-labelledby="offcanvasRightLabel1">
                                        <div class="offcanvas-header border-bottom border-block-end-dashed">
                                            <h5 class="offcanvas-title" id="offcanvasRightLabel1">Realtime Status
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="offcanvas-body p-0">
                                            
                                             <div id="realtime-meter-wrap">
                                             <div id="echart-gauge-basic" class="echart-charts" style="left: -70px;top:-30px;"></div>
                                             
                                             <div style="width:220px;height:auto;position: relative;top: -250px;right: -200px;"><div id="echart-gauge-basic2" class="echart-charts" style=""></div></div>
                                             </div>
                                             <div id="realtime-series-wrap" style="display:none;padding:16px 20px 0;">
                                                 <div id="echart-realtime-series" style="width:100%;height:260px;"></div>
                                             </div>
                                             
                                            <!-- <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">-->
                                            <!--    <input type="checkbox" class="btn-check" id="btncheck1">-->
                                            <!--    <label class="btn btn-outline-primary" for="btncheck1">Download</label>-->
                                            
                                            <!--    <input type="checkbox" class="btn-check" id="btncheck3">-->
                                            <!--    <label class="btn btn-outline-primary" for="btncheck3">Upload</label>-->
                                            <!--</div>-->
                                            
                                            <div class="row" id="realtime-stats-row" style="padding:20px;position: relative;top: -340px;">
                                                <div class="col-6" style="background-color: #f7f7f7; padding: 5px;border-right: 3px solid white;border-bottom: 3px solid white;">
                                                    <div class="me-5 d-flex align-items-center">
                                                        <div class="me-2">
                                                            <span class="avatar avatar-rounded bg-danger-transparent text-danger"><i class='bx bx-down-arrow-alt bx-fade-down fs-16' ></i></span>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <p class="fs-18 mb-0 text-danger fw-semibold">2.5 GB</p>
                                                            <span class="text-muted fs-11">USAGE 2.5 GB</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="background-color: #f7f7f7; padding: 5px;border-bottom: 3px solid white;">
                                                    
                                                    <div class="me-3 d-flex align-items-center">
                                                        <div class="me-2">
                                                            <span class="avatar avatar-rounded bg-success-transparent text-success"><i class='bx bx-up-arrow-alt bx-fade-up fs-16' ></i></span>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <p class="fs-18 mb-0 text-success fw-semibold">50 MB</p>
                                                            <span class="text-muted fs-11">USAGE 2.5 GB</span>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                         
                                                
                                                <div class="col-6" style="background-color: #f7f7f7; padding: 5px;border-right: 3px solid white;border-bottom: 3px solid white;">
                                                     <div class="me-3 d-flex align-items-center">
                                                        <div class="me-2">
                                                            <span class="avatar avatar-rounded bg-secondary-transparent text-secondary"><i class='bx bx-timer bx-flashing fs-16' ></i></span>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <p class="fs-13 mb-0 fw-semibold" id="time-difference2"></p>
                                                            <span class="text-muted fs-12">START BEFORE</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="background-color: #f7f7f7; padding: 5px;border-bottom: 3px solid white;">
                                                     <div class="me-3 d-flex align-items-center">
                                                        <div class="me-2">
                                                            <span class="avatar avatar-rounded bg-secondary-transparent text-secondary"><i class='bx bx-purchase-tag-alt fs-16'></i></span>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <p class="fs-13 mb-0 fw-semibold">15 Mbps</p>
                                                            <span class="text-muted fs-12">SERVICE</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="background-color: #f7f7f7; padding: 5px;border-right: 3px solid white; border-bottom: 3px solid white;">
                                                    <div class="me-5 d-flex align-items-center">
                                                        <div class="me-2">
                                                            <span class="avatar avatar-rounded bg-primary-transparent text-primary"><i class='bx bx-globe fs-16' ></i></span>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <p class="fs-13 mb-0 text-primary fw-semibold">192.168.1.3</p>
                                                            <span class="text-muted fs-12">IP ADDRESS</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6" style="background-color: #f7f7f7; padding: 5px;border-bottom: 3px solid white;">
                                                     <div class="me-3 d-flex align-items-center">
                                                        <div class="me-2">
                                                            <span class="avatar avatar-rounded bg-primary-transparent text-primary"><i class='fe fe-airplay fs-16'></i></span>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <p class="fs-13 mb-0 text-primary fw-semibold">df:df:se:er:rr</p>
                                                            <span class="text-muted fs-12">MAC</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                            <!--<div class="row">-->
                                            <!--                        <div class="col-xl-12">-->
                                                                        
                                                                       
                                                                       
                                            <!--                                <div class="card-body" style="padding:0;">-->
                                            <!--                                    <div class="row">-->
                                            <!--                                        <div class="col-xl-6"></div>-->
                                            <!--                                        <div class="col-xl-6"></div>-->
                                            <!--                                    </div>-->
                                                                                
                                            <!--                                </div>-->
                                            <!--                        </div>-->
                                                                 
                                            <!--                    </div>-->
                                        </div>
                                    </div>

@include('radius.partials.subscriber-sync-modal')
@endsection

@section('scripts')
<!-- JQUERY JS -->
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
 <!-- ECHARTS JS -->
        <script src="{{asset('build/assets/libs/echarts/echarts.min.js')}}"></script>
        
        <!-- PRISM JS -->
        <script src="{{asset('build/assets/libs/prismjs/prism.js')}}"></script>

    <!--vite('resources/assets/js/prism-custom.js')-->
        <!-- DATE & TIME PICKER JS -->
        <script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
        
         <!-- SWEETALERTS JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
        
        
        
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
            let managers_name  = "{{ $manager['managername'] }}";
             let hrm_perm = @json($hrm_perm);
            let loginby = "{{ $user_name }}";

            $(document).on('click', '.jump', function () {
                let user = $(this).data("user");
                $.ajax({
                    url: '/jump',
                    method: 'POST',
                    data: {
                        username: user,
                        loginby: loginby,
                    },
                    success: function (response) {
                        if (response === "1") {
                            $(".loadingGif").show();
                            setTimeout(function () {
                                window.location.href = "/dashboard";
                            }, 1000);
                        } else if (response === "2") {
                            alert("Incorrect Password");
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });
        </script>
        @include('radius.partials.subscriber-sync-modal-scripts')
        <script>
$("#approveManagerBtn").on('click', function () {
    const userId = $(this).data('user-id');
    Swal.fire({
        title: "Approve manager?",
        text: "This will allow franchise/dealer to use this account.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#198754",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, approve"
    }).then((result) => {
        if (!result.isConfirmed) return;
        $('.approve_loading').show();
        $.ajax({
            url: baseUrl + '/managerapprove/' + userId,
            type: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    showToast("bg-success", "Approved", response.message || 'Manager approved');
                    setTimeout(function () { location.reload(); }, 800);
                } else {
                    showToast("bg-danger", "Approve failed", response.message || 'Unable to approve');
                }
            },
            error: function (xhr) {
                showToast("bg-danger", "Approve failed", (xhr.responseJSON && xhr.responseJSON.message) || 'Something wrong');
            },
            complete: function () {
                $('.approve_loading').hide();
            }
        });
    });
});

$("#deletePendingManagerBtn").on('click', function () {
    const userId = $(this).data('user-id');
    const managerName = $(this).data('managername');
    Swal.fire({
        title: "Delete manager?",
        text: 'Delete "' + managerName + '"? This cannot be undone.',
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete"
    }).then((result) => {
        if (!result.isConfirmed) return;
        $('.delete_pending_loading').show();
        $.ajax({
            url: baseUrl + '/managerdelete/' + userId,
            type: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    showToast("bg-success", "Deleted", response.message || 'Manager deleted');
                    setTimeout(function () { window.location.href = "{{ url('/dealer') }}"; }, 800);
                } else {
                    const reasons = Array.isArray(response.reasons) ? response.reasons.join('\n') : '';
                    showToast("bg-danger", "Delete failed", reasons || response.message || 'Unable to delete');
                }
            },
            error: function (xhr) {
                const body = xhr.responseJSON || {};
                const reasons = Array.isArray(body.reasons) ? body.reasons.join('\n') : '';
                showToast("bg-danger", "Delete failed", reasons || body.message || 'Something wrong');
            },
            complete: function () {
                $('.delete_pending_loading').hide();
            }
        });
    });
});

$('#service_table').on('click', '.alert-confirm', function() {

 if (hrm_perm && (hrm_perm.perm_mng_srv_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign services.");
                }
   
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, unassign it!"
        }).then(e => {
            if (e.isConfirmed) {
                // Perform AJAX request here

                let manager_id = $(this).data("user_id");
                let srv_id = $(this).data("srv_id");
                
                
                
                $.ajax({
                    url: baseUrl+'/unassignservicemanager/'+manager_id+'/'+srv_id, // replace with your API URL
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
                        if (response.status === "1") { // Check if status is 1
                            Swal.fire("Unassigned!", "Your service has been unassign successfully.", "success");
                             load_service(manager_id,{{ $manager['roles_id'] }});
                        } else {
                            Swal.fire("Error!", "There was an issue unassign service.", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error!", "An unexpected error occurred.", "error");
                    }
                });
            }
        });
    
});


        $("#enable_subscriber").on('change', function () {
                        $('.loadingBtn').show();
                        var subscriber_id = $('#managerid').val();
                        const isChecked = this.checked;

                            let formData;

                        if (isChecked) {
                            formData = {
                                enablemanager: 1,
                            };
                        } else {
                            formData = {
                                enablemanager: 0,
                            };
                        }

                                $.ajax({
                                url: baseUrl+'/managerenableupdate/'+subscriber_id,
                                type: 'POST',
                                data: JSON.stringify(formData),
                                contentType: 'application/json',
                                headers: {
                                    'Authorization': 'Bearer '+ encrypt,
                                    'Accept': 'application/json'
                                },
                                success: function (response) {

                                    if (response.status === 1) {
                                       showToast("bg-success","Manager Update.",response.message);
                                    }
                                    else if (response.status === 501) {
                                        showToast("bg-danger","Server error. ",response.message)
                                    }
                                    else if (response.status === 500) {
                                        showAlert(response.message,"danger");
                                    }
                                    else if (response.status === 404) {
                                        showAlert(response.message,"danger");
                                    }


                                },
                                error: function (xhr, status, error) {
                                    console.error(status);
                                    showAlert('Something Wrong!',"danger");
                                },
                                complete: function () {
                                    $('.loadingBtn').hide();
                                }
                            });
                    });

        $("#enable_maclock").on('change', function () {

        managers_name  = "{{ $manager['user_id'] }}";

       
                        // Get the current state of the checkbox
                        $('.loadingBtn').show();
                        var subscriber_id = $('#managerid').val();
                        const isChecked = this.checked;
        
                         // Declare formData outside the if-else block
                            let formData;
        
                        if (isChecked) {
                            formData = {
                                mac_lock: 1,
                            };
                        } else {
                            formData = {
                                mac_lock: 0,
                            };
                        }
                        
        
                                $.ajax({
                                url: baseUrl+'/managermacupdate/'+managers_name+'/'+formData.mac_lock,  // Replace with your API endpoint
                                type: 'GET',
                                data: JSON.stringify(formData),
                                contentType: 'application/json',
                                headers: {
                                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                    'Accept': 'application/json'
                                },
                                success: function (response) {

                                console.log(response);
                                 showToast("bg-success","Manager Update.",response.data.message);
        
                                    if (response.status === 1) {
        
                                       showToast("bg-success","Manager Update.",response.data.message);
                                        
                                        // $('#subscriber_form')[0].reset();
        
                                    }
                                    else if (response.status === 501) {
                                        //RADIUS SERVER ERROR
                                        showToast("bg-danger","Server error. ",response.message)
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
                                    $('.loadingBtn').hide();
                                }
                            });
                    });
        
                    // INSERT DATA
        $('#subscriber_form').on('submit', function (e) {
                    e.preventDefault();


            // Disable all inputs and buttons
          $('#subscriber_form input, #subscriber_form button').prop('disabled', true);
            $('#submitBtn').hide();
            $('.loadingBtn').show();

          
            // Prepare form data
            let formData = {
               
               
                firstname: $('#firstname').val(),
                token: $('#password').val(),
                lastname: $('#lastname').val(),
                address: $('#address').val(),
                mobile: $('#mobile').val(),
                phone: $('#phone').val(),
                email: $('#email').val(),
                cnic: $('#cnic').val(),
                remarks: $('#remarks').val(),
                cty_id: $('#cty_id').val(),
                dplc_id: $('#dplc_id').val(),
                aggr_id: $('#aggr_id').val(),
                ref_id: $('#ref_id').val(),
            };
            
            
         

            var manager_id = $('#user_id').val();

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/managerupdate/'+manager_id,  // Replace with your API endpoint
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
                        showToast("bg-success","Manager Updated.",response.message)
                        if (response.force_logout) {
                            setTimeout(function () {
                                window.location.href = "{{ url('logout') }}";
                            }, 1500);
                        }

                    }
                    else if (response.status === 2) {
                        // ALREADY AVALIABLE
                        showToast("bg-warning","Already Available. ",response.message)

                        // alert(response.message);
                    } 
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-danger","Server error. ",response.message)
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

                $('#subscriber_form input, #subscriber_form button').prop('disabled', false);
                $('.loadingBtn').hide();
                $('#submitBtn').show();
                 }
            });
});


 $('#subscriber_vlan_form').on('submit', function (e) {
                    e.preventDefault();

             if (hrm_perm && (hrm_perm.perm_mng_vlan_rst_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign services.");
                }


            // Disable all inputs and buttons
          $('#subscriber_vlan_form input, #subscriber_vlan_form button').prop('disabled', true);
            $('#submitvlanBtn').hide();
            $('.loadingBtn').show();

          
            // Prepare form data
            let formData = {
            
                vlan: $('#vlan').val(),
            };
            
            
         

            var manager_id = $('#user_id').val();

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/managervlanupdate/'+manager_id,  // Replace with your API endpoint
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
                        showToast("bg-success","Manager VLAN Updated.",response.message)
                        // $('#subscriber_form')[0].reset();

                    }
                    else if (response.status === 2) {
                        // ALREADY AVALIABLE
                        showToast("bg-warning","Already Available. ",response.message)

                        // alert(response.message);
                    } 
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-danger","Server error. ",response.message)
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

                $('#subscriber_vlan_form input, #subscriber_vlan_form button').prop('disabled', false);
                $('.loadingBtn').hide();
                $('#submitvlanBtn').show();
                 }
            });
});

 $('#manager_package_type_form').on('submit', function (e) {
                    e.preventDefault();

            
             if (hrm_perm && (hrm_perm.perm_mng_cst_pck_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign services.");
                }


            // Disable all inputs and buttons
          $('#manager_package_type_form input, #manager_package_type_form button').prop('disabled', true);
            $('#submitpackagetypeBtn').hide();
            $('.loadingBtn').show();

          
            // Prepare form data
            let formData = {
            
                recharge_type: $('#update_recharge_type').val(),
                qty: $('#update_qty').val(),
                custom_recharge: $('#update_custom_recharge_type').val(),
            };
            
            
         

            var manager_id = $('#user_id').val();

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/managerpackagetypeupdate/'+manager_id,  // Replace with your API endpoint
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
                        showToast("bg-success","Manager Package Type Updated.",response.message)
                        // $('#subscriber_form')[0].reset();

                    }
                    else if (response.status === 2) {
                        // ALREADY AVALIABLE
                        showToast("bg-warning","Already Available. ",response.message)

                        // alert(response.message);
                    } 
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-danger","Server error. ",response.message)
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

                $('#manager_package_type_form input, #manager_package_type_form button').prop('disabled', false);
                $('.loadingBtn').hide();
                $('#submitpackagetypeBtn').show();
                 }
            });
});


$('#service_table').on('click', '.update', function() {
     if (hrm_perm && (hrm_perm.perm_mng_srv_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to edit services.");
                }
    
    
     let manager_id = $(this).data("user_id");
     let srv_id = $(this).data("srv_id");
      let commission = $(this).data("commission");
         $('#update_modal').modal('show');
    
        $("#update_commission").val(commission);
        $("#update_srvid").val(srv_id);
        $("#update_user_id").val(manager_id);
        
        
        
    
    
    
});

$("#commission_update_form").on('submit',function(e){
     e.preventDefault();
      if (hrm_perm && (hrm_perm.perm_mng_srv_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign services.");
                }
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();
    
    
     
    
            let user_id = $('#update_user_id').val();
            
         const roles_id = '{{$roles_id}}';
        let updatename = '';
        
        switch (parseInt(roles_id)) {
            case 2:
                updatename = 'admin';
                break;
            case 3:
                updatename = 'franchise';
                break;
            case 4:
                updatename = 'dealer';
                break;
            case 5:
                updatename = 'subdealer';
                break;
            default:
                updatename = 'unknown';
        }
        
         // Prepare form data
           // Create the form data object
            let formData = {
                [updatename + 'Commission']: $('#update_commission').val(),
                srvid: $('#update_srvid').val(),
                user_id: $('#update_user_id').val(),
            };
        
            $.ajax({
                url: baseUrl+'/assignserviceupdate'+updatename,  // Replace with your API endpoint
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function (response) {
                    console.log(response.status);

                    if (response.status === "1") {
                        showToast("bg-success","Commission Updated.",response.message)
                        load_service(user_id,"{{ $manager['roles_id'] }}");
                        // $('#subscriber_form')[0].reset();

                    }
                    else if (response.status === 2) {
                        // ALREADY AVALIABLE
                        showToast("bg-warning","Already Available. ",response.message)

                        // alert(response.message);
                    } else if (response.status === 3) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-warning","Warrning. ",response.message)
                    }
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-danger","Server error. ",response.message)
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
                    
                         $('#update_modal').modal('hide');
                         $('#updateloadingBtn').hide();
                        $('#updateBtn').show();
                 }
            });
    
});


    $("#topup_amount").on('keyup',function(){
        
        let topup_amount = $('#topup_amount').val();
        $('.topup_amount_total').text(topup_amount+".00");
    })

    $("#payment_type").on('change', function(){
        if ($(this).val() && $(this).val() !== 'Cash') {
            $('#topup_proof_row').show();
        } else {
            $('#topup_proof_row').hide();
            $('#topup_proof').val('');
        }
    });
    
    $(".topup_send").on('click',function(e){
        e.preventDefault();

        let sender = $(this).attr("data-sender");
        let receiver = $(this).attr("data-receiver");
        let TranId = $(this).attr("data-tranId");
        
        let topup_remarks = $('#topup_remarks').val();
        if (!topup_remarks.trim()) {
            topup_remarks = "Topup";
        }
        let payment_type = $('#payment_type').val();
        let topup_amount = $('#topup_amount').val();
        let proofFile = ($('#topup_proof')[0] && $('#topup_proof')[0].files[0]) ? $('#topup_proof')[0].files[0] : null;
        
        
     
        if(!payment_type){
            showAlert('Please select anyone payment type!',"warning");
            return;
        } else if(!topup_amount || topup_amount < 1){
            showAlert('Please type correct amount!',"warning");
            return;
        } else if(payment_type !== 'Cash' && !proofFile){
            showAlert('Please upload payment proof image!',"warning");
            return;
        }
        
        $('.recharge_card').hide();
        $('.tran_card').css('display', 'flex');

        let formData = new FormData();
        if (payment_type !== 'Cash' && proofFile) {
            formData.append('proof', proofFile);
        }

        $.ajax({
                    url: baseUrl+'/topup/'+sender+'/'+receiver+'/'+topup_amount+'/'+TranId+'/'+encodeURIComponent(payment_type)+'/'+encodeURIComponent(topup_remarks),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'Authorization': 'Bearer '+ encrypt, // Include token if needed
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        console.log(response.status);

                        if (response.status === 1) {

                            $('.tran_card').css('display', 'none');
                             $('.tran_card_success').css('display', 'flex');

                            showToast("bg-success","Topup successfully",response.msg)
                            
                            // Play success sound
                            var audio = new Audio('/sound/success.mp3'); // Change to .mp3 if needed
                            audio.play();

                        }
                        
                        else if (response.status === 0) {
                            //RADIUS SERVER ERROR
                            $('.tran_card').css('display', 'none');
                            showToast("bg-danger","Bad Transaction",response.error)
                            $('.recharge_card').show();
                        }
                        
                        },
                        error: function (xhr, status, error) {
                            $('.tran_card').css('display', 'none');
                            $('.recharge_card').show();
                            var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error)) || 'Something Wrong!';
                            showAlert(msg,"danger");
                        },
                        complete: function () {
                        // Hide the Loading button and show the Submit button again
                        // $('.recharge_card').show();
                        }
                });
    })
    
     $(".topup_reverse").on('click',function(e){
        e.preventDefault();

        let sender = $(this).attr("data-sender");
        let receiver = $(this).attr("data-receiver");
        let TranId = $(this).attr("data-tranId");
        
        let topup_remarks = $('#refund_remarks').val();
        if (!topup_remarks.trim()) {
            topup_remarks = "Refund";
        }
        let payment_type = "Cash";
        let topup_amount = $('#refund_amount').val();
        
        
     
        if(!payment_type){
            showAlert('Please select anyone payment type!',"warning");
            return;
        } else if(!topup_amount || topup_amount < 1){
            showAlert('Please type correct amount!',"warning");
            return;
        }
        
        $('.recharge_card').hide();
        $('.tran_card').css('display', 'flex');

        

        $.ajax({
                    url: baseUrl+'/topuprefund/'+sender+'/'+receiver+'/'+topup_amount+'/'+TranId+'/'+payment_type+'/'+topup_remarks,  // Replace with your API endpoint
                    type: 'POST',
                    contentType: 'application/json',
                    headers: {
                        'Authorization': 'Bearer '+ encrypt, // Include token if needed
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        console.log(response.status);

                        if (response.status === 1) {

                            $('.tran_card').css('display', 'none');
                             $('.tran_card_success').css('display', 'flex');

                            showToast("bg-success","Topup successfully",response.msg)
                            
                            // Play success sound
                            var audio = new Audio('/sound/success.mp3'); // Change to .mp3 if needed
                            audio.play();

                        }
                        
                        else if (response.status === 0) {
                            //RADIUS SERVER ERROR
                            $('.tran_card').css('display', 'none');
                            showToast("bg-danger","Bad Transaction",response.error)
                            $('.recharge_card').show();
                        }
                        
                        },
                        error: function (xhr, status, error) {
                            console.error(status);
                            showAlert('Something Wrong!',"danger");
                        },
                        complete: function () {
                        // Hide the Loading button and show the Submit button again
                        // $('.recharge_card').show();
                        }
                });
    })
    

    // Move from Admin to Manager
    $(".assign").click(function () {

    if (hrm_perm && (hrm_perm.perm_mng_srv_add ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission to assign services.");
                }

        let dropdown = document.getElementById("serviceDropdown");
        let selectedValue = dropdown.value;
        
        let commission_amount = $("#commission_amount").val();
        let userid = $("#userid").val();
        
        $('.assign').hide();
        $.ajax({
                url: baseUrl+'/assignservicemanager',  // Replace with your API endpoint
                type: 'POST',
                data: {user_id:userid,commission:commission_amount,srvid:selectedValue},
                headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function (response) {
                    console.log(response.status);

                    if (response.status === "1") {
                        // $('#changepasswordvalue').html(pass);
                        load_service(userid,"{{ $manager['roles_id'] }}");
                        load_withoutassingservice(userid);
                        $("#commission_amount").val(0);
                        showToast("bg-success","Service Assigned.",response.message);
                        // $('#subscriber_form')[0].reset();

                    }
                    else if (response.status === 2) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        load_withoutassingservice(userid);
                        showToast("bg-danger","Already Assigned. ",response.message)
                    }else if (response.status === 3) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-warning","Warrning. ",response.message)
                    }
                    else if (response.status === 501) {
                        //RADIUS SERVER ERROR
                        // showAlert(response.message,"danger");
                        showToast("bg-danger","Server error. ",response.message)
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
                // $('.loadingBtn').hide();
                $('.assign').show();
                 }
            });
        
        
    });

    // Move from Manager to Admin
    $("#remove").click(function () {
        $("#managerPackages option:selected").each(function () {
            $("#adminPackages").append($(this));
        });
    });
    
    $("#edit_updateSubscriber").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_updateSubscriber: 1,
                    };
                } else {
                    formData = {
                        perm_updateSubscriber: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/4',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
    $("#edit_AddDays").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_AddDays: 1,
                    };
                } else {
                    formData = {
                        perm_AddDays: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/5',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });

    $("#edit_AddDaysExpired").on('change', function () {
        if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
            this.checked = !this.checked;
            return showToast("bg-danger", "Permission denied.", "You don't have permission.");
        }
        const checkbox = this;
        $('.loadingBtn').show();
        $.ajax({
            url: baseUrl+'/manager/permission/'+managers_name+'/14',
            type: 'POST',
            data: JSON.stringify({ perm_AddDaysExpired: checkbox.checked ? 1 : 0 }),
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer '+ encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    showToast("bg-success","Permission Update",response.message)
                } else {
                    checkbox.checked = !checkbox.checked;
                    showToast("bg-danger","Permission Update",response.message || 'Update failed')
                }
            },
            error: function () {
                checkbox.checked = !checkbox.checked;
                showAlert('Something Wrong!',"danger");
            },
            complete: function () {
                $('.loadingBtn').hide();
            }
        });
    });

    $("#edit_AddDaysMax").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                $('.loadingBtn').show();
                const formData = {
                    perm_AddDays: $("#edit_AddDays").is(':checked') ? 1 : 0,
                    add_days_max: parseInt(this.value, 10),
                };

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/5',
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt,
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {
                                showToast("bg-success","Permission Update",response.message)
                            }
                            else if (response.status === 501) {
                                showToast("bg-danger","Server error. ",response.message)
                            }
                            else if (response.status === 500) {
                                showAlert(response.message,"danger");
                            }
                            else if (response.status === 404) {
                                showAlert(response.message,"danger");
                            }
                            
                        },
                        error: function (xhr, status, error) {
                            console.error(status);
                            showAlert('Something Wrong!',"danger");
                        },
                        complete: function () {
                            $('.loadingBtn').hide();
                        }
                    });
            });
    
     $("#edit_CardRecharge").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_CardRecharge: 1,
                    };
                } else {
                    formData = {
                        perm_CardRecharge: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/3',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
    $("#edit_expireservicechng").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_ExpireServiceChng: 1,
                    };
                } else {
                    formData = {
                        perm_ExpireServiceChng: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/6',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
    
    $("#edit_service").on('change', function () {

     if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_RolesEdit: 1,
                    };
                } else {
                    formData = {
                        perm_RolesEdit: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/2',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
            
    $("#edit_revtopupchng").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_revtopup: 1,
                    };
                } else {
                    formData = {
                        perm_revtopup: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/7',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
            
            
     $("#edit_importchng").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_import: 1,
                    };
                } else {
                    formData = {
                        perm_import: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/8',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
            
    $("#edit_addsubs").on('change', function () {
           if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_addsubs: 1,
                    };
                } else {
                    formData = {
                        perm_addsubs: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/9',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
            $("#edit_create_junior").on('change', function () {
                 if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission");
                }
                $('.loadingBtn').show();
                const isChecked = this.checked;
                let formData = {
                    perm_create_junior: isChecked ? 1 : 0,
                };

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/12',
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt,
                                'Accept': 'application/json'
                            },
                        success: function (response) {
                            if (response.status === 1) {
                                showToast("bg-success","Permission Update",response.message)
                            }
                            else if (response.status === 501) {
                                showToast("bg-danger","Server error. ",response.message)
                            }
                            else if (response.status === 500 || response.status === 404 || response.status === 0) {
                                showAlert(response.message,"danger");
                            }
                        },
                        error: function () {
                            showAlert('Something Wrong!',"danger");
                        },
                        complete: function () {
                            $('.loadingBtn').hide();
                        }
                    });
            });

            $("#edit_addmanager").on('change', function () {
                 if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_addmanager: 1,
                    };
                } else {
                    formData = {
                        perm_addmanager: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/10',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });

            $("#edit_copy_excel").on('change', function () {
                 if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission");
                }
                $('.loadingBtn').show();
                const isChecked = this.checked;
                let formData = {
                    perm_copy_excel: isChecked ? 1 : 0,
                };

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/13',
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt,
                                'Accept': 'application/json'
                            },
                        success: function (response) {
                            if (response.status === 1) {
                                showToast("bg-success","Permission Update",response.message)
                            }
                            else if (response.status === 501) {
                                showToast("bg-danger","Server error. ",response.message)
                            }
                            else if (response.status === 500 || response.status === 404 || response.status === 0) {
                                showAlert(response.message,"danger");
                            }
                        },
                        error: function () {
                            showAlert('Something Wrong!',"danger");
                        },
                        complete: function () {
                            $('.loadingBtn').hide();
                        }
                    });
            });

            $("#edit_skip_commission_isolate").on('change', function () {
                 if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission");
                }
                $('.loadingBtn').show();
                const isChecked = this.checked;
                let formData;

                if (isChecked) {
                    formData = {
                        perm_skip_commission_isolate: 1,
                    };
                } else {
                    formData = {
                        perm_skip_commission_isolate: 0,
                    };
                }

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/11',
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt,
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }

                            }
                            else if (response.status === 501) {
                                showToast("bg-danger","Server error. ",response.message)
                            }
                            else if (response.status === 500) {
                                showAlert(response.message,"danger");
                            }
                            else if (response.status === 404) {
                                showAlert(response.message,"danger");
                            }
                            
                            
                        },
                        error: function (xhr, status, error) {
                            console.error(status);
                            showAlert('Something Wrong!',"danger");
                        },
                        complete: function () {
                            $('.loadingBtn').hide();
                        }
                    });
            });
    
    
    $("#edit_expire").on('change', function () {
         if (hrm_perm && (hrm_perm.perm_mng_perm_edit ?? 0) == 0) {
                    return showToast("bg-danger", "Permission denied.", "You don't have permission.");
                }
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;

                 // Declare formData outside the if-else block
                    let formData;

                if (isChecked) {
                    formData = {
                        perm_ExpireEdit: 1,
                    };
                } else {
                    formData = {
                        perm_ExpireEdit: 0,
                    };
                }
                

                         $.ajax({
                            url: baseUrl+'/manager/permission/'+managers_name+'/1',  // Replace with your API endpoint
                            type: 'POST',
                             data: JSON.stringify(formData),
                            contentType: 'application/json',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Permission Update",response.message)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.message)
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
                            $('.loadingBtn').hide();
                        }
                    });
            });
            
            
            $("#syncall").on('click', function () {
                startManagerSyncAll('{{ $manager['user_id'] }}');
            });

            $(".kick-option").on('click', function (e) {
                e.preventDefault();
                let type = $(this).data('type');
                let label = $(this).text().trim();
                $(".kickall_loading").show();
                let userid = '{{ $manager['user_id'] }}';

                $.ajax({
                    url: baseUrl + '/subscriberkickbulk/' + userid,
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ type: type }),
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        $(".kickall_loading").hide();
                        if (response.status === 1) {
                            showToast("bg-success", label, response.message);
                        } else {
                            showToast("bg-danger", label, response.message || "Failed");
                        }
                    },
                    error: function () {
                        $(".kickall_loading").hide();
                        showToast("bg-danger", label, "Request failed");
                    }
                });
            });

            @if ((int) $roles_id === 2 && in_array((int) $manager['roles_id'], [4, 5], true))
            const managerMoveRole = {{ (int) $manager['roles_id'] }};
            const managerMoveName = @json($manager['managername']);
            const managerMoveId = '{{ $manager['user_id'] }}';

            function submitManagerMove(payload, $btn) {

                $btn.prop('disabled', true).text('Moving...');

                $.ajax({
                    url: baseUrl + '/dealer/' + managerMoveId + '/move',
                    type: 'POST',
                    contentType: 'application/json',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    data: JSON.stringify(payload),
                    success: function (response) {
                        if (response.status === 1) {
                            const modalEl = document.getElementById('dealerMoveModal');
                            const modal = bootstrap.Modal.getInstance(modalEl);
                            if (modal) {
                                modal.hide();
                            }
                            showToast('bg-success', 'Move', response.message);
                            setTimeout(function () {
                                location.reload();
                            }, 1200);
                        } else {
                            $btn.prop('disabled', false).text('Move here');
                            showToast('bg-danger', 'Move', response.message || 'Failed');
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).text('Move here');
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Request failed';
                        showToast('bg-danger', 'Move', msg);
                    }
                });
            }

            $("#moveDealerBtn").on('click', function () {
                $(".move_loading").show();

                const modalEl = document.getElementById('dealerMoveModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                $("#dealerMoveSummary").text('');
                $("#dealerMovePackages").html('');

                if (managerMoveRole === 5) {
                    $("#dealerMoveFranchiseBody").html('<tr><td colspan="5" class="text-center text-muted">Loading...</td></tr>');
                    $("#dealerMoveTableHead").html(
                        '<th>Dealer</th><th>Franchise</th><th>Status</th><th>Missing Packages</th><th>Action</th>'
                    );
                } else {
                    $("#dealerMoveFranchiseBody").html('<tr><td colspan="4" class="text-center text-muted">Loading...</td></tr>');
                    $("#dealerMoveTableHead").html(
                        '<th>Franchise</th><th>Status</th><th>Missing Packages</th><th>Action</th>'
                    );
                }

                modal.show();

                $.ajax({
                    url: baseUrl + '/dealer/' + managerMoveId + '/move-preview',
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (res) {
                        $(".move_loading").hide();
                        if (res.status !== 1) {
                            modal.hide();
                            showToast("bg-danger", "Move", res.message || "Failed");
                            return;
                        }

                        const manager = res.manager || res.dealer || {};
                        const childCount = res.child_count || res.subdealer_count || 0;
                        const roleLabel = managerMoveRole === 5 ? 'Sub-dealer' : 'Dealer';
                        const childLabel = managerMoveRole === 5 ? 'Junior dealers' : 'Sub-dealers';

                        if (managerMoveRole === 5) {
                            $("#dealerMoveSummary").html(
                                roleLabel + ': <strong>' + (manager.managername || '-') + '</strong> &nbsp;|&nbsp; ' +
                                'Current dealer: <strong>' + (manager.current_dealer_name || '-') + '</strong> &nbsp;|&nbsp; ' +
                                'Franchise: <strong>' + (manager.current_franchise_name || '-') + '</strong> &nbsp;|&nbsp; ' +
                                childLabel + ': <strong>' + childCount + '</strong> (will move together)'
                            );
                        } else {
                            $("#dealerMoveSummary").html(
                                roleLabel + ': <strong>' + (manager.managername || '-') + '</strong> &nbsp;|&nbsp; ' +
                                'Current franchise: <strong>' + (manager.current_franchise_name || '-') + '</strong> &nbsp;|&nbsp; ' +
                                childLabel + ': <strong>' + childCount + '</strong> (will move together)'
                            );
                        }

                        const packages = res.manager_packages || res.dealer_packages || [];
                        if (packages.length === 0) {
                            $("#dealerMovePackages").html('<span class="badge bg-secondary-transparent">No packages assigned</span>');
                        } else {
                            const pkgNames = packages.map(function (p) {
                                return p.srvname;
                            }).join(', ');
                            $("#dealerMovePackages").html('<strong>Assigned packages:</strong> ' + pkgNames);
                        }

                        let rows = [];

                        if (managerMoveRole === 5) {
                            rows = (res.dealers || []).map(function (d) {
                                let statusHtml = '';
                                let missingHtml = '-';
                                let actionHtml = '-';

                                if (d.is_current) {
                                    statusHtml = '<span class="badge bg-primary-transparent">Current</span>';
                                } else if (d.can_move) {
                                    statusHtml = '<span class="badge bg-success-transparent">Can move</span>';
                                    actionHtml = '<button type="button" class="btn btn-sm btn-success dealer-move-confirm" ' +
                                        'data-target-dealer-id="' + d.user_id + '" data-dealer-name="' + (d.managername || '') + '" ' +
                                        'data-franchise-name="' + (d.franchise_name || '') + '">Move here</button>';
                                } else {
                                    statusHtml = '<span class="badge bg-danger-transparent">Cannot move</span>';
                                    if (d.missing_packages && d.missing_packages.length) {
                                        missingHtml = d.missing_packages.map(function (p) {
                                            return p.srvname;
                                        }).join(', ');
                                    }
                                }

                                return '<tr>' +
                                    '<td>' + (d.managername || '-') + '</td>' +
                                    '<td>' + (d.franchise_name || '-') + '</td>' +
                                    '<td>' + statusHtml + '</td>' +
                                    '<td>' + missingHtml + '</td>' +
                                    '<td>' + actionHtml + '</td>' +
                                    '</tr>';
                            });

                            if (rows.length === 0) {
                                $("#dealerMoveFranchiseBody").html('<tr><td colspan="5" class="text-center text-muted">No dealer found.</td></tr>');
                            } else {
                                $("#dealerMoveFranchiseBody").html(rows.join(''));
                            }
                        } else {
                            rows = (res.franchises || []).map(function (f) {
                                let statusHtml = '';
                                let missingHtml = '-';
                                let actionHtml = '-';

                                if (f.is_current) {
                                    statusHtml = '<span class="badge bg-primary-transparent">Current</span>';
                                } else if (f.can_move) {
                                    statusHtml = '<span class="badge bg-success-transparent">Can move</span>';
                                    actionHtml = '<button type="button" class="btn btn-sm btn-success dealer-move-confirm" ' +
                                        'data-franchise-id="' + f.user_id + '" data-franchise-name="' + (f.managername || '') + '">Move here</button>';
                                } else {
                                    statusHtml = '<span class="badge bg-danger-transparent">Cannot move</span>';
                                    if (f.missing_packages && f.missing_packages.length) {
                                        missingHtml = f.missing_packages.map(function (p) {
                                            return p.srvname;
                                        }).join(', ');
                                    }
                                }

                                return '<tr>' +
                                    '<td>' + (f.managername || '-') + '</td>' +
                                    '<td>' + statusHtml + '</td>' +
                                    '<td>' + missingHtml + '</td>' +
                                    '<td>' + actionHtml + '</td>' +
                                    '</tr>';
                            });

                            if (rows.length === 0) {
                                $("#dealerMoveFranchiseBody").html('<tr><td colspan="4" class="text-center text-muted">No franchise found.</td></tr>');
                            } else {
                                $("#dealerMoveFranchiseBody").html(rows.join(''));
                            }
                        }
                    },
                    error: function (xhr) {
                        $(".move_loading").hide();
                        modal.hide();
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Request failed';
                        showToast("bg-danger", "Move", msg);
                    }
                });
            });

            $(document).on('click', '.dealer-move-confirm', function () {
                const $btn = $(this);

                if (managerMoveRole === 5) {
                    const targetDealerId = $(this).data('targetDealerId');
                    const dealerName = $(this).data('dealerName');
                    const franchiseName = $(this).data('franchiseName');

                    Swal.fire({
                        title: 'Move sub-dealer?',
                        html: 'Move <strong>' + managerMoveName + '</strong> under dealer <strong>' + dealerName + '</strong>' +
                            (franchiseName ? ' (' + franchiseName + ')' : '') + '?<br>Franchise/dealer will update as needed.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, move'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            submitManagerMove({ target_dealer_id: parseInt(targetDealerId, 10) }, $btn);
                        }
                    });

                    return;
                }

                const franchiseId = $(this).data('franchiseId');
                const franchiseName = $(this).data('franchiseName');

                Swal.fire({
                    title: 'Move dealer?',
                    html: 'Move <strong>' + managerMoveName + '</strong> to <strong>' + franchiseName + '</strong>?<br>All sub-dealers and subscribers will move together.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, move'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        submitManagerMove({ target_franchise_id: parseInt(franchiseId, 10) }, $btn);
                    }
                });
            });
            @endif
</script>

         <script src="{{ asset('js/subscriber_speed_graph.js?v=1.0.24') }}"></script>
        <script src="{{ asset('js/manager.js?v=1.0.0.5') }}"></script>
        <script>
            if (typeof loadManagerSyncStatus === 'function') {
                loadManagerSyncStatus('{{ $manager['user_id'] }}');
            }
        </script>
        <script>
            (function () {
                const adminCanAssignOrUpdateService = @json((int) $roles_id === 2 && (int) $manager['roles_id'] === 3);

                window.load_service = function (id, rolesId) {
                    if ($.fn.dataTable.isDataTable('#service_table')) {
                        $('#service_table').DataTable().clear().destroy();
                    }

                    $('#service_table').DataTable({
                        language: {
                            searchPlaceholder: 'Search...',
                            sSearch: '',
                        },
                        pageLength: 10,
                        ajax: {
                            url: baseUrl + '/assignservice/' + id + '/' + rolesId,
                            type: 'GET',
                            dataSrc: '',
                            beforeSend: function (xhr) {
                                xhr.setRequestHeader('Authorization', 'Bearer ' + encrypt);
                            }
                        },
                        columns: [
                            { data: null },
                            { data: 'service.srvname' },
                            { data: 'totalPrice' },
                            { data: 'commission' },
                            { data: 'total' },
                            { data: 'totaluser' },
                            { data: null }
                        ],
                        columnDefs: [
                            {
                                targets: 0,
                                searchable: false,
                                orderable: false,
                                render: function (data, type, row, meta) {
                                    return meta.row + 1;
                                }
                            },
                            {
                                targets: -1,
                                searchable: false,
                                orderable: false,
                                render: function (data, type, row, meta) {
                                    let buttons = '';

                                    if (adminCanAssignOrUpdateService) {
                                        buttons += `
                                            <button type="button" data-srv_id="${row.srvid}" data-user_id="${row.user_id}" data-commission="${row.commission}" class="btn btn-warning btn-sm btn-wave update">Update</button>
                                        `;

                                        if (row.totaluser == 0) {
                                            buttons += `
                                                <button type="button" data-srv_id="${row.srvid}" data-user_id="${row.user_id}" class="btn btn-danger btn-sm btn-wave alert-confirm">Unassign</button>
                                            `;
                                        } else {
                                            buttons += `
                                                <button type="button" class="btn btn-danger btn-sm btn-wave" disabled>Unassign</button>
                                            `;
                                        }
                                    }

                                    return buttons || '—';
                                }
                            }
                        ],
                        order: [[0, 'asc']]
                    });
                };
            })();
        </script>
        <script src="{{ asset('js/function/showalert.js') }}"></script>
        <script src="{{ asset('js/function/toast.js') }}"></script>
@endsection

