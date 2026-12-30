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
                        <h1 class="page-title fw-semibold fs-18 mb-0">Panel Settings</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Panel Setting</li>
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
                                        <div class="col-xl-2" style="background-color: #edededa6;padding: 10px;">
                                            <nav class="nav nav-tabs flex-column nav-style-5" role="tablist">
                                                
                                                <a class="nav-link active" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#serversetting" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Server Policy</a>
                                                        
                                                         <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#serverinfo" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Server Info</a>
                                                        
                                                        
                                                        <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#popup" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Banner Popup</a>
                                                        
                                                           <a class="nav-link" data-bs-toggle="tab" role="tab"
                                                    aria-current="page" href="#notice" aria-selected="true"><i
                                                        class="ri-home-smile-line me-2 align-middle d-inline-block"></i>Notice</a>

                                                    @include('radius.manager.admin.partials.panel-settings-domain-binding', ['section' => 'nav'])
                                                    @include('radius.manager.admin.partials.panel-settings-sync', ['section' => 'nav'])
                                                    @include('radius.manager.admin.partials.panel-settings-api', ['section' => 'nav'])
                                                    @include('radius.manager.admin.partials.panel-settings-erp', ['section' => 'nav'])
                                                        
                                              
                                        
                                            </nav>
                                        </div>
                                        
                                        <div class="col-xl-10">
                                            <div class="tab-content mt-2 mt-xl-0">
                                                
                                                <div class="tab-pane show active text-muted" id="serversetting"
                                                    role="tabpanel" style="padding:5px;">
                                                    
                                                    <div class="table-responsive">
                                                        <table id="permission" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Mac Lock</label>
                                                                            </div>
                                                                            
                                                                            <div class="form-check form-switch mb-2">
                                                                                <input class="form-check-input" id="updatemac" type="checkbox" role="switch" @if($setting['setting'][0]['mac_binding_enabled'] == 1) checked
                                                                    @endif>
                                                                    
                                                                   
                                                                            </div>
                                                                        </div>
                                                                        </th>
                                                                    <th></th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <!--<div>-->
                                                                            <!--    <label>Service Change</label>-->
                                                                            <!--</div>-->
                                                                            
                                                                            <!--<div class="form-check form-switch mb-2">-->
                                                                            <!--    <input class="form-check-input" id="edit_service" type="checkbox" role="switch">-->
                                                                            <!--</div>-->
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="4">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label class="mb-0">Default Mac Lock</label>
                                                                                <div class="text-muted" style="font-size:11px;">Franchise through Junior Dealer. On or off applies to all of them.</div>
                                                                            </div>
                                                                            <div class="form-check form-switch mb-0">
                                                                                @php
                                                                                    $macLockDefault = (int) ($setting['setting'][0]['mac_lock_default'] ?? 0);
                                                                                @endphp
                                                                                <input class="form-check-input" id="mac_lock_default" type="checkbox" role="switch" @if($macLockDefault === 1) checked @endif>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="4">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label class="mb-0">Realtime Graph</label>
                                                                            </div>
                                                                            <div style="min-width:200px;">
                                                                                @php
                                                                                    $graphType = $setting['setting'][0]['realtime_graph_type'] ?? 'meter';
                                                                                @endphp
                                                                                <select id="realtime_graph_type" class="form-select form-select-sm">
                                                                                    <option value="meter" {{ $graphType === 'meter' ? 'selected' : '' }}>Meter</option>
                                                                                    <option value="wave" {{ $graphType === 'wave' ? 'selected' : '' }}>Wave Lines</option>
                                                                                    <option value="bar" {{ $graphType === 'bar' ? 'selected' : '' }}>Bar Lines</option>
                                                                                    <option value="spline" {{ $graphType === 'spline' ? 'selected' : '' }}>Spline Points</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="4">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label class="mb-0">Manager Approval</label>
                                                                                <div class="text-muted" style="font-size:11px;">Dealer / Sub-dealer create only</div>
                                                                            </div>
                                                                            <div style="min-width:220px;">
                                                                                @php
                                                                                    $managerApprovalMode = $setting['setting'][0]['manager_approval_mode'] ?? 'auto';
                                                                                @endphp
                                                                                <select id="manager_approval_mode" class="form-select form-select-sm">
                                                                                    <option value="auto" {{ $managerApprovalMode === 'auto' ? 'selected' : '' }}>Auto Approval</option>
                                                                                    <option value="required" {{ $managerApprovalMode === 'required' ? 'selected' : '' }}>Approval Required</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="4">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label class="mb-0">Custom Tax Invoice</label>
                                                                                <div class="text-muted" style="font-size:11px;">Off by default. When on, recharge asks for the customer selling price and tax is calculated on that amount.</div>
                                                                            </div>
                                                                            <div class="form-check form-switch mb-0">
                                                                                @php
                                                                                    $customTaxInvoice = (int) ($setting['setting'][0]['custom_tax_invoice'] ?? 0);
                                                                                @endphp
                                                                                <input class="form-check-input" id="custom_tax_invoice" type="checkbox" role="switch" @if($customTaxInvoice === 1) checked @endif>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="4">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label class="mb-0">Print Invoice Included Tax</label>
                                                                                <div class="text-muted" style="font-size:11px;">Off by default. When on, the printed invoice total is shown as tax included, with SRB Tax (14.18956%) and Adv. Tax (13.04348%) shown below it.</div>
                                                                            </div>
                                                                            <div class="form-check form-switch mb-0">
                                                                                @php
                                                                                    $printTaxIncluded = (int) ($setting['setting'][0]['print_tax_included'] ?? 0);
                                                                                @endphp
                                                                                <input class="form-check-input" id="print_tax_included" type="checkbox" role="switch" @if($printTaxIncluded === 1) checked @endif>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="4">
                                                                        <div class="d-flex justify-content-between align-items-center">
                                                                            <div>
                                                                                <label class="mb-0" for="clear_radacct_months">Clear Radacct Logs</label>
                                                                                <div class="text-muted" style="font-size:11px;">Never by default. Session logs older than the selected period are deleted daily at 3 AM, for the whole RADIUS server.</div>
                                                                            </div>
                                                                            <div style="min-width:160px;">
                                                                                @php
                                                                                    $clearRadacctMonths = (int) ($setting['setting'][0]['clear_radacct_months'] ?? 0);
                                                                                @endphp
                                                                                <select class="form-select form-select-sm" id="clear_radacct_months">
                                                                                    @foreach([0 => 'Never', 3 => '3 Month', 6 => '6 Month', 12 => '1 Year', 24 => '2 Year'] as $months => $label)
                                                                                    <option value="{{ $months }}" @if($clearRadacctMonths === $months) selected @endif>{{ $label }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                    
                                                    
                                                </div>
                                             <div class="tab-pane text-muted" id="serverinfo" role="tabpanel" style="padding:5px;">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div><span class="fw-semibold text-dark">Live Server Usage</span> <span class="badge bg-success-transparent ms-1" id="statsLive"><i class="ri-record-circle-fill me-1"></i>LIVE</span></div>
                                                    <small class="text-muted" id="statsMeta">&nbsp;</small>
                                                </div>
                                                <div class="alert alert-warning py-2 d-none" id="statsMsg" style="font-size:12px;"></div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-xl-4 col-md-6">
                                                        <div class="card border shadow-none mb-0 h-100">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <span class="text-muted fw-semibold" style="font-size:12px;letter-spacing:.5px;">CPU</span>
                                                                        <h3 class="mb-0 fw-bold" id="cpuPct" style="color:#3b82f6;">--%</h3>
                                                                        <small class="text-muted" id="cpuSub">&nbsp;</small>
                                                                    </div>
                                                                    <span class="avatar avatar-md rounded-circle" style="background:#3b82f61f;color:#3b82f6;"><i class="ri-cpu-line fs-18"></i></span>
                                                                </div>
                                                                <div id="cpuChart" style="min-height:130px;margin:0 -10px -15px -10px;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-md-6">
                                                        <div class="card border shadow-none mb-0 h-100">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <span class="text-muted fw-semibold" style="font-size:12px;letter-spacing:.5px;">RAM</span>
                                                                        <h3 class="mb-0 fw-bold" id="ramPct" style="color:#10b981;">--%</h3>
                                                                        <small class="text-muted" id="ramSub">&nbsp;</small>
                                                                    </div>
                                                                    <span class="avatar avatar-md rounded-circle" style="background:#10b9811f;color:#10b981;"><i class="ri-database-2-line fs-18"></i></span>
                                                                </div>
                                                                <div id="ramChart" style="min-height:130px;margin:0 -10px -15px -10px;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-md-6">
                                                        <div class="card border shadow-none mb-0 h-100">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <span class="text-muted fw-semibold" style="font-size:12px;letter-spacing:.5px;">HDD</span>
                                                                        <h3 class="mb-0 fw-bold" id="diskPct" style="color:#f59e0b;">--%</h3>
                                                                        <small class="text-muted" id="diskSub">&nbsp;</small>
                                                                    </div>
                                                                    <span class="avatar avatar-md rounded-circle" style="background:#f59e0b1f;color:#f59e0b;"><i class="ri-hard-drive-2-line fs-18"></i></span>
                                                                </div>
                                                                <div id="diskChart" style="min-height:130px;margin:0 -10px -15px -10px;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <div class="card border shadow-none mb-0 h-100">
                                                            <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                                <div>
                                                                    <span class="text-muted fw-semibold" style="font-size:12px;letter-spacing:.5px;">FREERADIUS</span>
                                                                    <div id="freeradius"><span class="badge bg-light text-muted">Checking...</span></div>
                                                                </div>
                                                                <div id="btnresart" class="d-flex gap-2"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card border shadow-none mb-0 h-100">
                                                            <div class="card-body p-3">
                                                                <span class="text-muted fw-semibold" style="font-size:12px;letter-spacing:.5px;">MYSQL</span>
                                                                <div id="mysql"><span class="badge bg-light text-muted">Checking...</span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                  <table id="permission" class="table table-bordered text-nowrap w-100">
                                                            <thead>
                                                                <tr>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Session</label><br>
                                                                                <p class="text-muted f-10" style="font-size: 10px;">After click wait 10 mint for session refresh</p>
                                                                            </div>
                                                                            
                                                                            <div id="sessionrefresh"><button class="btn btn-warning btn-sm">Refresh Session</button></div>
                                                                        </div>
                                                                    </th>
                                                                    <th></th>
                                                                    <th>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div>
                                                                                <label>Expire Online</label><br>
                                                                                <p class="text-muted f-10" style="font-size: 10px;">Kick only users who are expired and still online</p>
                                                                            </div>
                                                                            <div>
                                                                                <button type="button" class="btn btn-danger btn-sm" id="kickExpireOnlineBtn">Kick All Expire Sessions</button>
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                    
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                </div>

                                                
                                              <div class="tab-pane text-muted" id="popup" role="tabpanel" style="padding:5px;">
                                                    <form id="popupForm" enctype="multipart/form-data">
                                                
                                                        <div class="row">
                                                
                                                            <div class="col-xl-12 d-flex mb-2" style="align-items: center;">
                                                                <label class="form-label" style="margin:0 10px 0 0;">Popup</label>
                                                
                                                                <select class="form-select" name="enable_popup">
                                                                    <option value="1" {{ $server[0]['enable_popup'] == 1 ? 'selected' : '' }}>Enable</option>
                                                                    <option value="0" {{ $server[0]['enable_popup'] == 0 ? 'selected' : '' }}>Disable</option>
                                                                </select>
                                                            </div>
                                                
                                                            <div class="col-xl-12 d-flex mb-2" style="align-items: center;">
                                                                <label class="form-label" style="margin:0 10px 0 0;">Banner</label>
                                                                <input type="file" class="form-control" name="popup_img">
                                                            </div>
                                                
                                                            <div class="col-xl-12 mb-2">
                                                                @php
                                                                    $cleanUrl = rtrim(str_replace('/api', '', config('app.api_base_url')), '/');
                                                                @endphp
                                                
                                                                @if(!empty($server[0]['popup_img_url']))
                                                                    <img id="popupPreview"
                                                                         src="{{ $cleanUrl . $server[0]['popup_img_url'] }}"
                                                                         alt="Popup Image"
                                                                         style="border-radius:8px;">
                                                                @endif
                                                            </div>
                                                
                                                            <div class="col-xl-12 d-flex mb-2" style="justify-content: end;">
                                                                <button type="submit" class="btn btn-primary w-100">Update</button>
                                                            </div>
                                                
                                                        </div>
                                                
                                                    </form>
                                                </div>

                                                
                                                <div class="tab-pane text-muted" id="notice" role="tabpanel" style="padding:5px;">
                                                    <form id="noticeForm">
                                                        <div class="row">
                                                
                                                            <div class="col-xl-12 d-flex mb-2" style="align-items: center;">
                                                                <div class="col-xl-2">
                                                                    <label class="form-label" style="margin:0 10px 0 0;">Notice</label>
                                                                </div>
                                                                <div class="col-xl-10">
                                                                    <select class="form-select" name="enable_notice" id="enable_notice">
                                                                        <option value="1" {{ $server[0]['enable_notice'] == 1 ? 'selected' : '' }}>Enable</option>
                                                                        <option value="0" {{ $server[0]['enable_notice'] == 0 ? 'selected' : '' }}>Disable</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                
                                                            <div class="col-xl-12 d-flex mb-2" style="align-items: center;">
                                                                <div class="col-xl-2">
                                                                    <label class="form-label" style="margin:0 10px 0 0;">Notice Text:</label>
                                                                </div>
                                                                <div class="col-xl-10">
                                                                    <textarea class="form-control" name="notice_txt" id="notice_txt" rows="3">{{ $server[0]['notice_txt'] }}</textarea>
                                                                </div>
                                                            </div>
                                                
                                                            <div class="col-xl-12 d-flex mb-2" style="justify-content: end;">
                                                                <button type="button" class="btn btn-primary w-100" id="noticeBtn">Update</button>
                                                            </div>
                                                
                                                        </div>
                                                    </form>
                                                </div>

                                                @include('radius.manager.admin.partials.panel-settings-domain-binding', ['section' => 'content'])
                                                @include('radius.manager.admin.partials.panel-settings-sync', ['section' => 'content'])
                                                @include('radius.manager.admin.partials.panel-settings-api', ['section' => 'content'])
                                                @include('radius.manager.admin.partials.panel-settings-erp', ['section' => 'content'])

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
        <script src="{{asset('build/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

        <script>
        
        let encrypt = "{{ $token }}";
        let baseUrl = "{{ config('app.api_base_url') }}";
        let loginby = "{{ $user_name }}";
        let user_id = "{{ $user_id }}";
        
        
        // DELETE FUNCTION
$("#updatemac").on('change', function () {
                // Get the current state of the checkbox
                $('.loadingBtn').show();
                const isChecked = this.checked;
                let value;
                

                if (isChecked) {
                    value = 1;
                } else {
                    value = 0;
                }
                

                         $.ajax({
                            url: baseUrl+'/setting/1/'+value,  // Replace with your API endpoint
                            type: 'GET',
                            headers: {
                                'Authorization': 'Bearer '+ encrypt, // Include token if needed
                                'Accept': 'application/json'
                            },
                        success: function (response) {

                            if (response.status === 1) {

                                if(response.status === 1){
                                    showToast("bg-success","Mac Policy",response.msg)
                                }
                                
                                // $('#subscriber_form')[0].reset();

                            }
                            else if (response.status === 501) {
                                //RADIUS SERVER ERROR
                                showToast("bg-danger","Server error. ",response.msg)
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

$("#mac_lock_default").on('change', function () {
                $('.loadingBtn').show();
                const value = this.checked ? 1 : 0;
                const box = this;

                $.ajax({
                    url: baseUrl + '/setting/5/' + value,
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.status === 1) {
                            showToast("bg-success", "Default Mac Lock", response.msg);
                        } else if (response.status === 501) {
                            box.checked = !box.checked;
                            showToast("bg-danger", "Server error.", response.msg);
                        } else {
                            box.checked = !box.checked;
                            showAlert(response.msg || response.message || 'Update failed', "danger");
                        }
                    },
                    error: function () {
                        box.checked = !box.checked;
                        showAlert('Something Wrong!', "danger");
                    },
                    complete: function () {
                        $('.loadingBtn').hide();
                    }
                });
            });

$("#realtime_graph_type").on('change', function () {
                $('.loadingBtn').show();
                const value = this.value;

                $.ajax({
                    url: baseUrl + '/setting/3/' + encodeURIComponent(value),
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.status === 1) {
                            showToast("bg-success", "Graph Policy", response.msg);
                        } else if (response.status === 501) {
                            showToast("bg-danger", "Server error.", response.msg);
                        } else if (response.status === 500 || response.status === 404) {
                            showAlert(response.message || response.msg || 'Update failed', "danger");
                        } else {
                            showAlert(response.msg || 'Update failed', "danger");
                        }
                    },
                    error: function () {
                        showAlert('Something Wrong!', "danger");
                    },
                    complete: function () {
                        $('.loadingBtn').hide();
                    }
                });
            });

$("#custom_tax_invoice").on('change', function () {
                $('.loadingBtn').show();
                const value = this.checked ? 1 : 0;
                const box = this;

                $.ajax({
                    url: baseUrl + '/setting/6/' + value,
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.status === 1) {
                            showToast("bg-success", "Custom Tax Invoice", response.msg);
                        } else if (response.status === 501) {
                            box.checked = !box.checked;
                            showToast("bg-danger", "Server error.", response.msg);
                        } else {
                            box.checked = !box.checked;
                            showAlert(response.msg || response.message || 'Update failed', "danger");
                        }
                    },
                    error: function () {
                        box.checked = !box.checked;
                        showAlert('Something Wrong!', "danger");
                    },
                    complete: function () {
                        $('.loadingBtn').hide();
                    }
                });
            });

$("#print_tax_included").on('change', function () {
                $('.loadingBtn').show();
                const value = this.checked ? 1 : 0;
                const box = this;

                $.ajax({
                    url: baseUrl + '/setting/7/' + value,
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.status === 1) {
                            showToast("bg-success", "Print Invoice Included Tax", response.msg);
                        } else {
                            box.checked = !box.checked;
                            showAlert(response.msg || response.message || 'Update failed', "danger");
                        }
                    },
                    error: function () {
                        box.checked = !box.checked;
                        showAlert('Something Wrong!', "danger");
                    },
                    complete: function () {
                        $('.loadingBtn').hide();
                    }
                });
            });

let clearRadacctSaved = $("#clear_radacct_months").val();

$("#clear_radacct_months").on('change', function () {
                const select = this;
                const value = select.value;
                const label = select.options[select.selectedIndex].text;

                Swal.fire({
                    title: 'Are you sure?',
                    text: value === '0'
                        ? 'Radacct logs will never be cleared.'
                        : 'Session logs older than ' + label + ' will be permanently deleted for the whole RADIUS server, daily at 3 AM. Deleted logs cannot be recovered.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, confirm',
                    cancelButtonText: 'Cancel'
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        select.value = clearRadacctSaved;
                        return;
                    }

                    $('.loadingBtn').show();
                    $.ajax({
                        url: baseUrl + '/setting/8/' + value,
                        type: 'GET',
                        headers: {
                            'Authorization': 'Bearer ' + encrypt,
                            'Accept': 'application/json'
                        },
                        success: function (response) {
                            if (response && response.status === 1) {
                                clearRadacctSaved = value;
                                showToast("bg-success", "Clear Radacct Logs", response.msg);
                            } else {
                                select.value = clearRadacctSaved;
                                showAlert((response && (response.msg || response.message)) || 'Update failed', "danger");
                            }
                        },
                        error: function () {
                            select.value = clearRadacctSaved;
                            showAlert('Something Wrong!', "danger");
                        },
                        complete: function () {
                            $('.loadingBtn').hide();
                        }
                    });
                });
            });

$("#manager_approval_mode").on('change', function () {
                $('.loadingBtn').show();
                const value = this.value;

                $.ajax({
                    url: baseUrl + '/setting/4/' + encodeURIComponent(value),
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.status === 1) {
                            showToast("bg-success", "Manager Approval", response.msg);
                        } else if (response.status === 501) {
                            showToast("bg-danger", "Server error.", response.msg);
                        } else if (response.status === 500 || response.status === 404) {
                            showAlert(response.message || response.msg || 'Update failed', "danger");
                        } else {
                            showAlert(response.msg || 'Update failed', "danger");
                        }
                    },
                    error: function () {
                        showAlert('Something Wrong!', "danger");
                    },
                    complete: function () {
                        $('.loadingBtn').hide();
                    }
                });
            });
            
$("#popupForm").on("submit", function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: baseUrl+"/serverpopupnoticeupdate/"+user_id,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            "Authorization": "Bearer "+ encrypt // if required
        },
        success: function (res) {
            console.log(res);
           showToast("bg-success","Popup",res.message)
setTimeout(function () {
        location.reload();
    }, 1000);
          
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            alert("Error Occurred!");
        }
    });
});            
$('#noticeBtn').click(function () {

    let formData = {
        enable_notice: $("#enable_notice").val(),
        notice_txt: $("#notice_txt").val()
    };

    $.ajax({
        url: baseUrl+"/serverpopupnoticeupdate/"+user_id,
        type: "POST",
        data: formData,
        headers: {
            "Authorization": "Bearer "+encrypt,
        },
        success: function (res) {
            console.log(res);
            showToast("bg-success", "Notice", res.message);

         
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            showToast("bg-danger", "Error", "Something went wrong");
        }
    });

});

(function adminDomainBinding() {
    function hideAddDomainModal() {
        var el = document.getElementById('addDomainModal');
        if (el && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        }
        $('#domainNameInput').val('');
    }

    function roleLabel(roleId) {
        roleId = Number(roleId);
        if (roleId === 1) return 'Super Admin';
        if (roleId === 2) return 'Admin';
        if (roleId === 3) return 'Franchise Manager';
        if (roleId === 4) return 'Dealer Manager';
        if (roleId === 5) return 'Sub Dealer Manager';
        return 'Manager';
    }

    function escapeHtml(value) {
        return $('<div/>').text(value || '').html();
    }

    function includeStatusText(includeAll) {
        return Number(includeAll) === 1 ? 'Included all sub managers' : 'Not Include all sub managers';
    }

    function managerItem(manager, domainId, assigned, mode) {
        mode = mode || 'allow';
        var managerId = assigned ? manager.m_id : manager.user_id;
        var managerRole = assigned ? manager.m_role : manager.roles_id;
        var managerName = assigned && manager.manager ? manager.manager.managername : manager.managername;
        var checked = assigned ? ' checked' : '';
        var checkboxClass = mode === 'restrict' ? 'restricted-domain-manager-checkbox' : 'domain-manager-checkbox';
        var includeClass = mode === 'restrict' ? 'restricted-domain-include-child' : 'domain-include-child';
        var statusClass = mode === 'restrict' ? 'restricted-domain-include-status' : 'domain-include-status';
        var includeUi = assigned
            ? '<div class="small text-muted ' + statusClass + ' mt-1">' + includeStatusText(manager.all) + '</div>'
            : '<div class="form-check mt-1">' +
                '<input class="form-check-input ' + includeClass + '" type="checkbox">' +
                '<label class="form-check-label small">Include all sub managers</label>' +
            '</div>';

        return '<div class="domain-manager-item">' +
            '<div class="d-flex align-items-center" style="justify-content: space-between;">' +
                '<div class="d-flex align-items-center">' +
                    '<input type="checkbox" class="' + checkboxClass + ' me-2" value="1"' + checked +
                        ' data-manager-id="' + managerId + '"' +
                        ' data-roles-id="' + managerRole + '"' +
                        ' data-m-id="' + managerId + '"' +
                        ' data-domain-id="' + domainId + '">' +
                    '<div class="fw-semibold">' +
                        escapeHtml(managerName) + ' (<small class="text-muted">' + roleLabel(managerRole) + '</small>)' +
                    '</div>' +
                '</div>' +
                includeUi +
            '</div>' +
        '</div>';
    }

    function renderAdminDomains(domains) {
        var $tbody = $('#adminDomainBindingTbody');
        $tbody.empty();
        if (!domains || domains.length === 0) {
            $tbody.append('<tr><td colspan="3" class="text-muted text-center py-3">No domains bound yet.</td></tr>');
            return;
        }
        domains.forEach(function (row, idx) {
            $tbody.append(
                '<tr>' +
                    '<td>' + (idx + 1) + '</td>' +
                    '<td>' + $('<div/>').text(row.domain).html() + '</td>' +
                    '<td>' +
                        '<button type="button" class="btn btn-outline-primary btn-sm me-1 admin-domain-assign-btn" data-bs-toggle="modal" data-bs-target="#assignDomainManagerModal" data-domain-id="' + row.id + '" data-domain-name="' + escapeHtml(row.domain) + '">' +
                            '<i class="ri-user-add-line"></i>' +
                        '</button>' +
                        '<button type="button" class="btn btn-outline-danger btn-sm me-1 admin-domain-restrict-btn" data-bs-toggle="modal" data-bs-target="#restrictDomainManagerModal" data-domain-id="' + row.id + '" data-domain-name="' + escapeHtml(row.domain) + '">' +
                            '<i class="ri-forbid-line"></i>' +
                        '</button>' +
                        '<button type="button" class="btn btn-outline-danger btn-sm admin-domain-delete-btn" data-domain-id="' + row.id + '">' +
                            '<i class="ri-delete-bin-line"></i>' +
                        '</button>' +
                    '</td>' +
                '</tr>'
            );
        });
    }

    function loadAvailableDomainManagers(domainId, assignedManagerIds) {
        $('#domainAvailableManagers').html('<div class="text-muted text-center py-3">Loading managers...</div>');
        $.ajax({
            url: baseUrl + '/manager/hierarchy',
            method: 'GET',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                var html = '';
                if (!Array.isArray(response)) {
                    $('#domainAvailableManagers').html('<div class="text-muted text-center py-3">No managers available.</div>');
                    return;
                }
                response.forEach(function (manager) {
                    if (assignedManagerIds.includes(Number(manager.user_id))) {
                        return;
                    }
                    html += managerItem(manager, domainId, false, 'allow');
                });
                $('#domainAvailableManagers').html(html || '<div class="text-muted text-center py-3">No managers available.</div>');
            },
            error: function () {
                $('#domainAvailableManagers').html('<div class="text-danger text-center py-3">Could not load managers.</div>');
            }
        });
    }

    function loadAssignedDomainManagers(domainId) {
        $('#domainAssignedManagers').html('<div class="text-muted text-center py-3">Loading assigned managers...</div>');
        $('#domainAvailableManagers').empty();
        $.ajax({
            url: baseUrl + '/admindomainmanagers/' + domainId,
            method: 'GET',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                var assignedManagerIds = [];
                var html = '';
                if (response.status === 1 && Array.isArray(response.domain_managers)) {
                    response.domain_managers.forEach(function (manager) {
                        assignedManagerIds.push(Number(manager.m_id));
                        html += managerItem(manager, domainId, true, 'allow');
                    });
                }
                $('#domainAssignedManagers').html(html || '<div class="text-muted text-center py-3">No managers assigned.</div>');
                loadAvailableDomainManagers(domainId, assignedManagerIds);
            },
            error: function () {
                $('#domainAssignedManagers').html('<div class="text-danger text-center py-3">Could not load assigned managers.</div>');
                loadAvailableDomainManagers(domainId, []);
            }
        });
    }

    function loadAvailableRestrictedDomainManagers(domainId, restrictedManagerIds) {
        $('#restrictedDomainAvailableManagers').html('<div class="text-muted text-center py-3">Loading managers...</div>');
        $.ajax({
            url: baseUrl + '/manager/hierarchy',
            method: 'GET',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                var html = '';
                if (!Array.isArray(response)) {
                    $('#restrictedDomainAvailableManagers').html('<div class="text-muted text-center py-3">No managers available.</div>');
                    return;
                }
                response.forEach(function (manager) {
                    if (restrictedManagerIds.includes(Number(manager.user_id))) {
                        return;
                    }
                    html += managerItem(manager, domainId, false, 'restrict');
                });
                $('#restrictedDomainAvailableManagers').html(html || '<div class="text-muted text-center py-3">No managers available.</div>');
            },
            error: function () {
                $('#restrictedDomainAvailableManagers').html('<div class="text-danger text-center py-3">Could not load managers.</div>');
            }
        });
    }

    function loadRestrictedDomainManagers(domainId) {
        $('#restrictedDomainManagers').html('<div class="text-muted text-center py-3">Loading restricted managers...</div>');
        $('#restrictedDomainAvailableManagers').empty();
        $.ajax({
            url: baseUrl + '/admindomainrestrictedmanagers/' + domainId,
            method: 'GET',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                var restrictedManagerIds = [];
                var html = '';
                if (response.status === 1 && Array.isArray(response.restricted_managers)) {
                    response.restricted_managers.forEach(function (manager) {
                        restrictedManagerIds.push(Number(manager.m_id));
                        html += managerItem(manager, domainId, true, 'restrict');
                    });
                }
                $('#restrictedDomainManagers').html(html || '<div class="text-muted text-center py-3">No managers restricted.</div>');
                loadAvailableRestrictedDomainManagers(domainId, restrictedManagerIds);
            },
            error: function () {
                $('#restrictedDomainManagers').html('<div class="text-danger text-center py-3">Could not load restricted managers.</div>');
                loadAvailableRestrictedDomainManagers(domainId, []);
            }
        });
    }

    function loadAdminDomains() {
        $('#adminDomainBindingTbody').html(
            '<tr id="adminDomainBindingLoadingRow"><td colspan="3" class="text-muted text-center py-3">Loading…</td></tr>'
        );
        $('.loadingBtn').show();
        $.ajax({
            url: baseUrl + '/admindomain',
            type: 'GET',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (res) {
                if (res.status === 1 && Array.isArray(res.domains)) {
                    renderAdminDomains(res.domains);
                } else {
                    $('#adminDomainBindingTbody').html('<tr><td colspan="3" class="text-center text-danger py-3">Could not load domains.</td></tr>');
                }
            },
            error: function () {
                $('#adminDomainBindingTbody').html('<tr><td colspan="3" class="text-center text-danger py-3">Could not load domains.</td></tr>');
            },
            complete: function () {
                $('.loadingBtn').hide();
            }
        });
    }

    $('a[data-bs-toggle="tab"][href="#domainbinding"]').on('shown.bs.tab', function () {
        loadAdminDomains();
    });

    $('#adminDomainModalAddBtn').on('click', function () {
        var raw = ($('#domainNameInput').val() || '').trim();
        if (!raw) {
            showToast('bg-danger', 'Domain binding', 'Enter a domain name.');
            return;
        }
        $('.loadingBtn').show();
        $.ajax({
            url: baseUrl + '/admindomainadd',
            type: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            data: { domain: raw },
            success: function (res) {
                if (res.status === 1) {
                    showToast('bg-success', 'Domain binding', res.msg || 'Added');
                    hideAddDomainModal();
                    loadAdminDomains();
                } else if (res.status === 2) {
                    showToast('bg-warning', 'Domain binding', res.msg || 'Duplicate');
                } else {
                    showToast('bg-danger', 'Domain binding', res.msg || 'Failed');
                }
            },
            error: function (xhr) {
                var msg = 'Something went wrong';
                if (xhr.responseJSON && xhr.responseJSON.msg) msg = xhr.responseJSON.msg;
                showToast('bg-danger', 'Domain binding', msg);
            },
            complete: function () {
                $('.loadingBtn').hide();
            }
        });
    });

    $(document).on('click', '.admin-domain-assign-btn', function () {
        var domainId = $(this).data('domain-id');
        var domainName = $(this).data('domain-name') || '-';
        $('#domainManagerDomainId').val(domainId);
        $('#domainManagerDomainName').text(domainName);
        $('#domainAssignedManagers').empty();
        $('#domainAvailableManagers').empty();
        loadAssignedDomainManagers(domainId);
    });

    $(document).on('click', '.admin-domain-restrict-btn', function () {
        var domainId = $(this).data('domain-id');
        var domainName = $(this).data('domain-name') || '-';
        $('#restrictedDomainManagerDomainId').val(domainId);
        $('#restrictedDomainManagerDomainName').text(domainName);
        $('#restrictedDomainManagers').empty();
        $('#restrictedDomainAvailableManagers').empty();
        loadRestrictedDomainManagers(domainId);
    });

    $(document).on('change', '.domain-include-child', function () {
        var managerCheckbox = this.closest('.domain-manager-item').querySelector('.domain-manager-checkbox');
        managerCheckbox.checked = this.checked;
        managerCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
    });

    $(document).on('change', '.domain-manager-checkbox', function () {
        var checkbox = this;
        var managerItemNode = checkbox.closest('.domain-manager-item');
        var domainId = $('#domainManagerDomainId').val();
        var managerId = checkbox.getAttribute('data-manager-id') || checkbox.getAttribute('data-m-id');
        var rolesId = checkbox.getAttribute('data-roles-id');

        if (checkbox.checked) {
            var includeChildChecked = managerItemNode.querySelector('.domain-include-child')?.checked ? 1 : 0;
            checkbox.setAttribute('data-m-id', managerId);
            checkbox.setAttribute('data-domain-id', domainId);

            $.ajax({
                url: baseUrl + '/assignmanagerdomain',
                method: 'POST',
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer ' + encrypt,
                    'Accept': 'application/json'
                },
                data: JSON.stringify({
                    m_id: managerId,
                    m_role: rolesId,
                    all: includeChildChecked,
                    domain_id: domainId
                }),
                success: function (response) {
                    if (response.status === 1) {
                        showToast('bg-success', 'Assigned', response.message || 'Manager assigned successfully.');
                    }
                },
                error: function () {
                    showToast('bg-danger', 'Domain binding', 'Could not assign manager.');
                    checkbox.checked = false;
                }
            });

            var includeStatusNode = managerItemNode.querySelector('.domain-include-status');
            if (!includeStatusNode) {
                var formCheck = managerItemNode.querySelector('.form-check');
                if (formCheck) {
                    formCheck.outerHTML = '<div class="small text-muted domain-include-status mt-1">' + includeStatusText(includeChildChecked) + '</div>';
                }
            } else {
                includeStatusNode.textContent = includeStatusText(includeChildChecked);
            }

            $('#domainAssignedManagers .text-muted.text-center').remove();
            document.getElementById('domainAssignedManagers').appendChild(managerItemNode);
            return;
        }

        $.ajax({
            url: baseUrl + '/unassignmanagerdomain/' + (checkbox.getAttribute('data-m-id') || managerId) + '/' + domainId,
            method: 'POST',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    showToast('bg-success', 'Unassigned', response.message || 'Manager removed successfully.');
                }
            },
            error: function () {
                showToast('bg-danger', 'Domain binding', 'Could not remove manager.');
                checkbox.checked = true;
            }
        });

        var includeStatusNode = managerItemNode.querySelector('.domain-include-status');
        if (includeStatusNode) {
            includeStatusNode.outerHTML = '<div class="form-check mt-1">' +
                '<input class="form-check-input domain-include-child" type="checkbox">' +
                '<label class="form-check-label small">Include all sub managers</label>' +
            '</div>';
        }

        $('#domainAvailableManagers .text-muted.text-center').remove();
        document.getElementById('domainAvailableManagers').prepend(managerItemNode);
    });

    $(document).on('change', '.restricted-domain-include-child', function () {
        var managerCheckbox = this.closest('.domain-manager-item').querySelector('.restricted-domain-manager-checkbox');
        managerCheckbox.checked = this.checked;
        managerCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
    });

    $(document).on('change', '.restricted-domain-manager-checkbox', function () {
        var checkbox = this;
        var managerItemNode = checkbox.closest('.domain-manager-item');
        var domainId = $('#restrictedDomainManagerDomainId').val();
        var managerId = checkbox.getAttribute('data-manager-id') || checkbox.getAttribute('data-m-id');
        var rolesId = checkbox.getAttribute('data-roles-id');

        if (checkbox.checked) {
            var includeChildChecked = managerItemNode.querySelector('.restricted-domain-include-child')?.checked ? 1 : 0;
            checkbox.setAttribute('data-m-id', managerId);
            checkbox.setAttribute('data-domain-id', domainId);

            $.ajax({
                url: baseUrl + '/restrictmanagerdomain',
                method: 'POST',
                contentType: 'application/json',
                headers: {
                    'Authorization': 'Bearer ' + encrypt,
                    'Accept': 'application/json'
                },
                data: JSON.stringify({
                    m_id: managerId,
                    m_role: rolesId,
                    all: includeChildChecked,
                    domain_id: domainId
                }),
                success: function (response) {
                    if (response.status === 1) {
                        showToast('bg-success', 'Restricted', response.message || 'Manager restricted successfully.');
                    }
                },
                error: function () {
                    showToast('bg-danger', 'Domain binding', 'Could not restrict manager.');
                    checkbox.checked = false;
                }
            });

            var includeStatusNode = managerItemNode.querySelector('.restricted-domain-include-status');
            if (!includeStatusNode) {
                var formCheck = managerItemNode.querySelector('.form-check');
                if (formCheck) {
                    formCheck.outerHTML = '<div class="small text-muted restricted-domain-include-status mt-1">' + includeStatusText(includeChildChecked) + '</div>';
                }
            } else {
                includeStatusNode.textContent = includeStatusText(includeChildChecked);
            }

            $('#restrictedDomainManagers .text-muted.text-center').remove();
            document.getElementById('restrictedDomainManagers').appendChild(managerItemNode);
            return;
        }

        $.ajax({
            url: baseUrl + '/unrestrictmanagerdomain/' + (checkbox.getAttribute('data-m-id') || managerId) + '/' + domainId,
            method: 'POST',
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    showToast('bg-success', 'Unrestricted', response.message || 'Manager unrestricted successfully.');
                }
            },
            error: function () {
                showToast('bg-danger', 'Domain binding', 'Could not unrestrict manager.');
                checkbox.checked = true;
            }
        });

        var includeStatusNode = managerItemNode.querySelector('.restricted-domain-include-status');
        if (includeStatusNode) {
            includeStatusNode.outerHTML = '<div class="form-check mt-1">' +
                '<input class="form-check-input restricted-domain-include-child" type="checkbox">' +
                '<label class="form-check-label small">Include all sub managers</label>' +
            '</div>';
        }

        $('#restrictedDomainAvailableManagers .text-muted.text-center').remove();
        document.getElementById('restrictedDomainAvailableManagers').prepend(managerItemNode);
    });

    $(document).on('click', '.admin-domain-delete-btn', function () {
        var id = $(this).data('domain-id');
        if (!id || !window.confirm('Remove this domain?')) return;
        $('.loadingBtn').show();
        $.ajax({
            url: baseUrl + '/admindomaindelete/' + id,
            type: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (res) {
                if (res.status === 1) {
                    showToast('bg-success', 'Domain binding', res.msg || 'Removed');
                    loadAdminDomains();
                } else {
                    showToast('bg-danger', 'Domain binding', res.msg || 'Not found');
                }
            },
            error: function (xhr) {
                var msg = 'Something went wrong';
                if (xhr.responseJSON && xhr.responseJSON.msg) msg = xhr.responseJSON.msg;
                showToast('bg-danger', 'Domain binding', msg);
            },
            complete: function () {
                $('.loadingBtn').hide();
            }
        });
    });
})();
            
            
            //  SIGNLE PAGE LOAD
         
const urlKey = '/setting';
const currentTabId = Math.random().toString(36).substr(2, 9);

function checkTab() {
    const stored = JSON.parse(localStorage.getItem(urlKey) || '{}');
    if (stored.tabId && stored.tabId !== currentTabId) {
        // Existing tab already open
        window.close(); // ya window ko redirect kar do
        return false;
    }
    localStorage.setItem(urlKey, JSON.stringify({ tabId: currentTabId }));
    return true;
}

// Tab unload (close / refresh) par lock release
window.addEventListener('beforeunload', () => {
    const stored = JSON.parse(localStorage.getItem(urlKey) || '{}');
    if (stored.tabId === currentTabId) {
        localStorage.removeItem(urlKey);
    }
});

// Agar already open tab me user aaya, focus karne ka option
window.addEventListener('storage', (e) => {
    if (e.key === urlKey) {
        const newVal = JSON.parse(e.newValue || '{}');
        if (newVal.tabId !== currentTabId) {
            window.close(); // ya redirect
        }
    }
});

checkTab();
loadinfo();




// ===== FreeRADIUS controls (1 = stop, 2 = start, 3 = restart) =====
var frBusy = false;
var FR_RESTART_BTN = '<button class="btn btn-primary btn-sm" id="f-restart"><i class="ri-restart-line me-1"></i>Restart</button>';
function freeradiusAction(type, $btn) {
    var labels = {1: 'Stop', 2: 'Start', 3: 'Restart'};
    if (type !== 2 && !confirm(labels[type] + ' FreeRADIUS? Users authentication will pause for a few seconds.')) {
        return;
    }
    frBusy = true;
    $('#btnresart button').prop('disabled', true);
    $btn.html('<span class="spinner-border spinner-border-sm me-1"></span>' + labels[type] + 'ing...');
    $("#freeradius").html('<span class="badge bg-warning-transparent">' + labels[type] + 'ing...</span>');
    $.ajax({
        url: baseUrl + "/freeradius/" + type,
        type: "POST",
        headers: { "Authorization": "Bearer " + encrypt, "Accept": "application/json" },
        success: function (res) {
            if (res.status === 1) {
                showToast(type === 1 ? "bg-danger" : "bg-success", "FreeRadius", "FreeRADIUS " + labels[type].toLowerCase() + " successful");
            } else {
                showToast("bg-danger", "FreeRadius", res.message || ("FreeRADIUS " + labels[type].toLowerCase() + " failed"));
            }
        },
        error: function () {
            showToast("bg-danger", "FreeRadius", "Request failed.");
        },
        complete: function () {
            frBusy = false;
            $("#btnresart").html(FR_RESTART_BTN);
            setTimeout(loadinfo, 1000);
        }
    });
}
$(document).on("click", "#f-restart", function () { freeradiusAction(3, $(this)); });

function serviceBadge(on) {
    return on
        ? '<span class="badge bg-success-transparent fs-12"><i class="ri-checkbox-circle-fill me-1"></i>Running</span>'
        : '<span class="badge bg-danger-transparent fs-12"><i class="ri-close-circle-fill me-1"></i>Stopped</span>';
}

function renderServices(freeradius, mysql) {
    if (!frBusy) {
        if (!$('#f-restart').length) $("#btnresart").html(FR_RESTART_BTN);
        $("#freeradius").html(serviceBadge(freeradius === 1));
    }
    $("#mysql").html(serviceBadge(mysql === 1));
}

// ===== Live usage graphs =====
var STATS_POINTS = 40, STATS_INTERVAL = 3000;
var statsCharts = {}, statsData = { cpu: [], ram: [], disk: [] }, statsBusy = false, statsLegacy = false;

function makeStatsChart(key, color) {
    var el = document.querySelector('#' + key + 'Chart');
    if (!el || typeof ApexCharts === 'undefined') return;
    statsCharts[key] = new ApexCharts(el, {
        chart: { type: 'area', height: 130, sparkline: { enabled: false }, toolbar: { show: false }, zoom: { enabled: false },
                 animations: { enabled: true, easing: 'linear', dynamicAnimation: { speed: 800 } } },
        series: [{ name: key.toUpperCase(), data: [] }],
        colors: [color],
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05, stops: [0, 100] } },
        dataLabels: { enabled: false },
        grid: { borderColor: 'rgba(0,0,0,0.06)', strokeDashArray: 3, padding: { left: 10, right: 10, top: -10 } },
        xaxis: { type: 'datetime', labels: { show: false }, axisBorder: { show: false }, axisTicks: { show: false }, tooltip: { enabled: false } },
        yaxis: { min: 0, max: 100, tickAmount: 2, labels: { style: { fontSize: '10px' }, formatter: function (v) { return Math.round(v) + '%'; } } },
        tooltip: { x: { format: 'HH:mm:ss' }, y: { formatter: function (v) { return v + '%'; } } }
    });
    statsCharts[key].render();
}

function pushStat(key, pct, sub) {
    var color = pct >= 90 ? '#ef4444' : (pct >= 75 ? '#f97316' : null);
    $('#' + key + 'Pct').text(pct + '%').css('color', color || '');
    if (!color) $('#' + key + 'Pct').css('color', { cpu: '#3b82f6', ram: '#10b981', disk: '#f59e0b' }[key]);
    $('#' + key + 'Sub').text(sub);
    statsData[key].push({ x: Date.now(), y: pct });
    if (statsData[key].length > STATS_POINTS) statsData[key].shift();
    if (statsCharts[key]) statsCharts[key].updateSeries([{ data: statsData[key] }]);
}

function fmtUptime(sec) {
    var d = Math.floor(sec / 86400), h = Math.floor(sec % 86400 / 3600), m = Math.floor(sec % 3600 / 60);
    return (d ? d + 'd ' : '') + h + 'h ' + m + 'm';
}

// Old RADIUS app without /serverstats: show service status only
function loadinfoLegacy() {
    $.ajax({
        url: baseUrl + "/servicesinfo",
        type: "POST",
        headers: { "Authorization": "Bearer " + encrypt },
        success: function (res) {
            if (!res.info || !res.info.services) return;
            renderServices(res.info.services.freeradius.status, res.info.services.mysql.status);
            $('#cpuSub').text(res.info.total_cpu + ' Core');
            $('#ramSub').text(res.info.total_ram_gb + ' MB total');
        }
    });
}

function loadinfo() {
    if (statsBusy) return;
    if (statsLegacy) { loadinfoLegacy(); return; }
    statsBusy = true;
    $.ajax({
        url: baseUrl + "/serverstats",
        type: "POST",
        timeout: 15000,
        headers: { "Authorization": "Bearer " + encrypt, "Accept": "application/json" },
        success: function (res) {
            if (res.status !== 1 || !res.info) {
                $('#statsMsg').removeClass('d-none').text(res.message || 'Server stats not available.');
                $('#statsLive').removeClass('bg-success-transparent').addClass('bg-danger-transparent').html('<i class="ri-record-circle-fill me-1"></i>OFFLINE');
                if ((res.message || '').indexOf('Update RADIUS') !== -1) { statsLegacy = true; loadinfoLegacy(); }
                return;
            }
            var i = res.info;
            $('#statsMsg').addClass('d-none');
            $('#statsLive').removeClass('bg-danger-transparent').addClass('bg-success-transparent').html('<i class="ri-record-circle-fill me-1"></i>LIVE');
            pushStat('cpu', i.cpu.percent, i.cpu.cores + ' Core' + (i.load ? ' · Load ' + Number(i.load[0]).toFixed(2) : ''));
            pushStat('ram', i.ram.percent, (i.ram.used_mb / 1024).toFixed(1) + ' / ' + (i.ram.total_mb / 1024).toFixed(1) + ' GB');
            pushStat('disk', i.disk.percent, i.disk.used_gb + ' / ' + i.disk.total_gb + ' GB');
            renderServices(i.services.freeradius.status, i.services.mysql.status);
            $('#statsMeta').text((i.server || '') + (i.uptime_sec ? ' · Uptime ' + fmtUptime(i.uptime_sec) : ''));
        },
        error: function () {
            $('#statsLive').removeClass('bg-success-transparent').addClass('bg-danger-transparent').html('<i class="ri-record-circle-fill me-1"></i>OFFLINE');
        },
        complete: function () { statsBusy = false; }
    });
}

makeStatsChart('cpu', '#3b82f6');
makeStatsChart('ram', '#10b981');
makeStatsChart('disk', '#f59e0b');

// Poll only while Server Info tab is open and the browser tab is visible
setInterval(function () {
    if (document.hidden || statsLegacy) return;
    if ($('#serverinfo').hasClass('active')) loadinfo();
}, STATS_INTERVAL);
$(document).on('shown.bs.tab', 'a[href="#serverinfo"]', function () {
    $.each(statsCharts, function (k, c) { c.windowResizeHandler && c.windowResizeHandler(); });
    window.dispatchEvent(new Event('resize'));
    loadinfo();
});



$("#kickExpireOnlineBtn").on('click', function () {
    if (!confirm('Kick all users who are expired and still online?')) {
        return;
    }

    var $btn = $(this);
    if ($btn.prop('disabled')) {
        return;
    }

    $btn.prop('disabled', true).text('Kicking...');

    $.ajax({
        url: baseUrl + "/kickexpireonline/" + user_id,
        type: "POST",
        headers: {
            "Authorization": "Bearer " + encrypt,
            "Accept": "application/json"
        },
        success: function (res) {
            if (res.status === 1) {
                showToast("bg-success", "Kick Expire Sessions", res.message);
            } else {
                showToast("bg-danger", "Kick Expire Sessions", res.message || "No expired online sessions found.");
            }
        },
        error: function () {
            showToast("bg-danger", "Kick Expire Sessions", "Request failed.");
        },
        complete: function () {
            $btn.prop('disabled', false).text('Kick All Expire Sessions');
        }
    });
});

$("#sessionrefresh").on('click',function(){
    
    showToast("bg-success","Session Refresh","Session refresh successfully wait 10 mint.");
    $.ajax({
        url: baseUrl+"/sessionclosebulk/"+user_id+"/3",
        type: "get",
        processData: false,
        contentType: false,
        headers: {
            "Authorization": "Bearer "+ encrypt // if required
        },
        success: function (res) {
            console.log(res);
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            alert("Error Occurred!");
        }
    });
    
});

(function radiusSyncStatus() {
    var ENTITY_ORDER = ['nas', 'policy', 'services', 'scheduler', 'manager_vlan', 'manager_mac_lock', 'subscribers', 'radreply'];
    var LIGHT_ENTITIES = ['nas', 'policy', 'services', 'scheduler', 'manager_vlan', 'manager_mac_lock'];
    var ENTITY_LABELS = {
        nas: 'NAS',
        policy: 'Policy / Grouplist',
        services: 'Services',
        scheduler: 'Service Scheduler',
        manager_vlan: 'Manager VLAN',
        manager_mac_lock: 'Manager MAC Lock',
        subscribers: 'Subscribers',
        radreply: 'Radreply (Static IP)'
    };
    var lastEntities = {};
    var syncRunning = false;
    var checkRunning = false;
    var CHECK_CHUNK = 2000;
    var jobPollTimer = null;
    var jobWasRunning = false;
    var lastRenderedLogKey = '';

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function statusBadge(entity) {
        if (!entity) {
            return '<span class="badge bg-secondary-transparent">Pending</span>';
        }
        if (entity.syncing) {
            return '<span class="badge bg-primary-transparent">Syncing…</span>';
        }
        if (entity.checking) {
            return '<span class="badge bg-primary-transparent">Checking…</span>';
        }
        if (entity.healthy) {
            return '<span class="badge bg-success-transparent">Synced</span>';
        }
        return '<span class="badge bg-danger-transparent">Issues</span>';
    }

    function fillDash() {
        lastEntities = {};
        ENTITY_ORDER.forEach(function (key) {
            var $row = $('#radiusSyncStatusTbody tr[data-entity="' + key + '"]');
            $row.find('.radius-sync-api, .radius-sync-radius, .radius-sync-missing').text('—');
            $row.find('.radius-sync-mismatch').text('—').removeClass('radius-sync-mismatch-link').removeAttr('title');
            $row.find('.radius-sync-status').html('<span class="badge bg-secondary-transparent">Pending</span>');
        });
    }

    function renderMismatchCell(count) {
        var n = Number(count) || 0;
        if (n > 0) {
            return '<span class="radius-sync-mismatch-link" title="Click to view mismatch list">' + n + '</span>';
        }
        return String(n);
    }

    function renderEntityRow(key, entity) {
        var $row = $('#radiusSyncStatusTbody tr[data-entity="' + key + '"]');
        if (!entity) {
            return;
        }
        lastEntities[key] = entity;
        $row.find('.radius-sync-api').text(entity.api != null ? entity.api : '—');
        $row.find('.radius-sync-radius').text(entity.radius != null ? entity.radius : '—');
        $row.find('.radius-sync-missing').text(entity.missing != null ? entity.missing : '—');
        $row.find('.radius-sync-mismatch').html(
            entity.mismatch != null ? renderMismatchCell(entity.mismatch) : '—'
        );
        $row.find('.radius-sync-status').html(statusBadge(entity));
    }

    function renderEntities(entities) {
        lastEntities = entities || {};
        ENTITY_ORDER.forEach(function (key) {
            if (lastEntities[key]) {
                renderEntityRow(key, lastEntities[key]);
            }
        });
    }

    function showAlert(type, message) {
        var $alert = $('#radiusSyncAlert');
        $alert
            .removeClass('d-none alert-secondary alert-success alert-danger alert-info')
            .addClass('alert-' + type)
            .html(message);
    }

    function appendLog(line) {
        var $logs = $('#radiusSyncLogs');
        var stamp = new Date().toLocaleTimeString();
        var current = $logs.text();
        if (current.indexOf('Waiting for Check Status') === 0 || current.indexOf('Logs cleared') === 0 || current === '') {
            current = '';
        }
        $logs.text(current + '[' + stamp + '] ' + line + '\n');
        $logs.scrollTop($logs[0].scrollHeight);
    }

    function xhrErrorMessage(xhr, fallback) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;
        }
        if (xhr && xhr.status) {
            var body = '';
            if (xhr.responseText) {
                body = String(xhr.responseText).replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 240);
            }
            return 'HTTP ' + xhr.status + (body ? ' — ' + body : '');
        }
        return fallback || 'Request failed';
    }

    function setProgress(doneCount, total, label) {
        var pct = total ? Math.round((doneCount / total) * 100) : 0;
        if (pct > 100) {
            pct = 100;
        }
        $('#radiusSyncProgressWrap').removeClass('d-none');
        $('#radiusSyncProgressLabel').text(label || '');
        $('#radiusSyncProgressPct').text(pct + '%');
        $('#radiusSyncProgressBar')
            .css('width', pct + '%')
            .attr('aria-valuenow', pct);
    }

    function resetStepList() {
        $('#radiusSyncStepList li').removeClass('is-running is-done is-error');
        $('#radiusSyncStepList .radius-sync-step-icon').text('○').removeClass('text-success text-danger text-primary');
    }

    function markStep(step, state) {
        var $li = $('#radiusSyncStepList li[data-step="' + step + '"]');
        $li.removeClass('is-running is-done is-error');
        var $icon = $li.find('.radius-sync-step-icon');
        $icon.removeClass('text-success text-danger text-primary text-muted');
        if (state === 'running') {
            $li.addClass('is-running');
            $icon.text('●').addClass('text-primary');
        } else if (state === 'done') {
            $li.addClass('is-done');
            $icon.text('✓').addClass('text-success');
        } else if (state === 'error') {
            $li.addClass('is-error');
            $icon.text('✕').addClass('text-danger');
        } else {
            $icon.text('○').addClass('text-muted');
        }
    }

    function refreshBusy() {
        var busy = syncRunning || checkRunning;
        $('#radiusSyncCheckBtn, #radiusSyncNowBtn, .radius-sync-row-btn').prop('disabled', busy);
    }

    function setSyncRunning(isRunning) {
        syncRunning = !!isRunning;
        refreshBusy();
    }

    function setCheckRunning(isRunning) {
        checkRunning = !!isRunning;
        refreshBusy();
    }

    function finalizeEntity(entity) {
        var missing = Number(entity.missing) || 0;
        var mismatch = Number(entity.mismatch) || 0;
        entity.healthy = (missing + mismatch) === 0;
        entity.checking = false;
        entity.status = entity.healthy ? 'synced' : 'issues';
        entity.mismatch_truncated = !!(entity.mismatch_items && entity.mismatch_items.length < mismatch);
        return entity;
    }

    function appendMismatchItems(entity, items) {
        entity.mismatch_items = entity.mismatch_items || [];
        if (!items || !items.length) {
            return;
        }
        var room = 500 - entity.mismatch_items.length;
        if (room <= 0) {
            return;
        }
        entity.mismatch_items = entity.mismatch_items.concat(items.slice(0, room));
    }

    function openMismatchModal(entityKey) {
        var entity = lastEntities[entityKey];
        if (!entity || !Number(entity.mismatch)) {
            return;
        }

        var items = entity.mismatch_items || [];
        var label = ENTITY_LABELS[entityKey] || entityKey;
        $('#radiusSyncMismatchModalLabel').text(label + ' — Mismatch list');

        var hint = 'Showing ' + items.length + ' of ' + entity.mismatch + ' mismatch item(s).';
        if (entity.mismatch_truncated || items.length < Number(entity.mismatch)) {
            hint += ' List is limited to the first 500.';
        }
        $('#radiusSyncMismatchModalHint').text(hint);

        var rowsHtml = '';
        var rowNo = 0;
        if (!items.length) {
            rowsHtml = '<tr><td colspan="5" class="text-center text-muted py-3">No mismatch details available.</td></tr>';
        } else {
            items.forEach(function (item) {
                var diffs = item.diffs || [];
                if (!diffs.length) {
                    rowNo++;
                    rowsHtml +=
                        '<tr>' +
                        '<td>' + rowNo + '</td>' +
                        '<td>' + escapeHtml(item.label || item.key || '-') + '</td>' +
                        '<td colspan="3" class="text-muted">No field details</td>' +
                        '</tr>';
                    return;
                }
                diffs.forEach(function (diff, idx) {
                    rowNo++;
                    rowsHtml +=
                        '<tr>' +
                        '<td>' + rowNo + '</td>' +
                        '<td>' + (idx === 0 ? escapeHtml(item.label || item.key || '-') : '') + '</td>' +
                        '<td><code>' + escapeHtml(diff.field || '-') + '</code></td>' +
                        '<td>' + escapeHtml(diff.api) + '</td>' +
                        '<td>' + escapeHtml(diff.radius) + '</td>' +
                        '</tr>';
                });
            });
        }

        $('#radiusSyncMismatchModalTbody').html(rowsHtml);
        var modalEl = document.getElementById('radiusSyncMismatchModal');
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        } else {
            $(modalEl).modal('show');
        }
    }

    function authHeaders() {
        return {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        };
    }

    function statusRequest(params) {
        return $.ajax({
            url: baseUrl + '/radius-sync-status',
            type: 'GET',
            data: params || {},
            headers: authHeaders(),
            timeout: 180000
        });
    }

    function finishCheckStatus(summaryMissing, summaryMismatch) {
        setProgress(ENTITY_ORDER.length, ENTITY_ORDER.length, 'Check finished');
        $('#radiusSyncProgressBar').removeClass('progress-bar-animated');
        setCheckRunning(false);
        $('#radiusSyncCheckBtn').html('<i class="ri-search-eye-line me-1 align-middle"></i>Check Status');
        $('#radiusSyncNowBtn').html('<i class="ri-refresh-line me-1 align-middle"></i>Sync All');
        restoreRowButtons();

        if ((summaryMissing + summaryMismatch) === 0) {
            showAlert('success', '<i class="ri-checkbox-circle-line me-1 align-middle"></i>All entities are in sync.');
            appendLog('Check Status: all synced');
        } else {
            showAlert(
                'danger',
                '<i class="ri-error-warning-line me-1 align-middle"></i>Found <strong>' +
                    summaryMissing +
                    '</strong> missing and <strong>' +
                    summaryMismatch +
                    '</strong> mismatched item(s). Click Sync on a row, or Sync All to push.'
            );
            appendLog('Check Status: missing=' + summaryMissing + ', mismatch=' + summaryMismatch);
        }
    }

    function failCheckStatus(msg) {
        $('#radiusSyncProgressBar').removeClass('progress-bar-animated');
        setCheckRunning(false);
        $('#radiusSyncCheckBtn').html('<i class="ri-search-eye-line me-1 align-middle"></i>Check Status');
        $('#radiusSyncNowBtn').html('<i class="ri-refresh-line me-1 align-middle"></i>Sync All');
        restoreRowButtons();
        showAlert('danger', '<i class="ri-error-warning-line me-1 align-middle"></i>' + msg);
        appendLog('Check Status error: ' + msg);
    }

    function sumEntityIssues(entities) {
        var missing = 0;
        var mismatch = 0;
        ENTITY_ORDER.forEach(function (key) {
            var e = entities[key];
            if (!e) {
                return;
            }
            missing += Number(e.missing) || 0;
            mismatch += Number(e.mismatch) || 0;
        });
        return { missing: missing, mismatch: mismatch };
    }

    function runRadreplyChunks(offset, entities, lightDoneCount) {
        markStep('radreply', 'running');
        var entity = entities.radreply || {
            api: 0,
            radius: 0,
            missing: 0,
            mismatch: 0,
            mismatch_items: [],
            checking: true
        };
        entity.checking = true;
        renderEntityRow('radreply', entity);

        return statusRequest({
            scope: 'radreply',
            offset: offset,
            limit: CHECK_CHUNK
        }).then(function (res) {
            if (!res || Number(res.status) !== 1) {
                markStep('radreply', 'error');
                return $.Deferred().reject(res && res.message ? res.message : 'Radreply check failed').promise();
            }

            var chunk = res.chunk || {};
            var progress = res.progress || {};
            entity.missing = (Number(entity.missing) || 0) + (Number(chunk.missing) || 0);
            entity.mismatch = (Number(entity.mismatch) || 0) + (Number(chunk.mismatch) || 0);
            entity.api = (Number(entity.api) || 0) + (Number(chunk.api_rows) || 0);
            entity.radius = (Number(entity.radius) || 0) + (Number(chunk.radius_rows) || 0);
            appendMismatchItems(entity, chunk.mismatch_items || []);

            var processed = Number(progress.processed) || 0;
            var total = Number(progress.total) || 0;
            var chunkPct = total ? processed / total : 1;
            setProgress(
                lightDoneCount + 1 + chunkPct,
                ENTITY_ORDER.length,
                'Checking Radreply ' + processed + '/' + total + ' users…'
            );
            appendLog(
                'Radreply chunk: users ' + processed + '/' + total +
                ' (missing+' + (chunk.missing || 0) + ', mismatch+' + (chunk.mismatch || 0) + ')'
            );
            renderEntityRow('radreply', entity);

            if (progress.done) {
                finalizeEntity(entity);
                renderEntityRow('radreply', entity);
                markStep('radreply', entity.healthy ? 'done' : 'error');
                appendLog('Radreply done: missing=' + entity.missing + ', mismatch=' + entity.mismatch);
                return entities;
            }

            return runRadreplyChunks(Number(progress.next_offset) || (offset + CHECK_CHUNK), entities, lightDoneCount);
        }, function (xhr) {
            markStep('radreply', 'error');
            return $.Deferred().reject(xhrErrorMessage(xhr, 'Radreply check failed')).promise();
        });
    }

    function runSubscriberChunks(offset, entities, totals, lightDoneCount) {
        markStep('subscribers', 'running');
        var entity = entities.subscribers || {
            api: Number(totals.subscribers_api) || 0,
            radius: Number(totals.subscribers_radius) || 0,
            missing: 0,
            mismatch: 0,
            mismatch_items: [],
            checking: true
        };
        entity.api = Number(totals.subscribers_api) || entity.api || 0;
        entity.radius = Number(totals.subscribers_radius) || entity.radius || 0;
        entity.checking = true;
        renderEntityRow('subscribers', entity);

        return statusRequest({
            scope: 'subscribers',
            offset: offset,
            limit: CHECK_CHUNK
        }).then(function (res) {
            if (!res || Number(res.status) !== 1) {
                markStep('subscribers', 'error');
                return $.Deferred().reject(res && res.message ? res.message : 'Subscribers check failed').promise();
            }

            var chunk = res.chunk || {};
            var progress = res.progress || {};
            var entMeta = res.entity || {};
            entity.api = Number(entMeta.api) || entity.api;
            entity.radius = Number(entMeta.radius) || entity.radius;
            entity.missing = (Number(entity.missing) || 0) + (Number(chunk.missing) || 0);
            entity.mismatch = (Number(entity.mismatch) || 0) + (Number(chunk.mismatch) || 0);
            appendMismatchItems(entity, chunk.mismatch_items || []);

            var processed = Number(progress.processed) || 0;
            var total = Number(progress.total) || 0;
            var chunkPct = total ? processed / total : 1;
            setProgress(
                lightDoneCount + chunkPct,
                ENTITY_ORDER.length,
                'Checking Subscribers ' + processed + '/' + total + '…'
            );
            appendLog(
                'Subscribers chunk: ' + processed + '/' + total +
                ' (missing+' + (chunk.missing || 0) + ', mismatch+' + (chunk.mismatch || 0) + ')'
            );
            renderEntityRow('subscribers', entity);

            if (progress.done) {
                finalizeEntity(entity);
                renderEntityRow('subscribers', entity);
                markStep('subscribers', entity.healthy ? 'done' : 'error');
                appendLog('Subscribers done: missing=' + entity.missing + ', mismatch=' + entity.mismatch);
                return runRadreplyChunks(0, entities, lightDoneCount);
            }

            return runSubscriberChunks(
                Number(progress.next_offset) || (offset + CHECK_CHUNK),
                entities,
                totals,
                lightDoneCount
            );
        }, function (xhr) {
            markStep('subscribers', 'error');
            return $.Deferred().reject(xhrErrorMessage(xhr, 'Subscribers check failed')).promise();
        });
    }

    function runCheckStatus() {
        if (syncRunning) {
            return;
        }
        setCheckRunning(true);
        fillDash();
        resetStepList();
        $('#radiusSyncProgressBar').addClass('progress-bar-animated');
        $('#radiusSyncCheckBtn').html('<span class="spinner-border spinner-border-sm me-1"></span>Checking…');
        setProgress(0, ENTITY_ORDER.length, 'Checking light entities…');
        showAlert('info', '<i class="ri-loader-4-line me-1 align-middle"></i>Comparing API database with radius_laravel (chunked)…');
        appendLog('========== Check Status started (chunked) ==========');

        LIGHT_ENTITIES.forEach(function (key) {
            markStep(key, 'running');
        });

        statusRequest({ scope: 'light' }).then(function (res) {
            if (!res || Number(res.status) !== 1) {
                LIGHT_ENTITIES.forEach(function (key) {
                    markStep(key, 'error');
                });
                failCheckStatus(res && res.message ? res.message : 'Could not load sync status.');
                return;
            }

            var entities = res.entities || {};
            LIGHT_ENTITIES.forEach(function (key) {
                if (entities[key]) {
                    renderEntityRow(key, entities[key]);
                    markStep(key, entities[key].healthy ? 'done' : 'error');
                } else {
                    markStep(key, 'done');
                }
            });

            var lightDoneCount = LIGHT_ENTITIES.length;
            setProgress(lightDoneCount, ENTITY_ORDER.length, 'Light entities done');
            appendLog('Light entities checked');

            var totals = res.totals || {};
            CHECK_CHUNK = Number(totals.chunk_size) || CHECK_CHUNK;
            appendLog(
                'Subscribers to check: API=' + (totals.subscribers_api || 0) +
                ', Radius=' + (totals.subscribers_radius || 0) +
                ', chunk=' + CHECK_CHUNK
            );

            entities.subscribers = {
                api: Number(totals.subscribers_api) || 0,
                radius: Number(totals.subscribers_radius) || 0,
                missing: 0,
                mismatch: 0,
                mismatch_items: [],
                checking: true
            };
            entities.radreply = {
                api: 0,
                radius: 0,
                missing: 0,
                mismatch: 0,
                mismatch_items: [],
                checking: true
            };
            renderEntityRow('subscribers', entities.subscribers);
            renderEntityRow('radreply', entities.radreply);

            return runSubscriberChunks(0, entities, totals, lightDoneCount).then(function (finalEntities) {
                var issues = sumEntityIssues(finalEntities);
                finishCheckStatus(issues.missing, issues.mismatch);
            }, function (errMsg) {
                failCheckStatus(errMsg || 'Check Status failed');
            });
        }, function (xhr) {
            LIGHT_ENTITIES.forEach(function (key) {
                markStep(key, 'error');
            });
            failCheckStatus(xhrErrorMessage(xhr, 'Could not load sync status.'));
        });
    }

    function restoreRowButtons() {
        $('.radius-sync-row-btn').each(function () {
            $(this).html('<i class="ri-refresh-line me-1 align-middle"></i>Sync');
        });
        $('#radiusSyncNowBtn').html('<i class="ri-refresh-line me-1 align-middle"></i>Sync All');
    }

    function renderJobLogs(logs) {
        if (!logs || !logs.length) {
            return;
        }
        var fingerprint = logs.length + '|' + logs[logs.length - 1];
        if (fingerprint === lastRenderedLogKey) {
            return;
        }
        lastRenderedLogKey = fingerprint;
        var $logs = $('#radiusSyncLogs');
        $logs.text(logs.join('\n') + '\n');
        $logs.scrollTop($logs[0].scrollHeight);
    }

    function applyJobStatus(job, opts) {
        opts = opts || {};
        var running = !!(job.running || job.busy) && !job.done;
        var steps = job.steps && job.steps.length ? job.steps : ENTITY_ORDER;
        var stepIndex = Number(job.step_index) || 0;
        var current = job.current_step || steps[stepIndex] || '';
        var label = ENTITY_LABELS[current] || current || 'Sync';
        var itemProcessed = Number(job.item_processed) || 0;
        var itemTotal = Number(job.item_total) || 0;
        var progressLabel = job.msg || ('Syncing ' + label + '…');
        if (running && itemTotal > 0) {
            progressLabel = 'Syncing ' + label + ' ' + itemProcessed + '/' + itemTotal;
        }

        var doneCount = running ? (stepIndex + (itemTotal ? itemProcessed / itemTotal : 0)) : Number(job.processed) || 0;
        var totalCount = Number(job.total) || steps.length || ENTITY_ORDER.length;
        setProgress(doneCount, totalCount, progressLabel);

        if (running) {
            $('#radiusSyncProgressBar').addClass('progress-bar-animated');
            $('#radiusSyncNowBtn').html('<span class="spinner-border spinner-border-sm me-1"></span>Syncing…');
        } else {
            $('#radiusSyncProgressBar').removeClass('progress-bar-animated');
            restoreRowButtons();
        }

        resetStepList();
        var states = job.step_states || {};
        ENTITY_ORDER.forEach(function (key) {
            if (states[key]) {
                markStep(key, states[key] === 'pending' ? '' : states[key]);
            }
        });
        if (running && current) {
            markStep(current, 'running');
            var entity = lastEntities[current] || {};
            entity.syncing = true;
            renderEntityRow(current, entity);
            $('#radiusSyncStatusTbody tr[data-entity="' + current + '"] .radius-sync-row-btn')
                .html('<span class="spinner-border spinner-border-sm me-1"></span>Sync');
        } else {
            ENTITY_ORDER.forEach(function (key) {
                if (lastEntities[key]) {
                    lastEntities[key].syncing = false;
                    renderEntityRow(key, lastEntities[key]);
                }
            });
        }

        renderJobLogs(job.logs || []);

        if (running) {
            showAlert('info', '<i class="ri-loader-4-line me-1 align-middle"></i>Background sync running — you can leave this page. ' + escapeHtml(progressLabel));
            setSyncRunning(true);
        } else {
            setSyncRunning(false);
            if (job.done && (opts.notifyDone || opts.restore) && job.msg) {
                if (job.error || Number(job.failed) > 0) {
                    showAlert('danger', '<i class="ri-error-warning-line me-1 align-middle"></i>' + escapeHtml(job.msg));
                } else {
                    showAlert('success', '<i class="ri-checkbox-circle-line me-1 align-middle"></i>' + escapeHtml(job.msg));
                }
            }
        }
    }

    function stopJobPoll() {
        if (jobPollTimer) {
            clearInterval(jobPollTimer);
            jobPollTimer = null;
        }
    }

    function startJobPoll() {
        stopJobPoll();
        jobPollTimer = setInterval(pollJob, 2000);
    }

    function pollJob() {
        $.ajax({
            url: baseUrl + '/radius-sync-job',
            type: 'GET',
            headers: authHeaders(),
            timeout: 30000
        }).done(function (job) {
            if (!job) {
                return;
            }
            var running = !!(job.running || job.busy) && !job.done;
            applyJobStatus(job, { notifyDone: jobWasRunning && !running });
            if (running) {
                jobWasRunning = true;
                return;
            }
            stopJobPoll();
            if (jobWasRunning && job.done) {
                jobWasRunning = false;
                appendLog('Background sync finished. Re-checking status…');
                runCheckStatus();
            }
        }).fail(function (xhr) {
            console.error(xhr);
        });
    }

    function startBackgroundSync(step) {
        if (syncRunning || checkRunning) {
            return;
        }

        lastRenderedLogKey = '';
        setSyncRunning(true);
        jobWasRunning = true;
        $('#radiusSyncProgressBar').addClass('progress-bar-animated');
        resetStepList();
        if (step === 'all') {
            setProgress(0, ENTITY_ORDER.length, 'Starting background sync…');
        } else {
            markStep(step, 'running');
            setProgress(0, 1, 'Starting ' + (ENTITY_LABELS[step] || step) + '…');
        }
        showAlert('info', '<i class="ri-loader-4-line me-1 align-middle"></i>Background sync started. You can leave this page.');

        $.ajax({
            url: baseUrl + '/radius-sync-run/' + encodeURIComponent(step),
            type: 'POST',
            headers: authHeaders(),
            timeout: 30000
        }).done(function (res) {
            if (!res || Number(res.status) === 0) {
                setSyncRunning(false);
                jobWasRunning = false;
                showAlert('danger', '<i class="ri-error-warning-line me-1 align-middle"></i>' + ((res && res.message) || 'Could not start sync.'));
                restoreRowButtons();
                return;
            }
            applyJobStatus(res, {});
            startJobPoll();
        }).fail(function (xhr) {
            setSyncRunning(false);
            jobWasRunning = false;
            restoreRowButtons();
            showAlert('danger', '<i class="ri-error-warning-line me-1 align-middle"></i>' + xhrErrorMessage(xhr, 'Could not start sync.'));
        });
    }

    function restoreJobOnLoad() {
        $.ajax({
            url: baseUrl + '/radius-sync-job',
            type: 'GET',
            headers: authHeaders(),
            timeout: 30000
        }).done(function (job) {
            if (!job) {
                return;
            }
            var running = !!(job.running || job.busy) && !job.done;
            var hasLogs = job.logs && job.logs.length;
            if (!running && !job.done && !hasLogs) {
                return;
            }
            applyJobStatus(job, { restore: true });
            if (running) {
                jobWasRunning = true;
                startJobPoll();
            }
        });
    }

    $('#radiusSyncStatusTbody').on('click', '.radius-sync-mismatch-link', function () {
        var entityKey = $(this).closest('tr').data('entity');
        openMismatchModal(entityKey);
    });

    $('#radiusSyncStatusTbody').on('click', '.radius-sync-row-btn', function () {
        if (syncRunning || checkRunning) {
            return;
        }
        var entityKey = $(this).closest('tr').data('entity');
        var label = ENTITY_LABELS[entityKey] || entityKey;
        if (!window.confirm('Sync ' + label + ' now? This will run in the background. You can leave this page.')) {
            return;
        }
        startBackgroundSync(entityKey);
    });

    $('#radiusSyncClearLogsBtn').on('click', function () {
        lastRenderedLogKey = '';
        $('#radiusSyncLogs').text('Logs cleared.\n');
    });

    $('#radiusSyncCheckBtn').on('click', function () {
        if (syncRunning || checkRunning) {
            return;
        }
        runCheckStatus();
    });

    $('#radiusSyncNowBtn').on('click', function () {
        if (syncRunning || checkRunning) {
            return;
        }
        if (!window.confirm('Start Sync All? This will push missing/mismatched data from API to radius_laravel in the background.')) {
            return;
        }
        startBackgroundSync('all');
    });

    restoreJobOnLoad();
})();
        </script>
        @include('radius.manager.admin.partials.panel-settings-api', ['section' => 'script'])
        @include('radius.manager.admin.partials.panel-settings-erp', ['section' => 'script'])
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
