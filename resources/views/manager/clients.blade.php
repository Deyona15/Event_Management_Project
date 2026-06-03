-@extends('layouts.manager')

@section('manager_content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Project & Client Management</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">Active Event Projects & Client Tastes</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>Client & Event</th>
                            <th>Date & Slot</th>
                            <th>Requirements (Tastes)</th>
                            <th>Guest Notes</th>
                            <th>Guest</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->user->name ?? 'N/A' }}</strong><br>
                                <small class="badge badge-secondary">{{ $booking->event_type }}</small>
                            </td>
                            
                            <td>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}<br>
                                <small class="text-primary font-weight-bold">{{ $booking->event_time_slot ?? 'Not Set' }}</small>
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    <span class="badge badge-light border" title="Music">🎵 {{ $booking->music_type ?? '---' }}</span>
                                    <span class="badge badge-light border" title="Catering">🍱 {{ $booking->catering_type ?? '---' }}</span>
                                    <span class="badge badge-light border" title="Decor">✨ {{ $booking->decoration_style ?? '---' }}</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#detailsModal{{ $booking->id }}">
                                    View Details
                                </button>
                            </td>

                            <td>
                                <small class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($booking->planning_notes ?? 'No special notes', 30) }}
                                </small>
                                <br>
                                <button type="button" class="btn btn-sm btn-link p-0" data-toggle="modal" data-target="#detailsModal{{ $booking->id }}">
                                    View Full Notes
                                </button>
                            </td>

                            <td>
                                <small><strong>Guests:</strong> {{ $booking->guest_count ?? 0 }}</small>
                            </td>

                            <td>
                                <span class="badge {{ $booking->status == 'Approved' ? 'badge-success' : 'badge-info' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($booking->status == 'Approved' || $booking->status == 'scheduled')
                                    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#timelineModal{{ $booking->id }}">
                                        <i class="fas fa-clock"></i> Set Timeline
                                    </button>
                                @endif
                            </td>
                        </tr>
                        
                        <!-- Modal for Details & Full Notes -->
                        <div class="modal fade" id="detailsModal{{ $booking->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
<h5 class="modal-title">Details: {{ $booking->user?->name ?? 'Unknown Client' }}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Highlighted Section for Full Notes -->
                                        <div class="mb-4 p-3 bg-light border-left-primary shadow-sm">
                                            <h6 class="font-weight-bold text-primary">Full Guest Notes:</h6>
                                            <p class="mb-0">{{ $booking->planning_notes ?? 'No special notes provided.' }}</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="font-weight-bold">Catering Requirements:</h6>
                                                <p>{{ $booking->catering_requirements ?? 'None provided' }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="font-weight-bold">Decoration Theme/Notes:</h6>
                                                <p>{{ $booking->decoration_requirements ?? 'None provided' }}</p>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        
                                        <h6 class="font-weight-bold">Reference Image:</h6>
                                        @if($booking->decoration_image)
                                            <a href="{{ asset('storage/'.$booking->decoration_image) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$booking->decoration_image) }}" class="img-fluid rounded" alt="Decor Reference">
                                            </a>
                                        @else
                                            <p class="text-muted">No reference image uploaded.</p>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @include('manager.set_timeline', ['event' => $booking])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Client Directory Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white border-bottom">
            <h6 class="m-0 font-weight-bold text-primary">Registered Client Directory</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>Name & Contact</th>
                            <th>Account Status</th>
                            <th>Email Verified</th>
                            <th>Joined Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td>
                                <strong>{{ $client->name }}</strong><br>
                                <small class="text-muted">{{ $client->email }}</small><br>
                                <small class="text-muted">{{ $client->phone ?? 'No Phone' }}</small>
                            </td>
                            <td>
                                @if($client->status == 1)
                                    <span class="badge badge-success">Active / Approved</span>
                                @else
                                    <span class="badge badge-danger">Deactivated</span>
                                @endif
                            </td>
                            <td>
                                @if($client->email_verified_at)
                                    <span class="text-success small"><i class="fas fa-check-circle"></i> Verified</span>
                                @else
                                    <span class="text-warning small"><i class="fas fa-clock"></i> Pending</span>
                                @endif
                            </td>
                            <td>{{ $client->created_at->format('d M, Y') }}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                                        Actions
                                    </button>
                                    <div class="dropdown-menu shadow">
                                        <form action="{{ route('manager.clients.toggle', $client->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                {{ $client->status == 1 ? 'Deactivate Account' : 'Approve & Verify' }}
                                            </button>
                                        </form> 
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('manager.clients.workspace', $client->id) }}">
                                            <i class="fas fa-eye fa-sm fa-fw mr-2 text-gray-400"></i> View Workspace
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection