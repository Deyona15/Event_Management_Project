@extends('layouts.client')

@section('client_content')

<div class="container py-4">

    <h2 class="mb-4">My Quotations</h2>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                   @foreach($bookings as $booking)
<tr>
    <td>{{ $booking->event_type }}</td>
    <td>{{ $booking->booking_date }}</td>
    
    <td>
        ₹{{ number_format($booking->total_amount ?? 0) }}
</td>
    <td>{{ $booking->quotation_status }}</td>
    <td>
                            <a href="{{ route('client.viewQuotation', $booking->id) }}"
                               class="btn btn-primary btn-sm">

                                View

                            </a>

                        @if($booking->quotation_status == 'Sent')

        <form action="{{ route('client.acceptQuotation', $booking->id) }}"
              method="POST"
              class="d-inline">

            @csrf

            <button class="btn btn-success btn-sm">
                Accept
            </button>

        </form>

        <form action="{{ route('client.rejectQuotation', $booking->id) }}"
              method="POST"
              class="d-inline">

            @csrf

            <button class="btn btn-danger btn-sm">
                Reject
            </button>

        </form>

    @elseif($booking->quotation_status == 'Accepted')

        <span class="badge bg-success">
            Accepted
        </span>

    @elseif($booking->quotation_status == 'Rejected')

        <span class="badge bg-danger">
            Rejected
        </span>

    @endif

</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection