@php
    $hrm_perm_cc = Session::get('hrm_perm');
@endphp
@if (is_null($hrm_perm_cc) || ($hrm_perm_cc['perm_subs_mod'] ?? 0) == 1)
<li class="slide">
    <a href="{{ url('complain-center') }}" class="side-menu__item">
        <i class="bx bx-message-square-dots side-menu__icon"></i>
        <span class="side-menu__label">Complain Center</span>
    </a>
</li>
@endif
