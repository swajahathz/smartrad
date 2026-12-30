@extends('layouts.custom-master')

@php
    $bg = $domainSettings['login_bg'] ?? '';
    $btn = $domainSettings['login_button'] ?? '#0a3055';
    $bgUrl = $bg ?: '/build/assets/images/login5-bg.jpg';
    $logoOutside = ($domainSettings['logo_position'] ?? 'outside') === 'outside';
@endphp

@section('styles')
<style>
    .login5-page {
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        font-family: Inter, Roboto, "Segoe UI", sans-serif;
        background: #061525 url('{{ $bgUrl }}') center / cover no-repeat;
    }
    .login5-page::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(6, 21, 37, .18) 0%, rgba(6, 21, 37, .08) 45%, rgba(6, 21, 37, .35) 100%);
        pointer-events: none;
    }
    .login5-logo {
        position: absolute;
        top: 36px;
        left: 48px;
        z-index: 3;
    }
    .login5-logo img {
        max-height: 72px;
        width: auto;
    }
    .login5-wrap {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 90px 7vw 40px;
        position: relative;
        z-index: 2;
    }
    .login5-card {
        width: 400px;
        max-width: 100%;
        background: rgba(232, 236, 240, 0.48);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-radius: 28px;
        padding: 38px 34px 32px;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.38);
    }
    .login5-hello {
        margin: 0 0 4px;
        color: rgba(255, 255, 255, 0.82);
        font-size: 15px;
        font-weight: 500;
    }
    .login5-title {
        margin: 0 0 26px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.15;
    }
    .login5-label {
        display: block;
        margin-bottom: 8px;
        color: #3d4a5c;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
    }
    .login5-input {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 10px;
        background: #fff;
        padding: 0 14px;
        font-size: 15px;
        color: #1f2937;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .06);
    }
    .login5-input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(10, 48, 85, .18);
    }
    .login5-check {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 18px 0 22px;
        color: #4b5563;
        font-size: 14px;
    }
    .login5-check input {
        width: 16px;
        height: 16px;
        accent-color: {{ $btn }};
    }
    .login5-btn {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 10px;
        background: {{ $btn }};
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(10, 48, 85, .28);
    }
    .login5-btn:hover {
        filter: brightness(1.08);
        color: #fff;
    }
    .login5-alert {
        margin-bottom: 16px;
        padding: 10px 12px;
        border-radius: 10px;
        font-size: 13px;
    }
    @media (max-width: 767.98px) {
        .login5-logo { top: 18px; left: 18px; }
        .login5-wrap { justify-content: center; padding: 90px 18px 24px; }
        .login5-card { width: 100%; }
        .login5-title { font-size: 26px; }
    }
</style>
@endsection

@section('content')

@section('error-body')
<body class="login5-page">
@endsection

        @if($logoOutside)
            <div class="login5-logo">{!! $domainSettings['logo'] !!}</div>
        @endif
        <div class="login5-wrap">
            <form class="login5-card" action="{{ route('signin_function') }}" method="POST">
                @csrf
                @if(! $logoOutside)
                    <div class="mb-4" style="text-align:center;">{!! $domainSettings['logo'] !!}</div>
                @endif
                <p class="login5-hello">Welcome back!</p>
                <h1 class="login5-title">Manager Portal</h1>

                @if(session('error'))
                    <div class="alert alert-danger login5-alert">{{ session('error') }}</div>
                @endif
                @if(session('message'))
                    <div class="alert alert-success login5-alert">{{ session('message') }}</div>
                @endif

                <div class="mb-3">
                    <label for="signin-username" class="login5-label">USERNAME</label>
                    <input type="text" name="name" class="login5-input" id="signin-username" placeholder="" required>
                </div>
                <div class="mb-1">
                    <label for="signin-password" class="login5-label">PASSWORD</label>
                    <input name="password" type="password" class="login5-input" id="signin-password" placeholder="" required>
                </div>
                <label class="login5-check">
                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                    Stay Connected
                </label>
                <button type="submit" class="login5-btn" id="loginBtn">Login</button>
            </form>
        </div>

@endsection

@section('scripts')
@endsection
