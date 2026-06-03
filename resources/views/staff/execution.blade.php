@extends('layouts.staff')

@section('staff_content')

<div class="container py-4">

    <div class="row">

        <!-- EVENT DETAILS -->
        <div class="col-lg-8 mb-4">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h3 class="fw-bold mb-1">
                                {{ $event->event_type }}
                            </h3>

                            <span class="badge bg-primary px-3 py-2">
                                Event Execution Panel
                            </span>
                        </div>

                        <div class="text-end">
                            <small class="text-muted">
                                Event ID
                            </small>

                            <h5 class="mb-0">
                                #{{ $event->id }}
                            </h5>
                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <div class="p-3 bg-light rounded">

                                <strong>Venue</strong>

                                <p class="mb-0 text-muted">
                                    {{ $event->venue->name ?? 'N/A' }}
                                </p>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="p-3 bg-light rounded">

                                <strong>Date</strong>

                                <p class="mb-0 text-muted">
                                    {{ $event->booking_date }}
                                </p>

                            </div>

                        </div>

                        <div class="col-md-4 mb-3">

                            <div class="p-3 bg-light rounded">

                                <strong>Slot</strong>

                                <p class="mb-0 text-muted">
                                    {{ $event->event_time_slot }}
                                </p>

                            </div>

                        </div>

                        <div class="col-md-4 mb-3">

                            <div class="p-3 bg-light rounded">

                                <strong>Catering</strong>

                                <p class="mb-0 text-muted">
                                    {{ $event->catering_type }}
                                </p>

                            </div>

                        </div>

                        <div class="col-md-4 mb-3">

                            <div class="p-3 bg-light rounded">

                                <strong>Music</strong>

                                <p class="mb-0 text-muted">
                                    {{ $event->music_type }}
                                </p>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="p-3 bg-light rounded">

                                <strong>Decoration Style</strong>

                                <p class="mb-0 text-muted">
                                    {{ $event->decoration_style }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- SIDE PANEL -->
        <div class="col-lg-4 mb-4">

            <!-- CHECK IN CARD -->
            <div class="card shadow border-0 rounded-4 mb-4">

                <div class="card-body text-center p-4">

                    <div class="mb-3">

                        <i class="fas fa-map-marker-alt fa-3x text-success"></i>

                    </div>

                    <h5 class="fw-bold">
                        Venue Check In
                    </h5>

                    <p class="text-muted small">

                        Mark your attendance after reaching the venue.

                    </p>

                    <form action="{{ route('staff.checkin') }}"
                          method="POST">

                        @csrf

                        <input type="hidden"
                               name="booking_id"
                               value="{{ $event->id }}">

                        <input type="hidden"
                               name="latitude"
                               id="latitude">

                        <input type="hidden"
                               name="longitude"
                               id="longitude">

                        <button type="submit"
                                class="btn btn-success w-100 rounded-pill">

                            <i class="fas fa-check-circle mr-1"></i>

                            Check In at Venue

                        </button>

                    </form>

                </div>

            </div>

            <!-- REPORT ISSUE -->
            <div class="card shadow border-0 rounded-4 mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold text-danger mb-3">

                        <i class="fas fa-exclamation-circle mr-2"></i>

                        Report Issue

                    </h5>

                    <textarea class="form-control mb-3"
                              rows="4"
                              placeholder="Describe the issue here..."></textarea>

                    <button class="btn btn-danger w-100 rounded-pill">

                        Send to Manager

                    </button>

                </div>

            </div>

            <!-- UPLOAD PHOTO -->
            <div class="card shadow border-0 rounded-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold text-primary mb-3">

                        <i class="fas fa-camera mr-2"></i>

                        Upload Work Photo

                    </h5>

                    <p class="small text-muted">

                        Upload setup or execution proof for verification.

                    </p>

                    <input type="file"
                           class="form-control mb-3">

                    <button class="btn btn-primary w-100 rounded-pill">

                        Upload Photo

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- RESPONSIBILITIES -->
    <div class="row">

        <div class="col-12">

            <div class="card shadow border-0 rounded-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-bold mb-0">

                        <i class="fas fa-tasks mr-2 text-warning"></i>

                        Assigned Responsibilities

                    </h5>

                </div>

                <div class="card-body px-4 pb-4">

                    <div class="alert alert-primary rounded-3">

                        {{ $assignedTask }}

                    </div>

                    <span class="badge bg-warning text-dark px-3 py-2">

                        Work Assigned

                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

navigator.geolocation.getCurrentPosition(function(position) {

    document.getElementById('latitude').value =
        position.coords.latitude;

    document.getElementById('longitude').value =
        position.coords.longitude;

});

</script>

@endsection