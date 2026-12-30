@extends('layouts.custom-master')

@php
    $from = $domainSettings['login_gradient_from'] ?? '#f70301';
    $to = $domainSettings['login_gradient_to'] ?? '#3a3a3a';
    $logoOutside = ($domainSettings['logo_position'] ?? 'in_card') === 'outside';
@endphp

@section('styles')
@endsection

@section('content')

@section('error-body')
<body style="background: linear-gradient(4deg, {{ $from }} 0%, {{ $to }} 100%);">
@endsection

        <div class="container">
            <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
                    <form action="{{ route('signin_function') }}" method="POST">
                    @csrf
                        @if($logoOutside)
                            <div class="mb-4" style="text-align:center;">{!! $domainSettings['logo'] !!}</div>
                        @endif
                        <div class="card custom-card">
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

@endsection

@section('scripts')
        <script src="{{asset('build/assets/show-password.js')}}"></script>
@endsection
