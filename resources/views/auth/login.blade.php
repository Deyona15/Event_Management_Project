@extends('layouts.auth')

<div style="position: fixed; top: 0; left: 0; width: 100%; z-index: 9999;">
    @include('layouts.navigation')
</div>

@section('content')

<div style="padding-top: 40px;">
    <div class="logo-section">
        <h3>EventMS</h3>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" autocomplete="off">
    @csrf

    <div class="mb-4">
        <label class="form-label">Enter Email</label>
        <input type="email" name="email" class="form-control" required autofocus autocomplete="off">
    </div>

    <div class="mb-4">
        <label class="form-label">Enter Password</label>
        <input type="password" name="password" class="form-control" required  autocomplete="new-password" minlength="8" maxlength="15" >
    </div>


    <div class="d-flex justify-content-between align-items-center mt-3">

        <div class="login-actions">

        <a href="{{ route('password.request') }}" class="auth-link">
            Forgot Password?
        </a>

        <button type="submit" class="btn btn-login">
            Login
        </button>

        </div>

    </div>

    <hr class="my-4">

    <div class="text-center">
        Don't have an account?
        <a class="auth-link" href="{{ route('register') }}">
            Register
        </a>
    </div>

    </form>
</div>

@endsection