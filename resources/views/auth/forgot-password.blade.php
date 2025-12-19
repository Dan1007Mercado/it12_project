@extends('layouts.app')

@section('guest_full_width', 'true')

@section('content')
<style>
    .auth-page {
        min-height: calc(100vh - 76px);
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #00B8D4 0%, #01579B 50%, #0097A7 100%);
        position: relative;
        overflow: hidden;
        padding: 2rem 1rem;
    }
    
    .auth-page::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        opacity: 0.3;
        z-index: 0;
    }
    
    .auth-container {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 450px;
    }
    
    .auth-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 2rem;
        padding: 3rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: slideUp 0.6s ease-out;
    }
    
    .auth-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    
    .auth-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #00B8D4, #01579B);
        border-radius: 50%;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(0, 184, 212, 0.3);
    }
    
    .auth-logo i {
        font-size: 2rem;
        color: white;
    }
    
    .auth-header h2 {
        font-size: 2rem;
        font-weight: 800;
        color: #01579B;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }
    
    .auth-header p {
        color: #606f7b;
        font-size: 1rem;
        margin: 0;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .input-wrapper {
        position: relative;
    }
    
    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #00B8D4;
        font-size: 1.1rem;
        z-index: 2;
    }
    
    .form-control {
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #CFD8DC;
        border-radius: 0.75rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #F5F5F5;
    }
    
    .btn-auth {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #00B8D4, #01579B);
        border: none;
        border-radius: 0.75rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(0, 184, 212, 0.3);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 184, 212, 0.4);
        background: linear-gradient(135deg, #01579B, #00B8D4);
    }
    
    .btn-outline {
        background: transparent;
        border: 2px solid #00B8D4;
        color: #00B8D4;
        box-shadow: none;
    }
    
    .btn-outline:hover {
        background: rgba(0, 184, 212, 0.1);
    }
    
    .auth-links {
        text-align: center;
        margin-top: 1.5rem;
        color: #606f7b;
    }
    
    .auth-links a {
        color: #00B8D4;
        text-decoration: none;
        font-weight: 500;
        margin: 0 0.5rem;
    }
    
    .info-box {
        background: rgba(0, 184, 212, 0.1);
        border: 2px solid #00B8D4;
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    
    .info-box p {
        margin: 0;
        font-size: 0.9rem;
        color: #2c3e50;
    }
</style>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="bi bi-key"></i>
                </div>
                <h2>Forgot Password</h2>
                <p>Enter your email to reset your password</p>
            </div>

            @if (session('status'))
                <div class="info-box">
                    <p><i class="bi bi-check-circle-fill text-success me-2"></i>{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input 
                            id="email" 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autocomplete="email"
                            placeholder="Enter your email address"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-auth btn-outline flex-grow-1">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back to Login</span>
                    </a>
                    <button type="submit" class="btn btn-auth flex-grow-1">
                        <i class="bi bi-send"></i>
                        <span>{{ __('Send Reset Link') }}</span>
                    </button>
                </div>
            </form>

            <div class="auth-links">
                Remember your password? <a href="{{ route('login') }}">Login here</a>
                <br>
                <small>Contact admin for password reset: admin@gmail.com</small>
            </div>
        </div>
    </div>
</div>
@endsection