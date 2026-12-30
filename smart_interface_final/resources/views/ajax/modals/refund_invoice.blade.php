<div class="refund-modal-content" style="padding:5px;">
    <div class="col-xl-12 tran_card_success" style="display:none;height: 50vh;justify-content: center;align-items: center;flex-direction: column;">
        <div class="mb-3">
            <span class="avatar avatar-md avatar-rounded bg-success" style="width: 5rem;height: 5rem;">
                <i class='bx bx-check' style="color:rgb(255, 255, 255);font-size: 30px;"></i>
            </span>
        </div>
        <div style="text-align:center;cursor: pointer;" onclick="location.reload();">
            <h5>Refund Successful.</h5><br><i class='bx bx-refresh'></i> Click to refresh page.
        </div>
    </div>
    <div class="col-xl-12 tran_card" style="display:none;height: 50vh;justify-content: center;align-items: center;flex-direction: column;">
        <div class="mb-3">
            <span class="avatar avatar-md avatar-rounded bg-warning" style="width: 5rem;height: 5rem;">
                <i class='bx bx-loader bx-spin' style="color:rgb(255, 255, 255);font-size: 30px;"></i>
            </span>
        </div>
        <div>Refund Processing...</div>
    </div>
    <div class="col-xl-12 refund_card">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row gy-3">
                    <div class="col-xl-3">
                        <p class="fw-semibold text-muted mb-1">Transaction ID :</p>
                        <p class="fs-15 mb-1">{{ $tranId }}</p>
                    </div>
                    <div class="col-xl-3">
                        <p class="fw-semibold text-muted mb-1">Refund Date :</p>
                        <p class="fs-15 mb-1">{{ $currentDateTime->format('d,M Y') }}</p>
                    </div>
                    <div class="col-xl-3">
                        <p class="fw-semibold text-muted mb-1">Current Expire :</p>
                        <p class="fs-15 mb-1">{{ $formatted_new }}</p>
                    </div>
                    <div class="col-xl-3">
                        <p class="fw-semibold text-muted mb-1">Revert To :</p>
                        <p class="fs-16 mb-1 fw-semibold">{{ $formatted_last }}</p>
                    </div>
                    <div class="col-xl-12">
                        <div class="table-responsive">
                            <table class="table nowrap text-nowrap border mt-4">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>DESCRIPTION</th>
                                        <th>QUANTITY</th>
                                        <th>TOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">Full Refund</div>
                                        </td>
                                        <td>
                                            <div class="text-muted">Service: {{ $invoice_info['srvname'] }}</div>
                                        </td>
                                        <td>{{ $invoice_info['qty'] }} Days</td>
                                        <td>{{ number_format($invoice_info['ownerPrice'], 2) }}</td>
                                    </tr>
                                    @if (($invoice_info['addons'] ?? 0) > 0)
                                        <tr>
                                            <td><div class="fw-semibold">Addons</div></td>
                                            <td><div class="text-muted">Included in total</div></td>
                                            <td>—</td>
                                            <td>{{ number_format($invoice_info['addons'], 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2"></td>
                                        <td colspan="2">
                                            <table class="table table-sm text-nowrap mb-0 table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <th scope="row"><p class="mb-0 fs-14">Total Refund:</p></th>
                                                        <td>
                                                            <p class="mb-0 fw-semibold fs-16 text-success">
                                                                {{ number_format($invoice_info['ownerPrice'], 2) }}
                                                            </p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <p class="text-muted fs-12 mb-0">Full refund within isolation period. Wallet will be credited, expiry reverted, and invoice removed.</p>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="button" class="btn btn-success refundSubmit"
                    data-username="{{ $invoice_info['username'] }}"
                    data-tranId="{{ $tranId }}">Refund Submit</button>
            </div>
        </div>
    </div>
</div>
