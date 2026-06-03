@extends('layouts.client')

@section('client_content')

<div class="container py-4">

    <h2 class="mb-4">
        My Contracts
    </h2>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($bookings as $booking)

                    <tr>

                        <td>
                            {{ $booking->event_type }}
                        </td>

                        <td>
                            {{ $booking->booking_date }}
                        </td>

                        <td>

                            <span class="badge bg-success">

                                Contract Sent

                            </span>

                        </td>

                        <td>

                            <a href="{{ route('client.viewContract', $booking->id) }}"
                               class="btn btn-primary btn-sm">

                                View Contract

                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection