@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <span class="avatar avatar-rounded avatar-lg" style="width:5rem;height:5rem;">
                            <img src="{{ asset('build/assets/images/user.jpg') }}" alt="">
                        </span>
                    </div>
                    <h4 class="fw-semibold mb-1">
                        {{ ucfirst($manager['firstname'] ?? '') }} {{ ucfirst($manager['lastname'] ?? '') }}
                    </h4>
                    <p class="text-muted mb-3">{{ $manager['managername'] ?? '' }}</p>
                    <div class="alert alert-warning d-inline-block mb-0" role="alert">
                        <strong>Approval required from admin</strong>
                        <div class="small mt-1">This dealer / sub-dealer account is pending admin approval. Profile will open after approval.</div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-primary btn-sm">Go Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
