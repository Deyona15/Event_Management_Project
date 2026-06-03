@extends('layouts.manager')

@section('manager_content')
<div class="container py-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">Invoice Details</div>
        <div class="card-body">
            <h4>{{ $booking->user?->name ?? 'N/A (User Deleted)' }}</h4>
            <hr>
            
            <h5 class="mt-4 text-warning">Pending Payments (Action Required)</h5>
            <table class="table table-bordered mb-4">
                <thead>
                    <tr><th>Amount</th><th>Method</th><th>ID</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse(($booking->payments ?? collect())->where('status', 'Pending') as $payment)
                    <tr>
                        <td>₹{{ number_format($payment->amount) }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>
                            <form action="{{ url('/manager/payment/approve/' . $payment->id) }}" method="POST" class="d-inline">
                                @csrf <button class="btn btn-sm btn-success">Approve</button>
                            </form>
                            <form action="{{ url('/manager/payment/reject/' . $payment->id) }}" method="POST" class="d-inline">
                                @csrf <button class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No pending payments.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <h5 class="mt-4 text-success">Approved Payments</h5>
            <table class="table table-bordered mb-4">
                <thead>
                    <tr><th>Amount</th><th>Method</th><th>Transaction ID</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse(($booking->payments ?? collect())->where('status', 'Approved') as $payment)
                    <tr>
                        <td>₹{{ number_format($payment->amount) }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td><span class="badge bg-success">Approved</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No approved payments.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#manualPaymentModal">
                + Record Cash/Manual Payment
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="manualPaymentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('manager.record.manual.payment', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Record Manual Payment</h5>
                </div>
                <div class="modal-body">
                    <label>Amount</label>
                    <input type="number" name="amount" placeholder="Enter Amount" required class="form-control">
                    <label class="mt-2">Payment Method</label>
                    <input type="text" name="payment_method" value="Cash" readonly class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection