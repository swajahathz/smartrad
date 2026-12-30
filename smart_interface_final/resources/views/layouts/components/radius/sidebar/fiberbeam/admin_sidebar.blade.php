
            <aside class="app-sidebar sticky" id="sidebar">
                <style>
                       #logo img{
                            width: 220px;
                            height: 60px;
                            object-fit: contain;
                        }
                </style>

                <!-- Start::main-sidebar-header -->
                <div class="main-sidebar-header" style="height: 150px;background: linear-gradient(182deg, rgb(21 88 233) 0%, rgba(2, 16, 53, 1) 0%, {{ request()->getHost() === 'partner.qrtel.pk' ? 'rgb(1 28 59)' : 'rgb(5 100 200)' }} 100%);">
                    <a href="{{url('/')}}" class="header-logos">
                        <div id="logo" style="margin:80px 0 80px 0;">{!! $domainSettings['logo'] !!}</div>
                    </a>
                </div>
            
                <!-- End::main-sidebar-header -->

                <!-- Start::main-sidebar -->
                <div class="main-sidebar" id="sidebar-scroll">

                    <!-- Start::nav -->
                    <nav class="main-menu-container nav nav-pills flex-column sub-open" style="margin-top:90px;">
                        <div class="slide-left" id="slide-left">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
                        </div>
                        <ul class="main-menu">

                            <li class="slide">
                                <a href="{{url('dashboard')}}" class="side-menu__item">
                                    <i class='bx bxs-dashboard side-menu__icon'></i>
                                    <span class="side-menu__label">DASHBOARD</span>
                                </a>
                            </li>

                            <!-- Start::slide__category -->
                            <li class="slide__category"><span class="category-name">Modules</span></li>
                            <!-- End::slide__category -->
                            @include('layouts.components.radius.sidebar.partials.complain_center_link')
                            @include('layouts.components.radius.sidebar.partials.diagnose_link')
                            
                            <!-- Start::slide -->
                            <li class="slide has-sub">
                                <a href="javascript:void(0);" class="side-menu__item">
                                    <i class="bx bx bxs-user-detail side-menu__icon"></i>
                                    <span class="side-menu__label">DEALERS</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i>
                                </a>
                                <ul class="slide-menu child1">
                                    <li class="slide side-menu__label1">
                                        <a href="javascript:void(0);">Pages</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('manager')}}" class="side-menu__item">Dealer List</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('manager/add')}}" class="side-menu__item">Add</a>
                                    </li>
                                </ul>
                            </li>
                            
                            <li class="slide has-sub">
                                <a href="javascript:void(0);" class="side-menu__item">
                                    <i class="bx bx-universal-access side-menu__icon"></i>
                                    <span class="side-menu__label">CUSTOMERS</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i>
                                </a>
                                <ul class="slide-menu child1">
                                    <li class="slide side-menu__label1">
                                        <a href="javascript:void(0);">Pages</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber')}}" class="side-menu__item">User List</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber_add')}}" class="side-menu__item">Add User</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber/static/list')}}" class="side-menu__item">Static IP</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber/active/list')}}" class="side-menu__item">Active</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber/expire/list')}}" class="side-menu__item">Expire</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber/upcomingexpire/list')}}" class="side-menu__item">Upcoming Expire</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('subscriber/extendeddate/list')}}" class="side-menu__item">Extended Date</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('bulk_action')}}" class="side-menu__item">Bulk Action</a>
                                    </li>
                                    <li class="slide">
                                        <a href="{{url('import/update')}}" class="side-menu__item">Bulk Action Excle</a>
                                    </li>
                                </ul>
                            </li>
                            
                            <!-- Start::slide__category -->
                            <li class="slide__category"><span class="category-name">Analytics</span></li>
                            <!-- End::slide__category -->
                            
                            @include('layouts.components.radius.sidebar.partials.analytics_icons', [
                                'labels' => [
                                    'realtime' => 'ONLINE USERS',
                                    'map' => 'MAP',
                                    'bugs' => 'BAD LOGS',
                                ],
                            ])

                      



                           
                            
                           
                           
                            
                            <!-- Start::slide__category -->
                            <li class="slide__category"><span class="category-name">REPORTING</span></li>
                            
                           
                            <!-- End::slide__category -->
                            <li class="slide">
                                <a href="{{url('topup/invoices')}}" class="side-menu__item">
                                <i class='bx bx-wallet side-menu__icon'></i>
                                    <span class="side-menu__label">TOPUP REPORT</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('topup/invoices/managerwise')}}" class="side-menu__item">
                                <i class='bx bx-wallet side-menu__icon'></i>
                                    <span class="side-menu__label">TOPUP REPORT 2</span>
                                </a>
                            </li>
                            
                            <li class="slide">
                                <a href="{{url('recharge/invoices')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">RECHARGE REPORT</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('recharge/invoices/managerwise')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">RECHARGE REPORT 2</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('recharge/invoices/servicewise')}}" class="side-menu__item">
                                <i class='bx bxs-report side-menu__icon'></i>
                                    <span class="side-menu__label">RECHRAGE REPORT 3</span>
                                </a>
                            </li>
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
                            <li class="slide">
                                <a href="{{url('wallet/ledger')}}" class="side-menu__item">
                                <i class='bx bx-wallet side-menu__icon'></i>
                                    <span class="side-menu__label">WALLET LEDGER</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('commission')}}" class="side-menu__item">
                                <i class='bx  bx-dollar-circle side-menu__icon'  ></i> 
                                    <span class="side-menu__label">COMMISSION</span>
                                </a>
                            </li>
                             <li class="slide">
                                <a href="{{url('commission/invoices')}}" class="side-menu__item">
                                
                                <i class='bx bx-list-check side-menu__icon'></i>
                                    <span class="side-menu__label">COMMISSION REPORT</span>
                                </a>
                            </li>
                            
                            <!--<li class="slide">-->
                            <!--    <a href="{{url('service')}}" class="side-menu__item">-->
                            <!--    <i class='bx bx-network-chart side-menu__icon'></i>-->
                            <!--        <span class="side-menu__label">Commission</span>-->
                            <!--    </a>-->
                            <!--</li>-->
                            
                             <!-- Start::slide__category -->
                             <li class="slide__category"><span class="category-name">Network Configration</span></li>
                            <!-- End::slide__category -->

                            <li class="slide">
                                <a href="{{url('nas')}}" class="side-menu__item">
                                <i class='bx bx-server side-menu__icon'></i>
                                    <span class="side-menu__label">Nas</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('pool')}}" class="side-menu__item">
                                <i class='bx bxl-graphql side-menu__icon'></i>
                                    <span class="side-menu__label">IP Pool</span>
                                </a>
                            </li>
                           <li class="slide">
                                <a href="{{url('policy')}}" class="side-menu__item">
                                <i class='bx bxs-user-detail side-menu__icon'></i>
                                    <span class="side-menu__label">Policy</span>
                                </a>
                            </li> 
                            <li class="slide">
                                <a href="{{url('service')}}" class="side-menu__item">
                                <i class='bx bx-purchase-tag side-menu__icon'></i>
                                    <span class="side-menu__label">Service</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('data-plan')}}" class="side-menu__item">
                                <i class='bx bx-purchase-tag side-menu__icon'></i>
                                    <span class="side-menu__label">Data Plans</span>
                                </a>
                            </li>
                              <li class="slide">
                                <a href="{{url('import/filechecker')}}" class="side-menu__item">
                                <i class='bx bx-server side-menu__icon'></i>
                                    <span class="side-menu__label">Import Subscriber</span>
                                </a>
                            </li>
                            <li class="slide">
                                <a href="{{url('export')}}" class="side-menu__item">
                                <i class='bx bx-server side-menu__icon'></i>
                                    <span class="side-menu__label">Export Subscriber</span>
                                </a>
                            </li>
                                    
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