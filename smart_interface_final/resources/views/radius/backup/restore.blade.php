@extends('layouts.master')

@section('styles')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Restore</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">Superadmin</li>
                    <li class="breadcrumb-item active" aria-current="page">Restore</li>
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
    @if (!empty($error))
        <div class="alert alert-danger">{{ $error }}</div>
    @endif

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">SQL Restore</div>
                </div>
                <div class="card-body">
                    <p class="mb-2 fs-13">SQL Database: <strong>{{ $gdrive['database'] ?? '-' }}</strong></p>
                    <p class="text-danger fs-13">This file will restore onto the current SQL database. Existing data will be overwritten.</p>
                    <form method="post" action="{{ url('backup/restore') }}" enctype="multipart/form-data" onsubmit="return confirm('Restore will overwrite the current database. Continue?');">
                        <div class="row align-items-end">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Select backup file (.sql / .sql.gz)</label>
                                <input type="file" name="file" class="form-control" accept=".sql,.gz,.sql.gz" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <button class="btn btn-danger" type="submit">Submit Restore</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Restore History</div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>SQL Database</th>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Message</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td>{{ $log['id'] ?? '' }}</td>
                                        <td>{{ $log['db_name'] ?? '-' }}</td>
                                        <td>{{ $log['file_name'] ?? '-' }}</td>
                                        <td>{{ $log['status'] ?? '' }}</td>
                                        <td>{{ $log['message'] ?? '' }}</td>
                                        <td>{{ $log['created_at'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No restore yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
