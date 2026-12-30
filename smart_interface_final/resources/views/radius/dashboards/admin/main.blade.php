@extends('layouts.master')

@section('styles')
 
 <style>
     .shimmer {
  background: linear-gradient(
    to right,
    #f6f7f8 0%,
    #edeef1 20%,
    #f6f7f8 40%,
    #f6f7f8 100%
  );
  background-size: 800px 104px;
  position: relative;
  animation: shimmer 1.5s infinite linear;
  color: transparent;
  border-radius: 4px;
}

@keyframes shimmer {
  0% {
    background-position: -800px 0;
  }
  100% {
    background-position: 800px 0;
  }
}

.stat-percent-circle {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background:
    radial-gradient(farthest-side, #fff 68%, transparent 70%),
    conic-gradient(var(--ring-color, rgb(var(--primary-rgb))) calc(var(--ring-pct, 0) * 1%), #eef0f7 0);
  font-size: 9px;
  font-weight: 600;
  line-height: 1;
}

 </style>
 @include('radius.dashboards.partials.mobile_online_first')
      
@endsection

@section('content')

                <div class="container-fluid">

                    <!-- Start::page-header -->

                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <div>
                            <p class="fw-semibold fs-18 mb-0">Welcome back, @if(!empty($isHrm)){{ session('hrm_username') }}@else{{ $firstname.' '.$lastname }}@endif !</p>
                            <span class="fs-semibold text-muted">Track your subscriber activity here.</span>
                        </div>
                        <div class="text-md-end mt-md-0 mt-2">
                            <p id="server-datetime-day" class="fw-semibold fs-15 mb-0 text-primary">{{ now()->format('l') }}</p>
                            <p id="server-datetime-clock" class="text-muted fs-13 mb-0">{{ now()->format('d F Y, h:i:s A') }}</p>
                        </div>
                    </div>

                    <!-- End::page-header -->

                    <!-- Start::row-1 -->
                    <div class="row">
                        <div class="col-xxl-9 col-xl-9">
                            <div class="row">
                                <div class="col-xl-4">
                                  
                                    <div class="col-xl-12">
                                        <div class="card custom-card">
                                            <div class="card-header  justify-content-between">
                                                <div class="card-title">
                                                    Recent Topups
                                                </div>
                                                <div class="dropdown">
                                                    <a aria-label="anchor" href="javascript:void(0);" class="btn btn-icon btn-sm btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fe fe-more-vertical"></i>
                                                    </a>
                                                   
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-unstyled crm-top-deals mb-0" id="recent-topups-list">
                                                    
                                                    
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-8">
                                    <div class="row">
                                        
                                    <div class="col-xl-6">
                                        <div class="col-xl-12">
                                            <div class="card custom-card crm-highlight-card mb-3">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div>
                                                            <div class="fw-semibold fs-16 text-fixed-white mb-2">Your recharge target</div>
                                                            <span class="d-block fs-11 text-fixed-white"><span class="op-7">You have so far charged</span> <span class="fw-semibold text-warning rechargePercent">0%</span> <span class="op-7">of your subscribers this month compared to your active subscribers.</span>.</span>
                                                        </div>
                                                        <div>
                                                            <div id="crm-main"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                        <div class="col-xxl-6 col-lg-6 col-md-6">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Exp. in 3 Days</p>
                                                                    <h4 id="expire3Value" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-lg-6 col-md-6">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Expire in 5 Days</p>
                                                                    <h4 id="expire5Value" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
</div>
                                    </div>
                                        
                                        <div class="col-xl-6">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="card custom-card mb-0 h-100">
                                                        <div class="card-body" style="padding:1rem;">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div>
                                                                    <p class="text-muted mb-0">Total</p>
                                                                    <h4 id="totalValue" class="fw-semibold mt-1 fs-20 mb-0">0</h4>
                                                                </div>
                                                              
                                                            </div>
                                                            <div class="d-flex align-items-center justify-content-between mt-2">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                <h5 id="newValue" class="mb-0 shimmer fs-12" style="margin-right: 5px;">0</h5> User New
                                                                </div>
                                                                <div class="text-end">
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="card custom-card mb-0 h-100">
                                                        <div class="card-body" style="padding:1rem;">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="flex-fill min-w-0 pe-2">
                                                                    <p class="text-muted mb-0">Active</p>
                                                                    <h4 id="activeValue" class="fw-semibold mt-1 fs-16 mb-0 shimmer text-truncate">0</h4>
                                                                </div>
                                                                <div id="active-percent-chart" class="stat-percent-circle"></div>
                                                            </div>
                                                            <div class="mt-2">
                                                                <a class="text-primary fs-11" href="subscriber/active/list">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <div class="card custom-card mb-0 h-100">
                                                        <div class="card-body" style="padding:1rem;">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="flex-fill min-w-0 pe-2">
                                                                    <p class="text-muted mb-0">Expire</p>
                                                                    <h4 id="expireValue" class="fw-semibold mt-1 fs-16 mb-0 shimmer text-truncate">0</h4>
                                                                </div>
                                                                <div id="expire-percent-chart" class="stat-percent-circle"></div>
                                                            </div>
                                                            <div class="mt-2">
                                                                <a class="text-primary fs-11" href="subscriber/expire/list">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <div class="card custom-card mb-0 h-100">
                                                        <div class="card-body" style="padding:1rem;">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="flex-fill min-w-0 pe-2">
                                                                    <p class="text-muted mb-0">Disable</p>
                                                                    <h4 id="disableValue" class="fw-semibold mt-1 fs-16 mb-0 shimmer text-truncate">0</h4>
                                                                </div>
                                                                <div id="disable-percent-chart" class="stat-percent-circle"></div>
                                                            </div>
                                                            <div class="mt-2">
                                                                <a class="text-primary fs-11" href="subscriber/disable/list">View All<i class="ti ti-arrow-narrow-right ms-1 fw-semibold d-inline-block"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                         
                                         
                                        
                                        @if(empty($isHrm))
                                        <div class="col-xl-12">
                                            <div class="card custom-card">
                                                <div class="card-header justify-content-between">
                                                    <div class="card-title">
                                                        Topup Overview (12 Months)
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="topup-monthly-chart-loader" class="text-center py-4">
                                                        <span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
                                                        <span class="text-muted ms-2 fs-12">Loading chart...</span>
                                                    </div>
                                                    <div id="topup-monthly-chart" style="min-height: 280px; display: none;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        <!--<div class="col-xl-12">-->
                                        <!--    <div class="card custom-card">-->
                                        <!--        <div class="card-header justify-content-between">-->
                                        <!--            <div class="card-title">-->
                                        <!--                Revenue Analytics-->
                                        <!--            </div>-->
                                                    <!--<div class="dropdown">-->
                                                    <!--    <a href="javascript:void(0);" class="p-2 fs-12 text-muted" data-bs-toggle="dropdown"-->
                                                    <!--        aria-expanded="false">-->
                                                    <!--        View All<i class="ri-arrow-down-s-line align-middle ms-1 d-inline-block"></i>-->
                                                    <!--    </a>-->
                                                    <!--    <ul class="dropdown-menu" role="menu">-->
                                                    <!--        <li><a class="dropdown-item" href="javascript:void(0);">Today</a></li>-->
                                                    <!--        <li><a class="dropdown-item" href="javascript:void(0);">This Week</a></li>-->
                                                    <!--        <li><a class="dropdown-item" href="javascript:void(0);">Last Week</a></li>-->
                                                    <!--    </ul>-->
                                                    <!--</div>-->
                                        <!--        </div>-->
                                        <!--        <div class="card-body">-->
                                        <!--            <div class="content-wrapper">-->
                                        <!--                <div id="crm-revenue-analytics"></div>-->
                                        <!--            </div>-->
                                        <!--        </div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-3 dash-side">
                            <div class="row">
                                <div class="col-xxl-12 col-xl-12">
                                    <div class="row">
                                        
                                            <div class="col-xl-12 col-xl-6 dash-online">
                                                <div class="card custom-card">
                                                    <div class="card-header justify-content-between">
                                                        <div class="card-title">
                                                            Online Subs
                                                        </div>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <select id="onlineRefreshInterval" class="form-select form-select-sm" style="min-width: 110px;">
                                                                <option value="15000" selected>15 sec</option>
                                                                <option value="30000">30 sec</option>
                                                                <option value="60000">1 min</option>
                                                            </select>
                                                            <a aria-label="anchor" href="javascript:void(0);" class="btn btn-icon btn-sm btn-light refresh">
                                                                <i class="bx bx-refresh fs-15"></i>
                                                            </a>
                                                            <!--<ul class="dropdown-menu">-->
                                                            <!--    <li><a class="dropdown-item" href="javascript:void(0);">Week</a></li>-->
                                                            <!--    <li><a class="dropdown-item" href="javascript:void(0);">Month</a></li>-->
                                                            <!--    <li><a class="dropdown-item" href="javascript:void(0);">Year</a></li>-->
                                                            <!--</ul>-->
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-0 overflow-hidden">
                                                        <div class="leads-source-chart d-flex align-items-center justify-content-center">
                                                            <canvas id="leads-source2" class="chartjs-chart w-100 p-4"></canvas>
                                                            <div class="lead-source-value">
                                                                <span class="spinner-border spinner-border-md align-middle spinner1" role="status" aria-hidden="true"></span>
                                                                <div class="online_area1" style="display:none;">
                                                                <span class="d-block fs-14">Total</span>
                                                                <span id="totalOnline" class="d-block fs-25 fw-bold">0</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <a href="/subscriber/online">
                                                            <div class="row row-cols-12 border-top border-block-start-dashed">
                                                            <div class="col p-0">
                                                                <div class="ps-4 py-3 pe-3 text-center border-end border-inline-end-dashed">
                                                                    <span class="text-muted fs-11 mb-1 crm-lead-legend mobile d-inline-block">Active
                                                                    </span>
                                                                    <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>
                                                                    <div class="online_area" style="display:none;"><span  id="totalActive" class="fs-14 fw-semibold">1,624</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col p-0">
                                                                <div class="p-3 text-center border-end border-inline-end-dashed">
                                                                    <span class="text-muted fs-11 mb-1 crm-lead-legend desktop d-inline-block">Expire
                                                                    </span>
                                                                    <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>
                                                                    <div class="online_area" style="display:none;"><span  id="totalExpire" class="fs-14 fw-semibold">1,267</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="col p-0">
                                                                <div class="p-3 text-center border-end border-inline-end-dashed">
                                                                    <span class="text-muted fs-11 mb-1 crm-lead-legend laptop d-inline-block">Disable
                                                                    </span>
                                                                    <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>
                                                                    <div class="online_area" style="display:none;"><span  id="totalDisable" class="fs-14 fw-semibold">1,153</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col p-0">
                                                                <div class="p-3 text-center">
                                                                    <span class="text-muted fs-11 mb-1 crm-lead-legend tablet d-inline-block">Offline
                                                                    </span>
                                                                    <span class="spinner-border spinner-border-sm align-middle spinner" role="status" aria-hidden="true"></span>
                                                                    <div class="online_area" style="display:none;"><span  id="totalOffline" class="fs-14 fw-semibold">679</span></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        
                                        <div class="col-xxl-12 col-xl-6">
                                            <div class="card custom-card">
                                                <div class="card-header justify-content-between">
                                                    <div class="card-title">
                                                        Service Wise Subscriber
                                                    </div>
                                                    <!--<div class="dropdown">-->
                                                        <!--<a href="javascript:void(0);" class="p-2 fs-12 text-muted" data-bs-toggle="dropdown" aria-expanded="false">-->
                                                        <!--    View All<i class="ri-arrow-down-s-line align-middle ms-1 d-inline-block"></i>-->
                                                        <!--</a>-->
                                                        <!--<ul class="dropdown-menu" role="menu">-->
                                                        <!--    <li><a class="dropdown-item" href="javascript:void(0);">Today</a></li>-->
                                                        <!--    <li><a class="dropdown-item" href="javascript:void(0);">This Week</a></li>-->
                                                        <!--    <li><a class="dropdown-item" href="javascript:void(0);">Last Week</a></li>-->
                                                        <!--</ul>-->
                                                    <!--</div>-->
                                                </div>
                                                <!--<div class="card-body">-->
                                                <!--    <div class="d-flex align-items-center mb-3">-->
                                                <!--        <h4 class="fw-bold mb-0">4,289</h4>-->
                                                <!--        <div class="ms-2">-->
                                                <!--            <span class="text-muted ms-1">Total Active subscriber</span>-->
                                                <!--        </div>-->
                                                <!--    </div>-->
                                                <!--    <div class="progress-stacked progress-animate progress-xs mb-4">-->
                                                <!--        <div class="progress-bar" role="progressbar" style="width: 21%" aria-valuenow="21" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--        <div class="progress-bar bg-info" role="progressbar" style="width: 26%" aria-valuenow="26" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--        <div class="progress-bar bg-warning" role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--        <div class="progress-bar bg-success" role="progressbar" style="width: 18%" aria-valuenow="18" aria-valuemin="0" aria-valuemax="100"></div>-->
                                                <!--    </div>-->
                                                <!--    <ul class="list-unstyled mb-0 pt-2 crm-deals-status">-->
                                                <!--        <li class="primary">-->
                                                <!--            <div class="d-flex align-items-center justify-content-between">-->
                                                <!--                <div>10 Mbps</div>-->
                                                <!--                <div class="fs-12 text-muted">987 active</div>-->
                                                <!--            </div>-->
                                                <!--        </li>-->
                                                <!--    </ul>-->
                                                <!--</div>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-1 -->

                </div>

@endsection

@section('scripts')
            <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
            
              <!-- APEX CHARTS JS -->
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <!-- CHARTJS CHART JS -->
        <script src="{{asset('build/assets/libs/chart.js/chart.min.js')}}"></script>

        <script>
        // let encrypt = "";
        var encrypt = 'Bearer ' + '{{$token}}';
        let baseUrl = "{{ config('app.api_base_url') }}";
        let id = "{{ $user_id }}";
        let roles_id = "{{ $roles_id }}";
        let hrmScopedUserId = window.__hrmUserId || '';

        function dashboardHeaders() {
            const headers = {
                'Authorization': encrypt
            };
            if (hrmScopedUserId) {
                headers['X-HRM-USER-ID'] = hrmScopedUserId;
            }
            return headers;
        }

        function formatStatCount(value) {
            return Number(value || 0).toLocaleString('en-IN');
        }

        function getThemeColor(cssVar, fallback) {
            const val = getComputedStyle(document.documentElement).getPropertyValue(cssVar).trim();
            return val ? 'rgb(' + val + ')' : fallback;
        }

        function renderPercentCircle(selector, percent, color) {
            const el = document.querySelector(selector);
            if (!el) return;

            const safePercent = Math.min(100, Math.max(0, Math.round(percent || 0)));
            el.style.setProperty('--ring-color', color);
            el.style.setProperty('--ring-pct', safePercent);
            el.innerHTML = '<span style="color:' + color + '">' + safePercent + '%</span>';
        }

        function updateSubscriberPercentCircles(totalUsers, activeUsers, expiredUsers, disabledUsers) {
            const total = totalUsers > 0 ? totalUsers : 1;
            const successColor = getThemeColor('--success-rgb', '#26bf94');
            const warningColor = getThemeColor('--warning-rgb', '#f5b849');
            const dangerColor = getThemeColor('--danger-rgb', '#e6533c');

            renderPercentCircle('#active-percent-chart', Math.round((activeUsers / total) * 100), successColor);
            renderPercentCircle('#expire-percent-chart', Math.round((expiredUsers / total) * 100), warningColor);
            renderPercentCircle('#disable-percent-chart', Math.round((disabledUsers / total) * 100), dangerColor);
        }

        (function initServerClock() {
            const serverTimezone = @json(config('app.timezone'));
            const serverTimestampMs = {{ now()->timestamp }} * 1000;
            const clientLoadTime = Date.now();
            const dayEl = document.getElementById('server-datetime-day');
            const clockEl = document.getElementById('server-datetime-clock');

            if (!dayEl || !clockEl) return;

            function updateServerClock() {
                const now = new Date(serverTimestampMs + (Date.now() - clientLoadTime));

                dayEl.textContent = new Intl.DateTimeFormat('en-US', {
                    timeZone: serverTimezone,
                    weekday: 'long'
                }).format(now);

                clockEl.textContent = new Intl.DateTimeFormat('en-US', {
                    timeZone: serverTimezone,
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                }).format(now);
            }

            updateServerClock();
            setInterval(updateServerClock, 1000);
        })();
        
       

            $.ajax({
                    url: baseUrl+'/dashboardinfo/'+roles_id,
                    method: 'GET',
                    headers: dashboardHeaders(),
                    beforeSend: function() {
                        // Show shimmer
                        $('#totalValue').addClass('shimmer').text('Loading...');
                        $('#activeValue').addClass('shimmer').text('Loading...');
                        $('#expireValue').addClass('shimmer').text('Loading...');
                        $('#disableValue').addClass('shimmer').text('Loading...');
                        $('#newValue').addClass('shimmer').text('Loading...');
                        $('#expire3Value').addClass('shimmer').text('Loading...');
                        $('#expire5Value').addClass('shimmer').text('Loading...');
                        
                        
                    },
                    success: function(response) {
                        
                        @if(empty($isHrm))
                        $(".balance_loading").hide();
                        $('#wallet_balance').show();
                        @endif
                        $('#totalValue').removeClass('shimmer').text(formatStatCount(response.total_users));
                        $('#activeValue').removeClass('shimmer').text(formatStatCount(response.active_users));
                        $('#expireValue').removeClass('shimmer').text(formatStatCount(response.expired_users));
                        $('#disableValue').removeClass('shimmer').text(formatStatCount(response.disabled_users));
                        $('#newValue').removeClass('shimmer').text(formatStatCount(response.new_users));

                        @if(empty($isHrm))
                        $('#wallet_balance').removeClass('shimmer').text(response.balance+" PKR");
                        @endif
                        $('#expire3Value').removeClass('shimmer').text(response.upcomingexpire3days);
                        $('#expire5Value').removeClass('shimmer').text(response.upcomingexpire5days);
                        $('#3daysamount').removeClass('shimmer').text(response.upcomingExpire3Days_amount);
                        $('#5daysamount').removeClass('shimmer').text(response.upcomingExpire5Days_amount);
                        
                        
                        updateSubscriberPercentCircles(
                            response.total_users,
                            response.active_users,
                            response.expired_users,
                            response.disabled_users
                        );
                        
                        
                        
                        // SHOW Recharge Card %
                   let total_active_users = response.active_users / 100;
                    let total_card_recharge = parseInt("{{ is_array($total_recharge) ? ($total_recharge['total_charged'] ?? 0) : (int) $total_recharge }}") || 0;

                    let total_recharge_percentage = total_card_recharge / total_active_users;
                    
                    $(".rechargePercent").html(total_recharge_percentage.toFixed(2) + "%");

                       
                           
                        
                    },
                    error: function(xhr, status, error) {
                                    console.error('AJAX Error:', {
                                        status: status,
                                        error: error,
                                        responseText: xhr.responseText
                                    });
                                
                                    // You can also show it on screen or log it for debugging
                                    $('#totalValue').removeClass('shimmer').text('Error: ' + error);
                                    $('#activeValue').removeClass('shimmer').text('');
                                    $('#expireValue').removeClass('shimmer').text('');
                                    $('#disableValue').removeClass('shimmer').text('');
                                }
                });
                
                
                
                
                
                function animateCount(el, start, end, duration) {
                        if (!el) return;

                        if (el.__countTimer) {
                            clearInterval(el.__countTimer);
                        }

                        if (start === end) {
                            el.textContent = end;
                            return;
                        }

                        const frameMs = 20;
                        const steps = Math.max(1, Math.floor(duration / frameMs));
                        let current = Number(start) || 0;
                        const delta = ((Number(end) || 0) - current) / steps;
                        let step = 0;

                        el.__countTimer = setInterval(function () {
                            step += 1;
                            current += delta;

                            if (step >= steps) {
                                clearInterval(el.__countTimer);
                                el.__countTimer = null;
                                current = Number(end) || 0;
                            }

                            el.textContent = Math.round(current);
                        }, frameMs);
                    }
                    
              
                
                

                let onlineStatsInitialized = false;
                function getDisplayNumber(elId) {
                    const el = document.getElementById(elId);
                    if (!el) return 0;
                    const clean = (el.textContent || '0').replace(/,/g, '').trim();
                    const val = parseInt(clean, 10);
                    return Number.isNaN(val) ? 0 : val;
                }

                function updateValueViaAjax() {
                            $.ajax({
                            url: baseUrl+'/subscriber_online_count_main_total/'+id+'/'+roles_id,
                            method: 'GET',
                            headers: dashboardHeaders(),
                            beforeSend: function() {
                                if (!onlineStatsInitialized) {
                                    $('.spinner').show();
                                    $('.online_area').hide();
                                    $('.spinner1').show();
                                    $('.online_area1').hide();
                                }
                            },
                            success: function(response) {
                                const totalOnlineStart = getDisplayNumber('totalOnline');
                                const totalActiveStart = getDisplayNumber('totalActive');
                                const totalExpireStart = getDisplayNumber('totalExpire');
                                const totalDisableStart = getDisplayNumber('totalDisable');
                                const totalOfflineStart = getDisplayNumber('totalOffline');

                                $('.spinner').hide();
                                $('.online_area').show();
                                $('.spinner1').hide();
                                $('.online_area1').show();
                                onlineStatsInitialized = true;

                                animateCount(document.getElementById('totalOnline'), totalOnlineStart, response.total_online.total_online, 900);
                                animateCount(document.getElementById('totalActive'), totalActiveStart, response.total_online.active_users, 900);
                                animateCount(document.getElementById('totalExpire'), totalExpireStart, response.total_online.expire_users, 900);
                                animateCount(document.getElementById('totalDisable'), totalDisableStart, response.total_online.disabled_users, 900);
                                animateCount(document.getElementById('totalOffline'), totalOfflineStart, response.total_online.offline_users, 900);
                                
                                
                                 var total = response.total_online.active_users;
                                 var offline = response.total_online.offline_users;
                                 var expire = response.total_online.expire_users;
                                 var disable = response.total_online.disabled_users;
                        
                        
                                 graph(total,expire,disable,offline);
                            },
                            error: function() {
                                $('.online_area').text('Error');
                                 $('.online_area1').text('Error');
                            }
                        });
                }

                let onlineRefreshTimer = null;
                function setOnlineAutoRefresh(intervalMs) {
                    if (onlineRefreshTimer) {
                        clearInterval(onlineRefreshTimer);
                    }

                    onlineRefreshTimer = setInterval(function () {
                        updateValueViaAjax();
                    }, intervalMs);
                }
                
               
                
                updateValueViaAjax();
                setOnlineAutoRefresh(parseInt($("#onlineRefreshInterval").val(), 10));
                
                $("#onlineRefreshInterval").on("change", function () {
                    const intervalMs = parseInt($(this).val(), 10);
                    setOnlineAutoRefresh(intervalMs);
                });
                
                
                 
                
        
                
                
                $(".refresh").on('click',function(){
                    updateValueViaAjax();
                });
                
                
                
                $.ajax({
                    url: baseUrl+'/manager/last5invoice/'+id,
                    method: 'POST',
                    headers: dashboardHeaders(),
                    beforeSend: function() {
                        $('#recent-topups-list').html('<li>Loading...</li>');
                    },
                    success: function(response) {
                        
                        let html = '';
                        response.forEach(function(item) {
                            
                           let amount =  Number(item.amount).toLocaleString('en-US', { minimumFractionDigits: 2 });
                            html += `
                                <li>
                                    <div class="d-flex align-items-top" style="justify-content: space-between;">
                                        
                                        <div class="d-flex">
                                            <div class="me-2">
                                                <span class="avatar avatar-sm fw-semibold">
                                                  
                                                    <img style="height:auto;" src="/build/assets/images/${item.payment_type == 'Jazzcash' 
                ? 'jazzcash' 
                : item.payment_type == '1Bill' 
                    ? '1bill' 
                    : 'cash'}.png">
                                                </span>
                                            </div>
                                            <div>
                                                <p class="fw-semibold mb-0">${item.recevierName}</p>
                                                <span class="text-muted fs-12">Remarks: ${item.remarks}</span><br>
                                                <span class="text-muted fs-10">${item.datetime}</span>
                                            </div>
                                            
                                        </div>
                                        <div>
                                        <div class="fw-semibold fs-15">${amount}</div>
                                        <div><span class="text-muted fs-10  text-${item.Invtype == 'Topup' ? 'success' : 'danger'}" style="float: right;">${item.Invtype}</span></div>
                                        </div>
                                    </div>
                                        
                                   
                                </li>
                            `;
                        });
                        $('#recent-topups-list').html(html);
                    },
                    error: function(xhr) {
                        $('#recent-topups-list').html('<li>Error loading data.</li>');
                    }
                });
                
                
                let topupMonthlyChart = null;

                function loadTopupMonthlyChart() {
                    $.ajax({
                        url: baseUrl + '/dashboard/topup-monthly/' + roles_id,
                        method: 'GET',
                        headers: dashboardHeaders(),
                        success: function(response) {
                            $('#topup-monthly-chart-loader').hide();
                            $('#topup-monthly-chart').show();

                            const primaryColor = getComputedStyle(document.documentElement)
                                .getPropertyValue('--primary-color').trim();

                            const options = {
                                series: [{
                                    name: 'Topup Send',
                                    data: response.data
                                }],
                                chart: {
                                    type: 'bar',
                                    height: 280,
                                    toolbar: { show: false },
                                    fontFamily: 'inherit'
                                },
                                colors: [primaryColor],
                                plotOptions: {
                                    bar: {
                                        borderRadius: 4,
                                        columnWidth: '45%',
                                        distributed: false
                                    }
                                },
                                dataLabels: { enabled: false },
                                grid: {
                                    borderColor: '#f1f1f1',
                                    strokeDashArray: 3
                                },
                                xaxis: {
                                    categories: response.labels,
                                    labels: {
                                        style: { fontSize: '11px' }
                                    }
                                },
                                yaxis: {
                                    labels: {
                                        formatter: function(val) {
                                            return Number(val).toLocaleString('en-US', {
                                                maximumFractionDigits: 0
                                            });
                                        }
                                    }
                                },
                                tooltip: {
                                    y: {
                                        formatter: function(val) {
                                            return Number(val).toLocaleString('en-US', {
                                                minimumFractionDigits: 2,
                                                maximumFractionDigits: 2
                                            });
                                        }
                                    }
                                },
                                fill: {
                                    type: 'gradient',
                                    gradient: {
                                        shade: 'light',
                                        type: 'vertical',
                                        shadeIntensity: 0.4,
                                        opacityFrom: 1,
                                        opacityTo: 0.75,
                                        stops: [0, 100]
                                    }
                                }
                            };

                            if (topupMonthlyChart) {
                                topupMonthlyChart.destroy();
                            }

                            topupMonthlyChart = new ApexCharts(
                                document.querySelector('#topup-monthly-chart'),
                                options
                            );
                            topupMonthlyChart.render();
                        },
                        error: function() {
                            $('#topup-monthly-chart-loader').html(
                                '<span class="text-danger fs-12">Failed to load chart.</span>'
                            );
                        }
                    });
                }

                $(document).ready(function() {
                    @if(empty($isHrm))
                    loadTopupMonthlyChart();
                    @endif
                });

                function graph(total,active,expire,disable){
                    
                     var ctx = document.getElementById('leads-source2');
      
      
                              var primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
                
                                var myChart = new Chart(ctx, {
                                    type: 'doughnut', // ya bar, line
                                    data: {
                                        datasets: [{
                                            data: [total, active, expire, disable],
                                            backgroundColor: [primaryColor, "#23B7E5", "#FFB11F", "#00CE94"]
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        cutout: '90%'
                                    }
                });
                    
                }
                
                
     
                

        </script>

      

      


       

    
@endsection