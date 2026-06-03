@extends('layouts.staff')

@section('staff_content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">My Profile</h2>

    <div class="card shadow-sm border-0 p-4">
        <div class="card-body">
            <form action="{{ route('staff.profile.update') }}" method="POST">
                @csrf
                
                <h5 class="fw-bold mb-4">Personal Contact</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                    </div>
                </div>

                <div class="row mb-4 border-bottom pb-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Role</label>
                        <input type="text" class="form-control bg-light" value="{{ $user->role ?? 'staff' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Member Since</label>
                        <input type="text" class="form-control bg-light" value="{{ $user->created_at->format('d M, Y') }}" readonly>
                    </div>
                </div>

                <h5 class="fw-bold mb-4">Account Security</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Current Password</label>
                        <input type="password" name="current_password" class="form-control" placeholder="Required to set new password">
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-5 shadow-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

