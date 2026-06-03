@extends('layouts.staff')

@section('staff_content')
<div class="container py-4">
    <div class="card shadow border-0">
        <div class="card-header bg-white font-weight-bold py-3">
            <h5 class="mb-0">Staff Operational Panel - My Tasks</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->event_type }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        Venue: {{ $booking->venue->name ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>
                                    @if(Auth::id() == $booking->staff1_id)
                                        {{ $booking->supervisor_task ?? 'General Supervision' }}
                                    @else
                                        {{ $booking->support_staff_task ?? 'Event Support Operations' }}
                                    @endif
                                    <br>
                                    <small class="text-xs text-secondary">Date: {{ $booking->booking_date }}</small>
                                </td>

                                <td>
                                    @php
                                        $status = Auth::id() == $booking->staff1_id 
                                            ? ($booking->staff1_status ?? 'Pending') 
                                            : ($booking->staff2_status ?? 'Pending');
                                    @endphp

                                    @if($status == 'Completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($status == 'In Progress')
                                        <span class="badge bg-info text-white">In Progress</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ url('/staff/execution/' . $booking->id) }}" class="btn btn-primary btn-sm">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No tasks assigned.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection