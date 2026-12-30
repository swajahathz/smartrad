@extends('layouts.master')

@section('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <style>
            #subscriber_map_wrap {
                height: 75vh;
                min-height: 420px;
                width: 100%;
                border-radius: 6px;
                overflow: hidden;
                position: relative;
                z-index: 1;
            }
            #subscriber_map {
                height: 100%;
                width: 100%;
            }
            .leaflet-container img.leaflet-tile {
                max-width: none !important;
                max-height: none !important;
            }
            .map-legend-dot {
                display: inline-block;
                width: 12px;
                height: 12px;
                border-radius: 50%;
                margin-right: 6px;
                vertical-align: middle;
            }
            .leaflet-tooltip.subscriber-map-tooltip {
                padding: 8px 10px;
                font-size: 12px;
                line-height: 1.4;
                border-radius: 6px;
                pointer-events: auto;
            }
            .subscriber-map-tooltip .subscriber-map-profile-link {
                color: #0d6efd;
                text-decoration: underline;
                font-weight: 600;
                cursor: pointer;
            }
            .leaflet-interactive {
                cursor: pointer;
            }
        </style>
@endsection

@section('content')
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="dangerToast" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
        <div id="backToast" class="toast-header bg-danger text-white">
           <strong class="me-auto header">Ynex</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Your toast message here.
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">SUBSCRIBER MAP</h1>
        <div class="ms-md-1 ms-0 d-flex align-items-center gap-2">
            <button type="button" class="btn btn-primary btn-sm" id="map_refresh_btn">
                <i class="ri-refresh-line me-1"></i> Refresh
            </button>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Analytics</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Map</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-xxl-3 col-lg-3 col-md-6 mb-3">
            <div class="card custom-card mb-0">
                <div class="card-body py-3">
                    <p class="text-muted mb-1">Total With Location</p>
                    <h4 class="fw-semibold mb-0" id="map_total_count">0</h4>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-lg-3 col-md-6 mb-3">
            <div class="card custom-card mb-0">
                <div class="card-body py-3">
                    <p class="text-muted mb-1">Online</p>
                    <h4 class="fw-semibold mb-0 text-success" id="map_online_count">0</h4>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-lg-3 col-md-6 mb-3">
            <div class="card custom-card mb-0">
                <div class="card-body py-3">
                    <p class="text-muted mb-1">Offline</p>
                    <h4 class="fw-semibold mb-0 text-danger" id="map_offline_count">0</h4>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-lg-3 col-md-6 mb-3">
            <div class="card custom-card mb-0">
                <div class="card-body py-3">
                    <p class="text-muted mb-2">Legend</p>
                    <div><span class="map-legend-dot" style="background:#28a745;"></span> Online</div>
                    <div><span class="map-legend-dot" style="background:#dc3545;"></span> Offline</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-body p-2">
            <div id="subscriber_map_wrap">
                <div id="subscriber_map"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            window.subscriberMapConfig = {
                token: @json($token),
                baseUrl: @json(config('app.api_base_url'))
            };
        </script>
        <script src="{{ asset('js/subscriber_map.js?v=1.0.0.6') }}"></script>
        <script src="{{ asset('js/function/toast.js') }}"></script>
@endsection
