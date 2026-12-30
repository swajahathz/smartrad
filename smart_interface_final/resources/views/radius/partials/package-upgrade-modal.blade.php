@php
    $hrm_perm = $hrm_perm ?? Session::get('hrm_perm');
    $upgradeSrvIdHint = $upgradeSrvIdHint ?? (int)($subscriber[0]['srvid']['srvid'] ?? 0);
    $upgradeCardHint = $upgradeCardHint ?? (float)($subscriber[0]['card_amount'] ?? 0);
    $canPackageUpgrade = $canPackageUpgrade ?? (is_null($hrm_perm) || (!empty($hrm_perm['perm_subs_package_upgrade']) && $hrm_perm['perm_subs_package_upgrade'] == 1));
@endphp
<div class="modal fade" id="upgradeServiceModal" tabindex="-1" aria-labelledby="upgradeServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="upgradeServiceLabel">Upgrade package (preview)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if ($canPackageUpgrade)
            <div class="modal-body">
                <p class="text-muted fs-12 mb-2">Higher packages only. Extra amount is for days left until expiry (date-based).</p>
                <label class="form-label">Upgrade to</label>
                <select class="form-select mb-3" id="upgradeServiceSelect">
                    <option value="">— Select service —</option>
                    @foreach ($ownerService ?? [] as $item)
                        @if(is_array($item) && isset($item['srvid']) && (int)$item['srvid'] !== $upgradeSrvIdHint && (int)($item['service']['service_enable'] ?? 1) === 1)
                            @php $pkgT = (float) ($item['total'] ?? $item['totalPrice'] ?? 0); @endphp
                            @if($pkgT > $upgradeCardHint)
                            <option value="{{ $item['srvid'] }}" data-srvname="{{ $item['service']['srvname'] ?? '' }}">{{ $item['service']['srvname'] ?? $item['srvid'] }} — {{ number_format($pkgT, 2) }}</option>
                            @endif
                        @endif
                    @endforeach
                </select>
                <div id="upgradePreviewLoading" class="text-muted fs-12 mb-2" style="display:none;">Calculating…</div>
                <div id="upgradePreviewErr" class="alert alert-warning py-2 px-2 fs-12 mb-2" style="display:none;"></div>
                <div id="upgradePreviewBody" class="fs-13" style="display:none;">
                    <div class="mb-1">Days left: <strong id="upgradeRemDays">—</strong></div>
                    <div class="mb-1">Current period (invoices): <strong id="upgradeInvSum">—</strong> / <strong id="upgradeInvDays">—</strong> days</div>
                    <div class="mb-1">Current value for remaining days: <strong id="upgradeOldRem">—</strong></div>
                    <div class="mb-1">Upgrade (÷30) value for remaining days: <strong id="upgradeNewRem">—</strong></div>
                    <hr class="my-2">
                    <div class="fw-semibold">Extra payment (preview): <span id="upgradeExtraPay" class="text-success">—</span></div>
                    <div class="d-grid gap-2 mt-3" id="upgradeSubmitWrap" style="display:none;">
                        <button type="button" class="btn btn-success btn-sm" id="upgradeSubmitBtn">Upgrade & Pay</button>
                        <button type="button" class="btn btn-primary-light btn-sm" id="upgradeSubmitLoading" style="display:none;" disabled>
                            <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                            Processing...
                        </button>
                    </div>
                </div>
            </div>
            @else
            <div class="modal-body">
                <p>You don't have permission to upgrade package.</p>
            </div>
            @endif
        </div>
    </div>
</div>
