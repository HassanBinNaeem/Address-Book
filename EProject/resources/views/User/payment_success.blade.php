@extends('User.layout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<style>
    :root {
        --primary-color: #5e72e4;
        --secondary-color: #f7fafc;
        --success-color: #2dce89;
        --info-color: #11cdef;
        --warning-color: #fb6340;
    }
    
    .thank-you-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }
    
    .thank-you-card:hover {
        transform: translateY(-5px);
    }
    
    .hero-image {
        height: 180px;
        object-fit: cover;
        width: 100%;
    }
    
    .checkmark {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: block;
        stroke-width: 3;
        stroke: var(--success-color);
        stroke-miterlimit: 10;
        margin: 0 auto;
        box-shadow: inset 0 0 0 rgba(46, 204, 113, 0.4);
        animation: fill-green 0.4s ease-in-out 0.4s forwards, scale 0.3s ease-in-out 0.9s both;
    }
    
    .checkmark-circle {
        stroke-dasharray: 166;
        stroke-dashoffset: 166;
        stroke-width: 3;
        stroke-miterlimit: 10;
        stroke: var(--success-color);
        fill: none;
        animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }
    
    .checkmark-check {
        transform-origin: 50% 50%;
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }
    
    @keyframes stroke {
        100% { stroke-dashoffset: 0; }
    }
    
    @keyframes scale {
        0%, 100% { transform: none; }
        50% { transform: scale3d(1.1, 1.1, 1); }
    }
    
    @keyframes fill-green {
        100% { box-shadow: inset 0 0 0 40px rgba(46, 204, 113, 0); }
    }
    
    .progress-bar {
        height: 5px;
        background: linear-gradient(90deg, rgba(94,114,228,1) 0%, rgba(33,150,243,1) 100%);
    }
    
    .order-item {
        border-bottom: 1px solid #edf2f7;
        transition: all 0.3s ease;
    }
    
    .order-item:hover {
        background-color: #f8f9fe;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .social-icon:hover {
        transform: translateY(-3px);
    }
    
    .bg-facebook { background-color: #3b5998; }
    .bg-twitter { background-color: #1da1f2; }
    .bg-instagram { background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d); }
    .bg-whatsapp { background-color: #25d366; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="thank-you-card bg-white mb-5 animate__animated animate__fadeIn">
                
                <div class="p-4 p-md-5">
                    <!-- Animated Checkmark -->
                    <svg class="checkmark mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                        <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                        <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                    </svg>
                    
                    <h2 class="text-center mb-3 fw-bold">Thank You For Your Order!</h2>
                    <p class="text-center text-muted mb-4">Your order #{{ $order->order_number }} has been placed successfully. A confirmation email will be sent to your registered email address.</p>
                    
                    <div class="progress mb-4">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="alert alert-success bg-soft-success border-0 mb-4 animate__animated animate__fadeInUp">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle me-3 fs-4 text-success"></i>
                            <div>
                                <h6 class="mb-1 text-success">Order Confirmed</h6>
                                <p class="mb-0 small">
                                    @if($order->payment_method === 'card_payment')
                                        PKR {{ number_format($order->total, 2) }} paid via Credit Card
                                    @else
                                        PKR {{ number_format($order->total, 2) }} to be paid via Cash on Delivery
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body p-0">
                            @foreach($order->items as $item)
                            <div class="order-item p-3 d-flex">
                                <img src="{{ asset('storage/' . $item->product->ProductImage) }}" alt="{{ $item->product->ProductName }}" class="rounded-3 me-3" width="80" height="80">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item->product_name }}</h6>
                                    <p class="text-muted small mb-1">Qty: {{ $item->quantity }}</p>
                                    <span class="text-primary fw-bold">PKR {{ number_format($item->total, 2) }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Subtotal:</span>
                                <span>PKR {{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Shipping:</span>
                                <span>PKR {{ number_format($order->shipping, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold mt-2">
                                <span>Total:</span>
                                <span>PKR {{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-uppercase text-muted mb-3">Shipping Address</h6>
                                    <address class="mb-0">
                                        <strong>{{ $order->address->name }}</strong><br>
                                        {{ $order->address->address }}<br>
                                        {{ $order->address->city }}, {{ $order->address->country }}<br>
                                        Phone: {{ $order->address->cellphone }}
                                        @if($order->address->workphone)
                                            <br>Work: {{ $order->address->workphone }}
                                        @endif
                                    </address>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-uppercase text-muted mb-3">Delivery Updates</h6>
                                    <p>Your order will be processed within 1-2 business days.</p>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-truck me-3 text-primary"></i>
                                        <div>
                                            <h6 class="mb-0">Estimated Delivery</h6>
                                            <p class="mb-0 small text-muted">
                                                @php
                                                    $deliveryDate = now()->addDays(3)->format('M d') . ' - ' . now()->addDays(5)->format('M d, Y');
                                                @endphp
                                                {{ $deliveryDate }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                        <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2 flex-grow-1 flex-sm-grow-0 animate__animated animate__fadeInLeft">
                            <i class="fas fa-home me-2"></i> Back to Home
                        </a>
                        <a href="/productlayout" class="btn btn-outline-primary px-4 py-2 flex-grow-1 flex-sm-grow-0 animate__animated animate__fadeInRight">
                            <i class="fas fa-shopping-cart me-2"></i>Continue Shopping
                        </a>
                    </div>
                    
                    
                </div>
            </div>
            
            <div class="text-center text-muted small">
                <p>Need help? <a href="/contact" class="text-decoration-none">Contact our support team</a></p>
                <p class="mb-0">A heartfelt thank you for choosing our store. We appreciate your purchase. Happy Shopping!</p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Animate progress bar
    document.addEventListener('DOMContentLoaded', function() {
        const progressBar = document.querySelector('.progress-bar');
        let width = 0;
        const interval = setInterval(function() {
            if (width >= 100) {
                clearInterval(interval);
            } else {
                width++;
                progressBar.style.width = width + '%';
                progressBar.setAttribute('aria-valuenow', width);
            }
        }, 30);
    });
</script>


    @endsection