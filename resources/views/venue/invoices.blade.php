@extends('layouts.venue_owner')

@section('owner_content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4">
        <h2>Invoices & Revenue</h2>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Earned</h5>
                    <h3>₹{{ number_format($invoices->where('status', 'paid')->sum('amount'), 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pending Settlements</h5>
                    <h3>₹{{ number_format($invoices->where('status', 'pending')->sum('amount'), 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-3">
        <div class="card-header">
            <i class="fas fa-file-invoice me-1"></i> Settlement History
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Invoice ID</th>
                        <th>Event Name</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td><strong>#INV-{{ $invoice->id }}</strong></td>
                        <td>{{ $invoice->booking->event_type ?? 'N/A' }}</td>
                        <td>₹{{ number_format($invoice->amount, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</td>
                        <td>
                            @if($invoice->status == 'paid')
                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Paid</span>
                            @else
                                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($invoice->status == 'pending')
                                <form action="{{ route('venue.invoices.markAsPaid', $invoice->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Mark this invoice as paid?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Mark as Paid
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small"><em>Settled</em></span>
                            @endif
                            
                           
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No invoices found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection