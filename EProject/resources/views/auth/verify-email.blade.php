@extends('User.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('assets/imgs/theme') }}">
<link rel="stylesheet" href="{{ asset('assets/imgs/theme/icons') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .verification-container {
        max-width: 540px;
        margin: 4rem auto;
        padding: 3rem 2rem;
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .verification-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .verification-icon {
        font-size: 2.75rem;
        color: #4299e1;
        background: rgba(66, 153, 225, 0.12);
        width: 85px;
        height: 85px;
        line-height: 85px;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
    }

    .verification-title {
        font-size: 1.9rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.75rem;
    }

    .verification-text {
        color: #4a5568;
        font-size: 1.05rem;
        line-height: 1.7;
    }

    .verification-success {
        background-color: #f0fff4;
        color: #276749;
        border: 1px solid #c6f6d5;
        padding: 1rem 1.25rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        font-size: 0.97rem;
        margin-top: 2rem;
    }

    .verification-success i {
        margin-right: 0.75rem;
        font-size: 1.25rem;
    }

    .verification-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 2.5rem;
        justify-content: space-between;
        align-items: center;
    }

    .verification-button {
        flex: 1;
        background-color: #4299e1;
        color: #fff;
        border: none;
        padding: 0.9rem 1.5rem;
        border-radius: 0.75rem;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(66, 153, 225, 0.2);
    }

    .verification-button:hover {
        background-color: #2b6cb0;
        transform: translateY(-1px);
        box-shadow: 0 6px 10px rgba(66, 153, 225, 0.25);
    }

    .verification-button i {
        margin-right: 0.6rem;
    }

    .verification-links {
        display: flex;
        gap: 1.25rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .verification-link {
        color: #4a5568;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        padding: 0.4rem 0;
        border-bottom: 2px solid transparent;
        transition: all 0.2s ease;
    }

    .verification-link:hover {
        color: #2d3748;
        border-bottom-color: #4299e1;
    }

    .verification-link i {
        margin-right: 0.5rem;
        font-size: 1rem;
    }

    @media (max-width: 640px) {
        .verification-container {
            margin: 2rem 1rem;
            padding: 2rem 1.25rem;
        }

        .verification-actions {
            flex-direction: column;
        }

        .verification-button {
            width: 100%;
        }

        .verification-links {
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1rem;
        }
    }
</style>

<div class="verification-container">
    <div class="verification-header">
        <div class="verification-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <h1 class="verification-title">Verify Your Email Address</h1>
        <p class="verification-text">
            We've sent a verification link to your email. Please click the link to complete registration. If not received, you can resend it below.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="verification-success">
            <i class="fas fa-check-circle"></i>
            {{ __('A new verification link has been sent to your email address.') }}
        </div>
    @endif

    <div class="verification-actions">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="verification-button">
                <i class="fas fa-paper-plane"></i>
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <div class="verification-links">
            <a href="{{ route('profile.show') }}" class="verification-link">
                <i class="fas fa-user-edit"></i> {{ __('Edit Profile') }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="verification-link" style="background: none; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
