@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="auth-header">
    <h1>
        <i class="fas fa-wallet text-primary me-2"></i>SmartFinance
    </h1>
    <p>Create your account to start managing your finances</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Registration Error!</strong> Please check your input and try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Full Name</label>
        <input id="name" class="form-control @error('name') is-invalid @enderror" 
               type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label fw-bold">Email Address</label>
        <input id="email" class="form-control @error('email') is-invalid @enderror" 
               type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label for="password" class="form-label fw-bold">Password</label>
        <input id="password" class="form-control @error('password') is-invalid @enderror"
               type="password" name="password" required autocomplete="new-password">
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        <small class="text-muted d-block mt-1">At least 8 characters</small>
    </div>

    <!-- Confirm Password -->
    <div class="mb-3">
        <label for="password_confirmation" class="form-label fw-bold">Confirm Password</label>
        <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
               type="password" name="password_confirmation" required autocomplete="new-password">
        @error('password_confirmation')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Register Button -->
    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">
        <i class="fas fa-user-plus me-2"></i>Create Account
    </button>
</form>

<div class="auth-footer">
    <span class="text-muted me-2">Already have an account?</span>
    <a href="{{ route('login') }}">Sign in here</a>
</div>
@endsection
