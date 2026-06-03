@extends('layouts.manager')

@section('manager_content')

@if(count($reminders) > 0)

    @foreach($reminders as $reminder)

    <div class="modal fade"
         id="managerReminder{{ $loop->index }}"
         tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow-lg rounded-4">

                <div class="modal-header bg-warning text-dark rounded-top-4">

                    <h5 class="modal-title fw-bold">

                        Upcoming Event Reminder

                    </h5>

                </div>

                <div class="modal-body">

                    <h4 class="mb-3 text-primary">

                        {{ $reminder['event_type'] }}

                    </h4>

                    <p>
                        <strong>Venue:</strong>

                        {{ $reminder['venue'] }}
                    </p>

                    <p>
                        <strong>Location:</strong>

                        {{ $reminder['location'] }}
                    </p>

                    <p>
                        <strong>Date:</strong>

                        {{ $reminder['date'] }}
                    </p>

                    <p>
                        <strong>Event Time:</strong>

                        {{ $reminder['time'] }}
                    </p>

                    <p>
                        <strong>Supervisor Staff:</strong>

                        {{ $reminder['supervisor'] }}
                    </p>

                    <p>
                        <strong>Support Staff:</strong>

                        {{ $reminder['support_staff'] }}
                    </p>

                    <p>
                        <strong>Arriving Time:</strong>

                        {{ $reminder['arrive_time'] }}
                    </p>

                    <div class="alert alert-danger text-center fw-bold">

                        @if($reminder['days_left'] == 2)

                            Event starts in 2 days!

                        @elseif($reminder['days_left'] == 1)

                            Event is tomorrow!

                        @else

                            Event is today!

                        @endif

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-dark"
                            data-bs-dismiss="modal">

                        OK

                    </button>

                </div>

            </div>

        </div>

    </div>

    @endforeach

@endif


<div class="container-fluid">
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Managed Events</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEvents }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Clients</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{$activeClients}}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Inquiries</h6>
                </div>
                <div class="card-body">
                    @if(isset($recentInquiries) && $recentInquiries->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Event Type</th>
                                        <th>Message</th>
                                        <th>Received</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentInquiries as $inquiry)
                                        @php
                                            $isClient = \App\Models\User::where('email', $inquiry->email)->where('role', 'client')->exists();
                                        @endphp
                                        <tr>
                                            <td>
                                                {{ $inquiry->name }}<br>
                                                @if($isClient)
                                                    <span class="badge badge-success">Existing Client</span>
                                                @else
                                                    <span class="badge badge-info">New Lead</span>
                                                @endif
                                            </td>
                                            <td>{{ $inquiry->event_type }}</td>
                                            <td>
                                                {{-- 1. CLICK TO READ FULL MESSAGE --}}
                                                <a href="#" data-toggle="modal" data-target="#viewFullMsg{{ $inquiry->id }}" class="text-dark">
                                                    {{ Str::limit($inquiry->message, 30) }} 
                                                    <small class="text-primary d-block">Read more...</small>
                                                </a>
                                            </td>
                                            <td>{{ $inquiry->created_at->diffForHumans() }}</td>
                                            <td>
                                                {{-- 2. REPLY BUTTON --}}
                                                <button class="btn btn-sm btn-outline-primary shadow-sm mb-1" data-toggle="modal" data-target="#replyModal{{ $inquiry->id }}">
                                                    <i class="fas fa-reply fa-sm"></i> Reply
                                                </button>

                                                {{-- 3. LOGIC BUTTONS (Claim, Add Client or Create Booking) --}}
                                                @if(!$isClient)
                                                    {{-- CLAIM BUTTON START --}}
                                                    <form action="{{ route('manager.claim', $inquiry->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-warning shadow-sm mb-1 text-white">
                                                            <i class="fas fa-hand-pointer fa-sm"></i> Claim Lead
                                                        </button>
                                                    </form>
                                                    {{-- CLAIM BUTTON END --}}

                                                    <form action="{{ route('manager.convert.client') }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <input type="hidden" name="inquiry_id" value="{{ $inquiry->id }}">
                                                        <button type="submit" class="btn btn-sm btn-success shadow-sm mb-1">
                                                            <i class="fas fa-user-plus fa-sm"></i> Add as Client
                                                        </button>
                                                    </form>
                                               @else

                                          <span class="badge badge-success">

                                            Verified Client

                                                </span>
                                                   
                                                @endif
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="viewFullMsg{{ $inquiry->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-light">
                                                        <h5 class="modal-title">Full Message from {{ $inquiry->name }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">{{ $inquiry->message }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="replyModal{{ $inquiry->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title">Send Reply to {{ $inquiry->email }}</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <form action="{{ route('manager.reply') }}" method="POST"> 
                                                        @csrf
                                                        <div class="modal-body">
                                                            <input type="hidden" name="email" value="{{ $inquiry->email }}">
                                                            <input type="hidden" name="inquiry_id" value="{{ $inquiry->id }}">
                                                            
                                                            <div class="form-group">
                                                                <label>Subject</label>
                                                                <input type="text" name="subject" class="form-control" value="Regarding your {{ $inquiry->event_type }} Inquiry">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Your Message</label>
                                                                <textarea name="message" class="form-control" rows="4" placeholder="Type your response here..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Send Email</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">No pending inquiries to display.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
   <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">My Assigned Events</h6>
                </div>
                <div class="card-body">
                    @if(isset($bookings) && $bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Event</th>
                                        <th>Venue</th>
                                        <th>Budget</th>
                                        <th>Date</th>
                                        <th>Slot</th> {{-- 1. ADDED SLOT HEADER --}}
                                        <th>Status</th>
                                        <th>Manager Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                    <tr>
                                        {{-- ✅ Fixed Line 189: Null Safe fallback for missing clients --}}
                                        <td>{{ $booking->user->name ?? 'Unknown Client' }}</td>
                                        <td>{{ $booking->event_type }}</td>
                                        <td>{{ $booking->venue->name ?? 'No Venue Assigned' }}</td>
                                        {{-- ✅ Fixed Line 192: Null Safe fallback for missing budget properties --}}
                                        <td>{{ $booking->user->budget ?? 'N/A' }}</td>
                                        <td>{{ $booking->booking_date }}</td>
                                        
                                        {{-- 2. ADDED SLOT BADGES DATA CELL --}}
                                        <td>
                                            @php $slot = strtolower($booking->event_time_slot); @endphp
                                            @if($slot == 'morning')
                                                <span class="badge bg-warning text-dark"><i class="fas fa-sun mr-1"></i> Morning</span>
                                            @elseif($slot == 'afternoon')
                                                <span class="badge bg-info text-white"><i class="fas fa-cloud-sun mr-1"></i> Afternoon</span>
                                            @elseif($slot == 'evening')
                                                <span class="badge bg-dark text-white"><i class="fas fa-moon mr-1"></i> Evening</span>
                                            @else
                                                <span class="badge badge-secondary">Full Day</span>
                                            @endif
                                        </td>

                                        <td>{{ $booking->status }}</td>
                                        <td>{{ ucfirst($booking->manager_status) }}</td>

                                        <td>
                                            @if($booking->manager_status == 'pending')
                                                <div style="display: flex; gap: 10px; align-items: center;">
                                                    <form method="POST" action="{{ route('manager.accept', $booking->id) }}">
                                                        @csrf
                                                        <button type="submit" style="border:none; background:none;">
                                                            <i class="fas fa-check-circle text-success" style="font-size:20px;"></i>
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('manager.reject', $booking->id) }}">
                                                        @csrf
                                                        <button type="submit" style="border:none; background:none;">
                                                            <i class="fas fa-times-circle text-danger" style="font-size:20px;"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif($booking->manager_status == 'accepted')
                                                <span class="text-success">Accepted ✔</span>
                                            @else
                                                <span class="text-danger">Rejected ❌</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">No assigned events yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>

document.addEventListener('DOMContentLoaded', function () {

    @if(count($reminders) > 0)

        @foreach($reminders as $reminder)

            let managerReminder =
                new bootstrap.Modal(

                    document.getElementById(
                        'managerReminder{{ $loop->index }}'
                    )

                );

            managerReminder.show();

        @endforeach

    @endif

});

</script>