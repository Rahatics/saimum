@extends('layouts.auth')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3">
    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-5">
                <div class="logo-wrapper mb-4">
                    <div class="logo-circle">
                        <i class="fas fa-mosque"></i>
                    </div>
                </div>
                <h1 class="login-title">স্বাগতম</h1>
                <p class="login-subtitle">আপনার অ্যাডমিন অ্যাকাউন্টে সাইন ইন করুন</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <div class="form-group mb-4">
                    <label class="form-label">ইমেইল ঠিকানা</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            autofocus
                            placeholder="আপনার ইমেইল লিখুন">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block mt-2">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label class="form-label d-flex justify-content-between">
                        <span>পাসওয়ার্ড</span>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-password">ভুলে গেছেন?</a>
                        @endif
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="আপনার পাসওয়ার্ড লিখুন">
                        <i class="fas fa-eye toggle-password"></i>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block mt-2">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        আমাকে মনে রাখুন
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg mb-4">
                    <span>সাইন ইন</span>
                    <i class="fas fa-arrow-right ms-2"></i>
                </button>

                <div class="text-center">
                    <a href="/" class="back-to-home">
                        <i class="fas fa-arrow-left me-2"></i>
                        হোমে ফিরে যান
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    :root {
        --primary-color: #ff751f;
        --primary-hover: #e06418;
        --secondary: #2d3748;
        --light: #f8f9fa;
        --dark: #1a202c;
        --gray: #718096;
        --gray-light: #e2e8f0;
        --success: #48bb78;
        --danger: #f56565;
        --border-radius: 16px;
        --box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        background-attachment: fixed;
        font-family: 'Hind Siliguri', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-container {
        width: 100%;
        max-width: 450px;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: var(--border-radius);
        padding: 3rem;
        box-shadow: var(--box-shadow);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: var(--transition);
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.3);
    }

    .logo-wrapper {
        display: flex;
        justify-content: center;
    }

    .logo-circle {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(255, 117, 31, 0.3);
    }

    .logo-circle i {
        font-size: 2rem;
        color: white;
    }

    .login-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--secondary);
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }

    .login-subtitle {
        color: var(--gray);
        font-size: 1rem;
        font-weight: 400;
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: var(--secondary);
        font-size: 0.95rem;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 1rem;
        z-index: 2;
    }

    .form-control {
        width: 100%;
        padding: 1rem 1.25rem 1rem 3.5rem;
        font-size: 1rem;
        border: 2px solid var(--gray-light);
        border-radius: 12px;
        transition: var(--transition);
        background: white;
        color: var(--secondary);
        height: 3.5rem;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(255, 117, 31, 0.2);
        outline: none;
    }

    .toggle-password {
        position: absolute;
        right: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 1rem;
        cursor: pointer;
        z-index: 2;
    }

    .form-control:focus + .toggle-password,
    .form-control:focus ~ .toggle-password {
        color: var(--primary-color);
    }

    .forgot-password {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .forgot-password:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }

    .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.15rem;
        border: 2px solid var(--gray-light);
        border-radius: 6px;
        transition: var(--transition);
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .form-check-label {
        margin-left: 0.75rem;
        color: var(--secondary);
        font-weight: 400;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        border: none;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 12px;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-primary:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 100%);
        transition: var(--transition);
        z-index: 1;
    }

    .btn-primary:hover:before {
        width: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(255, 117, 31, 0.4);
    }

    .btn-primary span,
    .btn-primary i {
        position: relative;
        z-index: 2;
    }

    .back-to-home {
        color: var(--gray);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
    }

    .back-to-home:hover {
        color: var(--primary-color);
        text-decoration: none;
    }

    .invalid-feedback {
        color: var(--danger);
        font-size: 0.875rem;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    @media (max-width: 576px) {
        .login-card {
            padding: 2rem;
            margin: 1rem;
        }

        .login-title {
            font-size: 1.5rem;
        }

        .logo-circle {
            width: 70px;
            height: 70px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('input[name="password"]');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }

        // Form submission animation
        const loginForm = document.querySelector('.login-form');
        const loginButton = document.querySelector('.btn-primary');

        if (loginForm && loginButton) {
            loginForm.addEventListener('submit', function() {
                loginButton.innerHTML = '<span>সাইন ইন করা হচ্ছে...</span>';
                loginButton.disabled = true;
            });
        }
    });
</script>
@endsection
