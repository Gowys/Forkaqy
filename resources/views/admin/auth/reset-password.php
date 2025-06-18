@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        @if($logoSetting && $logoSetting->logo_path)
            <img src="{{ asset('storage/' . $logoSetting->logo_path) }}" alt="Forkaqy Logo" class="logo-auth">
        @else
            <img src="{{ asset('images/default-logo.png') }}" alt="Default Logo" class="logo-auth">
        @endif
        <h2>Set New Password</h2>
    </div>
    
    <div class="auth-body">
        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ $email ?? old('email') }}" 
                           placeholder="Enter your email" required autofocus readonly>
                </div>
                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" placeholder="Enter new password" required>
                    <button class="btn btn-outline-secondary toggle-password" type="button">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="form-text">Minimum 8 characters</div>
                @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password-confirm" class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" 
                           id="password-confirm" name="password_confirmation" 
                           placeholder="Confirm new password" required>
                    <button class="btn btn-outline-secondary toggle-password" type="button">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn btn-auth mb-3">
                <i class="fas fa-save me-2"></i> Update Password
            </button>
        </form>
    </div>
    
    <div class="auth-footer">
        <p class="mb-0">© {{ date('Y') }} Forkaqy Admin. All rights reserved.</p>
    </div>
</div>

@section('scripts')
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('.toggle-password').click(function() {
            const input = $(this).parent().find('input');
            const icon = $(this).find('i');
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    });
</script>
@endsection
@endsection