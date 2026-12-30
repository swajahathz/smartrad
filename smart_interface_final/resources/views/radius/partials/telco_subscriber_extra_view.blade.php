@if (str_contains((string) config('app.api_base_url'), 'telcoapi.smartispsolutions.net'))
    <p class="mb-0" style="font-size:12px;">PON Name: <span>{{ $subscriber[0]['pon_name'] ?? '-' }}</span></p>
    <p class="mb-0" style="font-size:12px;">Area Name: <span>{{ $subscriber[0]['area_name'] ?? '-' }}</span></p>
    <p class="mb-2" style="font-size:12px;">Sale Person: <span>{{ $subscriber[0]['sale_person'] ?? '-' }}</span></p>
@endif
