@extends('layouts.client')

@section('client_content')
<style>
    .card { border-radius: 15px !important; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.07) !important; margin-bottom: 20px; }
    .card-header { background: #ffffff !important; border-bottom: 1px solid #f0f0f0 !important; border-radius: 15px 15px 0 0 !important; padding: 20px !important; }
    .venue-box { border: 1px solid #eee; border-radius: 12px; padding: 15px; transition: 0.3s; background: #fafafa; }
    .venue-box:hover { border-color: #4e73df; box-shadow: 0 5px 15px rgba(78,115,223,0.1); }
    .btn-outline-primary { border: 2px solid #4e73df; border-radius: 8px; font-weight: 600; }
    .text-muted { color: #888; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body" style="padding: 20px;">
                    <div style="color: #4e73df; font-weight: bold; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">My Bookings</div>
                    <div style="font-size: 24px; font-weight: bold; color: #333;">{{ $bookingCount ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($latestBooking) && $latestBooking->status == 'Scheduled')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 style="color: #1cc88a; font-weight: bold; margin-bottom: 20px;">CONFIRMED EVENT SCHEDULE</h5>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="text-muted small">Decor Setup</div>
                            <strong>{{ \Carbon\Carbon::parse($latestBooking->decor_setup_time)->format('h:i A') }}</strong>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Catering Start</div>
                            <strong>{{ \Carbon\Carbon::parse($latestBooking->catering_start_time)->format('h:i A') }}</strong>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">DJ / Music</div>
                            <strong>{{ \Carbon\Carbon::parse($latestBooking->dj_start_time)->format('h:i A') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="m-0 font-weight-bold" style="color: #333;">Newly Approved Venues</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($approvedVenues as $venue)
                            <div class="col-md-4">
                                <div class="venue-box">
                                    <h5 class="font-weight-bold">{{ $venue->name }}</h5>
                                    <p class="text-muted"><i class="fas fa-map-marker-alt"></i> {{ $venue->city }}</p>
                                    <a href="{{ route('client.venues') }}" class="btn btn-outline-primary btn-block">Check Availability</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted">No venues currently approved.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection