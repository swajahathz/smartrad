@php
    $btn = $domainSettings['login_button'] ?? '#243c91';
    $showLabels = $showLabels ?? true;
@endphp

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if(session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif

<div class="row gy-3">
    <div class="col-xl-12">
        @if($showLabels)
            <label for="signin-username" class="form-label text-default">Username</label>
        @endif
        <input type="text" name="name" class="form-control form-control-lg" id="signin-username" placeholder="username" required>
    </div>
    <div class="col-xl-12 mb-2">
        @if($showLabels)
            <label for="signin-password" class="form-label text-default d-block">Password</label>
        @endif
        <div class="input-group">
            <input name="password" type="password" class="form-control form-control-lg" id="signin-password" placeholder="password" required>
            <button class="btn btn-light" type="button" onclick="createpassword('signin-password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
        </div>
        <div class="mt-2">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                <label class="form-check-label text-muted fw-normal" for="defaultCheck1">Remember password ?</label>
            </div>
        </div>
    </div>
    <div class="col-xl-12 d-grid mt-2">
        <button type="submit" class="btn btn-lg text-white" id="loginBtn" style="background-color: {{ $btn }}; border-color: {{ $btn }};">Sign In</button>
    </div>
</div>
