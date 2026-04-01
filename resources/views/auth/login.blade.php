@extends('layouts.app')

@section('content')
<div class="login-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="login-card">
                    <div class="login-header text-center">
                        <h2 class="login-title">Welcome Back</h2>
                        <p class="login-subtitle">Sign in to continue shopping</p>
                        <div class="divider"></div>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">
                                    Remember me
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn-login w-100">
                            <i class="fas fa-sign-in-alt me-2"></i> Sign In
                        </button>

                        <div class="login-footer text-center mt-4">
                            <p class="mb-0">Don't have an account? 
                                <a href="{{ route('register') }}" class="register-link">Create Account</a>
                            </p>
                        </div>
                    </form>

                    <!-- Alternative Login Options -->
                    <div class="alternative-login mt-4">
                        <div class="divider-text">
                            <span>Or continue with</span>
                        </div>
                        <div class="social-login">
                            <a href="#" class="social-btn google">
                                <i class="fab fa-google"></i> Google
                            </a>
                            <a href="#" class="social-btn facebook">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .login-section {
        background: linear-gradient(135deg, #fdfaf0 0%, #f5efe5 100%);
        min-height: calc(100vh - 76px);
        display: flex;
        align-items: center;
    }

    .login-card {
        background: white;
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }

    .login-header {
        margin-bottom: 2rem;
    }

    .login-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: #5d4037;
        margin-bottom: 0.5rem;
    }

    .login-subtitle {
        color: #8d6e63;
        font-size: 0.9rem;
    }

    .divider {
        width: 50px;
        height: 2px;
        background: linear-gradient(90deg, #c4a747, #9e7e3a);
        margin: 1rem auto 0;
    }

    .form-label {
        font-weight: 500;
        color: #5d4037;
        margin-bottom: 0.5rem;
    }

    .input-group-text {
        background: #fefcf8;
        border: 1px solid #e0d5c0;
        border-right: none;
        color: #c4a747;
    }

    .form-control {
        border: 1px solid #e0d5c0;
        border-left: none;
        padding: 0.75rem;
        font-size: 0.95rem;
    }

    .form-control:focus {
        border-color: #c4a747;
        box-shadow: none;
    }

    .form-control:focus + .input-group-text {
        border-color: #c4a747;
    }

    .toggle-password {
        border: 1px solid #e0d5c0;
        border-left: none;
        background: white;
        color: #8d6e63;
    }

    .toggle-password:hover {
        background: #fefcf8;
        color: #c4a747;
    }

    .form-check-input:checked {
        background-color: #c4a747;
        border-color: #c4a747;
    }

    .forgot-link {
        color: #c4a747;
        text-decoration: none;
        font-size: 0.85rem;
        transition: color 0.3s;
    }

    .forgot-link:hover {
        color: #9e7e3a;
        text-decoration: underline;
    }

    .btn-login {
        background: #c4a747;
        color: white;
        border: none;
        padding: 0.875rem;
        border-radius: 40px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-login:hover {
        background: #9e7e3a;
        transform: translateY(-2px);
    }

    .register-link {
        color: #c4a747;
        text-decoration: none;
        font-weight: 500;
    }

    .register-link:hover {
        text-decoration: underline;
        color: #9e7e3a;
    }

    .divider-text {
        text-align: center;
        position: relative;
        margin: 1.5rem 0;
    }

    .divider-text:before,
    .divider-text:after {
        content: '';
        position: absolute;
        top: 50%;
        width: calc(50% - 60px);
        height: 1px;
        background: #e0d5c0;
    }

    .divider-text:before {
        left: 0;
    }

    .divider-text:after {
        right: 0;
    }

    .divider-text span {
        background: white;
        padding: 0 1rem;
        color: #8d6e63;
        font-size: 0.85rem;
    }

    .social-login {
        display: flex;
        gap: 1rem;
    }

    .social-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem;
        border-radius: 40px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
    }

    .social-btn.google {
        background: #fff;
        border: 1px solid #e0d5c0;
        color: #5d4037;
    }

    .social-btn.google:hover {
        background: #f8f9fa;
        border-color: #c4a747;
    }

    .social-btn.facebook {
        background: #1877f2;
        color: white;
    }

    .social-btn.facebook:hover {
        background: #166fe5;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .login-card {
            padding: 1.5rem;
            margin: 0 1rem;
        }
        
        .login-title {
            font-size: 1.5rem;
        }
        
        .social-login {
            flex-direction: column;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
@endpush
@endsection