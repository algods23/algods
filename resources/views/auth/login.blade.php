@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="auth-header">
    <h1>
        <i class="fas fa-wallet text-primary me-2"></i>SmartFinance
    </h1>
    <p>Welcome back! Please login to your account</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Login Failed!</strong> Please check your credentials and try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label fw-bold">Email Address</label>
        <input id="email" class="form-control @error('email') is-invalid @enderror" 
               type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label for="password" class="form-label fw-bold">Password</label>
        <input id="password" class="form-control @error('password') is-invalid @enderror"
               type="password" name="password" required autocomplete="current-password">
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="mb-3 form-check">
        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
        <label class="form-check-label" for="remember_me">Remember me</label>
    </div>

    <!-- Login Button -->
    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">
        <i class="fas fa-sign-in-alt me-2"></i>Login
    </button>
</form>

<div class="auth-footer">
    <span class="text-muted me-2">Don't have an account?</span>
    <a href="{{ route('register') }}">Create one here</a>
</div>

@if (Route::has('password.request'))
    <div class="auth-footer mt-2">
        <a href="{{ route('password.request') }}" class="small">Forgot your password?</a>
    </div>
@endif
@endsection
