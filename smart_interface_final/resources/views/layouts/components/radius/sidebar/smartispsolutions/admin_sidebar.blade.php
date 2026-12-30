
            <aside class="app-sidebar sticky" id="sidebar">

                <!-- Start::main-sidebar-header -->
                <style>
                       #logo img{
                            width: 220px;
                            height: auto;
                            object-fit: contain;
                        }
                       

.side-menu__item.active{
    background-color: #2c109f !important;
}
                </style>

                <!-- Start::main-sidebar-header -->
                <div class="main-sidebar-header" style="    background: linear-gradient(90deg, rgb(255 255 255) 0%, rgb(255 255 255) 0%, #ffffffd9 100%);">
                    <a href="{{url('/')}}" class="header-logos">
                        <div id="logo" style="margin:80px 0 80px 0;">
                        @if (request()->getHost() === 'billing.isptelcom.com')
                            {!! $domainSettings['logo'] !!}
                        @else
                            <img src="/build/assets/smartispsolutions.png" style="width: 200px;">
                        @endif
                        </div>
                    </a>
                </div>
                <!-- End::main-sidebar-header -->

                <!-- Start::main-sidebar -->
                <div class="main-sidebar" id="sidebar-scroll">

                    <!-- Start::nav -->
                    <nav class="main-menu-container nav nav-pills flex-column sub-open" style="margin-top:10px;">
                        <div class="slide-left" id="slide-left">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
                        </div>
                        <ul class="main-menu">

                            <li class="slide">
                                <a href="{{url('dashboard')}}" class="side-menu__item">
                                    <i class='bx bxs-dashboard side-menu__icon'></i>
                                    <span class="side-menu__label">Dashboard</span>
                                </a>
                            </li>
                            
                            <!-- Start::slide__category -->
                            <li class="slide__category"><span class="category-name">Analytics</span></li>
                            <!-- End::slide__category -->
                            
                            @include('layouts.components.radius.sidebar.partials.analytics_icons')

                         @php
                                    $hrm_perm = Session::get('hrm_perm');
                                @endphp
@if (is_null($hrm_perm) || (!empty($hrm_perm['perm_subs_mod']) && $hrm_perm['perm_subs_mod'] == 1))

                             <!-- Start::slide__category -->
                             <li class="slide__category"><span class="category-name">Modules</span></li>
                            <!-- End::slide__category -->
                            @include('layouts.components.radius.sidebar.partials.complain_center_link')
                            @include('layouts.components.radius.sidebar.partials.diagnose_link')
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_mod']) && $hrm_perm['perm_hrm_mod'] == 1))
                                                           <!-- Start::slide__category -->
                            
                            <!-- End::slide__category -->

                            <!-- Start::slide -->
                            <li class="slide has-sub">
                                <a href="javascript:void(0);" class="side-menu__item">
                                    <i class="bx bx bxs-user-detail side-menu__icon"></i>
                                    <span class="side-menu__label">HRM</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i>
                                </a>
                                <ul class="slide-menu child1">
                                    <li class="slide side-menu__label1">
                                        <a href="javascript:void(0);">Pages</a>
                                    </li>
                                    @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_branch_view']) && $hrm_perm['perm_hrm_branch_view'] == 1) || (!empty($hrm_perm['perm_hrm_branch_create']) && $hrm_perm['perm_hrm_branch_create'] == 1) || (!empty($hrm_perm['perm_hrm_branch_update']) && $hrm_perm['perm_hrm_branch_update'] == 1) || (!empty($hrm_perm['perm_hrm_branch_delete']) && $hrm_perm['perm_hrm_branch_delete'] == 1) || (!empty($hrm_perm['perm_hrm_assign_mgr']) && $hrm_perm['perm_hrm_assign_mgr'] == 1))
                                    <li class="slide">
                                        <a href="{{url('branch')}}" class="side-menu__item">Branch</a>
                                    </li>
                                    @endif
                                    @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_role_view']) && $hrm_perm['perm_hrm_role_view'] == 1) || (!empty($hrm_perm['perm_hrm_role_update']) && $hrm_perm['perm_hrm_role_update'] == 1) || (!empty($hrm_perm['perm_hrm_role_delete']) && $hrm_perm['perm_hrm_role_delete'] == 1) || (!empty($hrm_perm['perm_hrm_role_create']) && $hrm_perm['perm_hrm_role_create'] == 1))
                                    <li class="slide">
                                        <a href="{{url('hrm-role')}}" class="side-menu__item">Roles Group</a>
                                    </li>
                                    @endif
                                    @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_user_create']) && $hrm_perm['perm_hrm_user_create'] == 1))
                                    <li class="slide">
                                        <a href="{{url('hrm-users')}}" class="side-menu__item">User List</a>
                                    </li>
                                    @endif
                                    @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_hrm_view_logs']) && $hrm_perm['perm_hrm_view_logs'] == 1))
                                    <li class="slide">
                                        <a href="{{url('hrm-logs')}}" class="side-menu__item">Activity Logs</a>
                                    </li>
                                    @endif
                                </ul>
                            </li>
                           @endif

                           @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_reseler_mod']) && $hrm_perm['perm_reseler_mod'] == 1))
                                
                                <!-- Start::slide__category -->
 
                                <!-- End::slide__category -->

                                <!-- Start::slide -->
                                <li class="slide has-sub">
                                    <a href="javascript:void(0);" class="side-menu__item">
                                        <i class="bx bx bxs-user-detail side-menu__icon"></i>
                                        <span class="side-menu__label">Manager</span>
                                        <i class="fe fe-chevron-right side-menu__angle"></i>
                                    </a>
                                    <ul class="slide-menu child1">
                                        <li class="slide side-menu__label1">
                                            <a href="javascript:void(0);">Pages</a>
                                        </li>
                                        <li class="slide">
                                            <a href="{{url('manager')}}" class="side-menu__item">Manager List</a>
                                        </li>
                                        <li class="slide">
                                            <a href="{{url('manager/add')}}" class="side-menu__item">Add</a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                                 
                            <!-- Start::slide -->
                            <li class="slide has-sub">
                                <a href="javascript:void(0);" class="side-menu__item">
                                    <i class="bx bx-universal-access side-menu__icon"></i>
                                    <span class="side-menu__label">Subscriber</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i>
                                </a>
                                <ul class="slide-menu child1">
                                    <li class="slide side-menu__label1">
                                        <a href="javascript:void(0);">Pages</a>
                                    </li>
                                    @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_all_subs']) && $hrm_perm['perm_all_subs'] == 1))
                                    <li class="slide">
                                        <a href="{{url('subscriber')}}" class="side-menu__item">All Subscriber</a>
                                    </li>

                              @endif

                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_cr_subs']) && $hrm_perm['perm_cr_subs'] == 1))
                                    <li class="slide">
                                        <a href="{{ url('subscriber_add') }}" class="side-menu__item">
                                            Add Subscriber
                                        </a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_static_subs']) && $hrm_perm['perm_static_subs'] == 1))
                                    <li class="slide">
                                        <a href="{{url('subscriber/static/list')}}" class="side-menu__item">Static IP</a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_active_subs']) && $hrm_perm['perm_active_subs'] == 1))
                                    <li class="slide">
                                        <a href="{{url('subscriber/active/list')}}" class="side-menu__item">Active</a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_expire_subs']) && $hrm_perm['perm_expire_subs'] == 1))
                                    <li class="slide">
                                        <a href="{{url('subscriber/expire/list')}}" class="side-menu__item">Expire</a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_upcoming_subs']) && $hrm_perm['perm_upcoming_subs'] == 1))
                                    <li class="slide">
                                        <a href="{{url('subscriber/upcomingexpire/list')}}" class="side-menu__item">Upcoming Expire</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber/extendeddate/list')}}" class="side-menu__item">Extended Date</a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_bulk_action']) && $hrm_perm['perm_bulk_action'] == 1))
                                    <li class="slide">
                                        <a href="{{url('bulk_action')}}" class="side-menu__item">Bulk Action</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('import/update')}}" class="side-menu__item">Bulk Action Excel</a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_import_mod']) && $hrm_perm['perm_import_mod'] == 1))
                                    <li class="slide">
                                        <a href="{{url('import/filechecker')}}" class="side-menu__item">Import</a>
                                    </li>
                                @endif
                                @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_export_mod']) && $hrm_perm['perm_export_mod'] == 1))
                            
                            <li class="slide">
                                        <a href="{{url('export')}}" class="side-menu__item">Export</a>
                                    </li>
                            @endif
                                </ul>
                            </li>
                            @endif
                           
                             
                           
                     

                             @php
$showReport = is_null($hrm_perm) ||
    ($hrm_perm['perm_topup_inv'] ?? 0) ||
    ($hrm_perm['perm_topupr1_inv'] ?? 0) ||
    ($hrm_perm['perm_comm_inv'] ?? 0) ||
    ($hrm_perm['perm_rch_inv'] ?? 0) ||
    ($hrm_perm['perm_rchr2_inv'] ?? 0) ||
    ($hrm_perm['perm_rchr3_inv'] ?? 0) ||
    ($hrm_perm['perm_wallet_led'] ?? 0) ||
    ($hrm_perm['perm_comm'] ?? 0);
@endphp

@if($showReport)
   <!-- Start::slide__category -->
                            <li class="slide__category"><span class="category-name">Reporting</span></li>
                            <!-- End::slide__category -->
@endif
                            
                            
                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_topup_inv']) && $hrm_perm['perm_topup_inv'] == 1))
                            <li class="slide">
                                <a href="{{url('topup/invoices')}}" class="side-menu__item">
                                <i class='bx bx-wallet side-menu__icon'></i>
                                    <span class="side-menu__label">Topup Invoices</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_topupr1_inv']) && $hrm_perm['perm_topupr1_inv'] == 1))
                            <li class="slide">
                                <a href="{{url('topup/invoices/managerwise')}}" class="side-menu__item">
                                <i class='bx bx-wallet side-menu__icon'></i>
                                    <span class="side-menu__label">Topup (R1)</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_comm_inv']) && $hrm_perm['perm_comm_inv'] == 1))
                            <li class="slide">
                                <a href="{{url('commission/invoices')}}" class="side-menu__item">
                                <i class='bx bx-wallet side-menu__icon'></i>
                                    <span class="side-menu__label">Commission Invoices</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_rch_inv']) && $hrm_perm['perm_rch_inv'] == 1))
                            <li class="slide">
                                <a href="{{url('recharge/invoices')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">Recharge Invoices</span>
                                </a>
                            </li>
                            @endif
                            <li class="slide">
                                <a href="{{url('tax/report')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">Tax Report</span>
                                </a>
                            </li>
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_rchr2_inv']) && $hrm_perm['perm_rchr2_inv'] == 1))
                            <li class="slide">
                                <a href="{{url('recharge/invoices/managerwise')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">Recharge Inv. (R2)</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_rchr3_inv']) && $hrm_perm['perm_rchr3_inv'] == 1))
                            <li class="slide">
                                <a href="{{url('recharge/invoices/servicewise')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">Recharge Inv. (R3)</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm))
                            <li class="slide">
                                <a href="{{url('reports/cashflow')}}" class="side-menu__item">
                                <i class='bx bx-git-merge side-menu__icon'></i>
                                    <span class="side-menu__label">Cash Flow Tree</span>
                                </a>
                            </li>
                            @endif
                            @php
                        $apiUrll = config('app.api_base_url');
                    @endphp
                    
                    @if ($apiUrll === 'https://rdsapi.smartispsolutions.net/api')
                            <li class="slide">
                                <a href="{{url('recharge/invoices/admin')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">Rech. Invoices Details</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_wallet_led']) && $hrm_perm['perm_wallet_led'] == 1))
                            <li class="slide">
                                <a href="{{url('wallet/ledger')}}" class="side-menu__item">
                                <i class='bx bx-list-check side-menu__icon'></i>
                                    <span class="side-menu__label">Wallet Ledgers</span>
                                </a>
                            </li>
                            @endif
                            @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_comm']) && $hrm_perm['perm_comm'] == 1))
                            <li class="slide">
                                <a href="{{url('commission')}}" class="side-menu__item">
                                <i class='bx  bx-dollar-circle side-menu__icon'  ></i> 
                                    <span class="side-menu__label">Commission</span>
                                </a>
                            </li>
                            @endif
                            
                            <!--<li class="slide">-->
                            <!--    <a href="{{url('service')}}" class="side-menu__item">-->
                            <!--    <i class='bx bx-network-chart side-menu__icon'></i>-->
                            <!--        <span class="side-menu__label">Commission</span>-->
                            <!--    </a>-->
                            <!--</li>-->
                          @php
$showNetwork = is_null($hrm_perm) ||
    ($hrm_perm['perm_nas_view'] ?? 0) ||
    ($hrm_perm['perm_pool_view'] ?? 0) ||
    ($hrm_perm['perm_policy_view'] ?? 0) ||
    ($hrm_perm['perm_srv_view'] ?? 0) ||
    ($hrm_perm['perm_data_p_view'] ?? 0);
@endphp

@if($showNetwork)
    <li class="slide__category">
        <span class="category-name">Network Configration</span>
    </li>
@endif
                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_nas_view']) && $hrm_perm['perm_nas_view'] == 1))
                            <li class="slide">
                                <a href="{{url('nas')}}" class="side-menu__item">
                                <i class='bx bx-server side-menu__icon'></i>
                                    <span class="side-menu__label">Nas</span>
                                </a>
                            </li>
                            @endif
                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_pool_view']) && $hrm_perm['perm_pool_view'] == 1))
                            <li class="slide">
                                <a href="{{url('pool')}}" class="side-menu__item">
                                <i class='bx bxl-graphql side-menu__icon'></i>
                                    <span class="side-menu__label">IP Pool</span>
                                </a>
                            </li>
                            @endif
                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_policy_view']) && $hrm_perm['perm_policy_view'] == 1))
                           <li class="slide">
                                <a href="{{url('policy')}}" class="side-menu__item">
                                <i class='bx bxs-user-detail side-menu__icon'></i>
                                    <span class="side-menu__label">Policy</span>
                                </a>
                            </li> 
                            @endif
                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_srv_view']) && $hrm_perm['perm_srv_view'] == 1))
                            <li class="slide">
                                <a href="{{url('service')}}" class="side-menu__item">
                                <i class='bx bx-purchase-tag side-menu__icon'></i>
                                    <span class="side-menu__label">Service</span>
                                </a>
                            </li>
                            @endif
                             @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_data_p_view']) && $hrm_perm['perm_data_p_view'] == 1))
                            <li class="slide">
                                <a href="{{url('data-plan')}}" class="side-menu__item">
                                <i class='bx bx-purchase-tag side-menu__icon'></i>
                                    <span class="side-menu__label">Data Plans</span>
                                </a>
                            </li>
                            @endif
                            
                                    
 @php
                        $apiUrll = config('app.api_base_url');
                    @endphp
                    
                    @if ($apiUrll === 'https://rdsapi.smartispsolutions.net/api')
                        <li class="slide">
                                <a href="{{url('city')}}" class="side-menu__item">
                                <i class='bx bx-purchase-tag side-menu__icon'></i>
                                    <span class="side-menu__label">City</span>
                                </a>
                            </li>
                            
                            <li class="slide">
                                <a href="{{url('dplc')}}" class="side-menu__item">
                                <i class='bx bx-purchase-tag side-menu__icon'></i>
                                    <span class="side-menu__label">DPLC</span>
                                </a>
                            </li>
                    @endif
                            
                           
                            
                            
                            <li class="slide">
                                <a href="{{url('logout')}}" class="side-menu__item">
                                <i class='bx bx-log-out side-menu__icon'></i>
                                    <span class="side-menu__label">Logout</span>
                                </a>
                            </li>

                      
                      
                            <!-- End::slide -->
                        </ul>
                        <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
                    </nav>
                    <!-- End::nav -->

                </div>
                <!-- End::main-sidebar -->

            </aside>