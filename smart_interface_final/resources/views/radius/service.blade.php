@php
    $page_name = "SERVICE";
    $page_name_small = "Service";
    $attribute_name = "service";
    $isPunjabTax = str_contains((string) config('app.api_base_url'), 'smartradapi.alburakinternet.net.pk');
    $srbTaxLabel = $isPunjabTax ? 'Punjab Tax' : 'Srb. Tax';
    $srbPctLabel = $isPunjabTax ? 'Punjab %' : 'Srb %';
@endphp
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
                        <h1 class="page-title fw-semibold fs-18 mb-0">{{ $page_name }} CONFIGRATION</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $page_name_small }} Name List</li>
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
                                    {{ $page_name }} LIST
                                </div>
                                <div>
                                     @if (is_null($hrm_perm) || (!empty($hrm_perm['perm_service_add']) && $hrm_perm['perm_service_add'] == 1))
                                <button type="button" class="btn btn-primary btn-wave btn-sm"  data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8"><i class='bx bx-plus'></i> Add {{$page_name_small}}</button>
                               @else
                                    <button type="button" class="btn btn-primary-light btn-wave btn-sm" disabled><i class='bx bx-plus'></i> Add {{$page_name_small}}</button>
                                 @endif
                                <div class="modal fade" id="modaldemo8" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Create {{ $page_name_small }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                            <div class="alert-container"></div>
                                                <form id="{{ $attribute_name}}_form">
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">{{ $page_name_small}} Name</label>
                                                        <input type="text" id="srvname" class="form-control form-control-sm" placeholder="Type {{$page_name_small}} Name" required>
                                                        <input type="hidden" id="token" value="{{ $token }}"/>
                                                    </div>
                                                    

                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">IP POOL</label>
                                                            <select class="form-select" data-trigger name="ippool" id="ippool">
                                                                <option value="">Select IP POOL</option>
                                                              
                                                                        @if(is_array($pool) && count($pool) > 0)
                                                                            @foreach($pool as $item)
                                                                                <option value="{{ $item['pool_id'] }}">{{ $item['name'] }}</option>
                                                                            @endforeach
                                                                        @else
                                                                            <p>No services available.</p>
                                                                        @endif
                                                            </select>
                                                    </div>
                                                    
                                                    
                                                    <div class="mb-3">
                                                        <label for="recipient-name"
                                                            class="col-form-label">POLICY</label>
                                                            <select class="form-select" data-trigger name="policy" id="policy">
                                                                <option value="">Select Policy</option>
                                                              
                                                                        @if(is_array($policy) && count($policy) > 0)
                                                                            @foreach($policy as $item)
                                                                                <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                                                                
                                                                                
                                                                            @endforeach
                                                                        @else
                                                                            <option value="0">No Policy</option>
                                                                        @endif
                                                                        <option value="0">No Policy</option>
                                                            </select>
                                                    </div>

                                            

                                                    <div class="input-group mb-3">
                                                            <button type="button" class="btn btn-success">Download Speed</button>
                                                            <button type="button"
                                                                class="btn btn-success dropdown-toggle dropdown-toggle-split"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <span class="visually-hidden">Toggle Dropdown</span>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                            @for ($value = 1; $value <= 100; $value += ($value < 10 ? 9 : 10))
                                                                <li class="dropdown-item" style="cursor:pointer;" data-speed="{{ $value }}" onclick="downspeed()">{{ $value }} MB</li>
                                                                <hr class="dropdown-divider">
                                                            @endfor

                                                            </ul>
                                                            <input type="number" name="downspeed" class="form-control downspeed" placeholder="Type custom speed in KB"
                                                                aria-label="Text input with segmented dropdown button" required>
                                                        </div>
                                                    

                                                    <div class="input-group mb-3">
                                                        <button type="button" class="btn btn-danger">Upload Speed</button>
                                                        <button type="button"
                                                            class="btn btn-danger dropdown-toggle dropdown-toggle-split"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <span class="visually-hidden">Toggle Dropdown</span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                        @for ($value = 1; $value <= 100; $value += ($value < 10 ? 9 : 10))
                                                        <li class="dropdown-item" style="cursor:pointer;" data-speed="{{ $value }}" onclick="upspeed()">{{ $value }} MB</li>
                                                            <hr class="dropdown-divider">
                                                        @endfor

                                                        </ul>
                                                        <input type="number" name="upspeed" class="form-control upspeed" placeholder="Type custom speed in KB"
                                                            aria-label="Text input with segmented dropdown button" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="mb-3 col-8">
                                                            <label for="recipient-name"
                                                                class="col-form-label">Package Type</label>
                                                                <select class="form-select" data-trigger name="recharge_type" id="recharge_type">
                                                                    <option value="">Select type</option>
                                                                            <option value="0">Add Month (Fix Price)</option>
                                                                            <option value="1">Add Days (Fix Price)</option>
                                                                            <option value="2">Add Month (Per Day Price)</option>
                                                                            <option value="4">Billing Cycle (Fix Date)</option>
                                                                </select>
                                                        </div>
                                                        <div class="mb-2  col-4">
                                                        <label for="recipient-name"
                                                            class="col-form-label billing_qty" id="">Qty</label>
                                                        <input type="number" name="qty" id="qty" class="form-control form-control" value="1">
                                                       
                                                    </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label">Expire time (24h)</label><br>
                                                        <input type="radio" name="exp_time_enable" value="1" checked /> Enable
                                                        <input type="radio" name="exp_time_enable" value="0" /> Disable
                                                    </div>
                                                    <div class="mb-3" id="exp_time_wrap">
                                                        <label for="exp_time" class="col-form-label">Time</label>
                                                        <input type="time" step="60" name="exp_time" id="exp_time"
                                                            class="form-control form-control-sm" value="12:00">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="exp_expire_action" class="col-form-label">On Expire</label>
                                                        <select class="form-select form-control-sm" name="exp_expire_action" id="exp_expire_action">
                                                            <option value="disconnect" selected>Disconnect</option>
                                                            <option value="expire_pool">Expire Pool</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3" id="exp_pool_wrap" style="display:none;">
                                                        <label for="exp_pool_id" class="col-form-label">Expire IP Pool</label>
                                                        <select class="form-select form-control-sm" name="exp_pool_id" id="exp_pool_id">
                                                            <option value="">Select IP POOL</option>
                                                            @if(is_array($pool) && count($pool) > 0)
                                                                @foreach($pool as $item)
                                                                    <option value="{{ $item['pool_id'] }}">{{ $item['name'] }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="row g-2 mb-2">
                                                    <div class="col-12">
                                                        <label for="price" class="col-form-label">Price</label>
                                                        <input type="number" step="0.01" min="0" name="price" id="price" class="form-control form-control-sm" value="0.00">
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="srb_pct" class="col-form-label">{{ $srbPctLabel }}</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" step="0.01" min="0" id="srb_pct" class="form-control form-control-sm" placeholder="%" value="0.00" autocomplete="off">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="srb" class="col-form-label">{{ $srbTaxLabel }}</label>
                                                        <input type="number" step="0.01" min="0" name="srb" id="srb" class="form-control form-control-sm" value="0.00">
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="adv_pct" class="col-form-label">Adv %</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" step="0.01" min="0" id="adv_pct" class="form-control form-control-sm" placeholder="%" value="0.00" autocomplete="off">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="adv" class="col-form-label">Adv. Tax</label>
                                                        <input type="number" step="0.01" min="0" name="adv" id="adv" class="form-control form-control-sm" value="0.00">
                                                    </div>
                                                    </div>
                                                    
                                                    <div class="mb-2">
                                                        <label for="recipient-name"
                                                            class="col-form-label">Description</label>
                                                        <input type="text" name="desc" id="desc" class="form-control form-control-sm" placeholder="Type Description" required>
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
                                                <h6 class="modal-title" id="exampleModalLabel">Update {{$page_name_small}}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form id="update_{{$attribute_name}}_form">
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
                                
                                <div class="modal fade" id="timer_modal" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="exampleModalLabel">Bandwidth timer</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-header">
                                                <div class="row w-100">
                                                    <div class="col-6">
                                                        <label>Start Time</label>
                                                        <input type="text" class="form-control" name="starttimer" id="starttimer" value="00:00:00" />
                                                         <input type="hidden" class="form-control" name="srvidtimer" id="srvidtimer" />
                                                    </div>
                                                    <div class="col-6">
                                                        <label>End Time</label>
                                                        <input type="text" class="form-control" name="endtimer" id="endtimer" value="24:00:00"/>
                                                    </div>
                                                    <div class="col-12 mt-2 w-100">
                                                        <select class="form-control w-100" name="groupnametimer" id="groupnametimer">
                                                                <option value="">Select Policy</option>
                                                              
                                                                        @if(is_array($policy) && count($policy) > 0)
                                                                            @foreach($policy as $item)
                                                                                <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                                                                                
                                                                                
                                                                            @endforeach
                                                                        @else
                                                                            <option value="0">No Policy</option>
                                                                        @endif
                                                            </select>
                                                    </div>
                                                    <div class="col-12 mt-2">
                                                        <button class="btn btn-primary w-100 timersubmit">Submit</button>
                                                        <button class="btn btn-primary-light w-100" id="timerloadingBtn2"  style="display: none;" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm align-middle" role="status"
                                                        aria-hidden="true"></span>
                                                    Loading...
                                                </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-body">
                                                <table class="table" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Start Time</th>
                                                        <th>End Time</th>
                                                        <th>Group Name</th>
                                                         <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="timerlist"></tbody>
                                            </table>
                                             </div>
                                             
                                            
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <!--<button type="submit" class="btn btn-primary" id="updateBtn">Update</button>-->
                                                <button class="btn btn-primary-light" id="timerloadingBtn"  style="display: none;" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm align-middle" role="status"
                                                        aria-hidden="true"></span>
                                                    Loading...
                                                </button>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="assigned_modal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="assigned_modal_title">Assigned Managers</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-header py-2">
                                                <div class="d-flex w-100 justify-content-between align-items-center gap-2 flex-wrap">
                                                    <div class="text-muted small" id="assigned_modal_meta"></div>
                                                    <button type="button" class="btn btn-danger btn-sm" id="bulkUnassignBtn" disabled>Bulk Unassign</button>
                                                </div>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-sm mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Manager</th>
                                                                <th>Role</th>
                                                                <th>Assigned By</th>
                                                                <th>Users</th>
                                                                <th>Child Assigned</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="assigned_list"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                                                <th>{{$page_name_small}} ID</th>
                                                <th>{{$page_name_small}} Name</th>
                                                <th>Descrition</th>
                                                <th>Dl</th>
                                                <th>Ul</th>
                                                <th>IP Pool</th>
                                                <th>Assigned</th>
                                                <th>Subs. T | A | E</th>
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
    function downspeed() {

        var downspeed = $(event.target).data("speed");
        $(".downspeed").val(downspeed * 1024);       
    }

    function upspeed() {

var upspeed = $(event.target).data("speed");
$(".upspeed").val(upspeed * 1024);       
}
</script>
        

<script>
let encrypt = $('#token').val();
let baseUrl = "{{ config('app.api_base_url') }}";
let hrm_perm = @json($hrm_perm);

$(document).on("click", ".deletetimer", function () {
    if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
    }


    let id = $(this).data('id');
    let srvid = $(this).data('srvid');
     $.ajax({
                url: baseUrl + '/timedelete/'+id,
                type: "POST",
                headers: {
                    'Authorization': 'Bearer ' + encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function(response) {
                    timerlist(srvid);
                    Swal.fire("Deleted!", "Your timer deleted successfully.", "success");
                },
                error: function (xhr) {
                    alert("Error occurred: " + xhr.status);
                    console.log(xhr.responseText);
                }
            });
})

$(document).on('change', '#recharge_type, #update_recharge_type', function() {
    let type = $(this).val();

    if (type === "4") {
        $(".billing_qty").text("Date (1 to 28)");
    } else {
        $(".billing_qty").text("Qty");
    }
});

function toggleExpTimeWrap(enableRadioName, wrapId) {
    let enabled = $('input[name="' + enableRadioName + '"]:checked').val() === '1';
    if (enabled) {
        $(wrapId).show();
    } else {
        $(wrapId).hide();
    }
}

function toggleExpPoolWrap(actionSelectId, wrapId) {
    let action = $(actionSelectId).val();
    if (action === 'expire_pool') {
        $(wrapId).show();
    } else {
        $(wrapId).hide();
        $(wrapId).find('select').val('');
    }
}

function resolveExpPoolId(actionSelectId, poolSelectId) {
    if ($(actionSelectId).val() === 'expire_pool') {
        let poolId = $(poolSelectId).val();
        return poolId === '' || poolId === null ? null : parseInt(poolId, 10);
    }
    return null;
}

$(document).on('change', '#exp_expire_action', function() {
    toggleExpPoolWrap('#exp_expire_action', '#exp_pool_wrap');
});

$(document).on('change', 'input[name="exp_time_enable"]', function() {
    toggleExpTimeWrap('exp_time_enable', '#exp_time_wrap');
});

$(document).on('change', 'input[name="update_exp_time_enable"]', function() {
    toggleExpTimeWrap('update_exp_time_enable', '#update_exp_time_wrap');
});

$(document).on('change', '#update_exp_expire_action', function() {
    toggleExpPoolWrap('#update_exp_expire_action', '#update_exp_pool_wrap');
});

var taxPercentSyncLock = false;

function parseTaxNumber(value) {
    var n = parseFloat(value);
    return isFinite(n) ? n : 0;
}

function taxAmountFromPercent(price, percent) {
    return ((price * percent) / 100).toFixed(2);
}

function taxPercentFromAmount(price, amount) {
    if (price <= 0) {
        return '0.00';
    }
    return ((amount / price) * 100).toFixed(2);
}

function applyPercentToTax(priceId, percentId, taxId) {
    if (taxPercentSyncLock) {
        return;
    }
    taxPercentSyncLock = true;
    $('#' + taxId).val(taxAmountFromPercent(parseTaxNumber($('#' + priceId).val()), parseTaxNumber($('#' + percentId).val())));
    taxPercentSyncLock = false;
}

function applyTaxToPercent(priceId, percentId, taxId) {
    if (taxPercentSyncLock) {
        return;
    }
    taxPercentSyncLock = true;
    $('#' + percentId).val(taxPercentFromAmount(parseTaxNumber($('#' + priceId).val()), parseTaxNumber($('#' + taxId).val())));
    taxPercentSyncLock = false;
}

function syncServiceTaxPercents(prefix) {
    prefix = prefix || '';
    applyTaxToPercent(prefix + 'price', prefix + 'srb_pct', prefix + 'srb');
    applyTaxToPercent(prefix + 'price', prefix + 'adv_pct', prefix + 'adv');
}

$(document).on('input', '#srb_pct', function() {
    applyPercentToTax('price', 'srb_pct', 'srb');
});
$(document).on('input', '#srb', function() {
    applyTaxToPercent('price', 'srb_pct', 'srb');
});
$(document).on('input', '#adv_pct', function() {
    applyPercentToTax('price', 'adv_pct', 'adv');
});
$(document).on('input', '#adv', function() {
    applyTaxToPercent('price', 'adv_pct', 'adv');
});
$(document).on('input', '#price', function() {
    applyPercentToTax('price', 'srb_pct', 'srb');
    applyPercentToTax('price', 'adv_pct', 'adv');
});

$(document).on('input', '#update_srb_pct', function() {
    applyPercentToTax('update_price', 'update_srb_pct', 'update_srb');
});
$(document).on('input', '#update_srb', function() {
    applyTaxToPercent('update_price', 'update_srb_pct', 'update_srb');
});
$(document).on('input', '#update_adv_pct', function() {
    applyPercentToTax('update_price', 'update_adv_pct', 'update_adv');
});
$(document).on('input', '#update_adv', function() {
    applyTaxToPercent('update_price', 'update_adv_pct', 'update_adv');
});
$(document).on('input', '#update_price', function() {
    applyPercentToTax('update_price', 'update_srb_pct', 'update_srb');
    applyPercentToTax('update_price', 'update_adv_pct', 'update_adv');
});


$(".timersubmit").on('click',function(){
    if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
    }
    
    
    let starttime = $("#starttimer").val();
    let endtime = $("#endtimer").val();
    let srvidtimer = $("#srvidtimer").val();
    let groupnametimer = $("#groupnametimer").val();
    
    if (!groupnametimer) {
    alert("Please select group name.");
    $("#groupnametimer").focus();
    return false;
        
    }
    $('#timerloadingBtn2').show();
    $('.timersubmit').hide();
               $.ajax({
                url: baseUrl + '/timeadd',
                type: "POST",
                data: JSON.stringify({
        starttime: starttime,
        endtime: endtime,
        srvid: srvidtimer,
        groupname: groupnametimer
    }),
    contentType: "application/json",
                headers: {
                    'Authorization': 'Bearer ' + encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                success: function(response) {
                    timerlist(srvidtimer); // refresh list
                    $('#timerloadingBtn2').hide();
                    $('.timersubmit').show();
                    Swal.fire("Timer added!", "Your timer successfully added.", "success");
                },
                error: function (xhr) {
                    alert("Error occurred: " + xhr.status);
                    console.log(xhr.responseText);
                    $('#timerloadingBtn2').hide();
                }
            });



    
    
    
});

$('#datatable-basic').on('click', '.timer', function() {
    if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
    }
    $('#timer_modal').modal('show');
    $('#timerloadingBtn').show();
    // $('#updateBtn').hide();
$("#timerlist").html("");
    

    let id = $(this).data("id");
    
   $("#srvidtimer").val(id);

        timerlist(id);

            
});

function timerlist(srvid){
    $.ajax({
            url: baseUrl+'/timer/'+srvid, // replace with your API URL
                    method: 'get',
                    data: {
                        // Add any necessary data here
                    },
                    contentType: 'application/json',
                    headers: {
                    'Authorization': 'Bearer '+ encrypt, // Include token if needed
                    'Accept': 'application/json'
                },
                    success: function(response) {
                        if(response.status != 0){
                            let html = "";
                            response.forEach(function(item, index) {
                            html += `
                                <tr>
                                    <td>${index + 1}</td>   <!-- serial number -->
                                    <td>${item.starttime}</td>
                                    <td>${item.endtime}</td>
                                    <td>${item.groupname}</td>
                                    <td><button class="btn btn-danger-light btn-sm deletetimer" data-id="${item.id}" data-srvid="${item.srvid}">X</button></td>
                                </tr>
                            `;
                        });
                            
                            $("#timerlist").html(html);
                        }else{
                            $("#timerlist").html("");
                        }
                            
                            
                            
            },
            error: function() {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            },
            complete: function () {
                // Hide the Loading button and show the Submit button again

                $('#timerloadingBtn').hide();
                 }
        });
}

$('#datatable-basic').on('click', '.update', function() {
    if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
    }
    $('#update_modal').modal('show');
    $('#updateloadingBtn').show();
    $('#updateBtn').hide();

    

    let id = $(this).data("id");

  

            $.ajax({
            url: '/update_service_modal/'+id, // Your API endpoint
            method: 'GET', // Use GET since the route is defined with Route::get
        
            success: function(response) {
                $("#update_modal_body").html(response);
                toggleExpPoolWrap('#update_exp_expire_action', '#update_exp_pool_wrap');
                toggleExpTimeWrap('update_exp_time_enable', '#update_exp_time_wrap');
                syncServiceTaxPercents('update_');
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
    if (hrm_perm && (hrm_perm.perm_service_delete ?? 0) == 0) {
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
                    url: baseUrl+'/servicedelete/'+id, // replace with your API URL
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
                        }                        if (response.status === 3) {
                            Swal.fire("Cannot delete", response.message, "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error!", "An unexpected error occurred.", "error");
                    }
                });
            }
        });
    
});

let assignedSrvid = null;

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
    });
}

function loadAssignedList(srvid) {
    assignedSrvid = srvid;
    $('#assigned_list').html('<tr><td colspan="6" class="text-center">Loading...</td></tr>');
    $('#bulkUnassignBtn').prop('disabled', true);
    $.ajax({
        url: baseUrl + '/serviceassigned/' + srvid,
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function (response) {
            if (response.status !== 1) {
                $('#assigned_list').html('<tr><td colspan="6" class="text-center text-danger">' + escapeHtml(response.message || 'Unable to load assignments.') + '</td></tr>');
                return;
            }
            $('#assigned_modal_title').text('Assigned: ' + (response.srvname || ''));
            $('#assigned_modal_meta').text('Users: ' + (response.totaluser || 0) + ' | Assigned: ' + (response.totalassign || 0) + ' | Unassign leaf managers first (SubDealer → Dealer → Franchise)');
            $('#bulkUnassignBtn').prop('disabled', !response.can_bulk_unassign);
            const rows = response.assignments || [];
            if (!rows.length) {
                $('#assigned_list').html('<tr><td colspan="6" class="text-center text-muted">No managers assigned.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(function (item) {
                const action = item.can_unassign
                    ? '<button type="button" class="btn btn-danger btn-sm row-unassign" data-user_id="' + item.user_id + '">Unassign</button>'
                    : '<button type="button" class="btn btn-danger btn-sm" disabled title="' + escapeHtml(item.block_reason || '') + '">Unassign</button>';
                html += '<tr>' +
                    '<td>' + escapeHtml(item.managername) + '</td>' +
                    '<td>' + escapeHtml(item.role_name) + '</td>' +
                    '<td>' + escapeHtml(item.assign_by_name) + '</td>' +
                    '<td>' + item.users + '</td>' +
                    '<td>' + item.child_assign + '</td>' +
                    '<td>' + action + '</td>' +
                    '</tr>';
            });
            $('#assigned_list').html(html);
        },
        error: function () {
            $('#assigned_list').html('<tr><td colspan="6" class="text-center text-danger">Unable to load assignments.</td></tr>');
        }
    });
}

$('#datatable-basic').on('click', '.assigned-list', function () {
    const srvid = $(this).data('id');
    const name = $(this).data('name') || '';
    $('#assigned_modal_title').text('Assigned: ' + name);
    $('#assigned_modal_meta').text('');
    $('#assigned_list').html('<tr><td colspan="6" class="text-center">Loading...</td></tr>');
    $('#assigned_modal').modal('show');
    loadAssignedList(srvid);
});

$(document).on('click', '.row-unassign', function () {
    if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign this package.");
    }
    const userId = $(this).data('user_id');
    Swal.fire({
        title: "Unassign this manager?",
        text: "This package will be removed from this manager only.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, unassign"
    }).then(function (result) {
        if (!result.isConfirmed) return;
        $.ajax({
            url: baseUrl + '/unassignservicemanager/' + userId + '/' + assignedSrvid,
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (String(response.status) === '1') {
                    Swal.fire("Unassigned!", response.message || "Package unassigned.", "success");
                    loadAssignedList(assignedSrvid);
                    load_datatable();
                } else {
                    Swal.fire("Cannot unassign", response.message || "Unable to unassign.", "error");
                }
            },
            error: function () {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            }
        });
    });
});

$('#bulkUnassignBtn').on('click', function () {
    if ($(this).prop('disabled')) return;
    if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to unassign this package.");
    }
    Swal.fire({
        title: "Bulk unassign?",
        text: "This package will be unassigned from all managers.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, unassign all"
    }).then(function (result) {
        if (!result.isConfirmed) return;
        $.ajax({
            url: baseUrl + '/servicebulkunassign/' + assignedSrvid,
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    Swal.fire("Unassigned!", response.message || "Package unassigned from all managers.", "success");
                    loadAssignedList(assignedSrvid);
                    load_datatable();
                } else {
                    Swal.fire("Cannot unassign", response.message || "Bulk unassign failed.", "error");
                }
            },
            error: function () {
                Swal.fire("Error!", "An unexpected error occurred.", "error");
            }
        });
    });
});


// INSERT DATA
$('#{{$attribute_name}}_form').on('submit', function (e) {
            e.preventDefault();

            if (hrm_perm && (hrm_perm.perm_service_add ?? 0) == 0) {
        return showToast("bg-danger", "Permission denied.", "You don't have permission to add this data.");
    }


            // Disable all inputs and buttons
          $('#{{$attribute_name}}_form input, #{{$attribute_name}}_form button').prop('disabled', true);
            $('#submitBtn').hide();
            $('#loadingBtn').show();

          
            // Prepare form data
            let formData = {
                srvname: $('#srvname').val(),
                descr: $('#desc').val(),
                pool_id: $('#ippool').val(),
                policy_id: $('#policy').val(),
                downrate: $('.downspeed').val(),
                uprate: $('.upspeed').val(),
                basePrice: $('#price').val(),
                srbTax: $('#srb').val(),
                advTax: $('#adv').val(),
                recharge_type: $("#recharge_type").val(),
                qty: $("#qty").val(),
                exp_time: $("#exp_time").val() || "12:00",
                exp_time_enable: $('input[name="exp_time_enable"]:checked').val() || "1",
                exp_pool_id: resolveExpPoolId('#exp_expire_action', '#exp_pool_id'),
            
            };
            
             // Get pool_id first
            let pool_id = $('#ippool').val();
            let exp_pool_id = resolveExpPoolId('#exp_expire_action', '#exp_pool_id');
            
            let policy_id = $('#policy').val();
            
            let recharge_type = $('#recharge_type').val();
            
                     // Validation
            if (pool_id === "" || pool_id === null) {
                showAlert("Please select a valid IP Pool", "warning");
                
                // Re-enable the form
                $('#{{$attribute_name}}_form input, #{{$attribute_name}}_form button').prop('disabled', false);
                $('#submitBtn').show();
                $('#loadingBtn').hide();
                
                return;
            } else if(policy_id === "" || policy_id === null){
                
                 showAlert("Select No Policy if not", "warning");
                
                // Re-enable the form
                $('#{{$attribute_name}}_form input, #{{$attribute_name}}_form button').prop('disabled', false);
                $('#submitBtn').show();
                $('#loadingBtn').hide();
                
                return;
                
            } else if(recharge_type === "" || recharge_type === null){
                
                 showAlert("Please select recharge type", "warning");
                
                // Re-enable the form
                $('#{{$attribute_name}}_form input, #{{$attribute_name}}_form button').prop('disabled', false);
                $('#submitBtn').show();
                $('#loadingBtn').hide();
                
                return;
                
            } else if ($('#exp_expire_action').val() === 'expire_pool' && (exp_pool_id === null || isNaN(exp_pool_id))) {
                showAlert("Please select Expire IP Pool", "warning");
                $('#{{$attribute_name}}_form input, #{{$attribute_name}}_form button').prop('disabled', false);
                $('#submitBtn').show();
                $('#loadingBtn').hide();
                return;
            }



            // Send AJAX request
            $.ajax({
                url: baseUrl+'/serviceadd',  // Replace with your API endpoint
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
                        showToast("bg-success","Service Added.",response.message)
                        $('#modaldemo8').modal('hide');
                        load_datatable();
                        // $('#{{$attribute_name}}_form')[0].reset();

                        $('#srvname').val("");
                        $('#desc').val("");
                        // $('#ippool').val("");
                        $('.downspeed').val("");
                       $('.upspeed').val("");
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

                $('#{{$attribute_name}}_form input, #{{$attribute_name}}_form button').prop('disabled', false);
                $('#loadingBtn').hide();
                $('#submitBtn').show();
                 }
            });
});

$('#update_service_form').on('submit', function (e) {
            e.preventDefault();

            if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
                return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
            }


            // Disable all inputs and buttons
          $('#update_{{$attribute_name}}_form input, #update_{{$attribute_name}}_form button').prop('disabled', true);
            $('#updateBtn').hide();
            $('#updateloadingBtn').show();


            let qouta_limit = $('#update_qouta_limit').val() * 1024;
            let qouta_limit_perday = $('#update_qouta_limit_perday').val() * 1024;
            // Prepare form data
            let formData = {
                srvname: $('#update_srvname').val(),
                descr: $('#update_desc').val(),
                downrate: $('#update_downspeed').val(),
                uprate: $('#update_upspeed').val(),
                custattr: $('#update_attribute').val(),
                pool_id: $('#update_ippool').val(),
                policy_id: $('#update_policy').val(),
                basePrice: $('#update_price').val(),
                srbTax: $('#update_srb').val(),
                advTax: $('#update_adv').val(),
                recharge_type: $('#update_recharge_type').val(),
                qty: $('#update_qty').val(),
                exp_time: $('#update_exp_time').val() || '12:00',
                exp_time_enable: $('input[name="update_exp_time_enable"]:checked').val() || '1',
                exp_pool_id: resolveExpPoolId('#update_exp_expire_action', '#update_exp_pool_id'),
               qouta_limit: qouta_limit,
                qouta_enable: $('input[name="qouta_enable"]:checked').val(),
                quota_type: $('#update_quota_type').val(),
                quota_policy: $('#update_quota_policy').val(),
                qouta_limit_perday: qouta_limit_perday,
                qouta_perday_policy: $('#update_qouta_perday_policy').val(),
            };

            var id = $('#update_id').val();
            let update_exp_pool_id = resolveExpPoolId('#update_exp_expire_action', '#update_exp_pool_id');
            if ($('#update_exp_expire_action').val() === 'expire_pool' && (update_exp_pool_id === null || isNaN(update_exp_pool_id))) {
                showAlert("Please select Expire IP Pool", "warning");
                $('#update_{{$attribute_name}}_form input, #update_{{$attribute_name}}_form button').prop('disabled', false);
                $('#updateBtn').show();
                $('#updateloadingBtn').hide();
                return;
            }

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/serviceupdate/'+id,  // Replace with your API endpoint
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
                        showToast("bg-success","{{$page_name}} Updated.",response.message)
                        $('#update_modal').modal('hide');
                        load_datatable();
                        $('#{{$attribute_name}}_form')[0].reset();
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

                $('#update_{{$attribute_name}}_form input, #update_{{$attribute_name}}_form button').prop('disabled', false);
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
                                "url": baseUrl+"/service", // Replace with your API URL
                                "type": "GET",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "srvid" },
                                { "data": "srvname" },
                                { "data": "descr" },
                                { "data": "downrate" },
                                { "data": "uprate" },
                                { "data": "pool.name" },
                                { "data": null },
                                { "data": null },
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
                                //   
                                  
                                  let buttons = '';
                                  const serviceEnabled = Number(row.service_enable ?? 1) === 1;
                                  buttons += `
                                            <div class="form-check form-switch d-inline-block align-middle me-1 mb-0">
                                                <input class="form-check-input service-enable-toggle" type="checkbox" role="switch"
                                                    data-id="${row.srvid}" ${serviceEnabled ? 'checked' : ''}
                                                    title="${serviceEnabled ? 'Enabled' : 'Disabled'}">
                                            </div>
                                        `;
                                        
                                         if (row.totaluser == 0 && row.totalassign == 0) {
                                            buttons += `
                                            <button type="button" data-id="${row.srvid}" class="btn btn-warning btn-sm btn-wave timer">Timer</button>
                                            <button type="button" data-id="${row.srvid}" class="btn btn-warning btn-sm btn-wave update">Edit</button>
                                                <button type="button" data-id="${row.srvid}" class="btn btn-danger btn-sm btn-wave alert-confirm">Delete</button>
                                            `;
                                        }else{
                                            buttons += `
                                            <button type="button" data-id="${row.srvid}" class="btn btn-warning btn-sm btn-wave timer">Timer</button>
                                            <button type="button" data-id="${row.srvid}" class="btn btn-warning btn-sm btn-wave update">Edit</button>
                                                <button type="button" class="btn btn-danger btn-sm btn-wave disabled">Delete</button>
                                            `;
                                        }
                                        
                                        return buttons;
                                    },
                                    "createdCell": function(td, cellData, rowData, row, col) {
        $(td).css('text-align', 'center');     // Example: inline style
        $(td).addClass('custom-action-cell');  // Example: custom class
    }
                                },
                                {
                                    "targets": 8,  // Last column for action buttons
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                  
                                   let buttons = `
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary-light btn-sm btn-wave">${row.totaluser}</button>
                                                <button type="button" class="btn btn-success-light btn-sm btn-wave">${row.totalactiveuser}</button>
                                                <button type="button" class="btn btn-danger-light btn-sm btn-wave">${row.totalexpireuser}</button>
                                            </div>
                                            
                                        `;
                                        return buttons;
                                        
                                        
                                    },
                                    "createdCell": function(td, cellData, rowData, row, col) {
        $(td).css('text-align', 'center');     // Example: inline style
        $(td).addClass('custom-action-cell');  // Example: custom class
    }
                                },
                                {
                                    "targets": 7,  // Last column for action buttons
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                  
                                   let buttons = `
                                            <button type="button" class="btn btn-info-light btn-sm btn-wave assigned-list" data-id="${row.srvid}" data-name="${String(row.srvname || '').replace(/"/g, '&quot;')}">${row.totalassign}</button>
                                            
                                        `;
                                        return buttons;
                                        
                                        
                                    },
                                    "createdCell": function(td, cellData, rowData, row, col) {
        $(td).css('text-align', 'center');     // Example: inline style
        $(td).addClass('custom-action-cell');  // Example: custom class
    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }

    $('#datatable-basic').on('click', '.service-enable-toggle', function (e) {
        e.stopPropagation();
    });

    $('#datatable-basic').on('change', '.service-enable-toggle', function () {
        if (hrm_perm && (hrm_perm.perm_service_edit ?? 0) == 0) {
            this.checked = !this.checked;
            return showToast("bg-danger", "Permission denied.", "You don't have permission to edit this data.");
        }

        const checkbox = this;
        const srvid = $(this).data('id');
        const service_enable = this.checked ? 1 : 0;

        $.ajax({
            url: baseUrl + '/serviceenableupdate/' + srvid,
            type: 'POST',
            data: JSON.stringify({ service_enable: service_enable }),
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    if (service_enable === 1) {
                        showToast("bg-success", "Service Enabled.", response.message);
                    } else {
                        showToast("bg-warning", "Service Disabled.", response.message);
                    }
                } else {
                    checkbox.checked = !checkbox.checked;
                    showToast("bg-danger", "Failed.", response.message || "Could not update service.");
                }
            },
            error: function () {
                checkbox.checked = !checkbox.checked;
                showAlert('Something Wrong!', "danger");
            }
        });
    });

    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
