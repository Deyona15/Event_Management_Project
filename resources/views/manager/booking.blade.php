@extends('layouts.manager')

@section('manager_content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Planning & Scheduling</h1>
        <p class="mb-0 text-muted">Assign vendors and set timelines for approved events.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-dark d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">Confirmed Event Logistics</h6>
            <span class="badge badge-light">{{ $bookings->where('status', '!=', 'Pending')->count() }} Approved Events</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>Client Details</th>
                            <th>Event Date</th>
                            <th>DJ Assigned</th>
                            <th>Caterer Assigned</th>
                            <th>Decor Assigned</th>
                            <th>Main Staff</th>
                           <th>Support Staff</th>
                            <th>Current Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- We only show events that are NOT pending because those are managed in Client Management --}}
                        @forelse($bookings->where('status', '!=', 'Pending') as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->user->name ?? 'Unknown User' }}</strong><br>
                                <small class="text-primary">{{ $booking->event_type }}</small>
                            </td>
                            <td>
                                <div class="text-dark font-weight-bold">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}
                                </div>
                                <small class="text-muted">{{ $booking->event_time_slot ?? 'No Slot' }}</small>
                            </td>
                            
                            {{-- Vendor Assignment Display --}}
                            <td>
                                <span class="{{ $booking->assigned_dj ? 'text-success' : 'text-danger small' }}">
                                    <i class="fas fa-compact-disc mr-1"></i> 
                                    {{ $booking->assigned_dj ?? 'Waiting Assignment' }}
                                </span>
                            </td>
                            <td>
                                <span class="{{ $booking->assigned_caterer ? 'text-success' : 'text-danger small' }}">
                                    <i class="fas fa-utensils mr-1"></i> 
                                    {{ $booking->assigned_caterer ?? 'Waiting Assignment' }}
                                </span>
                            </td>
                            <td>
                                <span class="{{ $booking->assigned_decorator ? 'text-success' : 'text-danger small' }}">
                                    <i class="fas fa-paint-roller mr-1"></i> 
                                    {{ $booking->assigned_decorator ?? 'Waiting Assignment' }}
                                </span>
                            </td>
                            <td>
    {{ optional($booking->staff1)->name ?? 'Not Assigned' }}
</td>

<td>
    {{ optional($booking->staff2)->name ?? 'Not Assigned' }}
</td>

                           <td>
    @if(
        $booking->assigned_dj &&
        $booking->assigned_caterer &&
        $booking->assigned_decorator
    )
        <span class="badge badge-success px-3 py-2">
            ✅ Planning Completed
        </span>

    @elseif(
        $booking->assigned_dj ||
        $booking->assigned_caterer ||
        $booking->assigned_decorator
    )
        <span class="badge badge-info px-3 py-2">
            ⏳ Planning In Progress
        </span>

    @else
        <span class="badge badge-warning px-3 py-2">
            ⚠ Needs Planning
        </span>
    @endif
</td>

                            <td>

@if(
    $booking->assigned_dj &&
    $booking->assigned_caterer &&
    $booking->assigned_decorator
)

    {{-- QUOTATION BUTTON --}}
    <a href="{{ route('manager.quotation', $booking->id) }}"
       class="btn btn-success btn-sm mb-1">
       <i class="fas fa-file-invoice"></i>
       View Quotation
    </a>

    <br>

    {{-- REASSIGN BUTTON --}}
    <a href="{{ route('manager.event.workspace', $booking->id) }}"
       class="btn btn-warning btn-sm">
       <i class="fas fa-sync"></i>
       Reassign Vendors
    </a>

@else

    {{-- ASSIGN FIRST --}}
    <a href="{{ route('manager.event.workspace', $booking->id) }}"
       class="btn btn-primary btn-sm">
       <i class="fas fa-edit"></i>
       Assign & Plan
    </a>

@endif

</td>
                        </tr>

                        {{-- Include the Modal for each booking --}}
                        @include('manager.set_timeline', ['event' => $booking])

                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" style="width: 50px; opacity: 0.5;" alt=""><br>
                                <p class="mt-2 text-muted">No approved events ready for planning.<br>
                                <small>Approve events in the <a href="{{ route('manager.clients.index') }}">Client Management</a> section first.</small></p>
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