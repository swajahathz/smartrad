@extends('layouts.master')

@section('styles')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Domain Theme</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">Superadmin</li>
                    <li class="breadcrumb-item active" aria-current="page">Domain Theme</li>
                </ol>
            </nav>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $isEdit = !empty($edit);
        $addTabActive = $isEdit || $errors->any();
        $currentLogoPosition = old('logo_position');
        if ($currentLogoPosition === null) {
            $currentLogoPosition = \App\Models\RcDomainTheme::resolveLogoPosition((array) ($edit ?? []));
        }
    @endphp

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-2" style="background-color: #edededa6;padding: 10px;">
                            <nav class="nav nav-tabs flex-column nav-style-5" role="tablist">
                                <a class="nav-link {{ $addTabActive ? '' : 'active' }}" data-bs-toggle="tab" role="tab"
                                    href="#domainthemelist" aria-selected="{{ $addTabActive ? 'false' : 'true' }}">
                                    <i class="ri-list-check me-2 align-middle d-inline-block"></i>Domain Themes
                                </a>
                                <a class="nav-link {{ $addTabActive ? 'active' : '' }}" data-bs-toggle="tab" role="tab"
                                    href="#adddomaintheme" aria-selected="{{ $addTabActive ? 'true' : 'false' }}">
                                    <i class="ri-palette-line me-2 align-middle d-inline-block"></i>{{ $isEdit ? 'Edit Domain Theme' : 'Add Domain Theme' }}
                                </a>
                            </nav>
                        </div>
                        <div class="col-xl-10">
                            <div class="tab-content mt-2 mt-xl-0">
                                <div class="tab-pane text-muted {{ $addTabActive ? '' : 'show active' }}" id="domainthemelist" role="tabpanel" style="padding:5px;">
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-nowrap w-100 mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Domain</th>
                                                    <th>Title</th>
                                                    <th>Logo</th>
                                                    <th>API URL</th>
                                                    <th>Login</th>
                                                    <th>Active</th>
                                                    <th style="width: 180px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($themes as $theme)
                                                    <tr>
                                                        <td>{{ $theme->id }}</td>
                                                        <td>{{ $theme->domain }}</td>
                                                        <td>{{ $theme->title }}</td>
                                                        <td>
                                                            @if ($theme->logo_path)
                                                                <img src="{{ \App\Models\RcDomainTheme::publicUrl($theme->logo_path, $theme->api_url ?? null) }}" alt="" style="max-height: 32px; max-width: 120px;">
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td class="text-wrap">{{ $theme->api_url ?: '-' }}</td>
                                                        <td>{{ $theme->login_page ? strtoupper($theme->login_page) : 'Default' }}</td>
                                                        <td>{{ $theme->is_active ? 'Yes' : 'No' }}</td>
                                                        <td>
                                                            <a href="{{ url('domain-theme?edit='.$theme->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                            <form method="post" action="{{ url('domain-theme/delete/'.$theme->id) }}" class="d-inline" onsubmit="return confirm('Remove this domain theme?');">
                                                                <input type="hidden" name="domain" value="{{ $theme->domain }}">
                                                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center text-muted py-3">No domain themes yet. Add one from the next tab.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane text-muted {{ $addTabActive ? 'show active' : '' }}" id="adddomaintheme" role="tabpanel" style="padding:5px;">
                                    <form method="post" action="{{ url('domain-theme') }}" enctype="multipart/form-data">
                                        @if ($isEdit)
                                            <input type="hidden" name="id" value="{{ $edit->id }}">
                                            <input type="hidden" name="previous_domain" value="{{ $edit->domain }}">
                                        @endif
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Domain</label>
                                                <input type="text" name="domain" class="form-control" value="{{ old('domain', $edit?->domain ?? '') }}" placeholder="billing.yourisp.com" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">API URL</label>
                                                <input type="text" name="api_url" class="form-control" value="{{ old('api_url', $edit?->api_url ?? '') }}" placeholder="https://radiusapi.smartispsolutions.net/api">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" class="form-control" value="{{ old('title', $edit?->title ?? '') }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Description</label>
                                                <input type="text" name="description" class="form-control" value="{{ old('description', $edit?->description ?? '') }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Logo</label>
                                                <input type="file" name="logo" class="form-control" accept="image/*">
                                                @if ($isEdit && $edit->logo_path)
                                                    <div class="mt-2"><img src="{{ \App\Models\RcDomainTheme::publicUrl($edit->logo_path, $edit->api_url ?? null) }}" alt="" style="max-height: 48px;"></div>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Logo width (px)</label>
                                                <input type="number" name="logo_width" class="form-control" min="20" max="400" value="{{ old('logo_width', $edit?->logo_width ?? 140) }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Logo background</label>
                                                <input type="text" name="logo_bg" class="form-control" value="{{ old('logo_bg', $edit?->logo_bg ?? '') }}" placeholder="#ffffff (optional)">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Login logo position</label>
                                                <select name="logo_position" class="form-control">
                                                    <option value="in_card" @selected($currentLogoPosition === 'in_card')>Inside login card</option>
                                                    <option value="outside" @selected($currentLogoPosition === 'outside')>Outside card (on login screen)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Favicon</label>
                                                <input type="file" name="fav" class="form-control" accept="image/*">
                                                @if ($isEdit && $edit->fav_path)
                                                    <div class="mt-2"><img src="{{ \App\Models\RcDomainTheme::publicUrl($edit->fav_path, $edit->api_url ?? null) }}" alt="" style="max-height: 32px;"></div>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Primary color</label>
                                                <input type="color" name="primary_color" class="form-control form-control-color" value="{{ old('primary_color', $edit?->primary_color ?? '#243c91') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Sidebar background</label>
                                                <input type="color" name="sidebar_bg" class="form-control form-control-color" value="{{ old('sidebar_bg', $edit?->sidebar_bg ?? '#444444') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Sidebar text</label>
                                                <input type="color" name="sidebar_text" class="form-control form-control-color" value="{{ old('sidebar_text', $edit?->sidebar_text ?? '#b9b9b9') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Menu active color</label>
                                                <input type="color" name="sidebar_active" class="form-control form-control-color" value="{{ old('sidebar_active', $edit?->sidebar_active ?? '#ffffff') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Menu active background</label>
                                                <input type="color" name="sidebar_active_bg" class="form-control form-control-color" value="{{ old('sidebar_active_bg', $edit?->sidebar_active_bg ?? '#243c91') }}">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Card box color</label>
                                                <input type="text" name="card_box" class="form-control" value="{{ old('card_box', $edit?->card_box ?? '') }}" placeholder="#5151511f">
                                            </div>
                                            <div class="col-md-12"><hr class="my-2"><h6 class="fw-semibold mb-3">Login page</h6></div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Login layout</label>
                                                <select name="login_page" class="form-control">
                                                    <option value="" @selected(old('login_page', $edit?->login_page ?? '') === '')>Default (controller)</option>
                                                    <option value="login1" @selected(old('login_page', $edit?->login_page ?? '') === 'login1')>Login 1 — Gradient card</option>
                                                    <option value="login2" @selected(old('login_page', $edit?->login_page ?? '') === 'login2')>Login 2 — Background image</option>
                                                    <option value="login3" @selected(old('login_page', $edit?->login_page ?? '') === 'login3')>Login 3 — Split screen</option>
                                                    <option value="login4" @selected(old('login_page', $edit?->login_page ?? '') === 'login4')>Login 4 — Dark center</option>
                                                    <option value="login5" @selected(old('login_page', $edit?->login_page ?? '') === 'login5')>Login 5 — Glass card + background</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Gradient from</label>
                                                <input type="color" name="login_gradient_from" class="form-control form-control-color" value="{{ old('login_gradient_from', $edit?->login_gradient_from ?? '#f70301') }}">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Gradient to</label>
                                                <input type="color" name="login_gradient_to" class="form-control form-control-color" value="{{ old('login_gradient_to', $edit?->login_gradient_to ?? '#3a3a3a') }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Login background image</label>
                                                <input type="file" name="login_bg" class="form-control" accept="image/*">
                                                @if ($isEdit && $edit->login_bg_path)
                                                    <div class="mt-2"><img src="{{ \App\Models\RcDomainTheme::publicUrl($edit->login_bg_path, $edit->api_url ?? null) }}" alt="" style="max-height: 48px;"></div>
                                                @endif
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Login button color</label>
                                                <input type="color" name="login_button_color" class="form-control form-control-color" value="{{ old('login_button_color', $edit?->login_button_color ?? '#243c91') }}">
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="themeActive" @checked(old('is_active', $edit?->is_active ?? true))>
                                                    <label class="form-check-label" for="themeActive">Active</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Update Theme' : 'Save Theme' }}</button>
                                                @if ($isEdit)
                                                    <a href="{{ url('domain-theme') }}" class="btn btn-light">Cancel</a>
                                                @endif
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
