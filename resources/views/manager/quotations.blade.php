@extends('layouts.manager')

@section('manager_content')

<div class="container-fluid py-4">

    <h1 class="h3 mb-4">Quotations & Contracts</h1>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Generated Quotations
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bookings as $booking)

                    <tr>

                        <td>{{ $booking->user?->name ?? 'N/A' }}</td>

                        <td>{{ $booking->event_type }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                        </td>

                        <td>
                            ₹{{ number_format($booking->total_amount) }}
                        </td>

                        <td>

                            @if($booking->quotation_status == 'Accepted')

                                <span class="badge badge-success">
                                    Accepted
                                </span>

                            @elseif($booking->quotation_status == 'Rejected')

                                <span class="badge badge-danger">
                                    Rejected
                                </span>

                            @else

                                <span class="badge badge-warning">
                                    Sent
                                </span>

                            @endif

                        </td>

                    <td>

    @if($booking->quotation_status == 'Accepted')

        <a href="{{ route('manager.viewContract', $booking->id) }}"
           class="btn btn-success btn-sm">

            View Contract

        </a>

        @if($booking->contract_status != 'Sent')

        <form action="{{ route('manager.sendContract', $booking->id) }}"
              method="POST"
              class="d-inline">

            @csrf

            <button class="btn btn-primary btn-sm">

                Send Contract

            </button>

        </form>

        @else

            <span class="badge bg-success">

                Contract Sent

            </span>

        @endif

    @else

        <a href="{{ route('manager.quotation', $booking->id) }}"
           class="btn btn-primary btn-sm">

            View Quotation

        </a>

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