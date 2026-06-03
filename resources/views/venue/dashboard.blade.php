@extends('layouts.venue_owner')

@section('owner_content')
@php 
    $isMaintenance = \App\Models\Setting::where('key', 'maintenance_mode')->value('value') == 'on';
@endphp

@if($isMaintenance)
    <div class="alert alert-warning border-0 shadow-sm mx-2 mb-4">
        <i class="fas fa-lock me-2"></i>
        <strong>Read-Only Mode Active:</strong> The system is currently undergoing maintenance.
    </div>
@endif

<div class="container-fluid px-2">
    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['title' => 'Total Venues', 'value' => $venues->count(), 'bg' => 'bg-primary'],
                ['title' => 'Pending Requests', 'value' => $pendingCount, 'bg' => 'bg-warning'],
                ['title' => 'Approved Bookings', 'value' => $approvedCount ?? 0, 'bg' => 'bg-success'],
                ['title' => 'Upcoming Events', 'value' => $upcomingEvents->count(), 'bg' => 'bg-info']
            ];
        @endphp
        
        @foreach($stats as $stat)
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-4 h-100 text-white {{ $stat['bg'] }}" style="border-radius: 12px;">
                <h6 class="opacity-75 mb-2">{{ $stat['title'] }}</h6>
                <h2 class="font-weight-bold mb-0">{{ $stat['value'] }}</h2>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-calendar-check me-2 text-primary"></i>Upcoming Events</h6>
                </div>
                <div class="card-body pt-0">
                    @forelse($upcomingEvents as $event)
                        <div class="d-flex align-items-center p-3 mb-2 rounded" style="background: #f8f9fa;">
                            <div class="bg-primary text-white rounded me-3 text-center" style="width: 50px; padding: 5px;">
                                <small class="d-block" style="font-size: 10px;">{{ date('M', strtotime($event->booking_date)) }}</small>
                                <strong>{{ date('d', strtotime($event->booking_date)) }}</strong>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $event->event_type ?? 'Event' }}</h6>
                                <small class="text-muted">Client: {{ $event->user->name ?? 'N/A' }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">No events scheduled.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 font-weight-bold"><i class="fas fa-envelope-open-text me-2 text-info"></i>Recent Booking Requests</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="text-muted" style="font-size: 12px;">
                                <tr>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRequests as $request)
                                <tr>
                                  <td>{{ $request->user?->name ?? 'Guest/Deleted User' }}</td>
                                    <td>{{ date('d M', strtotime($request->booking_date)) }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-{{ $request->status == 'pending' ? 'warning' : 'success' }} text-dark px-3 py-2 rounded-pill">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No new requests.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection