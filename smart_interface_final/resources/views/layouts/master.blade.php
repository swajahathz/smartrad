<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-toggled="close">

    <head>

        <!-- META DATA -->
		<meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=no'>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
       <meta name="description" content="{{ $domainSettings['description'] }}">


<meta name="author" content="SmartISPsolutions Team">
<meta name="keywords" content="radius billing system, ISP billing software, smartISPsolutions, free radius manager, internet billing system, PPPoE billing, broadband billing software, ISP management system, bandwidth manager, freeradius laravel, mikrotik billing, ISP automation, radius server GUI, smart isp, hotspot billing system, internet plan management">

        
        <!-- TITLE -->
		<title>{{ $domainSettings['title'] }}</title>

        <!-- FAVICON -->
        <link rel="icon" href="{{ $domainSettings['fav'] }}" type="image/png">

        <!-- BOOTSTRAP CSS -->
	    <link  id="style" href="{{asset('build/assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- ICONS CSS -->
        <link href="{{asset('build/assets/icon-fonts/icons.css')}}" rel="stylesheet">
        
        <!-- APP SCSS -->
        @vite(['resources/sass/app.scss'])


        @include('layouts.components.styles')

        <!-- MAIN JS -->
        <script src="{{asset('build/assets/main.js')}}"></script>

        @yield('styles')
        
        <style>
            :root {
                    {{ $domainSettings['primary'] }}
                }
                
                   {{ $domainSettings['sidebar'] }}  
                   
              :root {     
                   
                 /* Only apply to elements with custom-scroll class */
.custom-scroll::-webkit-scrollbar {
  width: 12px;
}

.custom-scroll::-webkit-scrollbar-track {
  background: #e0e0e0;
}

.custom-scroll::-webkit-scrollbar-thumb {
  background-color: #3498db;
  border-radius: 10px;
  border: 2px solid #ffffff;
}

.custom-scroll::-webkit-scrollbar-thumb:hover {
  background-color: #2980b9;
}
                    
                }
        </style>

	</head>

	<body>

        <!-- SWITCHER -->

        @include('layouts.components.switcher')

        <!-- END SWITCHER -->

        <!-- LOADER -->
		<div id="loader">
			<img src="{{asset('build/assets/images/media/loader.svg')}}" alt="">
		</div>
		<!-- END LOADER -->

        <!-- PAGE -->
		<div class="page">

            <!-- HEADER -->

            @include('layouts.components.header')

            <!-- END HEADER -->

            <!-- SIDEBAR -->
            
            

           @php
                        $apiUrll = config('app.api_base_url');
                    @endphp
                    
                   @php
                        $adminSidebar = 'admin_sidebar';
                        $franchiseSidebar = 'franchise_sidebar';
                        $dealerSidebar = 'dealer_sidebar';
                        $subdealerSidebar = 'subdealer_sidebar';
                    
                        // Fiber Beam
                        if ($apiUrll === 'https://api.fiber-beam.net/api') {
                            $adminSidebar = 'fiberbeam.admin_sidebar';
                            $franchiseSidebar = 'fiberbeam.franchise_sidebar';
                            $dealerSidebar = 'fiberbeam.dealer_sidebar';
                             $subdealerSidebar = 'fiberbeam.subdealer_sidebar';
                        }
                    
                        // Gerrys
                        if ($apiUrll === 'https://gerrysapi.smartispsolutions.net/api') {
                            $adminSidebar = 'gerrys.admin_sidebar';
                            $franchiseSidebar = 'gerrys.franchise_sidebar';
                            $dealerSidebar = 'gerrys.dealer_sidebar';
                            $subdealerSidebar = 'gerrys.subdealer_sidebar';
                            
                        }
                        if ($apiUrll === 'https://radiusapi.smartispsolutions.net/api') {
                            $adminSidebar = 'smartispsolutions.admin_sidebar';
                            $franchiseSidebar = 'smartispsolutions.franchise_sidebar';
                            $dealerSidebar = 'smartispsolutions.dealer_sidebar';
                            $subdealerSidebar = 'smartispsolutions.subdealer_sidebar';
                            
                        }
                    @endphp
                    
                    
                    @if ($roles_id == 1)
                        @include('layouts.components.radius.sidebar.superadmin_sidebar')
                    
                    @elseif ($roles_id == 2)
                        @include('layouts.components.radius.sidebar.' . $adminSidebar)
                    
                    @elseif ($roles_id == 3)
                        @include('layouts.components.radius.sidebar.' . $franchiseSidebar)
                    
                    @elseif ($roles_id == 4)
                        @include('layouts.components.radius.sidebar.' . $dealerSidebar)
                    
                    @elseif ($roles_id == 5)
                        @include('layouts.components.radius.sidebar.' . $subdealerSidebar)
                    
                    @elseif ($roles_id == 6)
                        @include('layouts.components.radius.sidebar.juniordealer_sidebar')
                    @endif


            <!-- END SIDEBAR -->

            <!-- MAIN-CONTENT -->

            <div class="main-content app-content">

                @yield('content')

            </div> 
            <!-- END MAIN-CONTENT -->

            <!-- SEARCH-MODAL -->

            @include('layouts.components.search-modal')

            @include('layouts.components.subscriber-profile-offcanvas')

            <!-- END SEARCH-MODAL -->

            <!-- FOOTER -->
            
            @include('layouts.components.footer')

            <!-- END FOOTER -->

		</div>
        <!-- END PAGE-->

        <!-- SCRIPTS -->

        @include('layouts.components.scripts')

        @yield('scripts')

        @if(Session::get('login_type') === 'HRM' && Session::get('hrm_user_id'))
        <script>
            if (window.jQuery) {
                $.ajaxSetup({
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader('X-HRM-USER-ID', '{{ Session::get('hrm_user_id') }}');
                    }
                });
            }
        </script>
        @endif

        <!-- STICKY JS -->
		<script src="{{asset('build/assets/sticky.js')}}"></script>

        <!-- APP JS -->
		@vite('resources/js/app.js')


        <!-- CUSTOM-SWITCHER JS -->
        @vite('resources/assets/js/custom-switcher.js')

        
        <!-- END SCRIPTS -->

        <link rel="stylesheet" href="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.css') }}">
        <script src="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

        @php
            $canViewNas = in_array((int) ($roles_id ?? 0), [1, 2], true);
            $enableGponMacPower = request()->getHost() === 'partnerz.alburakinternet.net.pk';
        @endphp
        
        <script>
        let encrypt_t = '{{ $token }}';
        let baseUrls = "{{ config('app.api_base_url') }}";
        const defaultUserImg = "{{ asset('build/assets/images/user.jpg') }}";
        const apiStorageBase = baseUrls.replace(/\/api\/?$/, '');
        const canViewNas = @json($canViewNas);
        const enableGponMacPower = @json($enableGponMacPower);
        const gponMacPowerUrl = "{{ url('/gpon-mac-power') }}";
        let offcanvasOnlineTimer = null;
        let offcanvasSessionRefreshTimer = null;
        let offcanvasSessionUsername = null;

        document.getElementById('subscriberProfileOffcanvas')?.addEventListener('hidden.bs.offcanvas', function() {
            stopOffcanvasSessionAutoRefresh();
        });

        function stopOffcanvasSessionAutoRefresh() {
            if (offcanvasSessionRefreshTimer) {
                clearInterval(offcanvasSessionRefreshTimer);
                offcanvasSessionRefreshTimer = null;
            }
            offcanvasSessionUsername = null;
            clearOffcanvasOnlineTimer();
        }

        function isOffcanvasProfileBusy() {
            return $('#offcanvas-recharge-processing').is(':visible')
                || $('#offcanvas-recharge-success').is(':visible');
        }

        function startOffcanvasSessionAutoRefresh(username) {
            stopOffcanvasSessionAutoRefresh();
            offcanvasSessionUsername = username;
            offcanvasSessionRefreshTimer = setInterval(function() {
                if (offcanvasSessionUsername) {
                    pollOffcanvasOnlineSession(offcanvasSessionUsername);
                }
            }, 5000);
        }

        function clearOffcanvasOnlineTimer() {
            if (offcanvasOnlineTimer) {
                clearInterval(offcanvasOnlineTimer);
                offcanvasOnlineTimer = null;
            }
        }

        function formatOffcanvasBytes(bytes) {
            const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
            const value = parseFloat(bytes || 0);
            if (!value) return '0 B';
            const i = Math.floor(Math.log(value) / Math.log(1024));
            const result = (value / Math.pow(1024, i)).toFixed(2);
            return `${result} ${sizes[i]}`;
        }

        function formatProfileDateTime(str) {
            if (!str) return '-';
            const d = new Date(str);
            if (isNaN(d.getTime())) return String(str);
            return d.toLocaleString();
        }

        function startOffcanvasOnlineTimer(startTimeStr) {
            clearOffcanvasOnlineTimer();
            if (!startTimeStr) return;

            const startTime = new Date(startTimeStr);
            if (isNaN(startTime.getTime())) return;

            function updateTimeDifference() {
                const currentTime = new Date();
                let difference = currentTime - startTime;
                if (difference < 0) difference = 0;

                let seconds = Math.floor(difference / 1000);
                let minutes = Math.floor(seconds / 60);
                let hours = Math.floor(minutes / 60);
                let days = Math.floor(hours / 24);

                seconds = seconds % 60;
                minutes = minutes % 60;
                hours = hours % 24;

                let displayText = '';
                if (days > 0) displayText += `${days}d `;
                if (hours > 0 || days > 0) displayText += `${hours}h `;
                if (minutes > 0 || hours > 0 || days > 0) displayText += `${minutes}m `;
                displayText += `${seconds}s`;

                $('#offcanvas-time-difference').text(displayText.trim());
            }

            updateTimeDifference();
            offcanvasOnlineTimer = setInterval(updateTimeDifference, 1000);
        }

        function updateOffcanvasUsageCircle(circleSelector, pctSelector, valueSelector, percent, gbValue, color) {
            const pct = Math.min(100, Math.max(0, percent));
            $(circleSelector).css({
                '--ring-pct': pct,
                '--ring-color': color
            });
            $(pctSelector).text(pct.toFixed(1) + '%');
            $(valueSelector).text(gbValue);
        }

        function loadOffcanvasDataUsage(username) {
            $.ajax({
                url: baseUrls + '/usagesingle/' + encodeURIComponent(username),
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (!response || (response.allowed == null && response.usage == null)) {
                        updateOffcanvasUsageCircle('#offcanvas-allowed-circle', '#offcanvas-allowed-pct', '#offcanvas-allowed-usage', 0, 'N/A', '#38bf94');
                        updateOffcanvasUsageCircle('#offcanvas-used-circle', '#offcanvas-used-pct', '#offcanvas-used-usage', 0, 'N/A', '#845adf');
                        updateOffcanvasUsageCircle('#offcanvas-remaining-circle', '#offcanvas-remaining-pct', '#offcanvas-remaining-usage', 0, 'N/A', '#e6533c');
                        return;
                    }

                    const allowedMb = parseFloat(response.allowed || 0);
                    const usageMb = parseFloat(response.usage || 0);
                    const remainingMb = parseFloat(response.remaining || 0);
                    const allowed = parseFloat((allowedMb / 1024).toFixed(2));
                    const usage = parseFloat((usageMb / 1024).toFixed(2));
                    const remaining = parseFloat((remainingMb / 1024).toFixed(2));

                    const usedPct = allowedMb > 0 ? (usageMb / allowedMb) * 100 : 0;
                    const remainingPct = allowedMb > 0 ? (remainingMb / allowedMb) * 100 : 0;

                    updateOffcanvasUsageCircle('#offcanvas-allowed-circle', '#offcanvas-allowed-pct', '#offcanvas-allowed-usage', 100, allowed + ' GB', '#38bf94');
                    updateOffcanvasUsageCircle('#offcanvas-used-circle', '#offcanvas-used-pct', '#offcanvas-used-usage', usedPct, usage + ' GB', '#845adf');
                    updateOffcanvasUsageCircle('#offcanvas-remaining-circle', '#offcanvas-remaining-pct', '#offcanvas-remaining-usage', remainingPct, remaining + ' GB', '#e6533c');
                },
                error: function() {
                    updateOffcanvasUsageCircle('#offcanvas-allowed-circle', '#offcanvas-allowed-pct', '#offcanvas-allowed-usage', 0, 'N/A', '#38bf94');
                    updateOffcanvasUsageCircle('#offcanvas-used-circle', '#offcanvas-used-pct', '#offcanvas-used-usage', 0, 'N/A', '#845adf');
                    updateOffcanvasUsageCircle('#offcanvas-remaining-circle', '#offcanvas-remaining-pct', '#offcanvas-remaining-usage', 0, 'N/A', '#e6533c');
                }
            });
        }

        function offcanvasNotify(type, title, message) {
            if (typeof showToast === 'function') {
                showToast(type, title, message);
                return;
            }
            if (typeof Swal !== 'undefined') {
                const icon = type.includes('success') ? 'success' : type.includes('danger') ? 'error' : 'warning';
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: icon,
                    title: title,
                    text: message,
                    showConfirmButton: false,
                    timer: 2800,
                    timerProgressBar: true
                });
            }
        }

        function loadOffcanvasRechargePreview(username) {
            $.ajax({
                url: baseUrls + '/recharge-preview/' + encodeURIComponent(username),
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(preview) {
                    if (!preview || preview.amount == null) {
                        $('#offcanvas-recharge-btn')
                            .data('amount', '')
                            .data('new-expiration', '');
                        return;
                    }

                    const amount = parseFloat(preview.amount).toFixed(2);
                    $('#offcanvas-recharge-btn')
                        .data('amount', amount)
                        .data('new-expiration', preview.new_expiration || '');
                },
                error: function() {
                    $('#offcanvas-recharge-btn')
                        .data('amount', '')
                        .data('new-expiration', '');
                }
            });
        }

        function hideOffcanvasRechargeStates() {
            $('#offcanvas-recharge-processing').hide();
            $('#offcanvas-recharge-success').hide();
            $('#subscriberProfileOffcanvasContent').show();
        }

        function showOffcanvasRechargeProcessing() {
            $('#subscriberProfileOffcanvasLoading').hide();
            $('#subscriberProfileOffcanvasError').hide();
            $('#subscriberProfileOffcanvasContent').hide();
            $('#offcanvas-recharge-success').hide();
            $('#offcanvas-recharge-processing').show();
        }

        function showOffcanvasRechargeSuccess(username) {
            $('#subscriberProfileOffcanvasLoading').hide();
            $('#subscriberProfileOffcanvasError').hide();
            $('#subscriberProfileOffcanvasContent').hide();
            $('#offcanvas-recharge-processing').hide();
            $('#offcanvas-recharge-success').show().attr('data-username', username);
        }

        function executeOffcanvasRecharge(username, status, nas) {
            const tranId = generateOffcanvasTranId();

            showOffcanvasRechargeProcessing();
            $('#offcanvas-recharge-loading').show();
            $('#offcanvas-recharge-btn').prop('disabled', true);

            $.ajax({
                url: baseUrls + '/cardrecharge/' + encodeURIComponent(username) + '/' + tranId,
                type: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.status === 1) {
                        if (status === 'expired' && nas) {
                            $.ajax({
                                url: baseUrls + '/subscriber/kick/' + encodeURIComponent(username) + '/' + encodeURIComponent(nas),
                                type: 'POST',
                                headers: {
                                    'Authorization': 'Bearer ' + encrypt_t,
                                    'Accept': 'application/json'
                                }
                            });
                        }

                        showOffcanvasRechargeSuccess(username);

                        if (typeof showToast === 'function') {
                            showToast('bg-success', 'Recharged Subscriber', response.msg || 'Recharge successful.');
                        }
                    } else if (response.status === 0) {
                        hideOffcanvasRechargeStates();
                        Swal.fire('Bad Transaction', response.error || response.message || 'Recharge failed.', 'error');
                    } else if (response.status === 501) {
                        hideOffcanvasRechargeStates();
                        Swal.fire('Server error', response.message || 'Server error.', 'error');
                    } else if (response.status === 404 || response.status === 500) {
                        hideOffcanvasRechargeStates();
                        Swal.fire('Recharge failed', response.message || response.error || 'Transaction failed.', 'error');
                    } else {
                        hideOffcanvasRechargeStates();
                        Swal.fire('Recharge', response.error || response.message || 'Recharge failed.', 'error');
                    }
                },
                error: function(xhr) {
                    hideOffcanvasRechargeStates();
                    let msg = 'Something went wrong.';
                    try {
                        const r = JSON.parse(xhr.responseText);
                        msg = r.error || r.message || msg;
                    } catch (err) {}
                    Swal.fire('Error', msg, 'error');
                },
                complete: function() {
                    $('#offcanvas-recharge-loading').hide();
                    $('#offcanvas-recharge-btn').prop('disabled', false);
                }
            });
        }

        $(document).on('click', '#offcanvas-recharge-refresh', function() {
            const username = $('#offcanvas-recharge-success').attr('data-username');
            if (username) {
                openSubscriberProfileOffcanvas(username);
            }
        });

        function generateOffcanvasTranId() {
            const arr = new Uint8Array(6);
            crypto.getRandomValues(arr);
            return Array.from(arr, b => b.toString(16).padStart(2, '0')).join('');
        }

        $(document).on('click', '#offcanvas-recharge-btn', function(e) {
            e.preventDefault();

            const username = $(this).data('username');
            const amount = $(this).data('amount');
            const newExpiration = $(this).data('new-expiration') || '-';
            const status = $(this).data('status');
            const nas = $(this).data('nas');

            const confirmText = amount
                ? `Recharge ${username} for PKR ${amount}?`
                : `Recharge ${username}?`;

            if (typeof Swal === 'undefined') {
                if (confirm(confirmText + (newExpiration !== '-' ? `\nNew Expiration: ${newExpiration}` : ''))) {
                    executeOffcanvasRecharge(username, status, nas);
                }
                return;
            }

            const rechargeHtml = `
                <div class="text-start" style="font-size:0.9rem;">
                    <p class="mb-2"><strong>User:</strong> ${escProfileHtml(username)}</p>
                    <p class="mb-2"><strong>Amount:</strong> PKR ${escProfileHtml(amount || '-')}</p>
                    <p class="mb-0"><strong>New Expiration:</strong> <span class="text-primary fw-semibold">${escProfileHtml(newExpiration)}</span></p>
                </div>
            `;

            Swal.fire({
                title: 'Confirm Recharge',
                html: rechargeHtml,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Recharge',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    executeOffcanvasRecharge(username, status, nas);
                }
            });
        });

        $(document).on('click', '#offcanvas-kick-btn', function(e) {
            e.preventDefault();

            const kickUsername = $(this).data('username');
            const nas = $(this).data('nas');

            if (!kickUsername || !nas) {
                offcanvasNotify('bg-warning', 'Kick failed', 'NAS information not available.');
                return;
            }

            $('#offcanvas-kick-loading').show();
            $('#offcanvas-kick-btn').prop('disabled', true);

            $.ajax({
                url: baseUrls + '/subscriber/kick/' + encodeURIComponent(kickUsername) + '/' + encodeURIComponent(nas),
                type: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.status === 1) {
                        pollOffcanvasOnlineSession(kickUsername);
                    } else if (response.status === 0) {
                        offcanvasNotify('bg-warning', 'Subscriber Not Online.', response.message || 'User is not online.');
                    } else if (response.status === 501) {
                        offcanvasNotify('bg-danger', 'Server error.', response.message || 'Radius server error.');
                    } else {
                        offcanvasNotify('bg-warning', 'Kick', response.message || 'Unable to kick subscriber.');
                    }
                },
                error: function() {
                    offcanvasNotify('bg-danger', 'Error', 'Something went wrong.');
                },
                complete: function() {
                    $('#offcanvas-kick-loading').hide();
                    $('#offcanvas-kick-btn').prop('disabled', false);
                }
            });
        });

        function escProfileHtml(str) {
            if (str == null || str === '') return '-';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function capitalizeProfileName(value) {
            const name = String(value || '').trim();
            return name ? name.charAt(0).toUpperCase() + name.slice(1) : '';
        }

        function profileDetailRow(label, value) {
            return `<div class="profile-detail-row">
                <span class="profile-detail-label">${escProfileHtml(label)}</span>
                <span class="profile-detail-value">${escProfileHtml(value)}</span>
            </div>`;
        }

        function loadOffcanvasMacPower(mac) {
            if (!enableGponMacPower || !mac) return;

            const $el = $('#offcanvas-session-power');
            if (!$el.length) return;

            $el.text('Loading...').removeClass('text-primary text-success text-warning text-danger text-muted');

            $.ajax({
                url: gponMacPowerUrl,
                type: 'GET',
                data: { mac: mac },
                success: function(res) {
                    if (!$el.length) return;

                    if (res.power != null && res.power !== '') {
                        const powerVal = parseFloat(res.power);
                        let cls = 'text-success';
                        if (!isNaN(powerVal)) {
                            if (powerVal < -30) cls = 'text-danger';
                            else if (powerVal < -27) cls = 'text-warning';
                        }
                        $el.text(res.power + ' dBm').removeClass('text-muted').addClass(cls);
                    } else {
                        $el.text('N/A').removeClass('text-primary text-success text-warning text-danger').addClass('text-muted');
                    }
                },
                error: function() {
                    $('#offcanvas-session-power').text('-').removeClass('text-primary text-success text-warning text-danger').addClass('text-muted');
                }
            });
        }

        function renderOffcanvasSessionInner(sub) {
            if (sub.onlinestatus == 1) {
                return `
                <div class="offcanvas-session-overview" id="offcanvas-session-section">
                    <div class="offcanvas-session-status">
                        <div class="offcanvas-session-status-top">
                            <div class="d-flex align-items-center gap-2">
                                <span class="offcanvas-live-indicator"><span></span></span>
                                <div>
                                    <span class="offcanvas-session-eyebrow">Status</span>
                                    <div class="fw-bold text-success">Online</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="text-end">
                                    <span class="offcanvas-session-eyebrow">Connected for</span>
                                    <div class="fw-semibold text-success fs-12" id="offcanvas-time-difference">-</div>
                                </div>
                                <button type="button" class="offcanvas-kick-action" id="offcanvas-kick-btn"
                                    data-username="${sub.username}" data-nas="${sub.nas || ''}">
                                    <i class="bx bx-log-out-circle"></i><span>Kick</span>
                                </button>
                                <span class="spinner-border spinner-border-sm text-danger" id="offcanvas-kick-loading" style="display:none;" role="status" aria-hidden="true"></span>
                            </div>
                        </div>
                    </div>

                    <div class="offcanvas-session-traffic">
                        <div>
                            <span class="traffic-icon download"><i class="bx bx-down-arrow-alt"></i></span>
                            <span class="offcanvas-session-eyebrow">Download</span>
                            <strong id="offcanvas-session-download-bytes">${formatOffcanvasBytes(sub.download)}</strong>
                        </div>
                        <div>
                            <span class="traffic-icon upload"><i class="bx bx-up-arrow-alt"></i></span>
                            <span class="offcanvas-session-eyebrow">Upload</span>
                            <strong id="offcanvas-session-upload-bytes">${formatOffcanvasBytes(sub.upload)}</strong>
                        </div>
                    </div>

                    <div class="offcanvas-session-grid">
                        <div class="offcanvas-session-item">
                            <span class="offcanvas-session-item-icon is-blue"><i class="bx bx-globe"></i></span>
                            <div><span>IP Address</span><strong>${escProfileHtml(sub.ipaddress)}</strong></div>
                        </div>
                        <div class="offcanvas-session-item">
                            <span class="offcanvas-session-item-icon is-purple"><i class="bx bx-chip"></i></span>
                            <div><span>Session MAC</span><strong>${escProfileHtml(sub.mac)}</strong></div>
                        </div>
                    ${enableGponMacPower ? `
                        <div class="offcanvas-session-item">
                            <span class="offcanvas-session-item-icon is-orange"><i class="bx bx-signal-5"></i></span>
                            <div><span>Power (dBm)</span><strong id="offcanvas-session-power">-</strong></div>
                        </div>
                    ` : ''}
                    ${canViewNas ? `
                        <div class="offcanvas-session-item">
                            <span class="offcanvas-session-item-icon is-cyan"><i class="bx bx-server"></i></span>
                            <div><span>NAS</span><strong>${escProfileHtml(sub.nas)}</strong></div>
                        </div>
                    ` : ''}
                        <div class="offcanvas-session-item is-wide">
                            <span class="offcanvas-session-item-icon is-green"><i class="bx bx-time-five"></i></span>
                            <div><span>Login Time</span><strong>${escProfileHtml(formatProfileDateTime(sub.onlinestarttime))}</strong></div>
                        </div>
                    </div>

                </div>`;
            }

            return `
                <div class="offcanvas-session-overview" id="offcanvas-session-section">
                    <div class="offcanvas-session-status is-offline">
                        <div class="d-flex align-items-center gap-2">
                            <span class="offcanvas-live-indicator is-offline"><span></span></span>
                            <div>
                                <span class="offcanvas-session-eyebrow">Status</span>
                                <div class="fw-bold text-danger">Offline</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="offcanvas-session-eyebrow">Last Offline</span>
                            <div class="fw-semibold fs-12">${escProfileHtml(sub.last_log_off)}</div>
                        </div>
                    </div>
                </div>`;
        }

        function renderOffcanvasLiveSessionBlock(sub) {
            const title = sub.onlinestatus == 1 ? 'Online Session' : 'Session';
            return `
                <div class="profile-detail-section" id="offcanvas-live-session-wrap">
                    <div class="profile-detail-title">${title}</div>
                    ${renderOffcanvasSessionInner(sub)}
                </div>`;
        }

        function renderOffcanvasBillingTab(sub) {
            return `
                ${profileDetailRow('Package', sub.srvid?.srvname)}
                ${profileDetailRow('Expiration', sub.expiration)}
                ${profileDetailRow('Static IP', sub.staticIp)}
                ${profileDetailRow('MAC', sub.macss)}
                ${profileDetailRow('Billing ID', sub.billing_id)}`;
        }

        function renderOffcanvasTabsSection(sub) {
            return `
                <div class="profile-detail-section px-0">
                    <ul class="nav nav-tabs tab-style-2 nav-justified mb-0 d-sm-flex d-block border-bottom border-block-end-dashed offcanvas-profile-tabs" id="offcanvas-profile-tabs" role="tablist" data-username="${escProfileHtml(sub.username)}">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="offcanvas-billing-tab" data-bs-toggle="tab" data-bs-target="#offcanvas-tab-billing" type="button" role="tab">
                                <i class="ri-bill-line me-1 align-middle"></i>Billing Info
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="offcanvas-logs-tab" data-bs-toggle="tab" data-bs-target="#offcanvas-tab-logs" type="button" role="tab">
                                <i class="ri-file-list-3-line me-1 align-middle"></i>Logs
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="offcanvas-sessions-tab" data-bs-toggle="tab" data-bs-target="#offcanvas-tab-sessions" type="button" role="tab">
                                <i class="ri-history-line me-1 align-middle"></i>Sessions
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content offcanvas-tab-content px-3 pt-3 pb-2">
                        <div class="tab-pane fade show active" id="offcanvas-tab-billing" role="tabpanel">
                            ${renderOffcanvasBillingTab(sub)}
                        </div>
                        <div class="tab-pane fade" id="offcanvas-tab-logs" role="tabpanel">
                            <div id="offcanvas-logs-body" class="text-muted fs-12 py-2">Open this tab to load logs.</div>
                        </div>
                        <div class="tab-pane fade" id="offcanvas-tab-sessions" role="tabpanel">
                            <div id="offcanvas-sessions-body" class="text-muted fs-12 py-2">Open this tab to load sessions.</div>
                        </div>
                    </div>
                </div>`;
        }

        function loadOffcanvasSessions(username) {
            const $sessionsTab = $('#offcanvas-tab-sessions');
            if ($sessionsTab.data('loaded') === username) return;

            $('#offcanvas-sessions-body').html('<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>');

            $.ajax({
                url: baseUrls + '/sessionsingle/' + encodeURIComponent(username),
                type: 'GET',
                data: { draw: 1, start: 0, length: 15 },
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    const sessions = Array.isArray(response) ? response : (response.data || []);
                    if (!sessions.length) {
                        $('#offcanvas-sessions-body').html('<p class="text-muted fs-12 mb-0 py-2">No sessions found.</p>');
                        $sessionsTab.data('loaded', username);
                        return;
                    }

                    let rows = '';
                    sessions.forEach(function(session, index) {
                        const isOnline = !session.acctstoptime || session.acctstoptime === 'Online' || session.acctstoptime === 'Nil';
                        const endTime = isOnline ? '<span class="badge bg-success-transparent">Online</span>' : escProfileHtml(session.acctstoptime || '-');
                        rows += `
                            <tr class="${isOnline ? 'table-success-transparent' : ''}">
                                <td>${index + 1}</td>
                                <td>${escProfileHtml(session.acctstarttime || '-')}</td>
                                <td>${endTime}</td>
                                <td>${escProfileHtml(session.duration || '-')}</td>
                                <td class="text-success">${escProfileHtml(session.download || '-')}</td>
                                <td class="text-danger">${escProfileHtml(session.upload || '-')}</td>
                                <td>${escProfileHtml(session.framedipaddress || '-')}</td>
                                <td>${escProfileHtml(session.nasipaddress || '-')}</td>
                                <td>${escProfileHtml(session.callingstationid || '-')}</td>
                            </tr>`;
                    });

                    const html = `
                        <div class="table-responsive offcanvas-sessions-table-wrap">
                            <table class="table table-bordered table-sm text-nowrap mb-0 offcanvas-sessions-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Duration</th>
                                        <th>Download</th>
                                        <th>Upload</th>
                                        <th>IP</th>
                                        <th>NAS</th>
                                        <th>MAC</th>
                                    </tr>
                                </thead>
                                <tbody>${rows}</tbody>
                            </table>
                        </div>`;

                    $('#offcanvas-sessions-body').html(html);
                    $sessionsTab.data('loaded', username);
                },
                error: function() {
                    $('#offcanvas-sessions-body').html('<p class="text-danger fs-12 mb-0 py-2">Failed to load sessions.</p>');
                }
            });
        }

        function loadOffcanvasAuthLogs(username) {
            const $logsTab = $('#offcanvas-tab-logs');
            if ($logsTab.data('loaded') === username) return;

            $('#offcanvas-logs-body').html('<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>');

            $.ajax({
                url: baseUrls + '/bad_logs_single/' + encodeURIComponent(username),
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(logs) {
                    if (!Array.isArray(logs) || logs.length === 0) {
                        $('#offcanvas-logs-body').html('<p class="text-muted fs-12 mb-0 py-2">No logs found.</p>');
                        $logsTab.data('loaded', username);
                        return;
                    }

                    let html = '<div class="offcanvas-logs-list">';
                    logs.slice(0, 25).forEach(function(log) {
                        const typeClass = (log.type || '').toLowerCase().includes('wrong') ? 'text-danger' : 'text-primary';
                        html += `
                            <div class="offcanvas-log-item">
                                <div class="d-flex justify-content-between gap-2 mb-1">
                                    <span class="fw-semibold ${typeClass}">${escProfileHtml(log.type || log.reply || '-')}</span>
                                    <span class="offcanvas-log-meta">${escProfileHtml(log.authdate || '-')}</span>
                                </div>
                                <div class="offcanvas-log-meta">NAS: ${escProfileHtml(log.nas || '-')} | MAC: ${escProfileHtml(log.mac || '-')}</div>
                            </div>`;
                    });
                    html += '</div>';
                    $('#offcanvas-logs-body').html(html);
                    $logsTab.data('loaded', username);
                },
                error: function() {
                    $('#offcanvas-logs-body').html('<p class="text-danger fs-12 mb-0 py-2">Failed to load logs.</p>');
                }
            });
        }

        $(document).on('shown.bs.tab', '#offcanvas-profile-tabs [data-bs-toggle="tab"]', function(e) {
            const target = $(e.target).attr('data-bs-target');
            const username = $('#offcanvas-profile-tabs').data('username');
            if (target === '#offcanvas-tab-logs' && username) {
                loadOffcanvasAuthLogs(username);
            }
            if (target === '#offcanvas-tab-sessions' && username) {
                loadOffcanvasSessions(username);
            }
        });

        function renderOffcanvasEnableBadge(sub) {
            return sub.subscriber_enable == 1
                ? '<span class="profile-avatar-state is-enabled"><i class="bx bx-check-circle"></i> Enabled</span>'
                : '<span class="profile-avatar-state is-disabled"><i class="bx bx-block"></i> Disabled</span>';
        }

        function renderOffcanvasStatusRibbon(sub) {
            return sub.status === 'active'
                ? '<span class="offcanvas-status-ribbon is-active">Active</span>'
                : '<span class="offcanvas-status-ribbon is-expired">Expired</span>';
        }

        function updateOffcanvasHeaderBadges(sub) {
            $('#offcanvas-avatar-state')
                .toggleClass('is-enabled', sub.subscriber_enable == 1)
                .toggleClass('is-disabled', sub.subscriber_enable != 1);
            $('#offcanvas-enable-badge').html(renderOffcanvasEnableBadge(sub));
            $('#offcanvas-status-ribbon').html(renderOffcanvasStatusRibbon(sub));
        }

        function updateOffcanvasSessionSection(sub) {
            const $wrap = $('#offcanvas-live-session-wrap');
            if (!$wrap.length) return;

            $wrap.replaceWith(renderOffcanvasLiveSessionBlock(sub));
            updateOffcanvasHeaderBadges(sub);

            if (sub.onlinestatus == 1 && sub.onlinestarttime) {
                startOffcanvasOnlineTimer(sub.onlinestarttime);
            } else {
                clearOffcanvasOnlineTimer();
            }

            if (sub.onlinestatus == 1 && sub.mac) {
                loadOffcanvasMacPower(sub.mac);
            }
        }

        function pollOffcanvasOnlineSession(username) {
            if (!username || isOffcanvasProfileBusy()) return;

            $.ajax({
                url: baseUrls + '/subscribersingle/' + encodeURIComponent(username),
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(data) {
                    const sub = Array.isArray(data) ? data[0] : null;
                    if (!sub || data.message) return;
                    updateOffcanvasSessionSection(sub);
                }
            });
        }

        function renderSubscriberProfileOffcanvas(sub) {
            const fullName = [sub.firstname, sub.lastname]
                .filter(Boolean)
                .map(capitalizeProfileName)
                .join(' ') || sub.username;
            const pic = sub.profile_pic
                ? apiStorageBase + '/storage/' + String(sub.profile_pic).replace(/^\//, '')
                : defaultUserImg;

            let html = `
                <div class="profile-offcanvas-header">
                    <div id="offcanvas-status-ribbon">${renderOffcanvasStatusRibbon(sub)}</div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="profile-avatar-wrap ${sub.subscriber_enable == 1 ? 'is-enabled' : 'is-disabled'}" id="offcanvas-avatar-state">
                            <img src="${pic}" class="profile-offcanvas-avatar" alt="">
                            <span id="offcanvas-enable-badge">${renderOffcanvasEnableBadge(sub)}</span>
                        </div>
                        <div class="profile-header-content">
                            <h6 class="fw-bold mb-1">${escProfileHtml(fullName)}</h6>
                            <p class="text-muted mb-2 fs-12">${escProfileHtml(sub.username)}</p>
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <button type="button" class="offcanvas-recharge-action" id="offcanvas-recharge-btn"
                                    data-username="${sub.username}"
                                    data-amount=""
                                    data-status="${sub.status || ''}"
                                    data-nas="${sub.nas || ''}">
                                    <span class="offcanvas-recharge-icon"><i class="bx bx-wallet"></i></span>
                                    <span class="offcanvas-recharge-copy">
                                        <span class="offcanvas-recharge-label">Recharge</span>
                                    </span>
                                    <i class="bx bx-chevron-right offcanvas-recharge-arrow"></i>
                                    <span class="spinner-border spinner-border-sm" id="offcanvas-recharge-loading" style="display:none;" role="status" aria-hidden="true"></span>
                                </button>
                                <a href="/subscriber_info/${encodeURIComponent(sub.username)}"
                                    class="offcanvas-recharge-action offcanvas-profile-action">
                                    <span class="offcanvas-recharge-icon"><i class="bx bx-user-circle"></i></span>
                                    <span class="offcanvas-recharge-copy">
                                        <span class="offcanvas-recharge-label">Open Profile</span>
                                        <span class="offcanvas-recharge-amount">Full details</span>
                                    </span>
                                    <i class="bx bx-chevron-right offcanvas-recharge-arrow"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>`;

            html += renderOffcanvasLiveSessionBlock(sub);

            html += `
                <div class="profile-detail-section">
                    <div class="profile-detail-title">Data Usage</div>
                    <div class="d-flex justify-content-around align-items-start gap-2 flex-wrap py-1">
                        <div class="offcanvas-usage-item">
                            <div class="offcanvas-usage-circle" id="offcanvas-allowed-circle" style="--ring-pct:0; --ring-color:#38bf94;">
                                <span id="offcanvas-allowed-pct">-</span>
                            </div>
                            <p class="fs-11 text-muted mb-0 mt-2">Allowed</p>
                            <p class="fs-12 fw-semibold mb-0 text-success" id="offcanvas-allowed-usage">Loading...</p>
                        </div>
                        <div class="offcanvas-usage-item">
                            <div class="offcanvas-usage-circle" id="offcanvas-used-circle" style="--ring-pct:0; --ring-color:#845adf;">
                                <span id="offcanvas-used-pct">-</span>
                            </div>
                            <p class="fs-11 text-muted mb-0 mt-2">Used</p>
                            <p class="fs-12 fw-semibold mb-0 text-primary" id="offcanvas-used-usage">Loading...</p>
                        </div>
                        <div class="offcanvas-usage-item">
                            <div class="offcanvas-usage-circle" id="offcanvas-remaining-circle" style="--ring-pct:0; --ring-color:#e6533c;">
                                <span id="offcanvas-remaining-pct">-</span>
                            </div>
                            <p class="fs-11 text-muted mb-0 mt-2">Remaining</p>
                            <p class="fs-12 fw-semibold mb-0 text-danger" id="offcanvas-remaining-usage">Loading...</p>
                        </div>
                    </div>
                </div>`;

            html += renderOffcanvasTabsSection(sub);

            return html;
        }

        function applySubscriberProfileOffcanvas(sub) {
            $('#subscriberProfileOffcanvasError').hide();
            $('#subscriberProfileOffcanvasLabel').text(sub.username + ' — Profile');
            $('#subscriberProfileOffcanvasContent').html(renderSubscriberProfileOffcanvas(sub)).show();
            $('#offcanvas-tab-logs').removeData('loaded');
            $('#offcanvas-tab-sessions').removeData('loaded');
            loadOffcanvasDataUsage(sub.username);
            loadOffcanvasRechargePreview(sub.username);

            if (sub.onlinestatus == 1 && sub.onlinestarttime) {
                startOffcanvasOnlineTimer(sub.onlinestarttime);
            } else {
                clearOffcanvasOnlineTimer();
            }

            if (sub.onlinestatus == 1 && sub.mac) {
                loadOffcanvasMacPower(sub.mac);
            }

            startOffcanvasSessionAutoRefresh(sub.username);
        }

        function fetchSubscriberProfileOffcanvas(username, options) {
            const opts = options || {};
            const silent = opts.silent === true;

            if (!username) return;

            $.ajax({
                url: baseUrls + '/subscribersingle/' + encodeURIComponent(username),
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + encrypt_t,
                    'Accept': 'application/json'
                },
                success: function(data) {
                    const sub = Array.isArray(data) ? data[0] : null;
                    if (!sub || data.message) {
                        if (!silent) {
                            $('#subscriberProfileOffcanvasLoading').hide();
                            $('#subscriberProfileOffcanvasErrorText').text(data?.message || 'Subscriber not found.');
                            $('#subscriberProfileOffcanvasError').show();
                            stopOffcanvasSessionAutoRefresh();
                        }
                        return;
                    }

                    if (!silent) {
                        $('#subscriberProfileOffcanvasLoading').hide();
                    }

                    applySubscriberProfileOffcanvas(sub);
                },
                error: function(xhr) {
                    if (silent) return;

                    $('#subscriberProfileOffcanvasLoading').hide();
                    let msg = 'Failed to load profile.';
                    try {
                        const r = JSON.parse(xhr.responseText);
                        msg = r.message || msg;
                    } catch (e) {}
                    $('#subscriberProfileOffcanvasErrorText').text(msg);
                    $('#subscriberProfileOffcanvasError').show();
                    stopOffcanvasSessionAutoRefresh();
                }
            });
        }

        function openSubscriberProfileOffcanvas(username) {
            if (!username) return;

            const searchModalEl = document.getElementById('searchModal');
            const searchModal = searchModalEl ? bootstrap.Modal.getInstance(searchModalEl) : null;
            if (searchModal) {
                searchModal.hide();
            }

            stopOffcanvasSessionAutoRefresh();
            hideOffcanvasRechargeStates();

            $('#subscriberProfileOffcanvasLoading').show();
            $('#subscriberProfileOffcanvasContent').hide().empty();
            $('#subscriberProfileOffcanvasError').hide();
            $('#subscriberProfileOffcanvasLabel').text('Subscriber Profile');

            const el = document.getElementById('subscriberProfileOffcanvas');
            const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(el);
            offcanvas.show();

            fetchSubscriberProfileOffcanvas(username, { silent: false });
        }

        $(document).on('click', '.search-subscriber-profile', function(e) {
            e.preventDefault();
            e.stopPropagation();
            openSubscriberProfileOffcanvas($(this).data('username'));
        });

        $(document).on('click', 'tr.search-result-row', function(e) {
            if ($(e.target).closest('a[href^="/manager/profile"]').length) return;
            if ($(e.target).closest('.search-subscriber-profile').length) return;
            openSubscriberProfileOffcanvas($(this).data('username'));
        });


$('#searchModal').on('shown.bs.modal', function () {
    $('#dashboard-search').trigger('focus');
  });
  
  
$(document).on('click', '.list-group-item', function() {
    $("#results").hide();
      
      
      let u = $(this).data('username');
      
      $("#dashboard-search").val(u);
      
         $("#dashboard_search_according").show();
                $("#dashboard_search_spinner").show();
                $("#dashboard_subscriber_found").hide();
                
                var query = $("#dashboard-search").val();
                
                 $.ajax({
                        url: baseUrls+"/dashboard_search/"+u+"/10",
                        type: "POST",
                        headers: {
                            "Authorization": "Bearer " + encrypt_t, // token header me send karna
                            "Accept": "application/json"
                        },
                        success: function (response) {
                            console.log(response);
                            const roleMap = {
                                        2: "Admin",
                                        3: "Franchise",
                                        4: "Dealer",
                                        5: "Sub Dealer",
                                        6: "Junior Dealer"
                                    };
                            
                             let html = "";
                             let NOW = new Date(); // current date/time
                                    $.each(response.results, function (index, item) {
                                        let roleName = roleMap[item.owner?.roles_id] ?? "-";
                                        
                                           // parse expiration date from string to Date
                                        let expirationDate = new Date(item.expiration);
                                    
                                        let color = "#6fff6f1c"; // default color
                                        let expired_c = "primary";
                                        if (expirationDate < NOW) {
                                            color = "#ff000014"; // expired
                                            expired_c = "danger";
                                        }
                                        html += `
                                            <tr class="search-result-row" data-username="${item.username}" style="background-color:${color}; cursor:pointer;">
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="lh-1">
                                                            <span class="avatar avatar-sm avatar-rounded bg-${item.online_status == 1 ? 'success' : 'danger'}-transparent fw-semibold">
                                                                ${item.online_status == 1 ? 'Online' : 'Offline'}
                                                            </span>
                                                        </div>
                                                        <div class="ms-2">
                                                            <p class="fw-semibold mb-0 d-flex align-items-center">
                                                                <a href="javascript:void(0);" class="search-subscriber-profile" data-username="${item.username}">${item.firstname ?? ""} ${item.lastname ?? ""}</a>
                                                            </p>
                                                            <p class="fs-12 text-muted mb-0 search-subscriber-profile" data-username="${item.username}" style="cursor:pointer;">${item.username ?? ""}</p>
                                                            <p class="fs-12 text-${expired_c} mb-0">${item.expiration ?? "-"}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>${item.mobile ?? "-"}</td>
                                                <td><div class="btn-group ms-auto">
                        <a href="/manager/profile/${item.owner.managername ?? "-"}" class="btn btn-sm btn-primary-light">${item.owner.managername ?? "-"}</a>
                        <button class="btn btn-sm btn-primary">${roleName}</button>
                    </div></td>
                                            </tr>
                                        `;
                                    });
                            
                                    $("#dashboard_search_result").html(html);
                                    $("#dashboard_subscriber_found").html(response.total_found);
                                    
                                    $("#dashboard_subscriber_found").show();
                                    $("#dashboard_search_spinner").hide();
                                    
                        },
                        error: function (xhr) {
                            console.error("Error:", xhr.responseText);
                        }
                    });
      
  })

            // $("#dashboard-search").on('keyup',function(){
                
            //     $("#dashboard_search_according").show();
            //     $("#dashboard_search_spinner").show();
            //     $("#dashboard_subscriber_found").hide();
                
            //     var query = $("#dashboard-search").val();
                
            //      $.ajax({
            //             url: baseUrls+"/dashboard_search/"+query+"/10",
            //             type: "POST",
            //             headers: {
            //                 "Authorization": "Bearer " + encrypt_t, // token header me send karna
            //                 "Accept": "application/json"
            //             },
            //             success: function (response) {
            //                 const roleMap = {
            //                             2: "Admin",
            //                             3: "Franchise",
            //                             4: "Dealer",
            //                             5: "Sub Dealer",
            //                             6: "Junior Dealer"
            //                         };
                            
            //                  let html = "";
            //                         $.each(response.results, function (index, item) {
            //                             let roleName = roleMap[item.owner?.roles_id] ?? "-";
            //                             html += `
            //                                 <tr>
            //                                     <td>
            //                                         <div class="d-flex">
            //                                             <div class="lh-1">
            //                                                 <span class="avatar avatar-sm avatar-rounded bg-${item.online_status == 1 ? 'success' : 'danger'}-transparent fw-semibold">
            //                                                     ${item.online_status == 1 ? 'Online' : 'Offline'}
            //                                                 </span>
            //                                             </div>
            //                                             <div class="ms-2">
            //                                                 <p class="fw-semibold mb-0 d-flex align-items-center">
            //                                                     <a href="/subscriber_info/${item.username}">${item.firstname ?? ""} ${item.lastname ?? ""}</a>
            //                                                 </p>
            //                                                 <p class="fs-12 text-muted mb-0">${item.username ?? ""}</p>
            //                                             </div>
            //                                         </div>
            //                                     </td>
            //                                     <td>${item.mobile ?? "-"}</td>
            //                                     <td><div class="btn-group ms-auto">
            //             <a href="/manager/profile/${item.owner.managername ?? "-"}" class="btn btn-sm btn-primary-light">${item.owner.managername ?? "-"}</a>
            //             <button class="btn btn-sm btn-primary">${roleName}</button>
            //         </div></td>
            //                                 </tr>
            //                             `;
            //                         });
                            
            //                         $("#dashboard_search_result").html(html);
            //                         $("#dashboard_subscriber_found").html(response.total_found);
                                    
            //                         $("#dashboard_subscriber_found").show();
            //                         $("#dashboard_search_spinner").hide();
                                    
            //             },
            //             error: function (xhr) {
            //                 console.error("Error:", xhr.responseText);
            //             }
            //         });
            //     });
            
             $(document).ready(function() {
            $('#dashboard-search').on('keyup', function() {
                
                $("#results").show();
                let query = $(this).val();
                let type = $("#type").val();
                let u_idd = "{{ session('user_id') }}";
                
                
                

                if (query.length > 1) {
                    $.ajax({
                        url: baseUrls+"/dashboard_search_all_type/"+type+"/"+encodeURIComponent(query)+"/10/"+u_idd,
                        type: 'GET',
                        headers: {
                            'Authorization': 'Bearer ' + encrypt_t,
                            'Accept': 'application/json'
                        },
                        data: { query: query },
                         success: function(data) {
                    $('#results').empty().removeClass('d-none');

                    if (data.length > 0) {
                        data.forEach(item => {
                            $('#results').append(`
                                <li class="list-group-item" data-username="${item.username}">
                                    <strong>${item.result}</strong>
                                </li>
                            `);
                        });
                    } else {
                        $('#results').append(`<li class="list-group-item text-muted">No results found</li>`);
                    }
                }
                    });
                } else {
                    $('#result').empty();
                }
            });
        });
                
           
        </script>

	</body>
</html>
