@extends('layouts.master')

@section('styles')
        <link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">TAX REPORT</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tax Report</li>
                </ol>
            </nav>
        </div>
    </div>

    @php
        use Carbon\Carbon;
        $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = Carbon::now()->format('Y-m-d');
    @endphp

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-titles" style="width:100%;">
                        <div class="row">
                            <div class="col-sm-12 col-md-3 mb-3 d-flex">
                                <div><label class="form-control">Start</label></div>
                                <div style="width:100%"><input type="date" id="sd" class="form-control" value="{{ $startDate }}" /></div>
                            </div>
                            <div class="col-sm-12 col-md-3 mb-3 d-flex">
                                <div><label class="form-control">End</label></div>
                                <div style="width:100%"><input type="date" id="ed" class="form-control" value="{{ $endDate }}" /></div>
                            </div>
                            <div class="col-sm-12 col-md-2 mb-3 d-flex align-items-end">
                                <button class="btn btn-primary" id="searchBtn" type="button">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Username</th>
                                    <th>Package</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>CNIC</th>
                                    <th>Address</th>
                                    <th>Mobile</th>
                                    <th>Price</th>
                                    <th>PRA Tax</th>
                                    <th>FBR Tax</th>
                                    <th>Total</th>
                                    <th class="no-export">Print</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="8" class="text-end">Total</th>
                                    <th id="sumPrice">0.00</th>
                                    <th id="sumPra">0.00</th>
                                    <th id="sumFbr">0.00</th>
                                    <th id="sumTotal">0.00</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
        <script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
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
let hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";

function money(val) {
    var n = parseFloat(val);
    if (isNaN(n)) n = 0;
    return n.toFixed(2);
}

function loadReport() {
    var sd = $("#sd").val();
    var ed = $("#ed").val();
    if ($.fn.dataTable.isDataTable('#datatable-basic')) {
        $('#datatable-basic').DataTable().clear().destroy();
    }
    $('#datatable-basic').DataTable({
        dom: "<'d-flex justify-content-between align-items-center mb-3'<'d-flex align-items-center gap-2'lB>f>rt<'d-flex justify-content-between align-items-center mt-2'ip>",
        buttons: [
            { extend: 'copy', exportOptions: { columns: ':not(.no-export)' } },
            { extend: 'csv', exportOptions: { columns: ':not(.no-export)' } },
            { extend: 'excel', exportOptions: { columns: ':not(.no-export)' } },
            { extend: 'pdf', exportOptions: { columns: ':not(.no-export)' } },
            { extend: 'print', footer: true, title: 'Tax Report ' + sd + ' to ' + ed, exportOptions: { columns: ':not(.no-export)' } }
        ],
        language: { searchPlaceholder: 'Search...', sSearch: '' },
        lengthMenu: [[25, 50, 500, 1000], [25, 50, 500, 1000]],
        pageLength: 25,
        processing: true,
        ajax: {
            url: baseUrl + "/customtaxinvoice/" + sd + "/" + ed,
            type: "GET",
            dataSrc: "",
            beforeSend: function (xhr) {
                xhr.setRequestHeader("Authorization", "Bearer " + encrypt);
                if (hrmUserId) {
                    xhr.setRequestHeader("X-HRM-USER-ID", hrmUserId);
                }
            },
            error: function () {
                Swal.fire('Error', 'Could not load the tax report.', 'error');
            }
        },
        columns: [
            { data: "datetime" },
            { data: "username" },
            { data: "package" },
            { data: "firstname" },
            { data: "lastname" },
            { data: "cnic" },
            { data: "address" },
            { data: "mobile" },
            { data: "price", render: function (data) { return money(data); } },
            { data: "pra_tax", render: function (data) { return money(data); } },
            { data: "fbr_tax", render: function (data) { return money(data); } },
            { data: "total", render: function (data) { return money(data); } },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'no-export',
                render: function () {
                    return '<button type="button" class="btn btn-sm btn-dark tax-row-print">Print</button>';
                }
            }
        ],
        footerCallback: function () {
            var api = this.api();
            var sum = function (idx) {
                return api.column(idx, { search: 'applied' }).data().reduce(function (a, b) {
                    return a + (parseFloat(b) || 0);
                }, 0);
            };
            $('#sumPrice').text(money(sum(8)));
            $('#sumPra').text(money(sum(9)));
            $('#sumFbr').text(money(sum(10)));
            $('#sumTotal').text(money(sum(11)));
        }
    });
}

function commaMoney(val) {
    var n = parseFloat(val);
    if (isNaN(n)) n = 0;
    return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function textOrDash(val) {
    var s = val == null ? '' : String(val).trim();
    return s === '' ? '-' : s;
}

function printTaxInvoice(row) {
    var name = ((row.firstname || '') + ' ' + (row.lastname || '')).trim() || textOrDash(row.username);
    var packageLine = textOrDash(row.package);
    if (row.speed) {
        packageLine += ' | ' + row.speed;
    }
    var service = parseFloat(row.service_value);
    if (isNaN(service) || service <= 0) {
        service = (parseFloat(row.total) || 0) - (parseFloat(row.pra_tax) || 0) - (parseFloat(row.fbr_tax) || 0);
    }
    var total = parseFloat(row.total) || 0;
    var html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Invoice ' + textOrDash(row.tran_id) + '</title>'
        + '<style>'
        + 'body{font-family:Arial,Helvetica,sans-serif;color:#1f2937;margin:28px;}'
        + '.cards{display:flex;gap:16px;}'
        + '.card{flex:1;background:#f4f7fb;border-radius:12px;padding:18px 20px;}'
        + '.label{font-size:11px;letter-spacing:.06em;color:#6b7280;font-weight:700;margin:0 0 10px;}'
        + '.name{font-size:20px;font-weight:700;margin:0 0 8px;}'
        + '.line{margin:3px 0;font-size:14px;}'
        + 'table{width:100%;border-collapse:collapse;margin-top:22px;}'
        + 'th{background:#16324f;color:#fff;padding:12px 16px;font-size:14px;}'
        + 'th.amt,td.amt{text-align:right;}'
        + 'td{padding:13px 16px;border-bottom:1px solid #e6eaf0;font-size:14px;}'
        + 'tr.strong td{font-weight:700;font-size:16px;}'
        + '@media print{.noprint{display:none;}body{margin:12px;}}'
        + '</style></head><body>'
        + '<div class="noprint" style="text-align:right;margin-bottom:12px;"><button onclick="window.print()" style="background:#16324f;color:#fff;border:0;border-radius:6px;padding:8px 16px;cursor:pointer;">Print</button></div>'
        + '<div class="cards">'
        + '<div class="card"><p class="label">BILL TO</p><p class="name">' + escapeHtml(name) + '</p>'
        + '<p class="line">' + escapeHtml(textOrDash(row.address)) + '</p>'
        + '<p class="line">' + escapeHtml(textOrDash(row.mobile)) + '</p>'
        + '<p class="line">CNIC: ' + escapeHtml(textOrDash(row.cnic)) + '</p></div>'
        + '<div class="card"><p class="label">CONNECTION DETAILS</p>'
        + '<p class="line">' + escapeHtml(packageLine) + '</p>'
        + '<p class="line">Customer ID: ' + escapeHtml(textOrDash(row.customer_id)) + '</p>'
        + '<p class="line">Source: Radius Auto</p>'
        + '<p class="line">Radius Invoice: ' + escapeHtml(textOrDash(row.tran_id)) + '</p>'
        + '<p class="line">Radius: ' + escapeHtml(textOrDash(row.username)) + '</p>'
        + '<p class="line">Device MAC: -</p></div>'
        + '</div>'
        + '<table><thead><tr><th>Description</th><th class="amt">Amount PKR</th></tr></thead><tbody>'
        + '<tr><td>Service value excluding taxes</td><td class="amt">' + commaMoney(service) + '</td></tr>'
        + '<tr><td>PRA 19.5%</td><td class="amt">' + commaMoney(row.pra_tax) + '</td></tr>'
        + '<tr><td>FBR 15% on PRA-inclusive subtotal</td><td class="amt">' + commaMoney(row.fbr_tax) + '</td></tr>'
        + '<tr class="strong"><td>Invoice Total</td><td class="amt">' + commaMoney(total) + '</td></tr>'
        + '<tr><td>Collected Amount</td><td class="amt">' + commaMoney(0) + '</td></tr>'
        + '<tr class="strong"><td>Balance Due</td><td class="amt">' + commaMoney(total) + '</td></tr>'
        + '</tbody></table></body></html>';

    var win = window.open('', '_blank', 'width=900,height=700');
    if (!win) {
        Swal.fire('Popup blocked', 'Allow popups to print the invoice.', 'warning');
        return;
    }
    win.document.open();
    win.document.write(html);
    win.document.close();
    win.focus();
    setTimeout(function () { win.print(); }, 300);
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

$('#datatable-basic').on('click', '.tax-row-print', function () {
    var row = $('#datatable-basic').DataTable().row($(this).closest('tr')).data();
    if (row) {
        printTaxInvoice(row);
    }
});

$("#searchBtn").on('click', loadReport);
loadReport();
</script>
@endsection
