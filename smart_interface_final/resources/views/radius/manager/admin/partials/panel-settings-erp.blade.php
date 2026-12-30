@php
    $section = $section ?? '';
    $erpRoles = [3 => 'Franchise', 4 => 'Dealer', 5 => 'Sub Dealer', 6 => 'Junior Dealer'];
@endphp

@if ($section === 'nav')
    <a class="nav-link" data-bs-toggle="tab" role="tab" aria-current="page" href="#smarterpapi"
        aria-selected="false"><i class="ri-links-line me-2 align-middle d-inline-block"></i>SmartERP API</a>
@elseif ($section === 'content')
    <div class="tab-pane text-muted" id="smarterpapi" role="tabpanel" style="padding:5px;">
        <div class="mb-4">
            <h6 class="mb-1 fw-semibold text-dark">SmartERP API</h6>
            <p class="small text-muted mb-0">Connection with SmartERP (SmartBill).</p>
        </div>

        <div class="card border mb-4">
            <div class="card-body">
                <h6 class="fw-semibold text-dark mb-1">Online Topup (franchises / dealers)</h6>
                <p class="small text-muted mb-3">
                    A franchise / dealer enters an amount on their Online Topup page to request a topup. A draft invoice is created in SmartERP,
                    the payment gateways show its amount, and the topup arrives automatically as soon as it is paid.
                    Copy the URL and key from SmartBill &rarr; Network &rarr; API Configuration &rarr; Topup.
                </p>
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label small mb-1">SmartERP topup invoices URL</label>
                        <input type="url" class="form-control" id="erpTopupUrl" placeholder="https://billing.example.com/api/network/v1/topup-invoices">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small mb-1">API key</label>
                        <input type="text" class="form-control" id="erpTopupKey" autocomplete="off" placeholder="ntk_...">
                    </div>
                </div>

                <div class="mt-3">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="erpTopupEnabled" checked>
                        <label class="form-check-label fw-semibold text-dark" for="erpTopupEnabled">Enabled</label>
                    </div>
                    <label class="form-label small mb-1">Enable Online Topup for these roles</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($erpRoles as $roleId => $roleName)
                            <div class="form-check">
                                <input class="form-check-input erp-topup-role" type="checkbox" value="{{ $roleId }}" id="erpTopupRole{{ $roleId }}" checked>
                                <label class="form-check-label" for="erpTopupRole{{ $roleId }}">{{ $roleName }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex gap-2 align-items-center mt-3">
                    <button type="button" class="btn btn-primary btn-sm" id="erpTopupSaveBtn">Save</button>
                    <span class="small text-muted" id="erpTopupState"></span>
                </div>
            </div>
        </div>
    </div>
@elseif ($section === 'script')
    <script>
        (function () {
            var roleNames = { 3: 'Franchise', 4: 'Dealer', 5: 'Sub Dealer', 6: 'Junior Dealer' };

            function erpTopupHeaders() {
                return { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' };
            }

            function loadErpTopup() {
                $.ajax({
                    url: baseUrl + '/erp-topup/settings',
                    type: 'GET',
                    headers: erpTopupHeaders(),
                    success: function (res) {
                        var d = (res && res.data) || {};
                        var roles = (d.roles || [3, 4, 5, 6]).map(Number);
                        $('#erpTopupUrl').val(d.api_url || '');
                        $('#erpTopupKey').val('').attr('placeholder', d.has_key ? 'Saved - leave blank to keep' : 'ntk_...');
                        $('#erpTopupEnabled').prop('checked', d.api_url ? !!d.is_enabled : true);
                        $('.erp-topup-role').each(function () {
                            $(this).prop('checked', roles.indexOf(Number(this.value)) !== -1);
                        });
                        var state = 'Not set up';
                        if (d.api_url) {
                            state = d.is_enabled
                                ? 'Connected (enabled for: ' + (roles.map(function (r) { return roleNames[r]; }).join(', ') || 'no role') + ')'
                                : 'Saved (disabled)';
                        }
                        $('#erpTopupState').text(state);
                    }
                });
            }

            $('a[data-bs-toggle="tab"][href="#smarterpapi"]').on('shown.bs.tab', loadErpTopup);

            $('#erpTopupSaveBtn').on('click', function () {
                var roles = $('.erp-topup-role:checked').map(function () { return this.value; }).get();
                var $btn = $(this).prop('disabled', true);
                $.ajax({
                    url: baseUrl + '/erp-topup/settings',
                    type: 'POST',
                    headers: erpTopupHeaders(),
                    data: {
                        api_url: ($('#erpTopupUrl').val() || '').trim(),
                        api_key: ($('#erpTopupKey').val() || '').trim(),
                        is_enabled: $('#erpTopupEnabled').is(':checked') ? 1 : 0,
                        roles: roles.length ? roles : [''],
                    },
                    success: function (res) {
                        showToast(res.status == 1 ? 'bg-success' : 'bg-danger', 'SmartERP API', res.message || 'Saved.');
                        loadErpTopup();
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Could not save.';
                        showToast('bg-danger', 'SmartERP API', msg);
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });
        })();
    </script>
@endif
