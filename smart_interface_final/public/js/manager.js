$("#service_btn").on('click',function(e){
    e.preventDefault();
    
    let userId = $(this).attr("data-userId");
    let rolesId = $(this).attr("data-rolesId");
    
    
    load_service(userId,rolesId);
    load_withoutassingservice(userId); 
});

$("#subscriber_btn").on('click',function(e){
    e.preventDefault();
    
    let user_id = $(this).attr("data-userId");
    load_subscriber(user_id); 
});


$("#ledger_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_ledger(username); 
})

$("#managerledger_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_managerledger(username); 
})

$("#mgr_commission_btn").on('click',function(e){
    e.preventDefault();
    let userId = $(this).attr("data-username");
    load_manager_commission(userId);
});

$(document).on('submit', '#mgr_comm_form', function(e){
    e.preventDefault();
    let userId = $("#mgr_commission_btn").attr("data-username");
    load_manager_commission(userId);
});

$("#invoice_btn").on('click',function(e){
    e.preventDefault();
    
    let username = $(this).attr("data-username");
    load_invoice(username); 
})

/* ========== Manager Sync Status (API DB vs RADIUS Laravel) ========== */
window.managerSyncStatusMap = window.managerSyncStatusMap || {};
window.managerSyncMismatchSet = window.managerSyncMismatchSet || new Set();
window.managerSyncFilterMismatchOnly = false;
window.managerSyncOwnerId = window.managerSyncOwnerId || null;
window._managerSyncSearchRegistered = window._managerSyncSearchRegistered || false;

function registerManagerSyncDataTableFilter() {
    if (window._managerSyncSearchRegistered || typeof $.fn.dataTable === 'undefined') {
        return;
    }
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (!settings.nTable || settings.nTable.id !== 'subscriber_table') {
            return true;
        }
        if (!window.managerSyncFilterMismatchOnly) {
            return true;
        }
        var row = settings.aoData[dataIndex] && settings.aoData[dataIndex]._aData;
        if (!row || !row.username) {
            return false;
        }
        return window.managerSyncMismatchSet.has(row.username);
    });
    window._managerSyncSearchRegistered = true;
}

function renderSubscriberSyncIcon(username) {
    var st = window.managerSyncStatusMap[username];
    if (!st) {
        return '<span class="text-muted" title="Checking...">-</span>';
    }
    if (st.healthy) {
        return '<i class="ri-checkbox-circle-fill text-success fs-18" title="Synced & verified"></i>';
    }
    var msgs = (st.issues || []).map(function (i) {
        return i.message || i.code || '';
    }).filter(Boolean).join('\n');
    return '<i class="ri-close-circle-fill text-danger fs-18" title="' + $('<div>').text(msgs || 'Sync issue').html() + '"></i>';
}

function updateManagerSyncCounterUi(count) {
    var $count = $('#sync_mismatch_count');
    var $hint = $('#sync_mismatch_hint');
    var $box = $('#sync_mismatch_box');
    if (!$count.length) {
        return;
    }
    $count.text(count);
    if (count === 0) {
        $count.removeClass('text-danger').addClass('text-success');
        $box.find('p b').removeClass('text-danger').addClass('text-success');
        $hint.text('all synced');
    } else {
        $count.removeClass('text-success').addClass('text-danger');
        $box.find('p b').removeClass('text-success').addClass('text-danger');
        $hint.text(window.managerSyncFilterMismatchOnly ? 'filter ON — click to clear' : 'click to filter');
    }
}

function refreshSubscriberSyncColumn() {
    if ($.fn.dataTable.isDataTable('#subscriber_table')) {
        $('#subscriber_table').DataTable().rows().invalidate('data').draw(false);
    }
}

function loadManagerSyncStatus(ownerId) {
    if (!ownerId || typeof baseUrl === 'undefined' || typeof encrypt === 'undefined') {
        return;
    }
    window.managerSyncOwnerId = ownerId;
    $('#sync_status_loading').show();

    $.ajax({
        url: baseUrl + '/subscriber-sync-status/' + ownerId,
        type: 'GET',
        dataType: 'json',
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Authorization', 'Bearer ' + encrypt);
        },
        success: function (response) {
            window.managerSyncStatusMap = response.users || {};
            window.managerSyncMismatchSet = new Set(
                (response.mismatches || []).map(function (u) { return u.username; })
            );
            updateManagerSyncCounterUi(response.mismatch_count || 0);
            refreshSubscriberSyncColumn();
        },
        error: function () {
            $('#sync_mismatch_count').text('!');
            $('#sync_mismatch_hint').text('failed to load');
        },
        complete: function () {
            $('#sync_status_loading').hide();
        }
    });
}

function showManagerSyncMismatches() {
    var ownerId = window.managerSyncOwnerId || $('#managerid').val() || $('#user_id').val();
    if (!ownerId) {
        return;
    }

    // Toggle filter off if already filtering
    if (window.managerSyncFilterMismatchOnly) {
        window.managerSyncFilterMismatchOnly = false;
        updateManagerSyncCounterUi(window.managerSyncMismatchSet.size);
        if ($.fn.dataTable.isDataTable('#subscriber_table')) {
            $('#subscriber_table').DataTable().draw();
        }
        return;
    }

    if (window.managerSyncMismatchSet.size === 0) {
        if (typeof showToast === 'function') {
            showToast('bg-success', 'Sync', 'All users are synced.');
        }
        return;
    }

    window.managerSyncFilterMismatchOnly = true;
    updateManagerSyncCounterUi(window.managerSyncMismatchSet.size);

    // Open subscriber tab and load/filter table
    var $subBtn = $('#subscriber_btn');
    if ($subBtn.length) {
        $subBtn.tab('show');
    }

    var loadId = $subBtn.attr('data-userId') || ownerId;
    if (!$.fn.dataTable.isDataTable('#subscriber_table')) {
        load_subscriber(loadId);
    } else {
        $('#subscriber_table').DataTable().draw();
    }
}

$(document).on('click', '#sync_mismatch_box', function (e) {
    e.preventDefault();
    showManagerSyncMismatches();
});

function load_service(id,rolesId){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#service_table')) {
                    $('#service_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#service_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/assignservice/"+id+"/"+rolesId, // Replace with your API URL
                                "type": "GET",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "service.srvname" },
                                { "data": "totalPrice" },
                                { "data": "commission" },
                                { "data": "total" },
                                { "data": "totaluser" },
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
                                    targets: -1,  // Last column for action buttons
                                    searchable: false,
                                    orderable: false,
                                    render: function(data, type, row, meta) {
                                        let buttons = `
                                            <button type="button" data-srv_id="${row.srvid}" data-user_id="${row.user_id}" data-commission="${row.commission}" class="btn btn-warning btn-sm btn-wave update">Update</button>
                                        `;
                                
                                        if (row.totaluser == 0) {
                                            buttons += `
                                                <button type="button" data-srv_id="${row.srvid}" data-user_id="${row.user_id}" class="btn btn-danger btn-sm btn-wave alert-confirm">Unassign</button>
                                            `;
                                        }else{
                                            buttons += `
                                                <button type="button" class="btn btn-danger btn-sm btn-wave" disabled>Unassign</button>
                                            `;
                                        }
                                
                                        return buttons;
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              } 
              
            
              
function load_withoutassingservice(id){
                    $.ajax({
                        url: baseUrl+'/withoutassignservice/'+id, // Replace with your API URL
                        type: 'GET',
                        dataType: 'json', // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                },
                        success: function(response) {
                            let dropdown = $('#serviceDropdown');
                            dropdown.empty().append('<option value="">Select Service</option>'); // Reset dropdown
                            
                            $.each(response, function(index, item) {
                                dropdown.append('<option value="' + item.srvid + '">' + item.service.srvname + '</option>');
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching data:', error);
                        }
                    });
              } 
              
              
function load_subscriber(id){
    registerManagerSyncDataTableFilter();
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#subscriber_table')) {
                    $('#subscriber_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#subscriber_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/subscriber/"+id, // Replace with your API URL
                                "type": "GET",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "username" },
                                { "data": null },  // Sync status
                                { "data": "address" },
                                { "data": "mobile" },
                                { "data": "srvid.srvname" },
                                { "data": "expiration" }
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
                                    "targets": 1,  // Username column
                                    "searchable": true,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                                   const initials = (
  (row.firstname?.charAt(0) || '') + 
  (row.lastname?.charAt(0) || '')
).toUpperCase();
                                        const ed = row.subscriber_enable === 1 ? 'bg-success-transparent' : 'bg-danger-transparent';
                                        return `
                                            <div class="d-flex">
                                                            <div class="lh-1">
                                                                <span class="avatar avatar-sm avatar-rounded ${ed} fw-semibold">
                                                                        ${initials}
                                                                    </span>
                                                            </div>
                                                            <div class="ms-2">
                                                                <p class="fw-semibold mb-0 d-flex align-items-center"><a href="/subscriber_info/${row.username}">  ${row.firstname} ${row.lastname ? row.lastname : ''}</a></p>
                                                                <p class="fs-12 text-muted mb-0">${row.username}</p>
                                                            </div>
                                                        </div>
                                        `;
                                    }
                                },
                                {
                                    "targets": 2,  // Sync status
                                    "searchable": false,
                                    "orderable": false,
                                    "className": "text-center",
                                    "render": function(data, type, row) {
                                        if (type === 'filter' || type === 'sort') {
                                            var st = window.managerSyncStatusMap[row.username];
                                            if (!st) return '';
                                            return st.healthy ? 'ok' : 'issue';
                                        }
                                        return renderSubscriberSyncIcon(row.username);
                                    }
                                },
                                {
                                    "targets": 5,  // Service badge
                                    "searchable": false,
                                    "orderable": false,
                                    "render": function(data, type, row, meta) {
                                        return `
                                            <button type="button" class="btn btn-primary btn-sm btn-wave" style="font-size: .65rem;">${row.srvid && row.srvid.srvname ? row.srvid.srvname : ''}</button>
                                        `;
                                    }
                                },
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
                                "url": baseUrl+"/manager/walletledger/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "tranId" },
                                { "data": "datetime" },
                                { "data": "particular" },
                                { "data": "type" },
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
              
function load_managerledger(id){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#managerledger_table')) {
                    $('#managerledger_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#managerledger_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/manager/ledger/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "tranId" },
                                { "data": "datetime" },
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

function mgrCommMoney(n) {
    return Number(n || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function load_manager_commission(id) {
    const sd = $('#mgr_comm_sd').val();
    const ed = $('#mgr_comm_ed').val();
    const status = $('#mgr_comm_status').val() || 0;

    $('#mgr_comm_earned, #mgr_comm_isolated, #mgr_comm_pending, #mgr_comm_received')
        .addClass('shimmer')
        .text('Loading...');

    $.ajax({
        url: baseUrl + '/manager/commission-report/' + id + '/' + sd + '/' + ed + '/' + status,
        type: 'POST',
        headers: {
            'Authorization': 'Bearer ' + encrypt,
            'Accept': 'application/json'
        },
        success: function (response) {
            const cards = (response && response.cards) ? response.cards : {};
            $('#mgr_comm_earned').removeClass('shimmer').text(mgrCommMoney(cards.earned));
            $('#mgr_comm_isolated').removeClass('shimmer').text(mgrCommMoney(cards.isolated));
            $('#mgr_comm_pending').removeClass('shimmer').text(mgrCommMoney(cards.pending));
            $('#mgr_comm_received').removeClass('shimmer').text(mgrCommMoney(cards.received));
            $('#mgr_comm_from').text('Commission earned from ' + (response.from_label || 'Downline'));

            if ($.fn.dataTable.isDataTable('#mgr_comm_table')) {
                $('#mgr_comm_table').DataTable().clear().destroy();
            }

            $('#mgr_comm_table').DataTable({
                language: {
                    searchPlaceholder: 'Search...',
                    sSearch: '',
                },
                pageLength: 10,
                data: Array.isArray(response.users) ? response.users : [],
                columns: [
                    { data: null },
                    { data: 'username' },
                    { data: 'actype' },
                    { data: 'managername' },
                    { data: 'date' },
                    { data: 'tranId' },
                    { data: 'commission', render: function (d) { return mgrCommMoney(d); } },
                    { data: 'status' }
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
                order: [[4, 'desc']]
            });
        },
        error: function () {
            $('#mgr_comm_earned, #mgr_comm_isolated, #mgr_comm_pending, #mgr_comm_received')
                .removeClass('shimmer')
                .text('0.00');
        }
    });
}
              
function load_invoice(id){
    // Destroy the existing DataTable instance (if exists)
                if ($.fn.dataTable.isDataTable('#invoice_table')) {
                    $('#invoice_table').DataTable().clear().destroy();
                }
                // basic datatable
              $('#invoice_table').DataTable({
                            language: {
                                searchPlaceholder: 'Search...',
                                sSearch: '',
                            },
                            "pageLength": 10,
                            "ajax": {
                                "url": baseUrl+"/manager/invoice/"+id, // Replace with your API URL
                                "type": "POST",
                                "dataSrc": "", // Adjust based on your API response format, e.g., "data" if necessary
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                }
                            },
                            "columns": [
                                { "data": null },  // For serial number
                                { "data": "tranID" },
                                { "data": "datetime" },
                                { "data": "Invtype" },
                                { "data": "payment_type" },
                                { "data": "amount" },
                                { "data": "remarks" },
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
                                        return `
                                            <button type="button" data-id="${row.id}" class="btn btn-warning btn-sm btn-wave update">Print</button>
                                        `;
                                    }
                                }
                            ],
                            "order": [[0, 'asc']]
                });
              }
