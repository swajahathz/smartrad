@extends('layouts.master')

@section('styles')
<style>
    .ot-id { border: 1px solid var(--default-border); border-radius: .5rem; padding: .75rem; height: 100%; }
    .ot-id img { width: 44px; height: 44px; object-fit: contain; border-radius: .35rem; background: #fff; }
    .ot-paid img { width: 32px; height: 32px; object-fit: contain; border-radius: .25rem; background: #fff; }
    .ot-id .ot-number { font-size: 1.05rem; font-weight: 600; letter-spacing: .04em; word-break: break-all; }
</style>
@endsection

@section('content')
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="dangerToast" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
        <div id="backToast" class="toast-header bg-danger text-white">
            <strong class="me-auto header">Online Topup</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
</div>

<div class="modal fade" id="otModal" tabindex="-1" aria-labelledby="otModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="otForm">
            <div class="modal-header">
                <h6 class="modal-title" id="otModalLabel">Create topup invoice</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="otAmount">Amount</label>
                <input type="number" min="1" step="1" class="form-control" id="otAmount" placeholder="e.g. 10000" autocomplete="off" required>
                <p class="small text-muted mt-2 mb-0">
                    Pay the invoice with any of your billing IDs. The topup arrives automatically once it is paid.
                    Creating a new request cancels your older unpaid request.
                </p>
                <div class="mt-3" id="otResult"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="otCreateBtn">Create invoice</button>
            </div>
        </form>
    </div>
</div>

<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">ONLINE TOPUP
            <button type="button" class="btn btn-success btn-sm ms-2 d-none" id="otOpenBtn" data-bs-toggle="modal" data-bs-target="#otModal">
                <i class="ri-add-line me-1"></i>Create invoice
            </button>
        </h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Online Topup</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="alert alert-warning d-none" id="otDisabled"></div>

    <div id="otBody">
        <div class="card custom-card">
            <div class="card-header"><div class="card-title">Your billing IDs</div></div>
            <div class="card-body">
                <div class="alert alert-warning py-2 d-none" id="otNotTopup">
                    Paying a topup with these IDs is not turned on yet. A payment made now goes to your outstanding balance, not to a topup. Please contact your admin first.
                </div>
                <div class="row g-3" id="otIds"><div class="col-12 text-muted">Loading…</div></div>
            </div>
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-header"><div class="card-title">Recent requests</div></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead><tr><th>Date</th><th>Invoice</th><th>Amount</th><th>Status</th><th>Paid with</th></tr></thead>
                    <tbody id="otRows"><tr><td colspan="5" class="text-center text-muted">Loading…</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
<script>
(function () {
    var encrypt = "{{ $token }}";
    var baseUrl = "{{ config('app.api_base_url') }}";
    var hrmUserId = "{{ Session::get('login_type') === 'HRM' ? Session::get('hrm_user_id') : '' }}";
    var badges = { draft: 'bg-warning', paid: 'bg-success', cancelled: 'bg-secondary', failed: 'bg-danger', pending: 'bg-info' };
    var labels = { draft: 'Unpaid', paid: 'Paid', cancelled: 'Cancelled', failed: 'Failed', pending: 'Pending' };

    function esc(v) { return $('<div>').text(v == null ? '' : String(v)).html().replace(/"/g, '&quot;'); }

    function headers() {
        var h = { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' };
        if (hrmUserId) { h['X-HRM-USER-ID'] = hrmUserId; }
        return h;
    }

    function renderBilling(billing) {
        var ids = (billing && billing.ids) || [];
        $('#otNotTopup').toggleClass('d-none', !ids.length || !!billing.pays_topup);
        if (!ids.length) {
            $('#otIds').html('<div class="col-12 text-muted">' + esc((billing && billing.message) || 'No billing IDs.') + '</div>');
            return;
        }
        $('#otIds').html(ids.map(function (i) {
            return '<div class="col-xl-3 col-lg-4 col-sm-6"><div class="ot-id d-flex align-items-center gap-3">' +
                (i.logo ? '<img src="' + esc(i.logo) + '" alt="">' : '') +
                '<div class="flex-fill"><div class="small text-muted">' + esc(i.gateway) + '</div><div class="ot-number">' + esc(i.consumer_number) + '</div></div>' +
                '<button type="button" class="btn btn-sm btn-light ot-copy" data-value="' + esc(i.consumer_number) + '">Copy</button></div></div>';
        }).join(''));
    }

    // Gateway the invoice was paid through; empty for a payment entered by hand in SmartERP.
    function paidHtml(r) {
        if (!r.paid_with) { return '<span class="text-muted">-</span>'; }
        return '<div class="ot-paid d-flex align-items-center gap-2">' + (r.paid_with.logo ? '<img src="' + esc(r.paid_with.logo) + '" alt="">' : '') +
            '<span>' + esc(r.paid_with.gateway) + '</span></div>';
    }

    function renderRows(rows) {
        if (!rows || !rows.length) {
            $('#otRows').html('<tr><td colspan="5" class="text-center text-muted">No requests yet.</td></tr>');
            return;
        }
        $('#otRows').html(rows.map(function (r) {
            var status = '<span class="badge ' + (badges[r.status] || 'bg-light text-dark') + '">' + esc(labels[r.status] || r.status) + '</span>';
            if (r.message) { status += '<div class="small text-muted">' + esc(r.message) + '</div>'; }
            return '<tr><td class="text-nowrap">' + esc(r.date) + '</td><td>' + esc(r.invoice_number || '-') + '</td><td>' + esc(Number(r.amount).toLocaleString()) + '</td><td>' + status + '</td><td>' + paidHtml(r) + '</td></tr>';
        }).join(''));
    }

    // One call: billing IDs and recent requests together.
    function load() {
        $.ajax({
            url: baseUrl + '/erp-topup/requests', type: 'GET', headers: headers(),
            success: function (res) {
                var on = !!(res && res.enabled);
                $('#otBody, #otOpenBtn').toggleClass('d-none', !on);
                $('#otDisabled').toggleClass('d-none', on).text((res && res.message) || 'Online topup is not turned on for you. Please contact your admin.');
                renderBilling(res && res.billing);
                renderRows(res && res.data);
            },
            error: function () {
                $('#otIds').html('<div class="col-12 text-danger">Could not load. Refresh the page to try again.</div>');
                $('#otRows').html('<tr><td colspan="5" class="text-center text-danger">Could not load.</td></tr>');
            }
        });
    }

    $('#otIds').on('click', '.ot-copy', function () {
        var $btn = $(this);
        var done = function () { $btn.text('Copied'); setTimeout(function () { $btn.text('Copy'); }, 1500); };
        if (navigator.clipboard) { navigator.clipboard.writeText(String($btn.attr('data-value'))).then(done); }
    });

    $('#otModal').on('show.bs.modal', function () { $('#otResult').empty(); })
        .on('shown.bs.modal', function () { $('#otAmount').trigger('focus'); });

    $('#otForm').on('submit', function (e) {
        e.preventDefault();
        var amount = parseFloat($('#otAmount').val());
        if (!isFinite(amount) || amount < 1) { showToast('bg-danger', 'Online Topup', 'Enter a valid amount.'); return; }
        var $btn = $('#otCreateBtn').prop('disabled', true);
        var fail = function (msg) { $('#otResult').html('<div class="alert alert-danger py-2 mb-0">' + esc(msg) + '</div>'); };
        $('#otResult').html('<div class="text-muted small">Creating invoice…</div>');
        $.ajax({
            url: baseUrl + '/erp-topup/request', type: 'POST', headers: headers(), data: { amount: amount },
            success: function (res) {
                if (res.status != 1 || !res.data) { fail(res.message || 'Could not create invoice.'); return; }
                $('#otAmount').val('');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('otModal')).hide();
                showToast('bg-success', 'Online Topup', 'Invoice ' + res.data.invoice_number + ' created for ' + Number(res.data.amount).toLocaleString() + '. Pay it with any billing ID.');
            },
            error: function (xhr) { fail((xhr.responseJSON && xhr.responseJSON.message) || 'Could not create invoice.'); },
            complete: function () { $btn.prop('disabled', false); load(); }
        });
    });

    load();
})();
</script>
@endsection
