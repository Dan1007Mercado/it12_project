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
        max-width: 500px;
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
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .auth-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    
    .auth-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #00B8D4, #01579B);
        border-radius: 50%;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(0, 184, 212, 0.3);
        position: relative;
    }
    
    .auth-logo .water-drop {
        width: 50px;
        height: 50px;
        background-color: white;
        border-radius: 50% 50% 50% 0;
        transform: rotate(45deg);
        animation: dropPulse 2s infinite;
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
    
    .form-control:focus {
        border-color: #00B8D4;
        background-color: white;
        box-shadow: 0 0 0 0.2rem rgba(0, 184, 212, 0.15);
        outline: none;
    }
    
    .form-control.is-invalid {
        border-color: #e3342f;
    }
    
    .invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.875rem;
        color: #e3342f;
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
    
    .btn-auth:active {
        transform: translateY(0);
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
    
    .auth-links a:hover {
        text-decoration: underline;
    }
    
    .info-box {
        background: rgba(0, 184, 212, 0.1);
        border: 2px solid #00B8D4;
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .info-box h6 {
        color: #01579B;
        margin-bottom: 0.5rem;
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
                    <div class="water-drop"></div>
                </div>
                <h2>Create Account</h2>
                <p>Register new user account</p>
            </div>

            <div class="info-box">
                <h6><i class="bi bi-shield-lock me-2"></i>Master Admin Verification Required</h6>
                <p>You need master admin credentials to create new accounts.</p>
                <p class="mb-0 small">Master Admin: admin@gmail.com / admin123</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="master_email" class="form-label">Master Admin Email <span class="text-danger">*</span></label>
                    <div class="input-wrapper">
                        <i class="bi bi-shield input-icon"></i>
                        <input 
                            id="master_email" 
                            type="email" 
                            class="form-control @error('master_email') is-invalid @enderror" 
                            name="master_email" 
                            value="{{ old('master_email') }}" 
                            required 
                            placeholder="admin@gmail.com"
                        >
                    </div>
                    @error('master_email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="master_password" class="form-label">Master Admin Password <span class="text-danger">*</span></label>
                    <div class="input-wrapper">
                        <i class="bi bi-key input-icon"></i>
                        <input 
                            id="master_password" 
                            type="password" 
                            class="form-control @error('master_password') is-invalid @enderror" 
                            name="master_password" 
                            required 
                            placeholder="Master admin password"
                        >
                    </div>
                    @error('master_password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <hr class="my-4">

                <h5 class="text-primary mb-3">New User Details</h5>

                <div class="form-group">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <div class="input-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input 
                            id="name" 
                            type="text" 
                            class="form-control @error('name') is-invalid @enderror" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required 
                            autocomplete="name"
                            placeholder="Enter full name"
                        >
                    </div>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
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
                            placeholder="Enter email address"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input 
                            id="password" 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            placeholder="Enter password (min. 8 characters)"
                        >
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password-confirm" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input 
                            id="password-confirm" 
                            type="password" 
                            class="form-control" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            placeholder="Confirm password"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">User Role <span class="text-danger">*</span></label>
                    <div class="input-wrapper">
                        <i class="bi bi-person-badge input-icon"></i>
                        <select 
                            id="role" 
                            class="form-select @error('role') is-invalid @enderror" 
                            name="role" 
                            required
                        >
                            <option value="">Select Role</option>
                            <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner/Manager</option>
                            <option value="delivery" {{ old('role') == 'delivery' ? 'selected' : '' }}>Delivery Personnel</option>
                            <option value="helper" {{ old('role') == 'helper' ? 'selected' : '' }}>Helper/Staff</option>
                        </select>
                    </div>
                    @error('role')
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
                        <i class="bi bi-person-plus"></i>
                        <span>{{ __('Register') }}</span>
                    </button>
                </div>
            </form>

            <div class="auth-links">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </div>
        </div>
    </div>
</div>
@endsection