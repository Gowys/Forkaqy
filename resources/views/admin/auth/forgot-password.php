@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        @if($logoSetting && $logoSetting->logo_path)
            <img src="{{ asset('storage/' . $logoSetting->logo_path) }}" alt="Forkaqy Logo" class="logo-auth">
        @else
            <img src="{{ asset('images/default-logo.png') }}" alt="Default Logo" class="logo-auth">
        @endif
        <h2>Reset Password</h2>
    </div>
    
    <div class="auth-body">
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('admin.password.email') }}">
            @csrf
            
            <div class="mb-4 text-center">
                <p>Enter your email address and we'll send you a link to reset your password.</p>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email') }}" 
                           placeholder="Enter your email" required autofocus>
                </div>
                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-auth mb-3">
                <i class="fas fa-paper-plane me-2"></i> Send Reset Link
            </button>
            
            <div class="text-center mt-3">
                <a href="{{ route('admin.login') }}" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
    
    <div class="auth-footer">
        <p class="mb-0">© {{ date('Y') }} Forkaqy Admin. All rights reserved.</p>
    </div>
</div>
@endsection