@extends('layouts.auth')

@section('content')

<div class="text-center" style="margin-bottom:20px;">
    <img src="{{ asset('images/logo.png') }}" width="60" alt="logo">
    <h3 style="margin-top:10px;"><strong>Reset Password</strong></h3>
    <p class="text-muted">
        Enter your email address and we will send you a link to reset your password.
    </p>
</div>

@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
@csrf

<div class="form-group">
    <label>Email Address</label>

    <input type="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email') }}"
           required>

    @error('email')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <button type="submit" class="btn btn-primary btn-block">
        Email Password Reset Link
    </button>
</div>

</form>

<hr>

<div class="text-center">
    <a href="{{ route('login') }}">Back to Login</a>
</div>

@endsection