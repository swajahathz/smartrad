@once
<style>
.analytics-icons-slide {
    padding: 0 0.75rem;
    list-style: none;
}
.analytics-icons-grid {
    display: flex;
    align-items: stretch;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.35rem 0.15rem;
}
.analytics-icon-item {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1;
    min-width: 2.85rem;
    height: 2.85rem;
    border-radius: 0.55rem;
    color: #fff;
    text-decoration: none;
    background: rgb(255 255 255 / 8%);
    border: 1px solid rgb(12 12 12 / 24%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 2px 6px rgba(0, 0, 0, 0.18);
    transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
}
.analytics-icon-item .side-menu__icon {
    margin: 0;
    font-size: 1.4rem;
    line-height: 1;
    color: #fff;
}
.analytics-icon-item:hover {
    background: rgba(255, 255, 255, 0.24);
    border-color: rgba(255, 255, 255, 0.38);
    transform: translateY(-1px);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16), 0 4px 10px rgba(0, 0, 0, 0.22);
}
.analytics-icon-item.active {
    border-color: rgba(255, 255, 255, 0.45);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 0 2px rgba(255, 255, 255, 0.12);
}
.analytics-icon-item .analytics-icon-tooltip {
    position: absolute;
    left: 50%;
    bottom: calc(100% + 6px);
    transform: translateX(-50%);
    padding: 0.25rem 0.55rem;
    background: rgba(15, 15, 30, 0.95);
    color: #fff;
    font-size: 0.68rem;
    font-weight: 500;
    white-space: nowrap;
    border-radius: 0.35rem;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.15s ease, visibility 0.15s ease;
    z-index: 10;
}
.analytics-icon-item .analytics-icon-tooltip::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: 5px solid transparent;
    border-top-color: rgba(15, 15, 30, 0.95);
}
.analytics-icon-item:hover .analytics-icon-tooltip {
    opacity: 1;
    visibility: visible;
}
</style>
@endonce

@php
    $showMap = $showMap ?? true;
    $labels = array_merge([
        'realtime' => 'Realtime',
        'map' => 'Map',
        'bugs' => 'Bug Logs',
    ], $labels ?? []);
@endphp

<li class="slide analytics-icons-slide">
    <div class="analytics-icons-grid">
        <a href="{{ url('subscriber/online') }}" class="analytics-icon-item side-menu__item">
            <i class="bx bx-world bx-flashing side-menu__icon"></i>
            <span class="analytics-icon-tooltip">{{ $labels['realtime'] }}</span>
        </a>
        @if ($showMap)
        <a href="{{ url('subscriber/map') }}" class="analytics-icon-item side-menu__item">
            <i class="bx bx-map side-menu__icon"></i>
            <span class="analytics-icon-tooltip">{{ $labels['map'] }}</span>
        </a>
        @endif
        <a href="{{ url('buglogs') }}" class="analytics-icon-item side-menu__item">
            <i class="bx bx-bug side-menu__icon"></i>
            <span class="analytics-icon-tooltip">{{ $labels['bugs'] }}</span>
        </a>
    </div>
</li>
