@extends('layouts.venue_owner') @section('owner_content')
<div class="container-fluid p-4">

    <div class="mb-4">
        <h2 class="fw-bold text-dark">Edit Venue</h2>
        <p class="text-muted">Update your venue details for Admin review</p>
    </div>

    <div class="card shadow border-0 p-4"> <form method="POST" action="{{ route('venue.update', $venue->id) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3 text-dark">
                    <label class="form-label font-weight-bold">Venue Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $venue->name }}" required>
                </div>

                <div class="col-md-6 mb-3 text-dark">
                    <label class="form-label font-weight-bold">Location / City</label>
                    <input type="text" name="location" class="form-control" value="{{ $venue->location }}" required>
                </div>

                <div class="col-md-6 mb-3 text-dark">
                    <label class="form-label font-weight-bold">Price (₹)</label>
                    <input type="number" name="price" class="form-control" value="{{ $venue->price }}" required>
                </div>

                <div class="col-md-6 mb-3 text-dark">
                    <label class="form-label font-weight-bold">Capacity</label>
                    <input type="number" name="capacity" class="form-control" value="{{ $venue->capacity }}" required>
                </div>

                <div class="col-12 mb-3 text-dark">
                    <label class="form-label font-weight-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $venue->description }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('venue.my_venues') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>

                <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                    Update & Resubmit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection