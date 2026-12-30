@if ((int) session('can_create_junior') === 1)
<li class="slide__category"><span class="category-name">Managers info</span></li>
<li class="slide has-sub">
    <a href="javascript:void(0);" class="side-menu__item">
        <i class="bx bx bxs-user-detail side-menu__icon"></i>
        <span class="side-menu__label">Manager</span>
        <i class="fe fe-chevron-right side-menu__angle"></i>
    </a>
    <ul class="slide-menu child1">
        <li class="slide side-menu__label1">
            <a href="javascript:void(0);">Pages</a>
        </li>
        <li class="slide">
            <a href="{{ url('manager') }}" class="side-menu__item">Junior Dealer List</a>
        </li>
        <li class="slide">
            <a href="{{ url('manager/add') }}" class="side-menu__item">Add</a>
        </li>
    </ul>
</li>
@endif
