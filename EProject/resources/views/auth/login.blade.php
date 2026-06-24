@extends('User.layout')
@section('content')
    <div class="mobile-header-active mobile-header-wrapper-style">
        <!-- Your existing mobile header code remains the same -->
    </div>
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow">Home</a>
                    <span></span> Pages
                    <span></span> Login / Register
                </div>
            </div>
        </div>
        @if(@session('Message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">×</button>
          <strong>{{session('Message')}}</strong> 
        </div>

        <script>
          var closeButtons = document.querySelectorAll('.btn-close');
          closeButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
              btn.parentElement.style.display = 'none';
            });
          });
        </script>
        @endif
        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Left Side - Image -->
                    <div class="col-lg-6 d-none d-lg-block">
                        <div class="auth-image-wrapper">
                            <img src="assets/imgs/banner/login.PNG" alt="Login Image" class="img-fluid rounded-4 shadow" style="height: 650px; width: 100%; object-fit: cover;">
                        </div>
                    </div>
                    
                    <!-- Right Side - Form -->
                    <div class="col-lg-6">
                        <div class="auth-form-container">
                            <!-- Toggle Buttons -->
                            <div class="form-toggle text-center mb-5">
                                <button class="btn btn-switch active" data-form="login">Login</button>
                                <button class="btn btn-switch" data-form="register">Register</button>
                            </div>
                            
                            <!-- Login Form -->
                            <div id="login-form" class="auth-form glass-card p-5 border-radius-15">
                                <div class="text-center mb-4">
                                    <h3 class="mb-2" style="color: #4a5568; font-weight: 700;">Welcome Back</h3>
                                    <p class="text-muted">Sign in to continue your journey</p>
                                </div>
                                <x-validation-errors class="mb-4" />

                                @if (session('status'))
                                    <div class="mb-4 font-medium text-sm text-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <x-label for="email" value="{{ __('Email') }}" class="form-label" />
                                        <x-input id="email" class="form-control glass-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                    </div>

                                    <div class="mb-3">
                                        <x-label for="password" value="{{ __('Password') }}" class="form-label" />
                                        <x-input id="password" class="form-control glass-input" type="password" name="password" required autocomplete="current-password" />
                                    </div>

                                    <div class="mb-3 d-flex justify-content-between align-items-center">
                                        <div class="form-check">
                                            <x-checkbox id="remember_me" name="remember" class="form-check-input" />
                                            <label class="form-check-label ms-2" for="remember_me">
                                                {{ __('Remember me') }}
                                            </label>
                                        </div>
                                        @if (Route::has('password.request'))
                                            <a class="text-primary text-decoration-none" href="{{ route('password.request') }}">
                                                {{ __('Forgot password?') }}
                                            </a>
                                        @endif
                                    </div>

                                    <div class="d-grid mb-3">
                                        <x-button class="btn btn-primary btn-glass">
                                            {{ __('Log in') }}
                                        </x-button>
                                    </div>

                                    <div class="divider my-4">
                                        <div class="divider-text">or continue with</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <a href="https://www.facebook.com/login" class="btn btn-outline-primary w-100">
                                                <i class="fab fa-facebook-f me-2"></i> Facebook
                                            </a>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <a href="/google/auth" class="btn btn-outline-danger w-100">
                                                <i class="fab fa-google me-2"></i> Google
                                            </a>
                                        </div>
                                    </div>

                                    <div class="text-center mt-4">
                                        <p class="mb-0">Don't have an account? 
                                            <a href="#" class="text-primary fw-semibold switch-to-register">Sign Up</a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Register Form (Hidden by default) -->
                            <div id="register-form" class="auth-form glass-card p-5 border-radius-15" style="display: none;">
                                <div class="text-center mb-4">
                                    <h3 class="mb-2" style="color: #4a5568; font-weight: 700;">Create an Account</h3>
                                    <p class="text-muted">Join us today and unlock exclusive benefits</p>
                                </div>
                                <x-validation-errors class="mb-4" />

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <x-label for="name" value="{{ __('Name') }}" class="form-label" />
                                        <x-input id="name" class="form-control glass-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                                    </div>

                                    <div class="mb-3">
                                        <x-label for="email" value="{{ __('Email') }}" class="form-label" />
                                        <x-input id="email" class="form-control glass-input" type="email" name="email" :value="old('email')" required autocomplete="username" />
                                    </div>

                                    <div class="mb-3">
                                        <x-label for="password" value="{{ __('Password') }}" class="form-label" />
                                        <x-input id="password" class="form-control glass-input" type="password" name="password" required autocomplete="new-password" />
                                    </div>

                                    <div class="mb-4">
                                        <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" class="form-label" />
                                        <x-input id="password_confirmation" class="form-control glass-input" type="password" name="password_confirmation" required autocomplete="new-password" />
                                    </div>

                                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                                        <div class="mb-3 form-check">
                                            <x-checkbox name="terms" id="terms" required class="form-check-input" />
                                            <label class="form-check-label" for="terms">
                                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="text-primary">'.__('Terms of Service').'</a>',
                                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="text-primary">'.__('Privacy Policy').'</a>',
                                                ]) !!}
                                            </label>
                                        </div>
                                    @endif

                                    <div class="d-grid mb-3">
                                        <x-button class="btn btn-primary btn-glass">
                                            {{ __('Register') }}
                                        </x-button>
                                    </div>

                                    <div class="text-center">
                                        <p class="mb-0">Already have an account? 
                                            <a href="#" class="text-primary fw-semibold switch-to-login">Sign In</a>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <style>
        .auth-image-wrapper {
            padding-right: 2rem;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.25);
        }
        
        .glass-input {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        .btn-glass {
            background: rgba(99, 102, 241, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-glass:hover {
            background: rgba(99, 102, 241, 1);
            transform: translateY(-2px);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: rgba(0, 0, 0, 0.1);
        }
        
        .divider-text {
            padding: 0 10px;
            color: #6b7280;
        }
        
        .form-toggle {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
        
        .btn-switch {
            background: transparent;
            border: none;
            padding: 0.5rem 2rem;
            font-weight: 600;
            color: #6b7280;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .btn-switch.active {
            color: #4f46e5;
        }
        
        .btn-switch.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #4f46e5;
            border-radius: 3px;
        }
        
        @media (max-width: 992px) {
            .auth-image-wrapper {
                display: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form toggle functionality
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const loginBtn = document.querySelector('[data-form="login"]');
            const registerBtn = document.querySelector('[data-form="register"]');
            const switchToRegister = document.querySelector('.switch-to-register');
            const switchToLogin = document.querySelector('.switch-to-login');
            
            function showLogin() {
                loginForm.style.display = 'block';
                registerForm.style.display = 'none';
                loginBtn.classList.add('active');
                registerBtn.classList.remove('active');
            }
            
            function showRegister() {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                loginBtn.classList.remove('active');
                registerBtn.classList.add('active');
            }
            
            loginBtn.addEventListener('click', showLogin);
            registerBtn.addEventListener('click', showRegister);
            switchToRegister.addEventListener('click', showRegister);
            switchToLogin.addEventListener('click', showLogin);
        });
    </script>
@endsection