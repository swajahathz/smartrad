@extends('layouts.custom-master')

@php
    $from = $domainSettings['login_gradient_from'] ?? '#f70301';
    $to = $domainSettings['login_gradient_to'] ?? '#3a3a3a';
    $bg = $domainSettings['login_bg'] ?? '';
    $leftBg = $bg
        ? "url('".e($bg)."') center/cover no-repeat"
        : "linear-gradient(160deg, {$from} 0%, {$to} 100%)";
    $logoOutside = ($domainSettings['logo_position'] ?? 'in_card') === 'outside';
@endphp

@section('styles')
@endsection

@section('content')

@section('error-body')
<body style="margin:0; min-height:100vh;">
@endsection

        <div class="container-fluid p-0" style="min-height:100vh;">
            <div class="row g-0" style="min-height:100vh;">
                <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center" style="background: {!! $leftBg !!}; position:relative;">
                    <div style="position:absolute; inset:0; background:rgba(0,0,0,.35);"></div>
                    <div class="text-center px-5" style="position:relative; z-index:1;">
                        @if($logoOutside)
                            <div class="mb-4">{!! $domainSettings['logo'] !!}</div>
                        @endif
                        <p class="text-white mb-0" style="opacity:.85;">{{ $domainSettings['title'] ?? '' }}</p>
                    </div>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center" style="background:#fff; min-height:100vh;">
                    <div class="w-100 px-4" style="max-width:420px;">
                        @if($logoOutside)
                            <div class="d-lg-none mb-4" style="text-align:center;">{!! $domainSettings['logo'] !!}</div>
                        @else
                            <div class="mb-4" style="text-align:center;">{!! $domainSettings['logo'] !!}</div>
                        @endif
                        <h5 class="fw-semibold mb-4">Sign In</h5>
                        <form action="{{ route('signin_function') }}" method="POST">
                            @csrf
                            @include('radius.auth.templates._form')
                        </form>
                    </div>
                </div>
            </div>
        </div>

@endsection

@section('scripts')
        <script src="{{asset('build/assets/show-password.js')}}"></script>
@endsection
