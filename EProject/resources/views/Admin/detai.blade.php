

@extends('Admin.layout')

@section('content')
       <section class="content-main">
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <div>
                <h2 class="fw-bold mb-1">Order #{{ $order->order_number }}</h2>
                <p class="text-muted small">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
            </div>
<form method="POST" action="{{ route('orders.updateStatus', $order->id) }}" class="d-flex gap-2 align-items-center flex-wrap">
    @csrf
    <select name="status" class="form-select form-select-sm w-auto">
        <option disabled>Update Status</option>
        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
    <button class="btn btn-sm btn-success">Save</button>
    <a href="#" class="btn btn-sm btn-outline-secondary" title="Print"><i class="material-icons">print</i></a>
</form>

        </div>

        <!-- Order Overview Panels -->
        <div class="row g-3 mb-4">
            <!-- Customer Info -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 border-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="fw-semibold mb-2 text-muted">Customer Info</h6>
                            <p class="mb-0 small">
                                <strong>{{ $order->user->name }}</strong><br>
                                {{ $order->user->email }}<br>
                                {{ $order->address->cellphone }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('orders.sendInvoice', $order->id) }}">
    @csrf
    <button type="submit" class="btn btn-sm btn-outline-primary" title="Email Invoice">
        <i class="bi bi-envelope"></i> Email Invoice
    </button>
</form>

                        <!-- WhatsApp Dropdown -->
                        <div class="dropdown text-end">
                            <button class="btn btn-sm btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fab fa-whatsapp me-1"></i> WhatsApp
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                               <li>
           <!-- Replace this in your dropdown menu items -->
<a 
    class="dropdown-item" 
    href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->address->cellphone) }}?text={{ urlencode('Hello ' . $order->user->name . ', your order #' . $order->order_number . ' has been confirmed.') }}" 
    target="_blank">
    ✅ Order Confirmation
</a>
        </li>
        <li>
            <a 
                class="dropdown-item" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', your order #' . $order->order_number . ' is out for delivery.') }}" 
                target="_blank">
                🚚 Out for Delivery
            </a>
        </li>
                                    
                                <li>
            <a 
                class="dropdown-item text-danger" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', we regret to inform you that order #' . $order->order_number . ' has been cancelled.') }}" 
                target="_blank">
                ❌ Order Cancelled
            </a>
        </li>
        <li>
            <a 
                class="dropdown-item text-success" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', your order #' . $order->order_number . ' has been successfully delivered. Thank you for shopping with us!') }}" 
                target="_blank">
                📦 Order Delivered
            </a>
        </li>
        <li>
            <a 
                class="dropdown-item text-primary" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', we hope you’re enjoying your order #' . $order->order_number . '. We’d love to hear your feedback!') }}" 
                target="_blank">
                💬 Request Feedback
            </a>
        </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Status -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 border-0">
                    <h6 class="fw-semibold mb-2 text-muted">Order Status</h6>
                    <p class="mb-0 small">
                        <strong>Payment:</strong> {{ ucfirst($order->payment_status) }}<br>
                        <strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}<br>
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 border-0">
                    <h6 class="fw-semibold mb-2 text-muted">Shipping Address</h6>
                    <p class="mb-0 small">
                        {{ $order->address->address }}<br>
                        {{ $order->address->city }}, {{ $order->address->country }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow-sm border-0 mb-4 p-3">
            <h6 class="fw-bold mb-3">Ordered Items</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/' . $item->product->ProductImage) }}" width="40" height="40" class="rounded me-2">
                                    <span>{{ $item->product_name }}</span>
                                </div>
                            </td>
                            <td>PKR {{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">PKR {{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-light">
                            <td colspan="4">
                                <div class="d-flex justify-content-end">
                                    <div class="text-end" style="max-width: 300px;">
                                        <dl class="row mb-1">
                                            <dt class="col-6">Subtotal:</dt>
                                            <dd class="col-6">PKR {{ number_format($order->subtotal, 2) }}</dd>

                                            <dt class="col-6">Shipping:</dt>
                                            <dd class="col-6">PKR {{ number_format($order->shipping, 2) }}</dd>

                                            <dt class="col-6 fw-bold">Grand Total:</dt>
                                            <dd class="col-6 fw-bold text-success">PKR {{ number_format($order->total, 2) }}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Info & Notes -->
        <div class="row">
            <div class="col-lg-4 offset-lg-8">
                <div class="card shadow-sm border-0 p-3 mb-3">
                    <h6 class="fw-bold mb-3">Payment Info</h6>
                    <p class="small mb-0">
                        @if($order->payment_method == 'card_payment')
                        <img src="{{ asset('assets/imgs/card-brands/2.png') }}" height="20" class="me-1"> MasterCard **** **** 4768<br>
                        @endif
                        <strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}<br>
                        <strong>Status:</strong><span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>

               
            </div>
        </div>
    </div>
</section> @endsection