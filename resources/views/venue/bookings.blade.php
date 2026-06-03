@extends('layouts.venue_owner')

@section('owner_content')
<div class="container-fluid px-4">
    <h3 class="mt-4 mb-4 font-weight-bold">New Booking Requests</h3>
    
    <div class="table-responsive bg-white p-4 shadow-sm rounded-lg border">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Event Date</th>
                    <th>Time Slot</th> <th>Customer</th>
                    <th>Venue</th>
                    <th>Event Type</th> 
                    <th>Guests</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td class="font-weight-bold">{{ date('d M, Y', strtotime($booking->booking_date)) }}</td>
                    
                    <td>
                        @php $slot = strtolower($booking->event_time_slot); @endphp
                        @if($slot == 'morning')
                            <span class="badge bg-warning text-dark"><i class="fas fa-sun me-1"></i> Morning</span>
                        @elseif($slot == 'afternoon')
                            <span class="badge bg-info text-white"><i class="fas fa-cloud-sun me-1"></i> Afternoon</span>
                        @elseif($slot == 'evening')
                            <span class="badge bg-dark text-white"><i class="fas fa-moon me-1"></i> Evening</span>
                        @else
                            <span class="badge bg-secondary text-white">Not Specified</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex flex-column">
                            <span>{{ $booking->user?->name ?? 'Unknown Client' }}</span>
                            <small class="text-muted">{{ $booking->user?->email ?? 'No Email' }}</small>
                        </div>
                    </td>
                    <td>{{ $booking->venue->name }}</td>
                    
                    <td>
                        <span class="text-dark font-weight-bold">
                            {{ $booking->event_type ?: 'N/A' }}
                        </span>
                    </td>

                    <td>{{ $booking->guest_count }}</td>
                    <td class="text-primary font-weight-bold">₹{{ number_format($booking->total_amount) }}</td>
                    
                    <td>
                        @php $status = strtolower($booking->status); @endphp
                        @if($status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($status == 'approved' || $status == 'confirmed')
                            <span class="badge bg-success">Approved</span>
                        @elseif($status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-secondary">{{ $booking->status }}</span>
                        @endif
                    </td>

                    <td>
                        @if(strtolower($booking->status) == 'pending')
                        <div class="d-flex">
                            {{-- Approve Form --}}
                            <form action="{{ route('venue.bookings.approve', $booking->id) }}" method="POST" class="me-2">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success px-3">Approve</button>
                            </form>
                            
                            {{-- Reject Form --}}
                            <form action="{{ route('venue.bookings.reject', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this booking?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3">Reject</button>
                            </form>
                        </div>
                        @else
                            <span class="text-muted small">Processed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>
                        No new booking requests at the moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection