@extends('layouts.manager')

@section('manager_content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 text-gray-800">Event Workspace: {{ $client->name }}</h2>
        <a href="{{ route('manager.clients.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Directory
        </a>
    </div>
        
    <div class="row">
        <div class="col-xl-4 col-md-5 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Requirements Summary</div>
                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                        <p class="mb-2">Type: {{ $client->event_type ?: 'Not Specified' }}</p>
                        <p class="mb-2">Target Date: {{ $client->event_date ?: 'TBD' }}</p>
                        
                        <form action="{{ route('manager.workspace.update', $client->id) }}" method="POST">
                            @csrf
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-0 text-success font-weight-bold">Budget: ₹</span>
                                </div>
                                <input type="number" name="budget" class="form-control form-control-sm border-0 bg-light text-success font-weight-bold" value="{{ $client->budget ?: 0 }}">
                                <div class="input-group-append">
                                    <button class="btn btn-sm btn-outline-success border-0" type="submit"><i class="fas fa-save"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <hr>
                    <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">ID Verification</div>
                    @if($client->verification_doc)
                        <a href="{{ asset('storage/' . $client->verification_doc) }}" target="_blank" class="btn btn-sm btn-info w-100 mt-2">
                            <i class="fas fa-file-pdf"></i> View ID Proof
                        </a>
                    @else
                        <div class="small text-danger italic">No document uploaded.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Venue Booking History</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light text-xs">
                            <tr>
                                <th>Venue</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    @if($booking->venue)
                                        {{ $booking->venue->name }}
                                    @else
                                        <form action="{{ route('manager.booking.assign', $booking->id) }}" method="POST" class="d-flex">
                                            @csrf
                                            <select name="venue_id" class="form-control form-control-sm mr-1" required>
                                                <option value="">Select...</option>
                                                @foreach(\App\Models\Venue::where('status', 'approved')->get() as $venue)
                                                    <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Assign</button>
                                        </form>
                                    @endif
                                </td>
                                <td>{{ date('d M, Y', strtotime($booking->booking_date)) }}</td>
                                <td>
                                    <span class="badge {{ $booking->status == 'Approved' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">No venue bookings found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-success">Logistics & Event Timeline</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light text-xs">
                            <tr>
                                <th>DJ Preference</th>
                                <th>Decor Style</th>
                                <th>Catering</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $event)
                            <tr>
                                <td>
                                    @if(!empty($event->music_type))
                                        <span class="badge badge-success">{{ $event->music_type }}</span>
                                    @elseif(!empty($event->assigned_dj))
                                        <span class="badge badge-success">{{ $event->assigned_dj }}</span>
                                    @else
                                        <span class="badge badge-info">Waiting for Client</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($event->decoration_style))
                                        <span class="badge badge-success">{{ $event->decoration_style }}</span>
                                    @elseif(!empty($event->assigned_decorator))
                                        <span class="badge badge-success">{{ $event->assigned_decorator }}</span>
                                    @else
                                        <span class="badge badge-info">Waiting for Client</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($event->catering_type))
                                        <span class="badge badge-success">{{ $event->catering_type }}</span>
                                    @elseif(!empty($event->assigned_caterer))
                                        <span class="badge badge-success">{{ $event->assigned_caterer }}</span>
                                    @else
                                        <span class="badge badge-info">Waiting for Client</span>
                                    @endif
                                </td>
                                <td> 
                                    <button class="btn btn-sm btn-dark" data-toggle="modal" data-target="#timeModal{{$event->id}}">
                                        Set Time
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No configuration records tracked.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div> 
    </div> 
</div>

@foreach($bookings as $event)
<div class="modal fade" id="timeModal{{$event->id}}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Timeline: {{ $client->name }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="#" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="small font-weight-bold">Setup Time</label>
                        <input type="time" name="setup_time" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">Event Start Time</label>
                        <input type="time" name="start_time" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-block">Update Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection