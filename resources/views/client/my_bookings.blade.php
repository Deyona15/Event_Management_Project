@extends('layouts.client')

@section('client_content')
<div class="container-fluid">
    <h3 class="h3 mb-4 text-gray-800">My Event History</h3>
    
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Event Type</th>
                            <th>Date</th>
                            <th> Venue Status</th>
                            <th>Action / Schedule</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->event_type }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}</td>
                            <td>
                                <span class="badge {{ $booking->status == 'Scheduled' ? 'badge-success' : 'badge-info' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td>
                                
    @if(
    $booking->manager_status == 'accepted'
    && $booking->quotation_status != 'Accepted'
)

    <a href="{{ route('client.planning', $booking->id) }}" 
       class="btn btn-sm btn-primary">
        Continue Planning
    </a>

@elseif($booking->quotation_status == 'Accepted')

    <span class="badge badge-success p-2">
        Planning Locked
    </span>

    @elseif($booking->status == 'Scheduled')
        <small>
            <strong>Decor:</strong> {{ \Carbon\Carbon::parse($booking->decor_setup_time)->format('h:i A') }}<br>
            <strong>DJ:</strong> {{ \Carbon\Carbon::parse($booking->dj_start_time)->format('h:i A') }}
        </small>

    @else
        <span class="text-muted small">Waiting for Manager</span>
    @endif
</>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No bookings found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection