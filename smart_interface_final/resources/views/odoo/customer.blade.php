<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Odoo - {{ $username }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .info-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

@if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success mb-0">{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger mb-0">{{ session('error') }}</div>
    </div>
@endif

@if ($notFound)
    <div class="container mb-4 mt-4">
        <div class="card info-card text-center p-4">
            <div class="card-body">
                <h5 class="card-title text-danger mb-3">Customer Not Found</h5>
                <p class="text-muted mb-4">Username: <strong>{{ $username }}</strong></p>
                <form action="{{ route('odoo.customer.create', $username) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-lg">Create User</button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="container mb-4 mt-4">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card info-card text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-primary">1 Bill ID</h5>
                        <div class="card-text fs-3 fw-bold">{{ $oneBill['consumer_number'] ?? ($customer['consumer_number'] ?? 'N/A') }}</div>
                        <button class="btn btn-success btn-sm mt-2" disabled>Active</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card info-card text-center p-3">
                    <div class="card-body">
                        <h5 class="card-title text-danger">Pending Amount</h5>
                        <div class="card-text fs-3 fw-bold">₨ {{ number_format($pendingAmount) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Days</th>
                    <th>Create Date</th>
                    <th>Due Date</th>
                    <th>Pay Date</th>
                    <th>Create by</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $index => $invoice)
                    @php
                        $isPaid = ($invoice['status'] ?? '') === 'paid' || ($invoice['bill_status'] ?? '') === 'P';
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $invoice['name'] ?? $username }}</td>
                        <td>{{ $invoice['amount'] ?? 0 }}</td>
                        <td>{{ $invoice['days'] ?? '-' }}</td>
                        <td>{{ $invoice['create_date'] ?? '-' }}</td>
                        <td>{{ $invoice['due_date'] ?? '-' }}</td>
                        <td>{{ !empty($invoice['pay_date']) && $invoice['pay_date'] !== false ? $invoice['pay_date'] : '' }}</td>
                        <td>{{ $invoice['created_by'] ?? '-' }}</td>
                        <td>
                            @if ($isPaid)
                                <button type="button" class="btn btn-sm btn-outline-secondary">Paid</button>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-secondary">Non Paid</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No invoices found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif

</body>
</html>
