@extends('layouts.master')

@section('styles')
@endsection

@section('content')

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="dangerToast" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
        <div id="backToast" class="toast-header bg-danger text-white">
            <strong class="me-auto header">Ynex</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">Your toast message here.</div>
    </div>
</div>

<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">CREATE ADMIN</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/manager">Manager List</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Admin</li>
                </ol>
            </nav>
        </div>
    </div>

    <form id="admin_form" autocomplete="off">
    <div class="row">
        <div class="col-xxl-9 col-xl-8">

            <!-- Login -->
            <div class="card custom-card">
                <div class="card-header"><div class="card-title">Login Details</div></div>
                <div class="card-body">
                    <div class="alert-container"></div>
                    <div class="row gy-3">
                        <div class="col-xl-4">
                            <label class="form-label">Managername (login) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-text"><i class="ri-user-line"></i></div>
                                <input type="text" class="form-control" name="name" id="name" placeholder="e.g. admin121" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-text"><i class="ri-lock-line"></i></div>
                                <input type="password" class="form-control" name="password" id="password" placeholder="Minimum 8 characters" autocomplete="new-password" required>
                                <button class="btn btn-light" type="button" id="togglePass"><i class="ri-eye-line"></i></button>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-text"><i class="ri-mail-line"></i></div>
                                <input type="email" class="form-control" name="email" id="email" placeholder="info@company.com" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile -->
            <div class="card custom-card">
                <div class="card-header"><div class="card-title">Owner Profile</div></div>
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-xl-6">
                            <label class="form-label">Firstname <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="firstname" id="firstname" required>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label">Lastname <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="lastname" id="lastname" required>
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Mobile <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-text"><i class="ri-smartphone-line"></i></div>
                                <input type="text" class="form-control" name="mobile" id="mobile" placeholder="03XX XXXXXXX" required>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Whatsapp</label>
                            <div class="input-group">
                                <div class="input-group-text"><i class="ri-whatsapp-line"></i></div>
                                <input type="text" class="form-control" name="phone" id="phone" placeholder="03XX XXXXXXX">
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">ID Card (CNIC)</label>
                            <input type="text" class="form-control" name="cnic" id="cnic" placeholder="XXXXX-XXXXXXX-X">
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" name="company" id="company">
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" id="city">
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Wallet Balance</label>
                            <input type="number" step="0.01" min="0" class="form-control" name="balance" id="balance" value="0">
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" id="address">
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks" rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company / invoice header -->
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">Company Details <span class="fs-11 text-muted fw-normal">(invoice header)</span></div>
                    <button type="button" class="btn btn-sm btn-light" id="copyProfile">Copy from profile</button>
                </div>
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-xl-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" name="com_name" id="com_name">
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label">Company Email</label>
                            <input type="email" class="form-control" name="com_email" id="com_email">
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Company Mobile</label>
                            <input type="text" class="form-control" name="com_mobile" id="com_mobile">
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">Company Phone</label>
                            <input type="text" class="form-control" name="com_phone" id="com_phone">
                        </div>
                        <div class="col-xl-4">
                            <label class="form-label">NTN</label>
                            <input type="text" class="form-control" name="com_ntn" id="com_ntn">
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Company Address</label>
                            <input type="text" class="form-control" name="com_address" id="com_address">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RADIUS server -->
            <div class="card custom-card">
                <div class="card-header"><div class="card-title">RADIUS Server &amp; Settings</div></div>
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-xl-6">
                            <label class="form-label">RADIUS API URL <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" name="api_url" id="api_url" placeholder="http://x.x.x.x" required>
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">API Username</label>
                            <input type="text" class="form-control" name="api_username" id="api_username" autocomplete="off">
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">API Password</label>
                            <input type="text" class="form-control" name="api_password" id="api_password" autocomplete="off">
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">API Token</label>
                            <input type="text" class="form-control" name="api_tokken" id="api_tokken" autocomplete="off">
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">Realtime Graph</label>
                            <select class="form-select" name="realtime_graph_type" id="realtime_graph_type">
                                <option value="meter">Meter</option>
                                <option value="wave">Wave</option>
                                <option value="bar">Bar</option>
                                <option value="spline">Spline</option>
                            </select>
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">Dealer/SubDealer Approval</label>
                            <select class="form-select" name="manager_approval_mode" id="manager_approval_mode">
                                <option value="auto">Auto approve</option>
                                <option value="required">Approval required</option>
                            </select>
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">MAC Lock (default)</label>
                            <select class="form-select" name="mac_lock_default" id="mac_lock_default">
                                <option value="0">Off</option>
                                <option value="1">On</option>
                            </select>
                        </div>
                        <div class="col-xl-3">
                            <label class="form-label">Custom Tax Invoice</label>
                            <select class="form-select" name="custom_tax_invoice" id="custom_tax_invoice">
                                <option value="0">Off</option>
                                <option value="1">On</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permissions -->
            <div class="card custom-card">
                <div class="card-header"><div class="card-title">Permissions</div></div>
                <div class="card-body">
                    <div class="row gy-2" id="perm_list">
                        <div class="text-muted">Loading...</div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-xl-3">
                            <label class="form-label">Add days (max)</label>
                            <input type="number" min="0" max="255" class="form-control" name="add_days_max" id="add_days_max" value="30">
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="/manager" class="btn btn-light">Cancel</a>
                    <button type="submit" id="submitBtn" class="btn btn-primary btn-wave">
                        <i class="bi bi-plus-circle"></i> Create Admin
                    </button>
                    <button class="btn btn-primary-light" id="loadingBtn" style="display:none;" type="button" disabled>
                        <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                        Creating...
                    </button>
                </div>
            </div>
        </div>

        <!-- Live preview -->
        <div class="col-xxl-3 col-xl-4">
            <div class="card custom-card" style="position:sticky;top:80px;">
                <div class="card-header"><div class="card-title">Admin Details</div></div>
                <div class="card-body">
                    <h4 class="fw-bold mb-0"><span data-pv="firstname">Firstname</span> <span data-pv="lastname">Lastname</span></h4>
                    <div class="fw-semibold text-primary mb-3"><i class="ri-user-line me-1"></i><span data-pv="name">Username</span> <span class="badge bg-primary-transparent ms-1">Admin</span></div>
                    <p class="mb-1"><i class="ri-smartphone-line me-2"></i><span data-pv="mobile">03XX XXXXXXX</span></p>
                    <p class="mb-1"><i class="ri-whatsapp-line me-2"></i><span data-pv="phone">-</span></p>
                    <p class="mb-1"><i class="ri-mail-line me-2"></i><span data-pv="email">-</span></p>
                    <p class="mb-1"><i class="ri-file-list-line me-2"></i>CNIC: <span data-pv="cnic">-</span></p>
                    <p class="mb-1"><i class="bi bi-geo-alt me-2"></i><span data-pv="address">-</span></p>
                    <hr>
                    <p class="mb-1"><i class="ri-building-line me-2"></i><span data-pv="com_name">Company</span></p>
                    <p class="mb-1"><i class="ri-server-line me-2"></i><span data-pv="api_url">-</span></p>
                    <p class="mb-1"><i class="ri-wallet-3-line me-2"></i>Balance: <span data-pv="balance">0</span></p>
                    <div class="mt-2">
                        <span class="badge rounded-pill bg-info-transparent">Created On</span>
                        <span class="badge rounded-pill bg-danger-transparent"><i class="bi bi-clock me-1"></i>{{ $currentDateTime }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

<script>
    const encrypt = "{{ $token }}";
    const baseUrl = "{{ config('app.api_base_url') }}";
    const authHeaders = { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' };

    // Live preview
    $('#admin_form').on('input change', 'input, select, textarea', function () {
        const key = this.name;
        const el = $('[data-pv="' + key + '"]');
        if (el.length) {
            el.text($(this).val() || '-');
        }
    });

    $('#togglePass').on('click', function () {
        const p = $('#password');
        p.attr('type', p.attr('type') === 'password' ? 'text' : 'password');
    });

    $('#copyProfile').on('click', function () {
        const name = ($('#company').val() || ($('#firstname').val() + ' ' + $('#lastname').val())).trim();
        $('#com_name').val(name).trigger('change');
        $('#com_email').val($('#email').val());
        $('#com_mobile').val($('#mobile').val());
        $('#com_phone').val($('#phone').val());
        $('#com_address').val($('#address').val());
    });

    // Defaults: RADIUS URL in use + permission list
    $.ajax({
        url: baseUrl + '/superadmin/admin-create/defaults',
        method: 'GET',
        headers: authHeaders,
        success: function (d) {
            if (d.api_url && !$('#api_url').val()) {
                $('#api_url').val(d.api_url).trigger('change');
            }
            $('#add_days_max').val(d.add_days_max ?? 30);
            const html = (d.permissions || []).map(function (p) {
                return `<div class="col-xl-4 col-md-6">
                    <div class="form-check form-switch">
                        <input class="form-check-input perm-switch" type="checkbox" id="${p.key}" data-key="${p.key}" ${p.default ? 'checked' : ''}>
                        <label class="form-check-label" for="${p.key}">${p.label}</label>
                    </div></div>`;
            }).join('');
            $('#perm_list').html(html || '<div class="text-muted">No permissions.</div>');
        },
        error: function () {
            $('#perm_list').html('<div class="text-danger">Could not load defaults.</div>');
        }
    });

    $('#admin_form').on('submit', function (e) {
        e.preventDefault();

        let ok = true;
        $(this).find('[required]').each(function () {
            const empty = String($(this).val() || '').trim() === '';
            $(this).toggleClass('is-invalid', empty);
            if (empty) ok = false;
        });
        if ($('#password').val().length < 8) {
            $('#password').addClass('is-invalid');
            ok = false;
        }
        if (!ok) {
            showAlert('Please fill in all required fields (password min 8 characters).', 'danger');
            return;
        }

        const data = {};
        $(this).serializeArray().forEach(function (f) { data[f.name] = f.value; });
        data.permissions = {};
        $('.perm-switch').each(function () {
            data.permissions[$(this).data('key')] = $(this).is(':checked') ? 1 : 0;
        });

        $('#submitBtn').hide();
        $('#loadingBtn').show();
        $('#admin_form :input').prop('disabled', true);

        $.ajax({
            url: baseUrl + '/superadmin/admin-create',
            method: 'POST',
            headers: authHeaders,
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function (res) {
                if (res.status === 1) {
                    showToast('bg-success', 'Admin Created', res.message);
                    setTimeout(function () { window.location.href = '/manager'; }, 1500);
                    return;
                }
                if (res.status === 3 && res.errors) {
                    $('.is-invalid').removeClass('is-invalid');
                    Object.keys(res.errors).forEach(function (k) {
                        $('[name="' + k + '"]').addClass('is-invalid');
                    });
                    showToast('bg-danger', 'Validation Error!', Object.values(res.errors).flat().join('\n'));
                    return;
                }
                showToast('bg-danger', 'Error', res.message || 'Admin creation failed.');
            },
            error: function (xhr) {
                showToast('bg-danger', 'Error', xhr.responseJSON?.message || 'Something went wrong!');
            },
            complete: function () {
                $('#admin_form :input').prop('disabled', false);
                $('#loadingBtn').hide();
                $('#submitBtn').show();
            }
        });
    });
</script>

<script src="{{ asset('js/function/showalert.js') }}"></script>
<script src="{{ asset('js/function/toast.js') }}"></script>
@endsection
