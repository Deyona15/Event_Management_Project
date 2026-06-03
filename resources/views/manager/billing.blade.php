@extends('layouts.manager')

@section('manager_content')

<div class="container-fluid py-4">

    <h1 class="h3 mb-4">
        Billing & Payments
    </h1>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Event Billing
        </div>

        <div class="card-body">

            <!-- ADD CASH PAYMENT BUTTON -->

            <div class="mb-3 text-right">

                <button
                    class="btn btn-success"
                    data-toggle="modal"
                    data-target="#cashPaymentModal">

                    + Add Cash Payment

                </button>

            </div>

            <!-- BILLING TABLE -->

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Client</th>
                        <th>Event</th>
                        <th>Total</th>
                        <th>Advance</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($bookings as $booking)

                    <tr>

                        <td>
                            {{ $booking->user->name }}
                        </td>

                        <td>
                            {{ $booking->event_type }}
                        </td>

                        <td>
                            ₹{{ number_format($booking->total_amount) }}
                        </td>

                        <td>
                            ₹{{ number_format($booking->advance_paid ?? 0) }}
                        </td>

                        <td>
                            ₹{{ number_format($booking->remaining_amount ?? 0) }}
                        </td>

                        <td>

                            @if($booking->payment_status == 'Paid')

                                <span class="badge badge-success">
                                    Paid
                                </span>

                            @elseif($booking->payment_status == 'Partial')

                                <span class="badge badge-warning">
                                    Partial
                                </span>

                            @else

                                <span class="badge badge-danger">
                                    Unpaid
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('manager.viewInvoice', $booking->id) }}"
                               class="btn btn-primary btn-sm">

                                View Invoice

                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            <hr>

            <!-- PENDING VERIFICATIONS -->

            <h4 class="mt-4 mb-3">

                Pending Payment Verifications

            </h4>

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Client</th>
                        <th>Event</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($payments as $payment)

                    <tr>

                        <td>
                            {{ $payment->booking->user->name }}
                        </td>

                        <td>
                            {{ $payment->booking->event_type }}
                        </td>

                        <td>
                            ₹{{ number_format($payment->amount) }}
                        </td>

                        <td>
                            {{ $payment->payment_method }}
                        </td>

                        <td>
                            {{ $payment->transaction_id }}
                        </td>

                        <td>

                            <span class="badge badge-warning">

                                {{ $payment->status }}

                            </span>

                        </td>

                       <td>

    <div class="d-flex">

        <!-- APPROVE BUTTON -->

        <form action="{{ route('manager.approvePayment', $payment->id) }}"
              method="POST"
              class="mr-2">

            @csrf

            <button class="btn btn-success btn-sm">

                Approve

            </button>

        </form>

        <!-- REJECT BUTTON -->

        <button type="button"
                class="btn btn-danger btn-sm"
                data-toggle="modal"
                data-target="#rejectModal{{ $payment->id }}">

            Reject

        </button>

    </div>

</td>

                    </tr>

                    <!-- REJECT PAYMENT MODAL -->

<div class="modal fade"
     id="rejectModal{{ $payment->id }}"
     tabindex="-1"
     role="dialog">

    <div class="modal-dialog"
         role="document">

        <div class="modal-content">

            <form action="{{ route('manager.rejectPayment', $payment->id) }}"
                  method="POST">

                @csrf

                <div class="modal-header bg-danger text-white">

                    <h5 class="modal-title">

                        Reject Payment

                    </h5>

                    <button type="button"
                            class="close text-white"
                            data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>

                            Rejection Reason

                        </label>

                        <textarea
                            name="rejection_note"
                            class="form-control"
                            rows="4"
                            required></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="btn btn-danger">

                        Reject Payment

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- CASH PAYMENT MODAL -->

<div class="modal fade"
     id="cashPaymentModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="cashPaymentModalLabel"
     aria-hidden="true">

    <div class="modal-dialog"
         role="document">

        <div class="modal-content">

            <form action="{{ route('manager.cashPayment') }}"
                  method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title"
                        id="cashPaymentModalLabel">

                        Add Cash Payment

                    </h5>

                    <button type="button"
                            class="close"
                            data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <!-- EVENT SELECT -->

                    <div class="form-group">

                        <label>

                            Select Client Event

                        </label>

                        <select name="booking_id"
                                class="form-control"
                                required>

                            <option value="">
                                Select Event
                            </option>

                            @foreach($bookings as $booking)

                                <option value="{{ $booking->id }}">

                                    {{ $booking->user->name }}
                                    -
                                    {{ $booking->event_type }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- CASH AMOUNT -->

                    <div class="form-group">

                        <label>

                            Cash Amount Received

                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        Close

                    </button>

                    <button type="submit"
                            class="btn btn-success">

                        Save Payment

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection