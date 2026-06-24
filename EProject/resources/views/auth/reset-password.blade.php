@extends('User.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .auth-container {
        max-width: 500px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .auth-logo {
        width: 80px;
        margin-bottom: 1rem;
    }
    
    .auth-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
    }
    
    .input-group {
        margin-bottom: 1.5rem;
    }
    
    .input-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #4a5568;
    }
    
    .input-field {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    
    .input-field:focus {
        outline: none;
        border-color: #4299e1;
        box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
    }
    
    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #a0aec0;
    }
    
    .submit-btn {
        width: 100%;
        padding: 0.75rem;
        background-color: #4299e1;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .submit-btn:hover {
        background-color: #3182ce;
    }
    
    .validation-errors {
        color: #e53e3e;
        background-color: #fff5f5;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        border: 1px solid #fed7d7;
    }
    
    .password-wrapper {
        position: relative;
    }
</style>

<div class="auth-container">
    <div class="auth-header">
 
        <h1 class="auth-title">Reset Your Password</h1>
    </div>

    <x-validation-errors class="validation-errors" />

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="input-group">
            <label for="email" class="input-label">Email Address</label>
            <input id="email" class="input-field" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
        </div>

        <div class="input-group">
            <label for="password" class="input-label">New Password</label>
            <div class="password-wrapper">
                <input id="password" class="input-field" type="password" name="password" required autocomplete="new-password">
                <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
            </div>
        </div>

        <div class="input-group">
            <label for="password_confirmation" class="input-label">Confirm New Password</label>
            <div class="password-wrapper">
                <input id="password_confirmation" class="input-field" type="password" name="password_confirmation" required autocomplete="new-password">
                <i class="fas fa-eye password-toggle" onclick="togglePassword('password_confirmation')"></i>
            </div>
        </div>

        <button type="submit" class="submit-btn">
            Reset Password
        </button>
    </form>
</div>

<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.nextElementSibling;
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection