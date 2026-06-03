@extends('layouts.client')

@section('client_content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="font-weight-bold text-dark">Account Settings</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle mr-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-xl-5 col-lg-6 mb-4">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-envelope mr-2"></i> Email Address
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.profile.email') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="text-muted small font-weight-bold">Current Email</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                        </div>
                        <div class="form-group">
                            <label class="text-muted small font-weight-bold">New Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter new email" required>
                        </div>
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                            Update Email
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-7 col-lg-6 mb-4">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-lock mr-2"></i> Change Password
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.profile.password') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="text-muted small font-weight-bold">Current Password</label>
                            <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="text-muted small font-weight-bold">New Password</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="text-muted small font-weight-bold">Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" class="form-control" placeholder="Repeat new password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection