@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sales Overview</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter active" data-range="7days">Last 7 Days</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="30days">Last 30 Days</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="90days">Last 90 Days</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="year">This Year</button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Sales</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalSales">PKR {{ number_format($totalSales, 2) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-currency-exchange fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Orders</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalOrders">{{ $totalOrders }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-cart-check fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Avg. Order Value</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="avgOrderValue">PKR {{ $totalOrders > 0 ? number_format($totalSales/$totalOrders, 2) : '0.00' }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-graph-up fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Date Range</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $startDate }} to {{ $endDate }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-calendar-range fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sales Chart -->


<!-- Top Buyers and Products -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top 5 Buyers</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_slice($topBuyers->toArray(), 0, 5) as $buyer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary text-white me-2">
                                            {{ strtoupper(substr($buyer['name'], 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $buyer['name'] }}</div>
                                            <small class="text-muted">{{ $buyer['email'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $buyer['orders_count'] }}</td>
                                <td class="font-weight-bold">PKR {{ number_format($buyer['total_spent'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('sales.buyers') }}" class="btn btn-primary btn-block mt-2">View All Top Buyers</a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top 5 Products</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_slice($topProducts->toArray(), 0, 5) as $product)
                            <tr>
                                <td>{{ $product['product_name'] }}</td>
                                <td>{{ $product['total_quantity'] }}</td>
                                <td class="font-weight-bold">PKR {{ number_format($product['total_revenue'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('sales.products') }}" class="btn btn-primary btn-block mt-2">View All Top Products</a>
            </div>
        </div>
    </div>
</div>
@endsection