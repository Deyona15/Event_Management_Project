@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2>Reports Dashboard</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Total Bookings</h5>
                <h3>{{ $totalBookings }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Total Revenue</h5>
                <h3>${{ number_format($totalRevenue, 2) }}</h3>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.reports') }}" class="my-4">
        <div class="row">
            <div class="col-md-4">
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-4">
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <div class="card mt-4">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Venue</th>
                    <th>Manager</th>
                    <th>Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_date }}</td>
                    <td>{{ $booking->user->name ?? 'N/A' }}</td>
                    <td>{{ $booking->venue->name ?? 'N/A' }}</td>
                    <td>{{ $booking->manager->name ?? 'Unassigned' }}</td>
                    <td>${{ number_format($booking->advance_paid, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection