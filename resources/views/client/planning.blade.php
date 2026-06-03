@extends('layouts.client')

@section('client_content')
<div class="container-fluid">
    <h3 class="mb-4">Continue Planning</h3>

   <form method="POST" action="{{ route('client.save.planning', $booking->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">🎉 Customize Your Event</h5>
        </div>

        <div class="card-body">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>DJ Taste</label>
                    <select name="music_type" class="form-control">
                        <option {{ $booking->music_type == 'Bollywood' ? 'selected' : '' }}>Bollywood</option>
                        <option {{ $booking->music_type == 'EDM' ? 'selected' : '' }}>EDM</option>
                        <option {{ $booking->music_type == 'Classical' ? 'selected' : '' }}>Classical</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Catering</label>
                    <select name="catering_type" class="form-control">
                        <option {{ $booking->catering_type == 'Buffet' ? 'selected' : '' }}>Buffet</option>
                        <option {{ $booking->catering_type == 'Veg' ? 'selected' : '' }}>Veg</option>
                        <option {{ $booking->catering_type == 'Non-Veg' ? 'selected' : '' }}>Non-Veg</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Decoration Style</label>
                    <select name="decoration_style" class="form-control">
                        <option {{ $booking->decoration_style == 'Royal' ? 'selected' : '' }}>Royal</option>
                        <option {{ $booking->decoration_style == 'Minimal' ? 'selected' : '' }}>Minimal</option>
                        <option {{ $booking->decoration_style == 'Traditional' ? 'selected' : '' }}>Traditional</option>
                    </select>
                </div>

                {{-- ✅ NEW FIELD --}}
                <div class="col-md-6 mb-3">
                    <label>Event Time Slot</label>
                    <select name="event_time_slot" class="form-control">
                        <option {{ $booking->event_time_slot == 'Morning' ? 'selected' : '' }}>Morning</option>
                        <option {{ $booking->event_time_slot == 'Afternoon' ? 'selected' : '' }}>Afternoon</option>
                        <option {{ $booking->event_time_slot == 'Evening' ? 'selected' : '' }}>Evening</option>
                    </select>
                </div>

                {{-- ✅ NEW FIELD --}}
                <div class="col-md-6 mb-3">
                    <label>Guest Count</label>
                    <input type="number" name="guest_count" class="form-control"
                           value="{{ $booking->guest_count }}" placeholder="e.g. 200">
                </div>

                <div class="col-md-6 mb-3">
    <label>Catering Specifics (e.g., Pork, Gobi, Snacks)</label>
    <textarea name="catering_requirements" class="form-control">{{ $booking->catering_requirements }}</textarea>
</div>

<div class="col-md-6 mb-3">
    <label>Decor Theme Notes</label>
    <textarea name="decoration_requirements" class="form-control">{{ $booking->decoration_requirements }}</textarea>
</div>

<div class="col-md-6 mb-3">
    <label>Upload Decoration Reference Photo</label>
    <input type="file" name="decoration_image" class="form-control">
</div>

                <div class="col-12 mb-3">
                    <label>Notes</label>
                    <textarea name="planning_notes" class="form-control">{{ $booking->planning_notes }}</textarea>
                </div>

            </div>

            <button class="btn btn-success btn-lg">
                💾 Save Planning
            </button>

        </div>
    </div>
</form>
</div>
@endsection