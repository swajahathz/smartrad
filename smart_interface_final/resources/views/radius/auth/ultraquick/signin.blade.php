@extends('layouts.custom-master')

@section('styles')
<style>
    .uq-login {
        margin: 0;
        min-height: 100vh;
        background: #011C3B;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e8eef6;
    }
    .uq-card {
        width: min(420px, calc(100% - 32px));
        background: #02183a;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 24px 48px -28px rgba(0, 0, 0, 0.7);
        padding: 36px 32px 28px;
    }
    .uq-logo {
        text-align: center;
        margin-bottom: 6px;
    }
    .uq-logo img {
        width: 210px;
        height: auto;
    }
    .uq-sub {
        text-align: center;
        color: #b7c3d6;
        font-size: 14px;
        margin: 0 0 22px;
    }
    .uq-login .form-control {
        height: 48px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: #011428;
        color: #fff;
    }
    .uq-login .form-control::placeholder {
        color: #8ea0b8;
    }
    .uq-login .form-control:focus {
        border-color: #8eb4e8;
        background: #011428;
        color: #fff;
        box-shadow: 0 0 0 3px rgba(142, 180, 232, 0.18);
    }
    .uq-login .input-group .btn {
        border-radius: 0 12px 12px 0;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: #011428;
        color: #d6e2f0;
    }
    .uq-login .form-check-label {
        color: #b7c3d6;
    }
    .uq-login .form-check-input {
        background-color: #011428;
        border-color: rgba(255, 255, 255, 0.25);
    }
    .uq-login .btn-login {
        height: 48px;
        border: 0;
        border-radius: 12px;
        background: #fff;
        color: #011C3B;
        font-weight: 600;
    }
    .uq-login .btn-login:hover,
    .uq-login .btn-login:focus {
        background: #e8eef6;
        color: #011C3B;
    }
</style>
@endsection

@section('error-body')
<body class="uq-login">
@endsection

@section('content')
    <div class="uq-card">
        <div class="uq-logo">{!! $domainSettings['logo'] !!}</div>
        <p class="uq-sub">Sign in to Qrtel</p>

        <form action="{{ route('signin_function') }}" method="POST">
            @csrf

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            <div class="mb-3">
                <input type="text" name="name" class="form-control form-control-lg" id="signin-username" placeholder="Username" required>
            </div>
            <div class="mb-2">
                <div class="input-group">
                    <input name="password" type="password" class="form-control form-control-lg" id="signin-password" placeholder="Password" required>
                    <button class="btn btn-light" type="button" onclick="createpassword('signin-password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                </div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                <label class="form-check-label fw-normal" for="defaultCheck1">Remember password</label>
            </div>
            <button type="submit" class="btn btn-lg btn-primary w-100 btn-login" id="loginBtn">Sign In</button>

            @if(session('error2'))
                <div class="alert alert-danger text-center mt-3 mb-0">{{ session('error2') }} Invalid Attempts.</div>
            @endif
            @if(session('error3'))
                <div class="alert alert-danger text-center mt-3 mb-0">{{ session('error3') }}</div>
            @endif
            @if(request()->cookie('block_start'))
                <div class="alert alert-danger text-center mt-3 mb-0">
                    Too many invalid attempts. Please wait <span id="timer"></span>
                </div>
                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        let blockStart = {{ request()->cookie('block_start') }};
                        let blockDuration = 5 * 60;
                        let now = Math.floor(Date.now() / 1000);
                        let remaining = blockDuration - (now - blockStart);
                        if (remaining <= 0) return;
                        let loginBtn = document.querySelector("#loginBtn");
                        if (loginBtn) loginBtn.disabled = true;
                        let timerEl = document.getElementById("timer");
                        function updateTimer() {
                            if (remaining <= 0) {
                                if (loginBtn) loginBtn.disabled = false;
                                timerEl.innerHTML = "0:00";
                                return;
                            }
                            let minutes = Math.floor(remaining / 60);
                            let seconds = remaining % 60;
                            timerEl.innerHTML = minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
                            remaining--;
                            setTimeout(updateTimer, 1000);
                        }
                        updateTimer();
                    });
                </script>
            @endif
        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('build/assets/show-password.js') }}"></script>
@endsection
