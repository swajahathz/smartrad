@extends('layouts.master')

@section('styles')

  
          <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
        <style>
            .success_card{
                background-color: #ff00001f;
            }
            
            .reject_card{
                background-color: #0ee9001f;
            }
            #managerWrap .select2-container {
                min-width: 280px;
            }
            #managerWrap .select2-container .select2-selection--single {
                height: 38px;
                padding-top: 4px;
            }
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
        </style>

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
                        <h1 class="page-title fw-semibold fs-18 mb-0">SUBSCRIBER FILE IMPORT CHECKER</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subscrbier Import Checker</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <!-- Page Header Close -->
                   

                <!-- Start::row-1 -->
                <div class="row">
                    
                    @php
                        use Carbon\Carbon;
                    
                        $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                        $endDate = Carbon::now()->format('Y-m-d');
                    @endphp
                    
                    <div class="col-xxl-3 col-lg-3 col-md-3" id="success_tab" style="cursor: pointer;">
                                            <div class="card overflow-hidden" id="success_card">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                             <p class="text-muted mb-0">Ready for Import <span style="font-size: 9px;
    color: red;
    font-weight: 600;">(Without Repeated)</span></p>
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <h4 id="success" class="fw-semibold mt-1 fs-20">0</h4>
                                                                <button class="btn btn-success btn-sm import_subscriber" style="margin-left:10px;">Import</button>
                                                                <button class="btn btn-success btn-sm import_subscriber_loading" style="margin-left:10px; display:none;"><span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                    
                    <div class="col-xxl-3 col-lg-3 col-md-3" id="repeated_tab" style="cursor: pointer;">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                             <p class="text-muted mb-0">Repeated</p>
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <h4 id="repeated" class="fw-semibold mt-1 fs-20">0</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                    
                     <div class="col-xxl-2 col-lg-2 col-md-2"  id="duplicate_tab" style="cursor: pointer;">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Duplicate</p>
                                                                    <h4 id="duplicate" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-xxl-2 col-lg-2 col-md-2" id="special_tab" style="cursor: pointer;">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Special Charector</p>
                                                                    <h4 id="special" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="col-xxl-2 col-lg-2 col-md-2" id="service_tab" style="cursor: pointer;">
                                            <div class="card custom-card overflow-hidden">
                                                <div class="card-body" style="padding:1rem;"> 
                                                    <div class="d-flex align-items-top justify-content-between">
                                                        
                                                        <div class="flex-fill">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                                <div>
                                                                    <p class="text-muted mb-0">Service Assign Error</p>
                                                                    <h4 id="notassign" class="fw-semibold mt-1 fs-20">0</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         
                       <div class="col-xl-12">
                        <div class="card custom-card p-3">
                            <h4>Instructions:</h4>
<ul>
    <li>Download the demo file: <a href="/demo.xlsx" class="text-primary">Click Here</a></li>
    <li>The username must start with a lowercase letter.</li>
    <li>The first name can be up to 100 characters long. If blank, "Nil" will be used by default.</li>
    <li>The Service ID (srvid) is mandatory.</li>
</ul>

                        </div>
                    </div> 
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header" style="justify-content: center;">
                                <div class="card-titles d-flex">
                                      <div><label class="form-control">Select Manager</label></div>
                                    <div id="managerWrap" style="margin-right:1rem;">
                                        <select id="manager" class="form-control">
                                            <option value="">Loading managers...</option>
                                        </select>
                                    </div>
                                    <div  style="margin-right:1rem;">
                                        <input id="file" type="file" class="form-control" />
                                    </div>
                                    <div>
                                        <button id="uploadBtn" class="btn btn-md btn-primary">Upload</button>
                                        <button id="uploadBtn_loading" class="btn btn-md btn-primary" style="display:none;" disabled>
                                            <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                            Uploading...
                                        </button>
                                    </div>
                                </div>
                                
                                
                            </div>
                            <div class="card-body" id="report_table" style="display:none;">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Username</th>
                                                <th>Password</th>
                                                <th>Firstname</th>
                                                <th>Lastname</th>
                                                <th>Mobile</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th>Service</th>
                                                <th>CNIC</th>
                                                <th>Address</th>
                                                <th>Expiration</th>
                                                <th>Status</th>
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

                <!-- Import Sync Modal -->
                <div class="modal fade" id="importSyncModal" tabindex="-1" aria-labelledby="importSyncModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="importSyncModalLabel">Syncing to RADIUS Server</h5>
                                <button type="button" class="btn-close" id="importSyncModalClose" data-bs-dismiss="modal" aria-label="Close" style="display:none;"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted mb-2">Imported subscribers are being synced to RADIUS in batches.</p>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><strong>Total:</strong> <span id="syncTotal">0</span></span>
                                    <span><strong>Done:</strong> <span id="syncDone" class="text-success">0</span></span>
                                    <span><strong>Remaining:</strong> <span id="syncRemaining">0</span></span>
                                    <span><strong>Failed:</strong> <span id="syncFailed" class="text-danger">0</span></span>
                                </div>
                                <div class="progress mb-3" style="height: 22px;">
                                    <div id="syncProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;">0%</div>
                                </div>
                                <div id="syncStatusText" class="mb-2 text-primary">Starting sync...</div>
                                <div id="syncLogSection" style="display:none;">
                                    <h6 class="text-danger mb-2">Failed Sync Logs</h6>
                                    <div id="syncLogBox"></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" id="importSyncCloseBtn" data-bs-dismiss="modal" style="display:none;">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

@endsection

@section('scripts')

        <!-- JQUERY JS -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

       
        <!-- SWEETALERTS JS -->
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
let encrypt = "{{$token}}";
let baseUrl = "{{ config('app.api_base_url') }}";
let id = "{{ $user_id }}";
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
let dataTablesLoaded = false;
let dataTablesLoading = null;

function authHeaders() {
    const headers = {
        "Authorization": "Bearer " + encrypt
    };
    if (hrmUserId) {
        headers["X-HRM-USER-ID"] = hrmUserId;
    }
    return headers;
}

function loadScript(src) {
    return new Promise(function(resolve, reject) {
        const script = document.createElement('script');
        script.src = src;
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

function loadStylesheet(href) {
    return new Promise(function(resolve, reject) {
        if (document.querySelector('link[href="' + href + '"]')) {
            resolve();
            return;
        }
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        link.onload = resolve;
        link.onerror = reject;
        document.head.appendChild(link);
    });
}

function ensureDataTablesLoaded() {
    if (dataTablesLoaded) {
        return Promise.resolve();
    }
    if (dataTablesLoading) {
        return dataTablesLoading;
    }

    dataTablesLoading = Promise.all([
        loadStylesheet('https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css'),
        loadStylesheet('https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css'),
        loadStylesheet('https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css'),
        loadScript('https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js'),
        loadScript('https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js'),
        loadScript('https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js'),
        loadScript('https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js'),
        loadScript('https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js'),
        loadScript('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js'),
        loadScript('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js'),
        loadScript('https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js'),
        loadScript('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js')
    ]).then(function() {
        dataTablesLoaded = true;
    });

    return dataTablesLoading;
}

function initManagerSelect() {
    $('#manager').select2({
        width: '100%',
        placeholder: 'Select Manager',
        allowClear: false
    });

    $('#manager').on('select2:open', function() {
        $('.select2-search__field').attr('placeholder', 'Search Manager');
    });
}

function loadManagers() {
    const select = $('#manager');

    $.ajax({
        url: baseUrl + '/manager/hierarchy?lite=1',
        type: 'GET',
        headers: authHeaders(),
        success: function(response) {
            select.empty();

            if (!Array.isArray(response) || response.length === 0) {
                select.append('<option value="">No Manager available</option>');
                select.prop('disabled', true);
                if (select.hasClass('select2-hidden-accessible')) {
                    select.trigger('change.select2');
                }
                showToast('bg-danger', 'Manager list', 'No managers found.');
                return;
            }

            select.append('<option value="" disabled selected>Select Manager</option>');
            response.forEach(function(item) {
                select.append(
                    $('<option></option>')
                        .val(item.user_id)
                        .text(item.managername + ' | ' + item.actype)
                );
            });

            select.prop('disabled', false);
            if (select.hasClass('select2-hidden-accessible')) {
                select.trigger('change.select2');
            }
        },
        error: function() {
            select.empty().append('<option value="">Failed to load managers</option>');
            select.prop('disabled', true);
            if (select.hasClass('select2-hidden-accessible')) {
                select.trigger('change.select2');
            }
            showToast('bg-danger', 'Manager list failed', 'Could not load managers.');
        }
    });
}

$(document).ready(function() {
    initManagerSelect();
    loadManagers();
});



function setUploadLoading(isLoading) {
    if (isLoading) {
        $("#uploadBtn").hide();
        $("#uploadBtn_loading").show();
        $("#file, #manager").prop("disabled", true);
    } else {
        $("#uploadBtn").show();
        $("#uploadBtn_loading").hide();
        $("#file, #manager").prop("disabled", false);
    }
}



$("#uploadBtn").on('click', function () {
    let manager = $("#manager").val();

    if (!manager) {
        showToast("bg-danger","Manager required!","Please select a manager.")
        return;
    }

    let fileInput = $("#file")[0];

    if (fileInput.files.length === 0) {
        showToast("bg-danger","File not found!","Please select a file.")
        return;
    }

    let file = fileInput.files[0];
    let fileSizeMB = file.size / (1024 * 1024); // Convert to MB
    let allowedTypes = ['text/csv', 
                        'application/vnd.ms-excel', // .xls
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']; // .xlsx

    // Check type
    if (!allowedTypes.includes(file.type)) {
        // alert("Only CSV, XLS, or XLSX files are allowed.");
        showToast("bg-danger","File format error!","Only CSV, XLS, or XLSX files are allowed.")
        return;
    }

    // Check size (at least 15 MB)
    if (fileSizeMB > 15) {
        showToast("bg-danger","File size error!","Greater then 15 mb File not accepted.")
        return;
    }


    let formData = new FormData();
    formData.append("file", file);
    formData.append("manager", manager);

    setUploadLoading(true);

    $.ajax({
        url: baseUrl+"/import-subscriber/"+manager,
        type: "POST",
        headers: authHeaders(),
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            $.ajax({
                    url: baseUrl+'/import-subscriber-list-status/'+id,
                    method: 'POST',
                    headers: authHeaders(),
                    beforeSend: function() {
                        // Show shimmer
                        $('#success').addClass('shimmer').text('Loading...');
                        $('#duplicate').addClass('shimmer').text('Loading...');
                        $('#special').addClass('shimmer').text('Loading...');
                        $('#notassign').addClass('shimmer').text('Loading...');
                        $('#repeated').addClass('shimmer').text('Loading...');
                        
                        
                    },
                    success: function(response) {
                        
                        if(response.ready === 0){
                            $('#success_card').addClass('success_card');
                        }else{
                            $('#success_card').addClass('reject_card');
                            
                        }
                        // Remove shimmer and update values
                        $('#success').removeClass('shimmer').text(response.success+"/"+response.without_repeated);      // e.g. "1,02,890"
                        $('#duplicate').removeClass('shimmer').text(response.duplicate+"/"+response.total);
                        $('#special').removeClass('shimmer').text(response.special+"/"+response.total);
                        $('#notassign').removeClass('shimmer').text(response.service+"/"+response.total);
                        $('#repeated').removeClass('shimmer').text(response.repeated+"/"+response.total);
                        
                        $("#report_table").show();
                        ensureDataTablesLoaded().then(function() {
                            load_datatable(id, 0);
                        });
                    },
                    error: function(xhr, status, error) {
                                    console.error('AJAX Error:', {
                                        status: status,
                                        error: error,
                                        responseText: xhr.responseText
                                    });
                                
                                },
                    complete: function() {
                        setUploadLoading(false);
                    }
                });
        },
        error: function (xhr, status, error) {
            console.error("Upload failed:", xhr.responseText);
            alert("Upload failed: " + xhr.responseText);
            setUploadLoading(false);
        }
    });
    
    // Proceed with upload or processing
});

$("#special_tab").on('click',function(){
    ensureDataTablesLoaded().then(function() { load_datatable(id, 3); });
});

$("#service_tab").on('click',function(){
    ensureDataTablesLoaded().then(function() { load_datatable(id, 4); });
});

$("#duplicate_tab").on('click',function(){
    ensureDataTablesLoaded().then(function() { load_datatable(id, 2); });
});
$("#repeated_tab").on('click',function(){
    ensureDataTablesLoaded().then(function() { load_datatable(id, 5); });
});
$("#success_tab").on('click',function(){
    ensureDataTablesLoaded().then(function() { load_datatable(id, 6); });
});
    
 $(".import_subscriber").on('click',function(){
    $(".import_subscriber").hide();
    $(".import_subscriber_loading").show();
    let ownerId = $("#manager").val();

    $.ajax({
        url: baseUrl+"/import-subscriber-database-new",
        type: "POST",
        headers: authHeaders(),
        success: function (response) {
            $(".import_subscriber").show();
            $(".import_subscriber_loading").hide();

            if(response.total == 0){
                showToast("bg-danger","Subscriber not found!",response.total+ " subscriber import.")
            }else{
                showToast("bg-success","Subscriber Imported!",response.total+ " subscriber import successfully.")
                if (response.usernames && response.usernames.length > 0) {
                    startImportRadiusSync(ownerId || response.owner_id, response.usernames);
                }
            }
        },
        error: function (xhr, status, error) {
            console.error("Upload failed:", xhr.responseText);
            alert("Upload failed: " + xhr.responseText);
            $(".import_subscriber").show();
            $(".import_subscriber_loading").hide();
        }
    });
});

const SYNC_BATCH_SIZE = 100;
let importSyncModalInstance = null;

function getImportSyncModal() {
    if (!importSyncModalInstance) {
        importSyncModalInstance = new bootstrap.Modal(document.getElementById('importSyncModal'));
    }
    return importSyncModalInstance;
}

function resetSyncModal(total) {
    $("#syncTotal").text(total);
    $("#syncDone").text(0);
    $("#syncRemaining").text(total);
    $("#syncFailed").text(0);
    $("#syncProgressBar").css("width", "0%").text("0%");
    $("#syncStatusText").text("Starting sync...");
    $("#syncLogBox").empty();
    $("#syncLogSection").hide();
    $("#importSyncCloseBtn, #importSyncModalClose").hide();
    getImportSyncModal().show();
}

function updateSyncProgress(processed, total, synced, failedCount) {
    const percent = total > 0 ? Math.round((processed / total) * 100) : 0;
    $("#syncDone").text(synced);
    $("#syncRemaining").text(Math.max(total - processed, 0));
    $("#syncFailed").text(failedCount);
    $("#syncProgressBar").css("width", percent + "%").text(percent + "%");
}

function appendSyncLog(username, reason) {
    $("#syncLogSection").show();
    $("#syncLogBox").append(
        '<div class="log-fail"><strong>' + username + '</strong> — ' + reason + '</div>'
    );
    $("#syncLogBox").scrollTop($("#syncLogBox")[0].scrollHeight);
}

async function startImportRadiusSync(ownerId, usernames) {
    if (!ownerId || !usernames || usernames.length === 0) {
        return;
    }

    const total = usernames.length;
    let processed = 0;
    let synced = 0;
    let failedCount = 0;

    resetSyncModal(total);

    for (let i = 0; i < usernames.length; i += SYNC_BATCH_SIZE) {
        const batch = usernames.slice(i, i + SYNC_BATCH_SIZE);
        $("#syncStatusText").text("Syncing batch " + (Math.floor(i / SYNC_BATCH_SIZE) + 1) + "...");

        try {
            const response = await $.ajax({
                url: baseUrl + "/import-subscriber-sync-batch/" + ownerId,
                type: "POST",
                headers: authHeaders(),
                contentType: "application/json",
                data: JSON.stringify({ usernames: batch }),
            });

            synced += response.synced || 0;

            if (response.failed && response.failed.length) {
                response.failed.forEach(function(item) {
                    failedCount++;
                    appendSyncLog(item.username, item.reason || item.error || "Sync failed");
                });
            }
        } catch (xhr) {
            batch.forEach(function(username) {
                failedCount++;
                appendSyncLog(username, "Request failed — server not responding");
            });
        }

        processed += batch.length;
        updateSyncProgress(processed, total, synced, failedCount);
    }

    $("#syncProgressBar").removeClass("progress-bar-animated");
    if (failedCount > 0) {
        $("#syncStatusText").text("Sync completed with " + failedCount + " failure(s).");
    } else {
        $("#syncStatusText").text("All " + synced + " subscriber(s) synced successfully!");
    }
    $("#importSyncCloseBtn, #importSyncModalClose").show();
}
  
  
 
    
    
              function load_datatable(id,type){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                    $('#datatable-basic').DataTable().clear().destroy();
                }
                // basic datatable
              $('#datatable-basic').DataTable({
                                                     dom: `
                                <'d-flex justify-content-between align-items-center mb-3'
                                    <'d-flex align-items-center gap-2'lB>
                                    f
                                >
                                rt
                                <'d-flex justify-content-between align-items-center mt-2'
                                    i
                                    p
                                >
                            `, // 'l' is for entries (length menu)
                                buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis'],
                                                        language: {
                                                            searchPlaceholder: 'Search...',
                                                            sSearch: '',
                                                        },
                            lengthMenu: [[100, 250, 500, 1000], [100, 250, 500, 1000]],
                            pageLength: 100, // optional: sets default to 100 rows
                            "ajax": {
                                "url": baseUrl+"/import-subscriber-list/"+id+"/"+type, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                    if (hrmUserId) {
                                        xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
                                    }
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "username" },
                                { "data": "password" },
                                { "data": "firstname" },
                                { "data": "lastname" },
                                { "data": "mobile" },
                                { "data": "phone" },
                                { "data": "email" },
                                { "data": "srvid" },
                                { "data": "cnic" },
                                { "data": "address" },
                                { "data": "expiration" },
                                { "data": "status" }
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
                                "targets": 8,
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        let badgeText = '';
                                        let badgecolor = '';
                                        if(row.serviceStatus === 0 && row.service && row.service.srvname){
                                            badgeText = row.service.srvname;
                                            badgecolor = "success";
                                        } else {
                                            badgeText = row.srvid + " Not Found!";
                                            badgecolor = "danger";
                                        }
                                    
                                        return `
                                            <div class="d-flex align-items-center gap-1">
                                                <span class="badge bg-${badgecolor}">${badgeText}</span>
                                            </div>
                                        `;
                                    }
                                },
                                {
                                    "targets": 1,  // Last column for action buttons
                                    "searchable": false,
                                    "orderable": true,
                                    "render": function(data, type, row, meta) {
                                        
                                        
                                        let badgeText = '';
                                        let badgecolor = '';
                                        if(row.status === 2){
                                            badgeText = "Duplicate";
                                            badgecolor = "btn-danger";
                                        }else if(row.status === 3){
                                            badgeText = "Special";
                                            badgecolor = "btn-danger";
                                        }else if(row.status === 5){
                                            badgeText = "Repeated";
                                            badgecolor = "btn-danger";
                                        } else {
                                            badgeText = "Avaliabe";
                                            badgecolor = "btn-success";
                                        }
                                        
                                     
                                        return `
                                        <div class="btn-group"><button class="btn ${badgecolor} btn-sm" style="font-size: .65rem;">${row.username}</button><button class="btn ${badgecolor}-light btn-sm" style="font-size: .65rem;">${badgeText}</button></div>
                                            
                                        `;
                                    }
                                    
                                },
                                    {
                                            "targets": 12,
                                            "searchable": true,
                                            "orderable": true,
                                            "render": function(data, type, row, meta) {
                                                let badgeText = '';
                                                let badgeColor = '';
                                        
                                                if (row.status === 2) {
                                                    badgeText = "Duplicate";
                                                    badgeColor = "btn-danger";
                                                } else if (row.status === 3) {
                                                    badgeText = "Special";
                                                    badgeColor = "btn-danger";
                                                }else if (row.status === 5) {
                                                    badgeText = "Skip Repeated Username";
                                                    badgeColor = "btn-danger";
                                                } else if (row.status === 1 && row.serviceStatus === 0) {
                                                    badgeText = "Ready for import";
                                                    badgeColor = "btn-success";
                                                }else if (row.serviceStatus === 1) {
                                                    badgeText = "Service not Assign!";
                                                    badgeColor = "btn-warning";
                                                } else {
                                                    badgeText = "Unknown";
                                                    badgeColor = "btn-secondary";
                                                }
                                        
                                                return `
                                                    <button class="btn ${badgeColor} btn-sm" style="font-size: .65rem;">${badgeText}</button>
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
