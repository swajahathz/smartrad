@extends('layouts.custom-master')

@php
    $from = $domainSettings['login_gradient_from'] ?? '#1d1052';
    $to = $domainSettings['login_gradient_to'] ?? '#0b061f';
    $logoOutside = ($domainSettings['logo_position'] ?? 'in_card') === 'outside';
@endphp

@section('styles')
@endsection

@section('content')

@section('error-body')
<body>
@endsection

<div class="page error-bg" style="background: linear-gradient(180deg, {{ $from }} 0%, {{ $to }} 100%); min-height:100vh;">
    <div class="error-page">
        <div class="container">
            <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
                    <form action="{{ route('signin_function') }}" method="POST">
                    @csrf
                        @if($logoOutside)
                            <div class="mb-4" style="text-align:center;">{!! $domainSettings['logo'] !!}</div>
                        @endif
                        <div class="card custom-card" style="background:#fff; border:1px solid #e1e1e1;">
                            <div class="card-body p-5">
                                @if(! $logoOutside)
                                    <div class="mb-4" style="text-align:center;">{!! $domainSettings['logo'] !!}</div>
                                @endif
                                @include('radius.auth.templates._form')
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
        <script src="{{asset('build/assets/show-password.js')}}"></script>
@endsection
