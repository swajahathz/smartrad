
$("#addons_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_addons(username); 
})

$("#ledger_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_ledger(username); 
})

$("#invoice_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_invoice(username); 
})

$("#activity_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_activity(username); 
})

$("#auth_logs_btn").on('click',function(){
    let username = $(this).attr("data-username");
    authLogsTabActive = true;
    lastAuthLogsHash = null;
    startAuthLogsPolling(username);
});

$('.nav-style-5 .nav-link').on('click', function () {
    if (this.id !== 'auth_logs_btn') {
        authLogsTabActive = false;
    }
});

$("#session_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_session2(username); 
})




$('#addon_form').on('submit', function (e) {
            e.preventDefault();


            // Disable all inputs and buttons
          $('#addon_form input, #addon_form button').prop('disabled', true);
            $('#addonsubmitBtn').hide();
            $('#loadingBtn').show();

          
            // Prepare form data
            let formData = {
                name: $('#name').val(),
                addonPrice: $('#addonPrice').val(),
                staticip: $('#staticip').val(),
                username: u,
            };

            // Send AJAX request
            $.ajax({
                url: baseUrl+'/addonadd',  // Replace with your API endpoint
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
                        showToast("bg-success","Addon Added.",response.message)
                        $('#modaldemo8').modal('hide');
                        load_addons(u); 
                        $('#addon_form')[0].reset();
                    } 
                    else if (response.status === 2) {
                        // ALREADY NAS AVALIABLE
                        // showToast("bg-warning","NAS IP Already Found.",response.message);

                        showAlert(response.message,"warning");

                        // alert(response.message);
                    } else if (response.status === 3) {
                        // ALREADY NAS AVALIABLE
                        // showToast("bg-warning","NAS IP Already Found.",response.message);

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

                $('#addon_form input, #addon_form button').prop('disabled', false);
                $('#loadingBtn').hide();
                $('#addonsubmitBtn').show();
                 }
            });
});


$('#addons_table').on('click', '.alert-confirm', function() {
   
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
                    url: baseUrl+'/addondelete/'+id, // replace with your API URL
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
                            Swal.fire("Deleted!", "Your addon has been deleted successfully.", "success");
                            load_addons(u); 
                        } else {
                            Swal.fire("Error!", "There was an issue deleting the data.", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error!", "An unexpected error occurred.", "error");
                    }
                });
            }
        });
    
});

$(document).on('click', '#release_pool_ip, .release-pool-ip', function() {
    var username = $(this).data('username');
    Swal.fire({
        title: "Release pool IP?",
        text: "This IP will be removed and the user will reconnect with a new IP.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, release it"
    }).then(function(result) {
        if (!result.isConfirmed) {
            return;
        }
        $.ajax({
            url: baseUrl + '/addonrelease/' + encodeURIComponent(username),
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function(response) {
                if (response.status === 1) {
                    $('#static_ip_field').val('Not Assign.');
                    $('#static_ip_label').text('Static IP');
                    $('#release_pool_ip').remove();
                    if (typeof load_addons === 'function' && typeof u !== 'undefined') {
                        load_addons(u);
                    }
                    Swal.fire("Released", response.message, "success");
                } else {
                    Swal.fire("Error", response.message || "Pool IP could not be released.", "error");
                }
            },
            error: function() {
                Swal.fire("Error", "An unexpected error occurred.", "error");
            }
        });
    });
});


function load_addons(id){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#addons_table')) {
                    $('#addons_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#addons_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/subcriber/addon/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "name" },
                                { "data": "addonPrice" },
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
                                        var releaseBtn = row.name === 'Pool IP'
                                            ? `<button type="button" data-username="${row.username}" class="btn btn-danger-light btn-sm btn-wave release-pool-ip">Release</button> `
                                            : '';
                                        return `
                                            <button type="button" data-id="${row.id}" class="btn btn-warning btn-sm btn-wave update">Update</button>
                                            ${releaseBtn}
                                            <button type="button" data-id="${row.id}" class="btn btn-danger btn-sm btn-wave alert-confirm">Delete</button>
                                        `;
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }  
              
function load_ledger(id){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#ledger_table')) {
                    $('#ledger_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#ledger_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/subcriber/ledger/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "tranId" },
                                { "data": "particular" },
                                { "data": "debit" },
                                { "data": "credit" },
                                { "data": "balance" }
                            ],
                            "columnDefs": [
                                {
                                    "targets": 0,  // Target the first column for serial number
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        return meta.row + 1; // Generate serial number based on row index
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }  

let isolationTimerInterval = null;

function getIsolationDiffMs(createdAt) {
    if (!createdAt) return 0;
    const created = new Date(String(createdAt).replace(' ', 'T'));
    const release = new Date(created.getTime() + (24 * 60 * 60 * 1000));
    return release - Date.now();
}

function formatIsolationRemaining(createdAt) {
    const diffMs = getIsolationDiffMs(createdAt);
    if (diffMs <= 0) return '00h 00m';
    const hours = Math.floor(diffMs / (1000 * 60 * 60));
    const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
    return `${hours}h ${minutes}m`;
}

function startIsolationTimers() {
    if (isolationTimerInterval) clearInterval(isolationTimerInterval);
    isolationTimerInterval = setInterval(function() {
        document.querySelectorAll('#invoice_table .isolation-timer').forEach(function(el) {
            const createdAt = el.getAttribute('data-created');
            const diffMs = getIsolationDiffMs(createdAt);
            if (diffMs <= 0) {
                const cell = el.closest('td');
                if (cell) {
                    const tranId = cell.querySelector('.refund')?.getAttribute('data-tranId');
                    if (tranId) {
                        cell.innerHTML = invoiceUsedAction(tranId);
                    }
                }
                return;
            }
            el.textContent = formatIsolationRemaining(createdAt) + ' left';
        });
    }, 1000);
}

function canShowInvoicePrint() {
    if (typeof baseUrl === 'undefined' || baseUrl !== 'https://mynetapi.smartispsolutions.net/api') {
        return true;
    }
    var allowedDealerIds = [142, 143];
    var ids = [
        parseInt(typeof subscriberDealerId !== 'undefined' ? subscriberDealerId : 0, 10),
        parseInt(typeof subscriberOwnerId !== 'undefined' ? subscriberOwnerId : 0, 10),
        parseInt(typeof currentUserId !== 'undefined' ? currentUserId : 0, 10)
    ];
    return ids.some(function (id) {
        return allowedDealerIds.indexOf(id) !== -1;
    });
}

function invoicePrintBtn(tranId) {
    if (!canShowInvoicePrint()) {
        return '';
    }
    return `<a href="/print/${tranId}" target="_blank" class="btn btn-warning btn-sm btn-wave print" title="Print"><i class="ri-printer-line"></i></a>`;
}

function invoiceUsedAction(tranId) {
    return `<div class="d-flex align-items-center justify-content-center gap-1 flex-nowrap">
        <button class="btn btn-warning btn-sm btn-wave" disabled>Used</button>
        ${invoicePrintBtn(tranId)}
    </div>`;
}

function renderInvoiceAction(row) {
    const tranId = row.tranID;

    if (row.isolate == 1) {
        return invoiceUsedAction(tranId);
    }

    const createdAt = row.commission_created_at || '';
    const remaining = formatIsolationRemaining(createdAt);

    if (remaining === '00h 00m') {
        return invoiceUsedAction(tranId);
    }

    return `<div class="invoice-action-wrap text-center">
        <div class="d-flex align-items-center justify-content-center gap-1 flex-nowrap">
            <button class="btn btn-danger btn-sm btn-wave refund" data-tranId="${tranId}">Refund</button>
            ${invoicePrintBtn(tranId)}
        </div>
        <div class="isolation-timer text-muted" style="font-size:0.65rem;line-height:1.2;margin-top:3px;white-space:nowrap;" data-created="${createdAt}">${remaining} left</div>
    </div>`;
}
              
function load_invoice(id){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#invoice_table')) {
                    if (isolationTimerInterval) clearInterval(isolationTimerInterval);
                    $('#invoice_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#invoice_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "drawCallback": function (settings) {
        var api = this.api();

        // poore table ke rows
        var allRows = api.rows().nodes();
        var lastIndex = allRows.length - 1;

        // sab buttons disable karo
        $(allRows).find("button.refund").prop("disabled", true);

        // sirf poore table ka last button enable karo
        if (lastIndex >= 0) {
            $(allRows).eq(lastIndex).find("button.refund").prop("disabled", false);
        }

        startIsolationTimers();
    },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/subcriber/invoiceList/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "tranID",
                                    "render": function(data, type, row) {
                        
                                            return `<div class="billing-invoice-details" style="width: auto;"> <span class="mb-0 fs-11">TranId # <span class="mb-0 fs-11 text-success">${row.tranID}</span></span> <span class="small text-muted fs-11 d-block">${row.renewDate}</span> </div>`;
                                        }
                                    
                                },
                                { "data": "invType",
                                    "render": function(data, type, row) {
                        
                                            return `<div class="billing-invoice-details" style="width: auto;"> <span class="mb-0 fs-11">${row.qty} Day </span><button class="btn btn-success-light btn-sm me-2" style="font-size: 9px;
    padding: 2px;">${row.srvname}</button>
                                            <span class="small text-muted fs-11 d-block">${row.invType}<i class="bi bi-patch-check-fill text-success ms-2"></i> </span></div>`;
                                        }},
                              
                                { "data": "lastExpirationDate",
                                    "render": function(data, type, row) {
                        
                                            return `<div class="billing-invoice-details"> <span class="mb-0 fs-11">Expiration Update: </span> <br> <span class="mb-0 fs-11"><span class="mb-0 fs-11 text-danger">${row.lastExpirationDate}</span> To <span class="mb-0 fs-11 text-success">${row.newExpirationDate}</span></span> </div>`;
                                        }
                                        },
                                        
                                        {
                                            
                                            "data": "lastExpirationDate",
                                    "render": function(data, type, row) {
                                        
                                        let totalMB = row.allowed + row.extra;
                                        let allowed = parseFloat((totalMB / 1024).toFixed(1));
                                        let usage = parseFloat((row.usage / 1024).toFixed(1));
                                        let remaining = parseFloat((row.remaining / 1024).toFixed(1));
                                        
                                        let usagePercent = Math.floor((usage / allowed) * 100);
                                        let remainingPercent = Math.floor((remaining / allowed) * 100);
                                        
                                        
                        
                                            return `<div class="d-flex"><div style="margin-right: 10px;
    text-align: center;">
                                            <span class="mb-0 fs-11 text-success">${allowed} GB</span><br>
                                            <div class="progress progress-xs progress-animate nft-collector-progress"> <div class="progress-bar bg-success-gradient" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div><br>
                                           
                                            </div>
                                             <span class="small text-muted fs-11 d-block">Allocated</span>
                                            </div>
                                            
                                            <div style="margin-right: 10px;
    text-align: center;">
                                            <span class="mb-0 fs-11 text-danger">${usage} GB</span><br>
                                            <div class="progress progress-xs progress-animate nft-collector-progress"> <div class="progress-bar bg-danger-gradient" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: ${usagePercent}%"></div><br>
                                           
                                            </div>
                                             <span class="small text-muted fs-11 d-block">Consumed</span>
                                            </div>
                                            
                                            <div style="
    text-align: center;">
                                            <span class="mb-0 fs-11 text-warning">${remaining} GB</span><br>
                                            <div class="progress progress-xs progress-animate nft-collector-progress"> <div class="progress-bar bg-warning-gradient" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: ${remainingPercent}%"></div><br>
                                           
                                            </div>
                                             <span class="small text-muted fs-11 d-block">Unused</span>
                                            </div></div>`;
                                        }
                                            
                                        },
                              
                                //  { 
                                //     "data": "newExpirationDate",
                                //     "render": function(data, type, row) {
                                //         if (!data) return "N/A";
                        
                                //         let expirationDate = new Date(data);
                                //         let currentDate = new Date();
                        
                                //         if (expirationDate < currentDate) {
                                //             return '<span class="text-danger">Expire</span>';
                                //         } else {
                                //             let diffMs = expirationDate - currentDate;
                                //             let diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
                                //             let diffHrs = Math.floor((diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                //             let diffMins = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
                        
                                //             return `<span class="text-success">Valid for ${diffDays}d ${diffHrs}h</span>`;
                                //         }
                                //     }
                                // },
                                { "data": "ownerPrice",
                                    "render": function(data, type, row) {
                        
                                            return `<div class="billing-invoice-details" style="width: auto;"> <span class="mb-0 fs-11">Transaction Amount</span> <br><span class="badge bg-success text-fixed-white me-2">${row.ownerPrice}</span></div>`;
                                        }
                                },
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
                                        return renderInvoiceAction(row);
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }
              
function load_activity(id){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#activity_table')) {
                    $('#activity_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#activity_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/subcriber/logs/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                {
                                    "data": "created_at",
                                    "render": function(data) {
                                        if (!data) return "-";
                                        const date = new Date(data);
                                        if (isNaN(date.getTime())) return data;
                                        return date.toLocaleString('en-GB', {
                                            day: '2-digit',
                                            month: 'short',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            hour12: true
                                        });
                                    }
                                },
                                { "data": "particular" },
                                {
                                    "data": "managername",
                                    "render": function(data, type, row) {
                                        if (row.hrm_name) {
                                            return row.hrm_name + ' <span class="badge bg-primary-transparent text-primary ms-1">HRM</span>';
                                        }
                                        return data || row.actionBy || "-";
                                    }
                                }
                            ],
                            "columnDefs": [
                                {
                                    "targets": 0,  // Target the first column for serial number
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        return meta.row + 1; // Generate serial number based on row index
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }
              
let authLogsTable = null;
let authLogsPollTimer = null;
let authLogsPollSeq = 0;
let authLogsUsername = null;
let authLogsTabActive = false;
let lastAuthLogsHash = null;

function authLogsApiHeaders() {
    return {
        'Authorization': 'Bearer ' + encrypt,
        'Accept': 'application/json'
    };
}

function setAuthLogsStreamStatus(connected, label) {
    const el = $('#auth_logs_stream_status');
    if (!el.length) {
        return;
    }
    if (connected) {
        el.removeClass('bg-secondary-transparent text-muted').addClass('bg-success-transparent text-success');
        el.html('<span class="auth-logs-live-dot connected"></span> ' + (label || 'Live'));
    } else {
        el.removeClass('bg-success-transparent text-success').addClass('bg-secondary-transparent text-muted');
        el.html('<span class="auth-logs-live-dot disconnected"></span> ' + (label || 'Disconnected'));
    }
}

function updateAuthLogsCount(count) {
    const el = $('#auth_logs_count');
    if (!el.length) {
        return;
    }
    const prev = parseInt(el.text(), 10) || 0;
    el.text(count);
    if (count > 0) {
        el.removeClass('bg-secondary').addClass('bg-danger');
    } else {
        el.removeClass('bg-danger').addClass('bg-secondary');
    }
    if (count > prev) {
        el.addClass('count-bump');
        setTimeout(function () {
            el.removeClass('count-bump');
        }, 550);
    }
}

function initAuthLogsTable() {
    if ($.fn.dataTable.isDataTable('#auth_logs_table')) {
        authLogsTable = $('#auth_logs_table').DataTable();
        return;
    }

    authLogsTable = $('#auth_logs_table').DataTable({
        language: {
            searchPlaceholder: 'Search...',
            sSearch: '',
        },
        pageLength: 10,
        data: [],
        columns: [
            { data: null },
            { data: 'authdate' },
            { data: 'pass' },
            { data: 'reply' },
            { data: 'type' },
            { data: 'nas' },
            { data: 'mac' },
            {
                data: 'type',
                render: function (data, type, row) {
                    if (data === 'Wrong Password.') {
                        return `<button data-pass="${row.pass}" data-subscriber="${row.username}" class="btn btn-danger btn-sm logs_change_pass">Set Password</button>`;
                    }
                    if (data === 'Account Expired') {
                        return `<button class="btn btn-danger btn-sm openRechargeTab" data-bs-target="#recharge">Recharge Account</button>`;
                    }
                    return data || '';
                }
            }
        ],
        columnDefs: [
            {
                targets: 0,
                searchable: false,
                orderable: false,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            }
        ],
        order: [[1, 'desc']]
    });
}

function renderAuthLogsRows(rows) {
    if (!authLogsTabActive) {
        return;
    }
    initAuthLogsTable();
    authLogsTable.clear();
    if (rows.length) {
        authLogsTable.rows.add(rows);
    }
    authLogsTable.draw(false);
}

function fetchAuthLogs(username) {
    return $.ajax({
        url: baseUrl + '/bad_logs_single/' + encodeURIComponent(username),
        type: 'GET',
        cache: false,
        data: { _t: Date.now() },
        headers: authLogsApiHeaders()
    });
}

function stopAuthLogsPolling() {
    if (authLogsPollTimer) {
        clearInterval(authLogsPollTimer);
        authLogsPollTimer = null;
    }
}

function pollAuthLogs() {
    if (!authLogsUsername) {
        return;
    }

    const seq = ++authLogsPollSeq;
    const username = authLogsUsername;

    fetchAuthLogs(username)
        .done(function (data) {
            if (seq !== authLogsPollSeq || username !== authLogsUsername) {
                return;
            }

            if (!Array.isArray(data)) {
                updateAuthLogsCount(0);
                setAuthLogsStreamStatus(false, 'No data');
                return;
            }

            // Individual rows — no username merge (unlike bug logs)
            updateAuthLogsCount(data.length);
            setAuthLogsStreamStatus(true, 'Live');

            const hash = JSON.stringify(data);
            if (hash !== lastAuthLogsHash) {
                lastAuthLogsHash = hash;
                renderAuthLogsRows(data);
            }
        })
        .fail(function (xhr) {
            if (seq !== authLogsPollSeq) {
                return;
            }
            setAuthLogsStreamStatus(false, xhr.status ? ('Error ' + xhr.status) : 'Disconnected');
        });
}

function startAuthLogsPolling(username) {
    if (!username) {
        return;
    }
    authLogsUsername = username;
    stopAuthLogsPolling();
    setAuthLogsStreamStatus(false, 'Connecting...');
    pollAuthLogs();
    authLogsPollTimer = setInterval(pollAuthLogs, 3000);
}

function load_auth_log(id) {
    authLogsTabActive = true;
    lastAuthLogsHash = null;
    startAuthLogsPolling(id);
}

$(function () {
    const username = $('#auth_logs_btn').attr('data-username');
    if (username) {
        // Keep live count on profile even before Logs tab is opened
        startAuthLogsPolling(username);
    }
});

$(window).on('beforeunload', function () {
    stopAuthLogsPolling();
});
 
              
function load_session2(id){
    

  
              if ($.fn.dataTable.isDataTable('#session_table')) {
                    $('#session_table').DataTable().clear().destroy();
                }
                // basic datatable
                        $('#session_table').DataTable({
    processing: true,
    serverSide: true,
    pageLength: 10,
     colReorder: true,
    "stateSave": true,
     dom: 'Bfrtip',  
    buttons: [   
        "copy", "excel",
        {
            extend: "colvis",
            className: "btn btn-primary"
        },
        {
            text: 'Page Length',
            className: "btn btn-primary",
            extend: 'collection',
            buttons: [
                {
                    text: '10 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(10).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '25 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(25).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '50 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(50).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '500 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(500).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                },
                {
                    text: '1000 rows',
                    action: function (e, dt, node, config) {
                        dt.page.len(1000).draw();
                        $('.dt-button-collection').fadeOut(200); // dropdown close
                        $('div.dt-button-background').css('display', 'none');
                    }
                }
            ]
        }
    ],
    ajax: {
    url: baseUrl+"/sessionsingle/"+id,
    type: "GET",
    beforeSend: function(xhr) {
        xhr.setRequestHeader("Authorization", "Bearer "+encrypt);
    },
    dataFilter: function(data){
        let json = JSON.parse(data);
        console.log("Session API:", json);
        return JSON.stringify(json);
    }
},
    columns: [
  
          { 
            data: null,
            orderable: false, // serial pe sorting nahi hogi
            render: function (data, type, row, meta) {
                // meta.row = current row index (0 se start hota hai)
                // meta.settings._iDisplayStart = current page ka start index
                return meta.row + 1 + meta.settings._iDisplayStart;
  
            }
            
        },
              { "data": "acctstarttime" },
                                { "data": "acctstoptime" },
                                { "data": "duration" },
                               { "data": "download" },
                                { "data": "upload" },
                                { "data": "framedipaddress" },
                                { "data": "nasportid" },
                                { "data": "nasipaddress" },
                                { "data": "callingstationid" }
    ]
});
                // basic datatable
            //   $('#session_table').DataTable({
            //                 language: {
            //                     searchPlaceholder: 'Search...',
            //                     sSearch: '',
            //                 },
            //                 "pageLength": 10,
            //                 "ajax": {
            //                     "url": baseUrl+"/sessionsingle/"+id, // Replace with your API URL
            //                     "type": "GET",
            //                     "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
            //                     "beforeSend": function(xhr) {
            //                         xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
            //                     }
            //                 },
            //                 "columns": [
            //                     { "data": null },  // For serial number
            //                     { "data": "acctstarttime" },
            //                     { "data": "acctstoptime" },
            //                     { "data": "duration" },
            //                     { "data": "upload" },
            //                     { "data": "download" },
            //                     { "data": "framedipaddress" },
            //                     { "data": "nasipaddress" },
            //                     { "data": "callingstationid" }
            //                 ],
            //                 "columnDefs": [
            //                     {
            //                         "targets": 0,  // Target the first column for serial number
            //                         "searchable": false,
            //                         "orderable": false,
            //                         "render": function(data, type, row, meta) {
            //                             return meta.row + 1; // Generate serial number based on row index
            //                         }
            //                     }
            //                 ],
            //                 "order": [[0, 'asc']]
            //     });
              }
              

              
