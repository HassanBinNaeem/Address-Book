<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .invoice-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="invoice-box">
            <h2 class="mb-4">🧾 Invoice - Order #{{ $order->order_number }}</h2>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Customer Details</h5>
                    <p class="mb-1"><strong>Name:</strong> {{ $order->user->name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->user->email }}</p>
                    <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Order Info</h5>
                    <p class="mb-1"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                    <p class="mb-1"><strong>Payment:</strong> {{ ucfirst($order->payment_status) }}</p>
                    <p class="mb-1"><strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
            </div>

            <h5 class="mb-3">🛍 Ordered Items</h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>PKR {{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>PKR {{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end">
                <p><strong>Subtotal:</strong> PKR {{ number_format($order->subtotal, 2) }}</p>
                <p><strong>Shipping:</strong> PKR {{ number_format($order->shipping, 2) }}</p>
                <h5><strong>Total:</strong> PKR {{ number_format($order->total, 2) }}</h5>
            </div>

            <h5 class="mt-4">📬 Shipping Address</h5>
            <p>
                {{ $order->address->address }}<br>
                {{ $order->address->city }}, {{ $order->address->country }}<br>
                Phone: {{ $order->address->cellphone }}
            </p>

            <p class="mt-4">Thank you for shopping with us!<br><strong>{{ config('app.name') }}</strong></p>
        </div>
    </div>
</body>
</html>
