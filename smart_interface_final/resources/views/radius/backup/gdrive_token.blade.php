@extends('layouts.master')

@section('styles')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Google Token</h1>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Copy this URL and paste it on the Backup page</div>
                </div>
                <div class="card-body">
                    @if ($error)
                        <div class="alert alert-danger">{{ $error }}</div>
                    @endif

                    @if ($googleUrl)
                        <label class="form-label">Browser URL</label>
                        <textarea id="googleUrlBox" class="form-control mb-3" rows="4" readonly>{{ $googleUrl }}</textarea>
                        <button type="button" class="btn btn-primary btn-sm" onclick="copyGoogleUrl()">Copy URL</button>
                        <a href="{{ url('backup') }}" class="btn btn-success btn-sm">Go to Backup page</a>
                        <p class="text-muted mt-3 mb-0 fs-13">In the first tab (Backup page), paste this URL and click <strong>Confirm</strong>.</p>
                    @else
                        <div class="alert alert-warning">Token URL was not found. Try Google Login again.</div>
                        <a href="{{ url('backup') }}" class="btn btn-primary btn-sm">Back</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function copyGoogleUrl() {
    const box = document.getElementById('googleUrlBox');
    box.select();
    box.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(box.value);
}
</script>
@endsection
