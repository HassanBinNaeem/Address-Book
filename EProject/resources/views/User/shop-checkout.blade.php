@extends('User.layout')
@section('content')

<style>
    .is-invalid {
        border-color: #fa755a;
    }
    .payment-option {
        margin-bottom: 15px;
    }
    .card-wrapper {
        border: 1px solid #e0e0e0;
        padding: 20px;
        border-radius: 8px;
        margin-top: 15px;
        background: #f9f9f9;
    }
    .StripeElement {
        box-sizing: border-box;
        padding: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: white;
        height: 44px;
    }
    .StripeElement--focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
    .StripeElement--invalid {
        border-color: #fa755a;
    }
    .error-message {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 10px;
    }
    .payment-status {
        padding: 15px;
        margin: 20px 0;
        border-radius: 4px;
        display: none;
    }
    .payment-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .payment-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    #button-spinner {
        display: none;
        margin-left: 10px;
    }
    #card-payment-container {
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .address-option {
        margin-bottom: 15px;
        padding: 15px;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .address-option:hover {
        border-color: #80bdff;
        background-color: #f5f9ff;
    }
    .address-option.selected {
        border-color: #4CAF50;
        background-color: #e8f5e9;
    }
    .new-address-form {
        margin-top: 20px;
        padding: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 5px;
        display: none;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 15px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
    }
    .form-check-label {
        font-weight: 500;
        margin-left: 8px;
    }
    .order_table th, .order_table td {
        padding: 10px;
        vertical-align: middle;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        background: #fff;
    }
    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
    }
    #save-address-btn {
        width: 100%;
        padding: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    #save-address-btn:hover {
        background-color: #f8f9fa;
    }
    #save-address-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    .list-group-item {
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .badge.bg-success {
        background-color: #28a745;
    }
    .section-divider {
        margin: 40px 0;
        border-top: 1px solid #eee;
    }
</style>

<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ url('/') }}" rel="nofollow">Home</a>
                <span></span> Shop
                <span></span> Checkout
            </div>
        </div>
    </div>

    <section class="mt-50 mb-50">
        <div class="container">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="payment-status" class="payment-status"></div>

            <!-- Address Section -->
            <div class="card mb-5">
                <div class="card-body">
                    <h2 class="mb-4">Shipping Address</h2>
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Add New Address Form -->
                    <div class="mb-5">
                        <h4>Add New Address</h4>
                        <form method="POST" action="{{ route('address.store') }}" id="address-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name*</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email*</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Address*</label>
                                <input type="text" name="address" class="form-control" required>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>City*</label>
                                        <input type="text" name="city" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Country*</label>
                                        <input type="text" name="country" class="form-control" value="Pakistan" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <input type="text" name="category" class="form-control" placeholder="Personal/Business">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cellphone*</label>
                                        <input type="text" name="cellphone" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Work Phone</label>
                                        <input type="text" name="workphone" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Date of Birth</label>
                                        <input type="date" name="dateofbirth" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Remarks</label>
                                        <input type="text" name="remarks" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_default" id="is_default" class="form-check-input">
                                <label for="is_default" class="form-check-label">Set as default address</label>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Address</button>
                        </form>
                    </div>

                    <!-- List of Addresses -->
                    <div>
                        <h4>Select Shipping Address</h4>
                        
                        @if($addresses->isEmpty())
                            <p>No addresses saved yet. Please add an address above.</p>
                        @else
                            <form id="address-selection-form">
                                <div class="list-group">
                                    @foreach($addresses as $address)
                                        <label class="list-group-item address-option">
                                            <input type="radio" name="selected_address" value="{{ $address->id }}" 
                                                {{ $address->is_default ? 'checked' : '' }} 
                                                class="form-check-input me-2">
                                            <div>
                                                <h5>{{ $address->name }}</h5>
                                                <p>{{ $address->address }}, {{ $address->city }}, {{ $address->country }}</p>
                                                <p>Phone: {{ $address->cellphone }} 
                                                    @if($address->workphone) | Work: {{ $address->workphone }} @endif
                                                </p>
                                                <p>
                                                    @if($address->dateofbirth) DOB: {{ $address->dateofbirth }} @endif
                                                    @if($address->category) | Category: {{ $address->category }} @endif
                                                </p>
                                                @if($address->remarks) <p>Remarks: {{ $address->remarks }}</p> @endif
                                                @if($address->is_default)
                                                    <span class="badge bg-success">Default</span>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Divider between sections -->
            <div class="section-divider"></div>

            <!-- Checkout Section -->
            <form id="checkout-form" method="post" action="{{ route('checkout.process') }}">
                @csrf
                <div class="row">
                    <!-- Order & Payment -->
                    <div class="col-md-12">
                        <div class="card shadow-sm border-0 p-4">
                            <h4 class="mb-4">Your Order</h4>
                            <div class="table-responsive order_table text-center mb-4">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th colspan="2">Product</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
                                            <tr>
                                                <td class="image product-thumbnail">
                                                    <img src="{{ asset('storage/' . $item->product->ProductImage) }}" alt="{{ $item->product->ProductName }}" style="width: 50px;">
                                                </td>
                                                <td>
                                                    <h5>{{ $item->product->ProductName }}</h5> 
                                                    <span class="product-qty">x {{ $item->Quantity }}</span>
                                                </td>
                                                <td>PKR {{ number_format($item->TotalPrice, 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th>SubTotal</th>
                                            <td colspan="2">PKR {{ number_format($subtotal, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Shipping</th>
                                            <td colspan="2"><em>PKR {{ number_format($shipping, 2) }}</em></td>
                                        </tr>
                                        <tr>
                                            <th>Total</th>
                                            <td colspan="2">
                                                <span class="font-xl text-brand fw-900">PKR {{ number_format($total, 2) }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Hidden address input -->
                           <input type="hidden" name="selected_address" id="selected-address-id" value="">

                            <!-- Payment Methods -->
                          <!-- Add this to the head section -->
@if(config('services.stripe.key'))
    <script src="https://js.stripe.com/v3/"></script>
@endif

<!-- Update the payment methods section -->
<div class="mb-4">
    <h5>Payment Method</h5>
    <div class="custome-radio payment-option">
        <input class="form-check-input" required type="radio" name="payment_method" id="cash_on_delivery" value="cash_on_delivery" checked>
        <label class="form-check-label" for="cash_on_delivery">Cash on Delivery</label>
    </div>
    <div class="custome-radio payment-option">
        <input class="form-check-input" required type="radio" name="payment_method" id="card_payment" value="card_payment">
        <label class="form-check-label" for="card_payment">Credit/Debit Card</label>
        <div id="card-payment-container" style="display: none;">
            <div class="card-wrapper">
                <label>Card Details</label>
                <div id="card-element" class="StripeElement"></div>
                <div id="card-errors" role="alert" class="error-message"></div>
                <input type="hidden" id="payment-intent-id" name="payment_intent_id">
            </div>
        </div>
    </div>
</div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 d-flex justify-content-center align-items-center gap-2" id="submit-button">
                                <span id="button-text">Place Order</span>
                                <span id="button-spinner">
                                    <i class="fa fa-spinner fa-spin"></i> Processing...
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>

<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stripe = Stripe("{{ config('services.stripe.key') }}");
    const elements = stripe.elements();
    const card = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#32325d',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                '::placeholder': { color: '#aab7c4' }
            },
            invalid: { color: '#fa755a', iconColor: '#fa755a' }
        },
        hidePostalCode: true
    });

    card.mount('#card-element');

    card.addEventListener('change', function(event) {
        const displayError = document.getElementById('card-errors');
        displayError.textContent = event.error ? event.error.message : '';
    });

    // Toggle card payment fields
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('card-payment-container').style.display = 
                this.value === 'card_payment' ? 'block' : 'none';
        });
    });

    // Address selection
    document.querySelectorAll('.address-option').forEach(option => {
        option.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            document.getElementById('selected-address-id').value = radio.value;
        });
    });

    // Form submission
    const form = document.getElementById('checkout-form');
    form.addEventListener('submit', async function(event) {
        event.preventDefault();
        
        const submitButton = document.getElementById('submit-button');
        submitButton.disabled = true;
        document.getElementById('button-text').style.display = 'none';
        document.getElementById('button-spinner').style.display = 'inline-block';
        
        // Validate address selection
        const addressId = document.getElementById('selected-address-id').value;
        if (!addressId) {
            alert('Please select an address');
            resetButtonState();
            return;
        }

        // Handle card payment if selected
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        
        if (paymentMethod === 'card_payment') {
            const { error, paymentMethod: pm } = await stripe.createPaymentMethod({
                type: 'card',
                card: card
            });
            
            if (error) {
                document.getElementById('card-errors').textContent = error.message;
                resetButtonState();
                return;
            }
            
            // Add payment method to form
            const paymentMethodInput = document.createElement('input');
            paymentMethodInput.setAttribute('type', 'hidden');
            paymentMethodInput.setAttribute('name', 'payment_method_id');
            paymentMethodInput.setAttribute('value', pm.id);
            form.appendChild(paymentMethodInput);
        }
        
        // Submit the form
        form.submit();
    });

    function resetButtonState() {
        document.getElementById('button-text').style.display = 'inline';
        document.getElementById('button-spinner').style.display = 'none';
        document.getElementById('submit-button').disabled = false;
    }
});
</script>
@endsection