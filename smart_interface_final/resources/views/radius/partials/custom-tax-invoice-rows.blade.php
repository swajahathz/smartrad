@php
    $customTaxOn = (int) ($subscriber[0]['custom_tax_invoice'] ?? 0) === 1;
    $cardWithout = (float) ($subscriber[0]['card_without_tax'] ?? 0);
    $addonsPrice = (float) ($subscriber[0]['addonsPrice'] ?? 0);
    $discountAmount = (float) ($subscriber[0]['discount'] ?? 0);
    $extraAmount = (float) ($subscriber[0]['extra_charges'] ?? 0);
    $netWithoutTax = $cardWithout + $addonsPrice - $discountAmount + $extraAmount;
    $prorateCustom = ((int) $recharge_type === 2) || ((int) $recharge_type === 4 && (int) $fullamount === 0);
    $walletBase = $prorateCustom ? ($netWithoutTax / 30 * (float) $daysAdded) : $netWithoutTax;
    $cardBaseDisplay = $prorateCustom ? ($cardWithout / 30 * (float) $daysAdded) : $cardWithout;
@endphp
@if($customTaxOn)
<tr>
    <th scope="row">
        <p class="mb-0 fs-14">Selling Price :</p>
        <div class="text-muted" style="font-size:11px;font-weight:400;">Without tax. Same rate par tax nahi lagta. Is se kam nahi ho sakta ({{ number_format($cardBaseDisplay, 2) }}).</div>
    </th>
    <td>
        <input type="number" min="{{ number_format($cardBaseDisplay, 2, '.', '') }}" step="0.01" class="form-control form-control-sm" id="custom_selling_price" value="{{ number_format($cardBaseDisplay, 2, '.', '') }}" style="min-width:140px;">
        <div id="customSellingPriceError" class="text-danger" style="font-size:11px;"></div>
    </td>
</tr>
<tr>
    <th scope="row"><p class="mb-0 fs-14">Service value excl. tax :</p></th>
    <td><p class="mb-0 fw-semibold" id="customTaxService">0.00</p></td>
</tr>
<tr>
    <th scope="row"><p class="mb-0 fs-14">PRA 19.5% :</p></th>
    <td><p class="mb-0 fw-semibold" id="customTaxPra">0.00</p></td>
</tr>
<tr>
    <th scope="row"><p class="mb-0 fs-14">FBR 15% :</p></th>
    <td><p class="mb-0 fw-semibold" id="customTaxFbr">0.00</p></td>
</tr>
<tr>
    <th scope="row"><p class="mb-0 fs-14">Customer Invoice :</p></th>
    <td><p class="mb-0 fw-semibold" id="customTaxInvoiceTotal">0.00</p></td>
</tr>
<script>
window.customTaxInvoiceEnabled = true;
window.customTaxWalletBase = {{ json_encode(round($walletBase, 2)) }};
window.customTaxCardBase = {{ json_encode(round($cardBaseDisplay, 2)) }};
(function () {
    function money(n) {
        n = Math.round((Number(n) || 0) * 100) / 100;
        return n.toFixed(2);
    }
    function breakdown(amount) {
        amount = Math.round((Number(amount) || 0) * 100) / 100;
        if (amount <= 0) {
            return { service: 0, pra: 0, fbr: 0, total: 0, tax: 0 };
        }
        var factor = 1 + 0.195 + (0.15 * 1.195);
        var service = Math.round((amount / factor) * 100) / 100;
        var pra = Math.round((service * 0.195) * 100) / 100;
        var fbr = Math.round(((service + pra) * 0.15) * 100) / 100;
        var drift = Math.round((amount - (service + pra + fbr)) * 100) / 100;
        fbr = Math.round((fbr + drift) * 100) / 100;
        return {
            service: service,
            pra: pra,
            fbr: fbr,
            total: amount,
            tax: Math.round((pra + fbr) * 100) / 100
        };
    }
    function render() {
        var input = document.getElementById('custom_selling_price');
        if (!input) return;
        var cardPrice = Math.round((Number(window.customTaxCardBase) || 0) * 100) / 100;
        var entered = Math.round((parseFloat(input.value) || 0) * 100) / 100;
        var tax = entered > cardPrice
            ? breakdown(entered)
            : { service: entered, pra: 0, fbr: 0, total: entered, tax: 0 };
        var serviceEl = document.getElementById('customTaxService');
        var praEl = document.getElementById('customTaxPra');
        var fbrEl = document.getElementById('customTaxFbr');
        var invoiceEl = document.getElementById('customTaxInvoiceTotal');
        if (serviceEl) serviceEl.textContent = money(tax.service);
        if (praEl) praEl.textContent = money(tax.pra);
        if (fbrEl) fbrEl.textContent = money(tax.fbr);
        if (invoiceEl) invoiceEl.textContent = money(tax.total);
        var errEl = document.getElementById('customSellingPriceError');
        if (errEl) {
            if (tax.total > 0 && tax.total < cardPrice) {
                errEl.textContent = 'Cannot be less than card price ' + money(cardPrice);
            } else {
                errEl.textContent = '';
            }
        }
        var totalEl = document.getElementById('rechargeWalletTotal');
        if (totalEl) totalEl.textContent = money((window.customTaxWalletBase || 0) + tax.tax);
        var cardEl = document.getElementById('rechargeCardAmount');
        if (cardEl) cardEl.textContent = money(window.customTaxCardBase || 0);
    }
    document.addEventListener('DOMContentLoaded', render);
    document.addEventListener('input', function (e) {
        if (e.target && e.target.id === 'custom_selling_price') render();
    });
    if (document.readyState !== 'loading') render();
})();
</script>
@endif
