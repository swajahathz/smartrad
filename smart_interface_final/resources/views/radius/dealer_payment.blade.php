@extends('layouts.master')

@section('styles')
<link rel="stylesheet" href="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.css')}}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.0/css/buttons.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.0/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/colreorder/1.7.0/css/colReorder.dataTables.min.css"/>

<style>
    .dt-button.dropdown-item.buttons-columnVisibility.active {
        background: var(--primary-color) !important;
    }
    div.dt-button-collection .dt-button:not(.dt-btn-split-drop) {
        min-width: auto !important;
        width: auto !important;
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
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Dealer Payment</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dealer Payment</li>
                </ol>
            </nav>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($notFound)
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-body text-center py-5">
                        <h5 class="text-danger mb-3">Payment Account Not Found</h5>
                        <p class="text-muted mb-4">Username: <strong>{{ $user_name }}</strong></p>
                        <form action="{{ route('dealer.payment.create') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg">Create Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card custom-card text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-primary">1 Bill ID</h5>
                        <div class="card-text fs-3 fw-bold" id="consumer_number">{{ $consumerNumber }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card custom-card text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-warning">JazzCash ID</h5>
                        <div class="card-text fs-3 fw-bold" id="jazzcash_number">{{ $jazzCashNumber }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title">INVOICE LIST</div>
                        <div>
                            <button type="button" class="btn btn-primary btn-wave btn-sm" data-bs-effect="effect-flip-vertical" data-bs-toggle="modal" href="#modaldemo8">
                                <i class='bx bx-plus'></i> Create Invoice
                            </button>
                            <div class="modal fade" id="modaldemo8" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="exampleModalLabel">Create Invoice</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert-container"></div>
                                            <div class="mb-2">
                                                <label for="amount" class="col-form-label">Amount</label>
                                                <input type="number" id="amount" class="form-control form-control-sm" placeholder="Type amount" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button class="btn btn-primary" id="submitBtn">Submit</button>
                                            <button class="btn btn-primary-light" id="loadingBtn" style="display: none;" type="button" disabled>
                                                <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                                                Loading...
                                            </button>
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
                                        <th>Bill ID</th>
                                        <th>Name</th>
                                        <th>Amount</th>
                                        <th>Create Date</th>
                                        <th>Due Date</th>
                                        <th>Pay Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script src="{{asset('build/assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.colVis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>

<script>
let baseUrl = "{{ config('app.api_base_url') }}";
let user_name = "{{ $user_name }}";
let user_id = "{{ $user_id }}";
let initialInvoices = @json($invoices ?? []);

@if (!$notFound)
$("#submitBtn").on('click', function() {
    let amount = $("#amount").val();
    let numAmount = parseFloat(amount);

    if (!amount || isNaN(numAmount) || numAmount <= 0) {
        alert("Please type a valid amount");
        return;
    }

    $("#submitBtn").hide();
    $("#loadingBtn").show();

    let postData = { amount: amount, sync_id: user_id };

    $.ajax({
        url: baseUrl + "/odoo/carrier/" + user_name + "/invoice",
        type: "POST",
        data: postData,
        success: function(response) {
            if (String(response.status) === '200') {
                $("#modaldemo8").modal('hide');
                $("#amount").val('');
                loadCarrierInfo();
                loadtable();
            } else {
                alert(response.message || "Failed to create invoice");
            }
            $("#submitBtn").show();
            $("#loadingBtn").hide();
        },
        error: function(xhr) {
            let msg = xhr.responseJSON?.message || "Something went wrong. Please try again.";
            alert(msg);
            $("#submitBtn").show();
            $("#loadingBtn").hide();
        }
    });
});

function loadCarrierInfo() {
    $.get(baseUrl + "/odoo/carrier/" + user_name, function(res) {
        if (String(res.status) !== '200' || !res.response) {
            return;
        }
        let data = res.response;
        $("#consumer_number").text(data.consumer_number || 'N/A');

        let jazzCash = (data.consumer_numbers || []).find(function(item) {
            return item.vendor === 'jazzcash';
        });
        $("#jazzcash_number").text(jazzCash?.consumer_number || data.consumer_number || 'N/A');
    });
}

function loadtable() {
    if ($.fn.dataTable.isDataTable('#datatable-basic')) {
        $('#datatable-basic').DataTable().clear().destroy();
    }

    $('#datatable-basic').DataTable({
        language: {
            searchPlaceholder: 'Search...',
            sSearch: '',
        },
        pageLength: 10,
        ajax: {
            url: baseUrl + "/odoo/carrier/" + user_name,
            type: "GET",
            dataSrc: function(json) {
                if (String(json.status) === '200' && json.response) {
                    return json.response.invoices?.data || [];
                }
                return initialInvoices;
            }
        },
        columns: [
            {
                data: null,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + 1 + meta.settings._iDisplayStart;
                }
            },
            { data: "bill_id" },
            { data: "name" },
            { data: "amount" },
            { data: "create_date" },
            { data: "due_date" },
            {
                data: "pay_date",
                render: function(data) {
                    return data && data !== false ? data : '';
                }
            },
            {
                data: "status",
                render: function(data, type, row) {
                    if (data === 'paid' || row.bill_status === 'P') {
                        return '<button class="btn btn-success btn-sm">Paid</button>';
                    }
                    if (data === 'partial') {
                        return '<button class="btn btn-warning btn-sm">Partial</button>';
                    }
                    return '<button class="btn btn-danger btn-sm">Non-Paid</button>';
                }
            }
        ],
        order: [[4, 'desc']],
    });
}

loadtable();
@endif
</script>
<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
@endsection
