@if (str_contains((string) config('app.api_base_url'), 'telcoapi.smartispsolutions.net'))
    <div class="col-xl-4">
        <div class="input-group">
            <input type="text" class="form-control" id="pon_name" placeholder="Type PON Name" value="{{ $subscriber[0]['pon_name'] ?? '' }}">
            <div class="input-group-text">PON Name</div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="input-group">
            <input type="text" class="form-control" id="area_name" placeholder="Type Area Name" value="{{ $subscriber[0]['area_name'] ?? '' }}">
            <div class="input-group-text">Area Name</div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="input-group">
            <input type="text" class="form-control" id="sale_person" placeholder="Type Sale Person" value="{{ $subscriber[0]['sale_person'] ?? '' }}">
            <div class="input-group-text">Sale Person</div>
        </div>
    </div>
@endif
