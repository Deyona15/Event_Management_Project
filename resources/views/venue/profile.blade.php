@extends('layouts.venue_owner')

@section('owner_content')
<div class="container-fluid px-4">
    <h2 class="mt-4">My Profile</h2>
    <div class="card shadow-sm p-4 mt-4">
        
        <form action="{{ route('venue.profile.update') }}" method="POST">
            @csrf
            <h5>Personal/Business Contact</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone ?? '' }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>

        <hr class="my-4">

        <h5>Your Venues</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Venue Name</th>
                    <th>City</th> <th>Capacity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venues as $venue)
                <tr>
                    <td>{{ $venue->name }}</td>
                    <td>{{ $venue->city }}</td> <td>{{ $venue->capacity }}</td>
                    <td><a href="{{ route('venue.edit', $venue->id) }}" class="btn btn-sm btn-info">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection