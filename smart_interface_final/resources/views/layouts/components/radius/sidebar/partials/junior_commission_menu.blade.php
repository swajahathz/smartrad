@if ((int) session('can_create_junior') === 1)
<li class="slide">
    <a href="{{ url('commission') }}" class="side-menu__item">
        <i class="bx bx-dollar-circle side-menu__icon"></i>
        <span class="side-menu__label">Commission</span>
    </a>
</li>
@endif
