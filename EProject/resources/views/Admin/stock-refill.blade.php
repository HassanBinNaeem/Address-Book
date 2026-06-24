@extends('admin.layout')

@section('content')
<div class="content-main">
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Low Stock Products</h2>
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Vendor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/'.$product->ProductImage) }}" width="40" height="40" class="rounded me-2">
                                    <span>{{ $product->ProductName }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->ProductStock < 5 ? 'danger' : 'warning' }}">
                                    {{ $product->ProductStock }}
                                </span>
                            </td>
                            <td>{{ $product->vendor->VendorName ?? 'No Vendor' }}</td>
                            <td>
                                @if($product->vendor && $product->vendor->VendorPhone)
                                @php
                                    $phone = \App\Http\Controllers\StockRefillController::formatWhatsAppNumber($product->vendor->VendorPhone);
                                @endphp
                                @if($phone)
                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fab fa-whatsapp me-1"></i> Contact
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ $product->whatsapp_refill_url }}" target="_blank">
                                                📦 Request Refill
                                            </a>
                                        </li>
                                      
                                        <li>
                                            <a class="dropdown-item" 
                                               href="https://wa.me/{{ $phone }}?text={{ urlencode('Hello ' . $product->vendor->VendorName . ', I would like to inquire about product availability for ' . $product->ProductName) }}" 
                                               target="_blank">
                                                💬 General Inquiry
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" 
                                               href="https://wa.me/{{ $phone }}?text={{ urlencode('Hello ' . $product->vendor->VendorName . ', can you provide current price for ' . $product->ProductName . '?') }}" 
                                               target="_blank">
                                                💰 Price Inquiry
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                @else
                                <span class="text-muted">Invalid phone number</span>
                                @endif
                                @else
                                <span class="text-muted">No contact info</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection