@php
    $hrm_perm_ot = Session::get('hrm_perm');
@endphp
@if (is_null($hrm_perm_ot) || ($hrm_perm_ot['perm_topup_inv'] ?? 0) == 1)
{{-- Shown only when the admin turned online topup on for this role (SmartERP API setting). --}}
<li class="slide d-none erp-topup-link">
    <a href="{{ url('online-topup') }}" class="side-menu__item">
        <i class="bx bx-credit-card side-menu__icon"></i>
        <span class="side-menu__label">Online Topup</span>
    </a>
</li>
<script>
(function () {
    var key = 'erpTopupOn_' + @json((string) Session::get('user_id'));
    function toggle(on) {
        document.querySelectorAll('.erp-topup-link').forEach(function (el) { el.classList.toggle('d-none', !on); });
    }
    function cached() { try { return sessionStorage.getItem(key) === '1'; } catch (e) { return false; } }

    toggle(cached());
    document.addEventListener('DOMContentLoaded', function () {
        toggle(cached());
        fetch(@json(config('app.api_base_url').'/erp-topup/status'), {
            headers: { 'Authorization': 'Bearer ' + @json((string) Session::get('token')), 'Accept': 'application/json' }
        }).then(function (r) { return r.ok ? r.json() : null; }).then(function (res) {
            if (!res) { return; }
            try { sessionStorage.setItem(key, res.enabled ? '1' : '0'); } catch (e) {}
            toggle(!!res.enabled);
        }).catch(function () {});
    });
})();
</script>
@endif
