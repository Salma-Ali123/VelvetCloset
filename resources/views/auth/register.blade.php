@extends('layouts.app')

@section('content')
<div class="register-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="register-card">
                    <div class="register-header text-center">
                        <h2 class="register-title">Create Account</h2>
                        <p class="register-subtitle">Join Velvet Closet and start shopping</p>
                        <div class="divider"></div>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required autofocus>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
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

                            <div class="col-md-6 mb-4">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Optional: Password strength indicator -->
                        <div class="mb-4">
                            <div class="password-strength" id="passwordStrength">
                                <div class="strength-bar"></div>
                                <small class="strength-text"></small>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                            <label class="form-check-label" for="newsletter">
                                <i class="fas fa-envelope-open-text me-1"></i> Subscribe to receive updates and exclusive offers
                            </label>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" class="terms-link">Terms of Service</a> and 
                                <a href="#" class="terms-link">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="btn-register w-100">
                            <i class="fas fa-user-plus me-2"></i> Create Account
                        </button>

                        <div class="register-footer text-center mt-4">
                            <p class="mb-0">Already have an account? 
                                <a href="{{ route('login') }}" class="login-link">Sign In</a>
                            </p>
                        </div>
                    </form>

                    <div class="benefits-section mt-4 pt-3">
                        <div class="divider-text">
                            <span>Why join Velvet Closet?</span>
                        </div>
                        <div class="benefits-list">
                            <div class="benefit-item">
                                <i class="fas fa-gift"></i>
                                <span>10% off your first order</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-truck"></i>
                                <span>Free shipping on orders over E.G 2000</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-heart"></i>
                                <span>Save items to your wishlist</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-clock"></i>
                                <span>Early access to sales</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .register-section {
            background: linear-gradient(135deg, #fdfaf0 0%, #f5efe5 100%);
            min-height: calc(100vh - 76px);
            padding: 3rem 0;
        }.register-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }.register-header {
            margin-bottom: 2rem;
        }.register-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #5d4037;
            margin-bottom: 0.5rem;
        }.register-subtitle {
            color: #8d6e63;
            font-size: 0.9rem;
        }.divider {
            width: 50px;
            height: 2px;
            background: linear-gradient(90deg, #c4a747, #9e7e3a);
            margin: 1rem auto 0;
        }.form-label {
            font-weight: 500;
            color: #5d4037;
            margin-bottom: 0.5rem;
        }.input-group-text {
            background: #fefcf8;
            border: 1px solid #e0d5c0;
            border-right: none;
            color: #c4a747;
        }.form-control {
            border: 1px solid #e0d5c0;
            border-left: none;
            padding: 0.75rem;
            font-size: 0.95rem;
        }.form-control:focus {
            border-color: #c4a747;
            box-shadow: none;
        }.form-control:focus + .input-group-text {
            border-color: #c4a747;
        }.toggle-password {
            border: 1px solid #e0d5c0;
            border-left: none;
            background: white;
            color: #8d6e63;
        }.toggle-password:hover {
            background: #fefcf8;
            color: #c4a747;
        }.password-strength {
            margin-top: 0.5rem;
        }.strength-bar {
            height: 4px;
            background: #e0d5c0;
            border-radius: 2px;
            transition: all 0.3s;
        }
        .strength-bar.weak { width: 33%; background: #dc3545; }
        .strength-bar.medium { width: 66%; background: #ffc107; }
        .strength-bar.strong { width: 100%; background: #28a745; }
        .strength-text {
            font-size: 0.7rem;
            color: #8d6e63;
        }.form-check-input:checked {
            background-color: #c4a747;
            border-color: #c4a747;
        }.terms-link {
            color: #c4a747;
            text-decoration: none;
        }.terms-link:hover {
            text-decoration: underline;
        }.btn-register {
            background: #c4a747;
            color: white;
            border: none;
            padding: 0.875rem;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.3s;
        }.btn-register:hover {
            background: #9e7e3a;
            transform: translateY(-2px);
        }.login-link {
            color: #c4a747;
            text-decoration: none;
            font-weight: 500;
        }.login-link:hover {
            text-decoration: underline;
            color: #9e7e3a;
        }.divider-text {
            text-align: center;
            position: relative;
            margin: 1.5rem 0;
        } .divider-text:before,
        .divider-text:after {
            content: '';
            position: absolute;
            top: 50%;
            width: calc(50% - 90px);
            height: 1px;
            background: #e0d5c0;
        }.divider-text:before {
            left: 0;
        }.divider-text:after {
            right: 0;
        }.divider-text span {
            background: white;
            padding: 0 1rem;
            color: #8d6e63;
            font-size: 0.85rem;
        } .benefits-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }.benefit-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: #5d4037;
        }.benefit-item i {
            color: #c4a747;
            font-size: 1rem;
        }
        @media (max-width: 768px) {
            .register-card {
                padding: 1.5rem;
                margin: 0 1rem;
            }.register-title {
                font-size: 1.5rem;
            }.benefits-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
<script>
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

    const passwordInput = document.getElementById('password');
    const strengthBar = document.querySelector('.strength-bar');
    const strengthText = document.querySelector('.strength-text');

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;
            
            strengthBar.classList.remove('weak', 'medium', 'strong');
            
            if (strength <= 2) {
                strengthBar.classList.add('weak');
                strengthText.textContent = 'Weak password';
            } else if (strength <= 4) {
                strengthBar.classList.add('medium');
                strengthText.textContent = 'Medium password';
            } else {
                strengthBar.classList.add('strong');
                strengthText.textContent = 'Strong password';
            }
        });
    }
</script>
@endpush
@endsection