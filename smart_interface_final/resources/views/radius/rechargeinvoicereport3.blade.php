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
<div class="modal fade" id="pkgUsersModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pkgUsersTitle">Invoices</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped w-100 mb-0">
            <thead>
              <tr>
                <th>Username</th>
                <th>Name</th>
                <th>Date</th>
                <th id="pkgUsersPriceHead">Franchise Price</th>
                <th id="pkgUsersCommHead">Franchise Commission</th>
              </tr>
            </thead>
            <tbody id="pkgUsersBody"></tbody>
            <tfoot>
              <tr>
                <th colspan="3">Total</th>
                <th id="pkgUsersPriceSum"></th>
                <th id="pkgUsersCommSum"></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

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
                        <h1 class="page-title fw-semibold fs-18 mb-0">RECHARGE REPORT SERVICE WISE</h1>
                        <div class="ms-md-1 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Recharge Report Service Wise</li>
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
                    
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-titles" style="width: 100%;">
                                    <div class="row">
                                               <div class="col-sm-12 col-md-3 col-xl-3 mb-3 d-flex" style="">
                                                   <div><label class="form-control">Start</label></div>
                                                    <div style="width:100%"><input type="date" id="sd" class="form-control" value="{{ $startDate }}" /></div>
                                                </div>
                                                <div class="col-sm-12 col-md-3 col-xl-3 mb-3 mb-3 d-flex">
                                                        <div><label class="form-control">End</label></div>
                                                             <div  style="width:100%"><input type="date" id="ed" value="{{ $endDate }}" class="form-control"/></div>
                                                </div>
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                    <div><label class="form-control">Invoice</label></div>
                                                            <div  style="width:100%">
                                                                <select id="type" class="form-select">
                                                                    @if((int) $roles_id === 2 || (int) $roles_id === 3)
                                                                        <option value="1" @if((int) $roles_id === 3) selected @endif>Franchise Price</option>
                                                                        <option value="2">Dealer Price</option>
                                                                        <option value="3">Subdealer Price</option>
                                                                        <option value="4">Invoice Price</option>
                                                                    @elseif((int) $roles_id === 4)
                                                                        <option value="2" selected>Dealer Price</option>
                                                                    @elseif((int) $roles_id === 5)
                                                                        <option value="3" selected>Subdealer Price</option>
                                                                    @else
                                                                        <option value="4">Invoice Price</option>
                                                                    @endif
                                                                </select>
                                                            </div>
                                                </div>
                                                @if(in_array((int) $roles_id, [2, 3, 4], true))
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3 d-flex">
                                                    <div><label class="form-control">Manager</label></div>
                                                            <div  style="width:100%">
                                                                <select id="manager" class="form-select">
                                                                     <option value="{{$user_id}}">All</option>
                                                                @if(is_array($manager) && count($manager) > 0)
                                                                        @foreach($manager as $item)
                                                                            <option value="{{ $item['user_id'] }}">
                                                                                {{ $item['managername'] }}@if(!empty($item['actype'])) | {{ $item['actype'] }}@endif
                                                                            </option>
                                                                        @endforeach
                                                                    @endif
                                                                     
                                                                </select>
                                                            </div>
                                                  
                                                </div>
                                                @else
                                                <input type="hidden" id="manager" value="{{ $user_id }}">
                                                @endif
                                                <div class="col-sm-12 col-md-2 col-xl-2 mb-3 mb-3">
                                                    <div><button id="searchBtn" class="btn btn-md btn-primary w-100">Search</button></div>
                                                    <div>
                                        
                                                     </div>
                                                </div>
                                    </div>
                                    
                                
                                </div>
                          
                                
                                
                            </div>
                            <div class="card-body" id="report_table" style="display:none;">
                                <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                                        <thead>
                                            <tr>
                                                
                                                <th>Service</th>
                                                <th id="colPrice">@if((int) $roles_id === 3) Franchise Price @else Service Price @endif</th>
                                                <th id="colComm">@if((int) $roles_id === 3) Franchise Commission @else Commission @endif</th>
                                                <th>Total Inv.</th>
                                                <th>Per Recharge Price</th>
                                                <th>Addons</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            
                                            <th class="bg-primary text-white"><div style="text-align:center;">Total</div></th>
                                            <th id="f_price" class="bg-primary-transparent"></th>
                                            <th id="f_comm" class="bg-primary-transparent"></th>
                                            <th id="f_total" class="bg-primary-transparent"></th>
                                            <th class="bg-primary-transparent"></th>
                                            <th id="f_addon" class="bg-primary-transparent"></th>
                                            <th id="f_owner" class="bg-primary-transparent"></th>
                                        </tr>
                                    </tfoot>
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
let encrypt = "{{$token}}";
let baseUrl = "{{ config('app.api_base_url') }}";
let id = "{{ $user_id }}";
let rolesId = {{ (int) $roles_id }};
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
let companyFallbackName = @json($domainSettings['title'] ?? 'Company');

function priceColumnLabels(type) {
    type = String(type);
    if (rolesId === 3) {
        if (type === '3') return ['Dealer Price', 'Dealer Commission'];
        if (type === '2') return ['Franchise Price', 'Franchise Commission'];
        return ['Franchise Price', 'Franchise Commission'];
    }
    return ['Service Price', 'Commission'];
}



$("#searchBtn").on('click',function(){
    
    let sd = $("#sd").val();
    let ed = $("#ed").val();
    let type = $("#type").val();
    let manager = $("#manager").val() || id;
    let labels = priceColumnLabels(type);
    $("#colPrice").text(labels[0]);
    $("#colComm").text(labels[1]);
    
    $("#report_table").show();
    
    load_datatable(sd,ed,type,manager);
});


    
    
    
    
              function load_datatable(sd,ed,type,manager){
                  
                  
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
                                     buttons: [
        { extend: 'copy', footer: true },
        { extend: 'csv', footer: true },
        { extend: 'excel', footer: true },
        { extend: 'pdf', footer: true },
        { extend: 'print', footer: true },
        {
            text: 'Invoice Print',
            className: 'btn-invoice-print',
            action: function (e, dt) {
                printManagerInvoice(dt);
            }
        },
        {
            text: 'Invoice 2 Print',
            className: 'btn-invoice-print',
            action: function () {
                printDealerWiseInvoice();
            }
        },
        'colvis'
    ],
                                                        language: {
                                                            searchPlaceholder: 'Search...',
                                                            sSearch: '',
                                                        },
                            lengthMenu: [[100, 250, 500, 1000], [100, 250, 500, 1000]],
                            pageLength: 100, // optional: sets default to 100 rows
                            "ajax": {
                                "url": baseUrl+"/report/rechargeinvoicepacakgewise", // Replace with your API URL
                                "type": "POST",
                                "data": {
                                        renewDate_start: sd,       // start date
                                        renewDate_end: ed,       // end date
                                        type: type,
                                        managerid: manager
                                    },
                                "dataSrc": function(json) {
        console.log("API Response:", json);     // full response
        console.log("Table Data:", json.data);  // sirf data array
        return json.data; // DataTable ko data return karega
    },
                                "beforeSend": function(xhr) {
                                    xhr.setRequestHeader("Authorization", "Bearer "+encrypt); // Replace YOUR_TOKEN with the actual token
                                    if (hrmUserId) {
                                        xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
                                    }
                                }
                            },
                            "columns": [
                               
                                { "data": "srvname" },
                                { "data": "price" },
                                { "data": "Commission" },
                                 { "data": "total",
                                    "render": function (data, type, row) {
                                        if (type !== 'display') return data;
                                        return '<a href="javascript:void(0)" class="pkg-invoice-users text-primary fw-semibold text-decoration-underline" data-srvid="'
                                            + row.srvid + '" data-srvname="' + escapeHtml(row.srvname || '') + '">' + data + '</a>';
                                    }
                                 },
                                {
                                    "data": null,
                                    "render": function (data, type, row) {
                                        let price = Number(row.price) || 0;
                                        let commission = Number(row.Commission) || 0;
                                        let total = Number(row.total) || 1;
                                        let t = total > 0 ? (price + commission) / total : 0;
                                        return t.toFixed(2);
                                    }
                                },
                                { "data": "addon_price" },
                                { "data": "total_owner_price" }
                            ],
                            "order": [[0, 'asc']],
                            /*** ➜ SUM TOTALS HERE ***/
                                    footerCallback: function (row, data, start, end, display) {
                                
                                        // Column sum helper function
                                        function sumColumn(idx) {
                                            return data.reduce((sum, row) =>
                                                sum + (parseFloat(row[idx]) || 0), 0);
                                        }
                                
                                        let total = sumColumn("total");
                                        let price = sumColumn("price");
                                        let comm = sumColumn("Commission");
                                        let addon = sumColumn("addon_price");
                                        let owner = sumColumn("total_owner_price");
                                
                                        // Set footer values
                                        $("#f_total").html(total);
                                        $("#f_price").html(price.toFixed(2));
                                        $("#f_comm").html(comm.toFixed(2));
                                        $("#f_addon").html(addon.toFixed(2));
                                        $("#f_owner").html(owner.toFixed(2));
                                    }
                });
              }

function escapeHtml(str) {
    return String(str == null ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatMoney(num) {
    return Number(num || 0).toLocaleString('en-PK', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
}

$(document).on('click', '.pkg-invoice-users', function () {
    const srvid = $(this).data('srvid');
    const srvname = $(this).data('srvname') || '';
    const sd = $('#sd').val();
    const ed = $('#ed').val();
    const type = $('#type').val();
    const manager = $('#manager').val() || id;
    const labels = priceColumnLabels(type);

    $('#pkgUsersTitle').text(srvname + ' — ' + sd + ' to ' + ed);
    $('#pkgUsersPriceHead').text(labels[0]);
    $('#pkgUsersCommHead').text(labels[1]);
    $('#pkgUsersBody').html('<tr><td colspan="5">Loading...</td></tr>');
    $('#pkgUsersPriceSum').text('');
    $('#pkgUsersCommSum').text('');
    $('#pkgUsersModal').modal('show');

    $.ajax({
        url: baseUrl + '/report/rechargeinvoicepacakgewise/users',
        type: 'POST',
        headers: authHeaders(),
        data: {
            renewDate_start: sd,
            renewDate_end: ed,
            type: type,
            managerid: manager,
            srvid: srvid
        }
    }).done(function (res) {
        const rows = (res && res.data) ? res.data : [];
        let html = '';
        let priceSum = 0;
        let commSum = 0;

        if (!rows.length) {
            $('#pkgUsersBody').html('<tr><td colspan="5">No invoices found.</td></tr>');
            return;
        }

        rows.forEach(function (row) {
            const price = Number(row.price) || 0;
            const commission = Number(row.commission) || 0;
            priceSum += price;
            commSum += commission;
            html += '<tr>'
                + '<td>' + escapeHtml(row.username || '') + '</td>'
                + '<td>' + escapeHtml(row.owner_name || '') + '</td>'
                + '<td>' + escapeHtml(row.renewDate || '') + '</td>'
                + '<td>' + Number(price).toFixed(2) + '</td>'
                + '<td>' + Number(commission).toFixed(2) + '</td>'
                + '</tr>';
        });

        $('#pkgUsersBody').html(html);
        $('#pkgUsersPriceSum').text(priceSum.toFixed(2));
        $('#pkgUsersCommSum').text(commSum.toFixed(2));
    }).fail(function () {
        $('#pkgUsersBody').html('<tr><td colspan="5">Unable to load invoices.</td></tr>');
    });
});

function numberToWords(amount) {
    const ones = ['', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE', 'SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN',
        'ELEVEN', 'TWELVE', 'THIRTEEN', 'FOURTEEN', 'FIFTEEN', 'SIXTEEN', 'SEVENTEEN', 'EIGHTEEN', 'NINETEEN'];
    const tens = ['', '', 'TWENTY', 'THIRTY', 'FORTY', 'FIFTY', 'SIXTY', 'SEVENTY', 'EIGHTY', 'NINETY'];

    function twoDigits(n) {
        if (n < 20) return ones[n];
        return (tens[Math.floor(n / 10)] + (n % 10 ? ' ' + ones[n % 10] : '')).trim();
    }

    function threeDigits(n) {
        if (n === 0) return '';
        if (n < 100) return twoDigits(n);
        return (ones[Math.floor(n / 100)] + ' HUNDRED' + (n % 100 ? ' ' + twoDigits(n % 100) : '')).trim();
    }

    amount = Math.round(Number(amount) || 0);
    if (amount === 0) return 'ZERO ONLY';

    let words = '';
    const crore = Math.floor(amount / 10000000);
    amount %= 10000000;
    const lakh = Math.floor(amount / 100000);
    amount %= 100000;
    const thousand = Math.floor(amount / 1000);
    amount %= 1000;
    const hundred = amount;

    if (crore) words += threeDigits(crore) + ' CRORE ';
    if (lakh) words += threeDigits(lakh) + ' LAKH ';
    if (thousand) words += threeDigits(thousand) + ' THOUSAND ';
    if (hundred) words += threeDigits(hundred) + ' ';

    return words.trim() + ' ONLY';
}

function authHeaders() {
    const headers = {
        'Authorization': 'Bearer ' + encrypt,
        'Accept': 'application/json'
    };
    if (hrmUserId) {
        headers['X-HRM-USER-ID'] = hrmUserId;
    }
    return headers;
}

function printManagerInvoice(dt) {
    const rows = dt.rows({ search: 'applied' }).data().toArray();
    if (!rows.length) {
        Swal.fire('No Data', 'Please search and load report data before printing invoice.', 'warning');
        return;
    }

    const managerId = $('#manager').val();
    const managerLabel = $('#manager option:selected').text().trim();
    const sd = $('#sd').val();
    const ed = $('#ed').val();

    if (!managerId) {
        Swal.fire('Manager Required', 'Please select a manager first.', 'warning');
        return;
    }

    Swal.fire({
        title: 'Preparing Invoice...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    $.when(
        $.ajax({
            url: baseUrl + '/managersinglebyid/' + managerId,
            type: 'GET',
            headers: authHeaders()
        }),
        $.ajax({
            url: baseUrl + '/settinginfo',
            type: 'GET',
            headers: authHeaders()
        }),
        $.ajax({
            url: baseUrl + '/managersinglebyid/' + id,
            type: 'GET',
            headers: authHeaders()
        })
    ).done(function (managerRes, settingRes, companyMgrRes) {
        Swal.close();

        const managerPayload = managerRes[0] || {};
        const manager = managerPayload.manager || {};
        const settings = settingRes[0] || {};
        const companyMgrPayload = companyMgrRes[0] || {};
        const companyMgr = companyMgrPayload.manager || {};

        const billedName = [manager.firstname, manager.lastname].filter(Boolean).join(' ').trim()
            || manager.managername
            || managerLabel
            || 'N/A';
        const billedId = manager.cnic || manager.user_id || managerId || '';
        const billedAddress = manager.address || '';
        const billedPhone = manager.mobile || manager.phone || '';

        const companyName = settings.com_name
            || [companyMgr.firstname, companyMgr.lastname].filter(Boolean).join(' ').trim()
            || companyMgr.managername
            || companyFallbackName;
        const companyAddress = settings.com_address || companyMgr.address || '';
        const companyNtn = settings.com_ntn || companyMgr.cnic || '';

        let grandTotal = 0;
        let tableRowsHtml = '';

        rows.forEach(function (row) {
            const qty = Number(row.total) || 0;
            const price = Number(row.price) || 0;
            const commission = Number(row.Commission) || 0;
            const lineTotal = Number(row.total_owner_price) || 0;
            const avgRate = qty > 0 ? (price + commission) / qty : 0;
            grandTotal += lineTotal;

            tableRowsHtml += `
                <tr>
                    <td>${escapeHtml(row.srvname || '')}</td>
                    <td class="text-center">${qty}</td>
                    <td class="text-end">${formatMoney(avgRate)}</td>
                    <td class="text-end">${formatMoney(lineTotal)}</td>
                </tr>`;
        });

        const html = `<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manager Invoice - ${escapeHtml(billedName)}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #222; margin: 0; padding: 24px; font-size: 13px; }
        .top-note { text-align: right; color: #888; font-size: 12px; margin-bottom: 18px; }
        .header { display: flex; justify-content: space-between; gap: 24px; margin-bottom: 28px; }
        .billed-to strong, .company strong { display: block; font-size: 16px; margin-bottom: 6px; }
        .billed-to .label { font-weight: 700; margin-bottom: 8px; }
        .company { text-align: right; max-width: 48%; }
        .billed-to { max-width: 48%; }
        .muted { color: #555; line-height: 1.45; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th, table.items td { border: 1px solid #cfcfcf; padding: 10px 12px; }
        table.items th { background: #f3f3f3; text-align: left; font-weight: 700; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .words-row td { background: #fafafa; font-weight: 600; }
        .total-row td { font-weight: 700; }
        .disclaimer { text-align: center; margin-top: 28px; color: #666; font-size: 12px; }
        .print-bar { margin-top: 24px; }
        .print-bar button {
            background: #0d6efd; color: #fff; border: 0; padding: 8px 14px;
            border-radius: 4px; cursor: pointer; font-size: 13px;
        }
        @media print {
            body { padding: 0; }
            .print-bar { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="top-note">For Broadband Customer's Information Only</div>
    <div class="header">
        <div class="billed-to">
            <div class="label">Billed To:</div>
            <strong>${escapeHtml(billedName)}</strong>
            <div class="muted">
                ${billedId ? escapeHtml(billedId) + '<br>' : ''}
                ${billedAddress ? escapeHtml(billedAddress) + '<br>' : ''}
                ${billedPhone ? escapeHtml(billedPhone) + '<br>' : ''}
                ${escapeHtml(sd)} To ${escapeHtml(ed)}
            </div>
        </div>
        <div class="company">
            <strong>${escapeHtml(companyName)}</strong>
            <div class="muted">
                ${companyAddress ? escapeHtml(companyAddress) + '<br>' : ''}
                ${companyNtn ? 'NTN: ' + escapeHtml(companyNtn) : ''}
            </div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Package Rate (Avg.)</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            ${tableRowsHtml}
            <tr class="words-row">
                <td colspan="3">Amount in Words: ${escapeHtml(numberToWords(grandTotal))}</td>
                <td></td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-end">Total Amount</td>
                <td class="text-end">${formatMoney(grandTotal)}</td>
            </tr>
        </tbody>
    </table>

    <div class="disclaimer">This is a system generated invoice and does not require any signatures.</div>
    <div class="print-bar">
        <button onclick="window.print()">Print Page</button>
    </div>
    <script>
        window.onload = function () {
            setTimeout(function () { window.print(); }, 300);
        };
    <\/script>
</body>
</html>`;

        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) {
            Swal.fire('Popup Blocked', 'Please allow popups to print the invoice.', 'error');
            return;
        }
        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
    }).fail(function () {
        Swal.close();
        Swal.fire('Error', 'Unable to load manager/company details for invoice.', 'error');
    });
}

function printDealerWiseInvoice() {
    const sd = $('#sd').val();
    const ed = $('#ed').val();
    const type = $('#type').val();
    const manager = $('#manager').val() || id;

    if (!sd || !ed) {
        Swal.fire('Dates Required', 'Please select a start and end date.', 'warning');
        return;
    }

    Swal.fire({
        title: 'Preparing Invoice...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    $.when(
        $.ajax({
            url: baseUrl + '/report/rechargeinvoicepacakgewise/dealers',
            type: 'POST',
            headers: authHeaders(),
            data: {
                renewDate_start: sd,
                renewDate_end: ed,
                type: type,
                managerid: manager
            }
        }),
        $.ajax({
            url: baseUrl + '/settinginfo',
            type: 'GET',
            headers: authHeaders()
        }),
        $.ajax({
            url: baseUrl + '/managersinglebyid/' + id,
            type: 'GET',
            headers: authHeaders()
        })
    ).done(function (dealerRes, settingRes, companyMgrRes) {
        Swal.close();

        const rows = (dealerRes[0] && dealerRes[0].data) ? dealerRes[0].data : [];
        if (!rows.length) {
            Swal.fire('No Data', 'No dealer invoices found for this period.', 'warning');
            return;
        }

        const settings = settingRes[0] || {};
        const companyMgr = (companyMgrRes[0] && companyMgrRes[0].manager) ? companyMgrRes[0].manager : {};
        const companyName = settings.com_name
            || [companyMgr.firstname, companyMgr.lastname].filter(Boolean).join(' ').trim()
            || companyMgr.managername
            || companyFallbackName;
        const companyAddress = settings.com_address || companyMgr.address || '';
        const companyNtn = settings.com_ntn || companyMgr.cnic || '';
        const billedName = [companyMgr.firstname, companyMgr.lastname].filter(Boolean).join(' ').trim()
            || companyMgr.managername
            || 'Franchise';

        let invoiceCount = 0;
        let grandTotal = 0;
        let tableRowsHtml = '';

        rows.forEach(function (row) {
            const qty = Number(row.total) || 0;
            const amount = Number(row.amount) || 0;
            invoiceCount += qty;
            grandTotal += amount;

            const role = row.role_name ? '<span class="tag">' + escapeHtml(row.role_name) + '</span>' : '';
            let packagesHtml = '';
            (row.packages || []).forEach(function (pkg) {
                packagesHtml += '<div class="pkg"><span class="branch"></span>'
                    + escapeHtml(pkg.srvname || 'Package')
                    + ' <span class="meta">' + (Number(pkg.total) || 0) + ' inv · ' + formatMoney(pkg.amount) + '</span></div>';
            });

            tableRowsHtml += `
                <tr>
                    <td>
                        <div class="mgr">${escapeHtml(row.dealer_name || 'Own')}${role}</div>
                        ${packagesHtml ? '<div class="tree">' + packagesHtml + '</div>' : ''}
                    </td>
                    <td class="text-center">${qty}</td>
                    <td class="text-end">${formatMoney(amount)}</td>
                </tr>`;
        });

        const html = `<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manager Wise Invoice</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #222; margin: 0; padding: 24px; font-size: 13px; }
        .top-note { text-align: right; color: #888; font-size: 12px; margin-bottom: 18px; }
        .header { display: flex; justify-content: space-between; gap: 24px; margin-bottom: 28px; }
        .billed-to strong, .company strong { display: block; font-size: 16px; margin-bottom: 6px; }
        .billed-to .label { font-weight: 700; margin-bottom: 8px; }
        .company { text-align: right; max-width: 48%; }
        .billed-to { max-width: 48%; }
        .muted { color: #555; line-height: 1.45; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th, table.items td { border: 1px solid #cfcfcf; padding: 10px 12px; }
        table.items th { background: #f3f3f3; text-align: left; font-weight: 700; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .mgr { font-weight: 700; }
        .tag {
            display: inline-block; margin-left: 6px; font-size: 10px; font-weight: 600;
            line-height: 1; background: #e8eefc; color: #243b80; border-radius: 8px;
            padding: 2px 6px; vertical-align: middle;
        }
        .tree { margin-top: 6px; margin-left: 8px; padding-left: 10px; border-left: 1px solid #c8c8c8; }
        .pkg { font-size: 12px; font-weight: 400; color: #444; padding: 2px 0; }
        .pkg .meta { color: #666; margin-left: 6px; }
        .words-row td { background: #fafafa; font-weight: 600; }
        .total-row td { font-weight: 700; }
        .disclaimer { text-align: center; margin-top: 28px; color: #666; font-size: 12px; }
        .print-bar { margin-top: 24px; }
        .print-bar button {
            background: #0d6efd; color: #fff; border: 0; padding: 8px 14px;
            border-radius: 4px; cursor: pointer; font-size: 13px;
        }
        @media print {
            body { padding: 0; }
            .print-bar { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="top-note">For Broadband Customer's Information Only</div>
    <div class="header">
        <div class="billed-to">
            <div class="label">Manager Wise Invoice</div>
            <strong>${escapeHtml(billedName)}</strong>
            <div class="muted">${escapeHtml(sd)} To ${escapeHtml(ed)}</div>
        </div>
        <div class="company">
            <strong>${escapeHtml(companyName)}</strong>
            <div class="muted">
                ${companyAddress ? escapeHtml(companyAddress) + '<br>' : ''}
                ${companyNtn ? 'NTN: ' + escapeHtml(companyNtn) : ''}
            </div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Manager</th>
                <th class="text-center">Total Invoice</th>
                <th class="text-end">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            ${tableRowsHtml}
            <tr class="words-row">
                <td colspan="2">Amount in Words: ${escapeHtml(numberToWords(grandTotal))}</td>
                <td></td>
            </tr>
            <tr class="total-row">
                <td class="text-end">Total</td>
                <td class="text-center">${invoiceCount}</td>
                <td class="text-end">${formatMoney(grandTotal)}</td>
            </tr>
        </tbody>
    </table>

    <div class="disclaimer">This is a system generated invoice and does not require any signatures.</div>
    <div class="print-bar">
        <button onclick="window.print()">Print Page</button>
    </div>
    <script>
        window.onload = function () {
            setTimeout(function () { window.print(); }, 300);
        };
    <\/script>
</body>
</html>`;

        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) {
            Swal.fire('Popup Blocked', 'Please allow popups to print the invoice.', 'error');
            return;
        }
        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
    }).fail(function () {
        Swal.close();
        Swal.fire('Error', 'Unable to load the dealer wise invoice.', 'error');
    });
}

    
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
        
@endsection
