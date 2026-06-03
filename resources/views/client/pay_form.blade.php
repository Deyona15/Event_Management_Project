@extends('layouts.client')

@section('client_content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white font-weight-bold">
                    <i class="fas fa-university"></i> Submit Bank Reference
                </div>
                <div class="card-body">
                    <div class="alert alert-info text-center py-2">
                        <strong>Official Corporate UPI ID:</strong> <br>
                        <code>eventms@ybl</code>
                    </div>

                    <div class="mb-4 bg-light p-3 rounded border">
                        <span class="text-muted d-block small text-uppercase">Invoice Breakdown</span>
                        <div class="d-flex justify-content-between my-1">
                            <span>Total Event Cost:</span> 
                            <strong>₹{{ number_format($booking->total_amount) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between my-1 text-primary">
                            <span>Required Advance (60%):</span> 
                            <strong>₹{{ number_format($booking->advance_required) }}</strong>
                        </div>
                    </div>

                    <form action="{{ route('client.submitPayment', $booking->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="UPI">UPI (GPay / PhonePe / Paytm)</option>
                                <option value="NetBanking">Net Banking / IMPS</option>
                                <option value="Card">Credit / Debit Card</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">Amount Transferred (₹)</label>
                            <input type="number" name="amount" class="form-control" 
                                   value="{{ $booking->advance_required }}" 
                                   max="{{ $booking->remaining_amount > 0 ? $booking->remaining_amount : $booking->total_amount }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">UTR / Transaction Reference Number</label>
                            <input type="text" name="transaction_id" class="form-control" placeholder="Enter reference string" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('client.invoices') }}" class="btn btn-secondary btn-sm">Back</a>
                            <button type="submit" class="btn btn-success btn-sm px-3">Submit Advice</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection