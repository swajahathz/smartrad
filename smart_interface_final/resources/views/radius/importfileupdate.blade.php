@extends('layouts.master')

@section('styles')

  
          <!-- SWEETALERTS CSS -->
          <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">


        <!-- DATA TABLES CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
        <style>
            .success_card{
                background-color: #ff00001f;
            }
            
            .reject_card{
                background-color: #0ee9001f;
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
                        <h1 class="page-title fw-semibold fs-18 mb-0">SUBSCRIBER BULK UPDATE</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subscrbier  Bulk Update</li>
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
                    
                 
                                         
          
                </div>
                <div class="col-xl-12">
                        <div class="card custom-card">
                         
                            <div class="card-body">
                                <div class="accordion accordion-primary" id="accordionPrimaryExample">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingPrimaryOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapsePrimaryOne" aria-expanded="true"
                                                aria-controls="collapsePrimaryOne">
                                                UPDATE BULK ENABLE DISABLE
                                            </button>
                                        </h2>
                                        <div id="collapsePrimaryOne" class="accordion-collapse collapse show"
                                            aria-labelledby="headingPrimaryOne"
                                            data-bs-parent="#accordionPrimaryExample">
                                            <div class="accordion-body row">
                                                <div class="col-xl-6">
                                                                    <div class="p-3">
                                                                        <h4>Bulk Enable Disable Instructions:</h4>
                                                                        <ul>
                                                                            <li>Download the demo file: <a href="/demo_update_enable.xlsx" class="text-primary">Click Here</a></li>
                                                                            <li>Use (1 for Enable 0 for Disable).  </li>
                                                                        </ul>
                                            
                                                                    </div>
                                                                </div> 
                                                                
                                                <div class="col-xl-6">
                                                      <div class="card-titles">
                                  
                                    <div  style="margin-right:1rem;">
                                        <input id="updateenablefile" type="file" class="form-control" />
                                    </div>
                                    <div><button id="updateenableBtn" class="btn btn-md btn-primary-light w-100 my-4">Upload</button></div>
                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingPrimaryTwo">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapsePrimaryTwo"
                                                aria-expanded="false" aria-controls="collapsePrimaryTwo">
                                                UPDATE BULK EXPIRATION
                                            </button>
                                        </h2>
                                        <div id="collapsePrimaryTwo" class="accordion-collapse collapse"
                                            aria-labelledby="headingPrimaryTwo"
                                            data-bs-parent="#accordionPrimaryExample">
                                            <div class="accordion-body row">
                                                <div class="col-xl-6">
                                                    <div class="p-3">
                                                        <h4>Bulk Expiration Instructions:</h4>
                                                        <ul>
                                                            <li>Download the demo file: <a href="/demo_update_expire.xlsx" class="text-primary">Click Here</a></li>
                                                            <li>Column A: username</li>
                                                            <li>Column B: expiration date (e.g. 2026-12-31 or 31/12/2026)</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="card-titles">
                                                        <div style="margin-right:1rem;">
                                                            <input id="updateexpirefile" type="file" class="form-control" />
                                                        </div>
                                                        <div><button id="updateexpireBtn" class="btn btn-md btn-primary-light w-100 my-4">Upload</button></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingPrimaryThree">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapsePrimaryThree"
                                                aria-expanded="false" aria-controls="collapsePrimaryThree">
                                                UPDATE BULK PASSWORD
                                            </button>
                                        </h2>
                                        <div id="collapsePrimaryThree" class="accordion-collapse collapse"
                                            aria-labelledby="headingPrimaryThree"
                                            data-bs-parent="#accordionPrimaryExample">
                                            <div class="accordion-body row">
                                                <div class="col-xl-6">
                                                    <div class="p-3">
                                                        <h4>Bulk Password Instructions:</h4>
                                                        <ul>
                                                            <li>Download the demo file: <a href="/demo_update_password.xlsx" class="text-primary">Click Here</a></li>
                                                            <li>Column A: username</li>
                                                            <li>Column B: new password (max 20 characters)</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="card-titles">
                                                        <div style="margin-right:1rem;">
                                                            <input id="updatepasswordfile" type="file" class="form-control" />
                                                        </div>
                                                        <div><button id="updatepasswordBtn" class="btn btn-md btn-primary-light w-100 my-4">Upload</button></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingPrimaryFour">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapsePrimaryFour"
                                                aria-expanded="false" aria-controls="collapsePrimaryFour">
                                                UPDATE BULK MOVE
                                            </button>
                                        </h2>
                                        <div id="collapsePrimaryFour" class="accordion-collapse collapse"
                                            aria-labelledby="headingPrimaryFour"
                                            data-bs-parent="#accordionPrimaryExample">
                                            <div class="accordion-body row">
                                                <div class="col-xl-6">
                                                    <div class="p-3">
                                                        <h4>Bulk Move Instructions:</h4>
                                                        <ul>
                                                            <li>Download the demo file: <a href="/demo_update_move.xlsx" class="text-primary">Click Here</a></li>
                                                            <li>Column A: username</li>
                                                            <li>Column B: dealer name (managername)</li>
                                                            <li>User is moved only if the dealer already has the same package assigned. Otherwise the row is skipped and shown in logs.</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="card-titles">
                                                        <div style="margin-right:1rem;">
                                                            <input id="updatemovefile" type="file" class="form-control" />
                                                        </div>
                                                        <div><button id="updatemoveBtn" class="btn btn-md btn-primary-light w-100 my-4">Upload</button></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingPrimaryFive">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapsePrimaryFive"
                                                aria-expanded="false" aria-controls="collapsePrimaryFive">
                                                UPDATE BULK USER DETAILS
                                            </button>
                                        </h2>
                                        <div id="collapsePrimaryFive" class="accordion-collapse collapse"
                                            aria-labelledby="headingPrimaryFive"
                                            data-bs-parent="#accordionPrimaryExample">
                                            <div class="accordion-body row">
                                                <div class="col-xl-6">
                                                    <div class="p-3">
                                                        <h4>Bulk User Details Instructions:</h4>
                                                        <ul>
                                                            <li>Download the demo file: <a href="/demo_update_details.xlsx" class="text-primary">Click Here</a></li>
                                                            <li>Column A: username</li>
                                                            <li>Column B: firstname</li>
                                                            <li>Column C: lastname</li>
                                                            <li>Column D: mobile</li>
                                                            <li>Column E: whatsapp</li>
                                                            <li>Column F: address</li>
                                                            <li>Column G: cnic</li>
                                                            <li>Leave a cell empty to keep the existing value. At least one detail column is required.</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="card-titles">
                                                        <div style="margin-right:1rem;">
                                                            <input id="updatedetailsfile" type="file" class="form-control" />
                                                        </div>
                                                        <div><button id="updatedetailsBtn" class="btn btn-md btn-primary-light w-100 my-4">Upload</button></div>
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

                @include('radius.partials.subscriber-sync-modal')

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
let encrypt = "{{$token}}";
let baseUrl = "{{ config('app.api_base_url') }}";
let id = "{{ $user_id }}";

const BULK_UPDATE_BATCH_SIZE = 100;
let bulkUpdateModalInstance = null;

function getBulkUpdateModal() {
    if (!bulkUpdateModalInstance) {
        bulkUpdateModalInstance = new bootstrap.Modal(document.getElementById('importSyncModal'));
    }
    return bulkUpdateModalInstance;
}

function resetBulkUpdateModal(total, title) {
    $("#importSyncModalLabel").text(title || "Bulk Update");
    $("#syncTotal").text(total);
    $("#syncDone").text(0);
    $("#syncRemaining").text(total);
    $("#syncFailed").text(0);
    $("#syncProgressBar").css("width", "0%").text("0%").addClass("progress-bar-animated");
    $("#syncStatusText").text("Parsing file...");
    $("#syncLogBox").empty();
    $("#syncLogSection").hide();
    $("#importSyncCloseBtn, #importSyncModalClose").hide();
    getBulkUpdateModal().show();
}

function updateBulkUpdateProgress(processed, total, updated, failedCount) {
    const percent = total > 0 ? Math.round((processed / total) * 100) : 0;
    $("#syncDone").text(updated);
    $("#syncRemaining").text(Math.max(total - processed, 0));
    $("#syncFailed").text(failedCount);
    $("#syncProgressBar").css("width", percent + "%").text(percent + "%");
}

function appendBulkUpdateLog(username, reason) {
    $("#syncLogSection").show();
    $("#syncLogBox").append(
        '<div class="log-fail"><strong>' + username + '</strong> — ' + reason + '</div>'
    );
    $("#syncLogBox").scrollTop($("#syncLogBox")[0].scrollHeight);
}

async function runBulkBatchUpdate(options) {
    const rows = options.rows || [];
    const initialFailed = options.initialFailed || [];
    const total = rows.length + initialFailed.length;
    let processed = initialFailed.length;
    let updated = 0;
    let failedCount = initialFailed.length;

    resetBulkUpdateModal(total, options.modalTitle);

    initialFailed.forEach(function(item) {
        appendBulkUpdateLog(item.username, item.reason || "Invalid row");
    });

    if (rows.length === 0) {
        $("#syncProgressBar").removeClass("progress-bar-animated");
        $("#syncStatusText").text("No valid rows to update.");
        $("#importSyncCloseBtn, #importSyncModalClose").show();
        $(options.buttonSelector).prop("disabled", false).text("Upload");
        return;
    }

    $("#syncStatusText").text("Updating subscribers in batches of " + BULK_UPDATE_BATCH_SIZE + "...");

    for (let i = 0; i < rows.length; i += BULK_UPDATE_BATCH_SIZE) {
        const batch = rows.slice(i, i + BULK_UPDATE_BATCH_SIZE);
        const batchNumber = Math.floor(i / BULK_UPDATE_BATCH_SIZE) + 1;
        $("#syncStatusText").text("Updating batch " + batchNumber + "...");

        try {
            const response = await $.ajax({
                url: baseUrl + options.batchUrl,
                type: "POST",
                headers: {
                    "Authorization": "Bearer " + encrypt,
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                data: JSON.stringify({ rows: batch }),
            });

            updated += response.updated || 0;

            if (response.failed && response.failed.length) {
                response.failed.forEach(function(item) {
                    failedCount++;
                    appendBulkUpdateLog(item.username, item.reason || "Update failed");
                });
            }
        } catch (xhr) {
            batch.forEach(function(row) {
                failedCount++;
                appendBulkUpdateLog(row.username, "Request failed — server not responding");
            });
        }

        processed += batch.length;
        updateBulkUpdateProgress(processed, total, updated, failedCount);
    }

    $("#syncProgressBar").removeClass("progress-bar-animated");
    if (failedCount > 0) {
        $("#syncStatusText").text("Update completed with " + failedCount + " failure(s).");
        showToast("bg-warning", "Update completed", updated + " updated, " + failedCount + " failed.");
    } else {
        $("#syncStatusText").text("All " + updated + " subscriber(s) updated successfully!");
        showToast("bg-success", options.successTitle || "Updated!", updated + " subscriber(s) updated successfully.");
    }

    $("#importSyncCloseBtn, #importSyncModalClose").show();
    $(options.buttonSelector).prop("disabled", false).text("Upload");
}

async function uploadBulkUpdateFile(options) {
    let fileInput = $(options.fileSelector)[0];

    if (fileInput.files.length === 0) {
        showToast("bg-danger", "File not found!", "Please select a file.");
        return;
    }

    let file = fileInput.files[0];
    let fileSizeMB = file.size / (1024 * 1024);
    let allowedTypes = ['text/csv',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];

    if (!allowedTypes.includes(file.type)) {
        showToast("bg-danger", "File format error!", "Only CSV, XLS, or XLSX files are allowed.");
        return;
    }

    if (fileSizeMB > 15) {
        showToast("bg-danger", "File size error!", "Greater then 15 mb File not accepted.");
        return;
    }

    let formData = new FormData();
    formData.append("file", file);

    $(options.buttonSelector).prop("disabled", true).text("Processing...");

    try {
        const response = await $.ajax({
            url: baseUrl + options.parseUrl,
            type: "POST",
            headers: {
                "Authorization": "Bearer " + encrypt
            },
            data: formData,
            processData: false,
            contentType: false,
        });

        if (!response || response.success !== true) {
            let errorMessage = response && response.message ? response.message : "Something went wrong!";
            showToast("bg-danger", "Error", errorMessage);
            $(options.buttonSelector).prop("disabled", false).text("Upload");
            return;
        }

        if (response.invalid && response.invalid.length) {
            showToast("bg-warning", "Some rows skipped", response.invalid.length + " row(s) had invalid data.");
        }

        if (!response.rows || response.rows.length === 0) {
            if (response.invalid && response.invalid.length) {
                await runBulkBatchUpdate({
                    rows: [],
                    initialFailed: response.invalid,
                    batchUrl: options.batchUrl,
                    modalTitle: options.modalTitle,
                    successTitle: options.successTitle,
                    buttonSelector: options.buttonSelector,
                });
                return;
            }

            showToast("bg-danger", "No data found", "File has no valid subscriber rows.");
            $(options.buttonSelector).prop("disabled", false).text("Upload");
            return;
        }

        await runBulkBatchUpdate({
            rows: response.rows,
            initialFailed: response.invalid || [],
            batchUrl: options.batchUrl,
            modalTitle: options.modalTitle,
            successTitle: options.successTitle,
            buttonSelector: options.buttonSelector,
        });
    } catch (xhr) {
        console.error("Upload failed:", xhr.responseText);
        showToast("bg-danger", "Upload failed", "Could not parse the uploaded file.");
        $(options.buttonSelector).prop("disabled", false).text("Upload");
    }
}

$("#updateenableBtn").on('click', async function () {
    await uploadBulkUpdateFile({
        fileSelector: "#updateenablefile",
        buttonSelector: "#updateenableBtn",
        parseUrl: "/bulk-enable-update-parse",
        batchUrl: "/bulk-enable-update-batch",
        modalTitle: "Bulk Enable / Disable Update",
        successTitle: "Subscriber Updated!",
    });
});

$("#updateexpireBtn").on('click', async function () {
    await uploadBulkUpdateFile({
        fileSelector: "#updateexpirefile",
        buttonSelector: "#updateexpireBtn",
        parseUrl: "/bulk-expire-update-parse",
        batchUrl: "/bulk-expire-update-batch",
        modalTitle: "Bulk Expiration Update",
        successTitle: "Expiration Updated!",
    });
});

$("#updatepasswordBtn").on('click', async function () {
    await uploadBulkUpdateFile({
        fileSelector: "#updatepasswordfile",
        buttonSelector: "#updatepasswordBtn",
        parseUrl: "/bulk-password-update-parse",
        batchUrl: "/bulk-password-update-batch",
        modalTitle: "Bulk Password Update",
        successTitle: "Password Updated!",
    });
});

$("#updatemoveBtn").on('click', async function () {
    await uploadBulkUpdateFile({
        fileSelector: "#updatemovefile",
        buttonSelector: "#updatemoveBtn",
        parseUrl: "/bulk-move-update-parse",
        batchUrl: "/bulk-move-update-batch",
        modalTitle: "Bulk Move Update",
        successTitle: "Subscribers Moved!",
    });
});

$("#updatedetailsBtn").on('click', async function () {
    await uploadBulkUpdateFile({
        fileSelector: "#updatedetailsfile",
        buttonSelector: "#updatedetailsBtn",
        parseUrl: "/bulk-details-update-parse",
        batchUrl: "/bulk-details-update-batch",
        modalTitle: "Bulk User Details Update",
        successTitle: "User Details Updated!",
    });
});





    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
