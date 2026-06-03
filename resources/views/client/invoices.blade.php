@extends('layouts.client')

@section('client_content')
<div class="container py-4">
    <h2 class="mb-4">My Invoices & Payments</h2>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white font-weight-bold">
            Active Invoices
        </div>
        <div class="card-body p-0">
            @if($bookings->isEmpty())
                <p class="text-muted p-3 mb-0">No active billing invoices found.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0 align-middle">
                        <thead class="thead-light">
                            <tr>
                                <th>Event Details</th>
                                <th>Total Amount</th>
                                <th>Paid So Far</th>
                                <th>Remaining Balance</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $booking->event_type }} ({{ $booking->booking_date }})</td>
                                <td>₹{{ number_format($booking->total_amount) }}</td>
                                <td class="text-success">₹{{ number_format($booking->advance_paid ?? 0) }}</td>
                                <td class="text-danger font-weight-bold">
    {{-- Force clean financial rendering on screen --}}
    @if(!$booking->advance_paid || $booking->advance_paid == 0)
        ₹{{ number_format($booking->total_amount) }}
    @else
        ₹{{ number_format($booking->total_amount - $booking->advance_paid) }}
    @endif
</td>
                                <td>
                                    @if($booking->payment_status == 'Paid')
                                        <span class="badge badge-success">Paid</span>
                                         <div class="mt-1">

            <span class="badge badge-info">

                Payment Verified

            </span>

        </div>
                                    @elseif($booking->payment_status == 'Partial')
                                        <span class="badge badge-warning text-dark">Partial</span>
                                    @else
                                        <span class="badge badge-danger">Unpaid</span>
                                    @endif
                                    @php $rejected = $booking->payments->where('status', 'Rejected')->first(); @endphp
    @if($rejected)
        <div class="text-danger small mt-1">
            <strong>Rejected:</strong> {{ $rejected->rejection_note }}
        </div>
    @endif
                                </td>
                                <td>
                                    @if($booking->payment_status !== 'Paid')
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#payModal{{ $booking->id }}">
                                            Submit Payment
                                        </button>
                                    @else
                                        <span class="text-success"><i class="fas fa-check-circle"></i> Settled</span>
                                    @endif
                                </td>
                            </tr>

                            <div class="modal fade" id="payModal{{ $booking->id }}" tabindex="-1" role="dialog" aria-labelledby="payModalLabel{{ $booking->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('client.submitPayment', $booking->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="payModalLabel{{ $booking->id }}">Submit Payment Reference</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-info text-center py-2">
                                                    <strong>Official Corporate UPI ID:</strong> <br>
                                                    <code>eventms@ybl</code>
                                                </div>

                                                <div class="form-group">
                                                    <label class="font-weight-bold">Payment Method</label>
                                                    <select name="payment_method" class="form-control" required>
                                                        <option value="UPI">UPI (GPay / PhonePe / Paytm)</option>
                                                        <option value="NetBanking">Net Banking</option>
                                                        <option value="Card">Credit / Debit Card</option>
                                                    </select>
                                                </div>
<div class="form-group">

    <label class="font-weight-bold">

        Amount Transferred (₹)

    </label>

   @php

    // FIRST STAGE → SHOW 60% ADVANCE
    if (($booking->advance_paid ?? 0) == 0) {

        $payableAmount = $booking->advance_required;

        $label = "Advance payment to pay";

    } else {

        // SECOND STAGE → SHOW REMAINING 40%
        $payableAmount =
            $booking->total_amount -
            ($booking->advance_paid ?? 0);

        $label = "Remaining balance to pay";
    }

@endphp

<input type="number"
       step="0.01"
       name="amount"
       class="form-control"

       value="{{ $payableAmount }}"

       min="{{ $payableAmount }}"

       max="{{ $payableAmount }}"

       required>

<small class="form-text text-muted">

    {{ $label }}:

    <strong class="text-danger">

        ₹{{ number_format($payableAmount) }}

    </strong>

</small>

</div>
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Transaction Reference ID / UTR Number</label>
                                                    <input 
    type="text"
    name="transaction_id"
    id="transaction_id{{ $booking->id }}"
    class="form-control"
    placeholder="Enter reference string"
    minlength="12"
    maxlength="22"
    pattern="[A-Za-z0-9]{12,22}"
    title="Transaction ID must be 12 to 22 alphanumeric characters only"
    required
>
<small class="text-muted">
    Only letters and numbers allowed (12–22 characters)
</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success btn-sm">Submit Verification Request</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

<script>

document.addEventListener('DOMContentLoaded', function () {

    const transactionInputs = document.querySelectorAll('input[name="transaction_id"]');

    transactionInputs.forEach(function(input) {

        input.addEventListener('input', function () {

            this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');

        });

    });

});

</script>