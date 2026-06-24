@extends('admin.layout')

@section('content')
<style>
    /* Force horizontal scroll on small screens */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Prevent wide table columns from breaking responsiveness */
.table th,
.table td {
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    max-width: 200px;
}

</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Top Products Performance</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2" role="group" aria-label="Time Range">
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter active" data-range="7days">7D</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="30days">30D</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="90days">90D</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="year">1Y</button>
        </div>
    </div>
</div>





<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 py-3">
                <h6 class="m-0 fw-bold"><i class="fas fa-trophy me-2 text-warning"></i>Revenue Performance by Top 5 Products</h6>
            </div>
            <div class="card-body p-4">
                @php
                    // Ensure $topProducts is a collection before sorting and taking
                    if (!($topProducts instanceof \Illuminate\Support\Collection)) {
                        $topProducts = collect($topProducts);
                    }
                    // For progress bars, we still show top 5
                    $top5ProductsForProgress = $topProducts->sortByDesc('total_revenue')->take(5);
                    $maxRevenue = $top5ProductsForProgress->max('total_revenue');
                    
                    // For table highlighting, we now get the top 10 products
                    $topProductIds = $topProducts->sortByDesc('total_revenue')->take(10)->pluck('id')->toArray();
                @endphp
                
                @forelse($top5ProductsForProgress as $product)
                @php
                    $percentage = ($product->total_revenue / ($maxRevenue ?: 1)) * 100; // Prevent division by zero
                    $colorClass = match(true) {
                        $percentage >= 80 => 'bg-success',
                        $percentage >= 50 => 'bg-info',
                        $percentage >= 30 => 'bg-primary',
                        default => 'bg-secondary'
                    };
                @endphp
                
                <div class="mb-3 product-progress">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-dark fw-medium">{{ $product->product_name }}</span>
                        <span class="text-dark fw-bold">PKR {{ number_format($product->total_revenue, 0) }}</span>
                    </div>
                    <div class="progress" style="height: 15px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated {{ $colorClass }}"
                             role="progressbar"
                             style="width: {{ number_format($percentage, 2) }}%;"
                             aria-valuenow="{{ $product->total_revenue }}"
                             aria-valuemin="0"
                             aria-valuemax="{{ $maxRevenue }}">
                        </div>
                    </div>
                    <small class="text-muted d-block mt-1">{{ number_format($percentage, 1) }}% of top product revenue</small>
                </div>
                @empty
                <p class="text-center text-muted py-4">No top product data available for this period.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>




<div class="row mb-3">
    <div class="col-12 text-end">
        <div class="d-flex flex-wrap justify-content-end gap-2">
          
           <a href="/exportproducts" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
          
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold"><i class="fas fa-list-ul me-2 text-primary"></i>Detailed Product Sales</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">#</th>
                                <th class="border-0">Product</th>
                                <th class="border-0 text-end">Qty Sold</th>
                                <th class="border-0 text-end">Total Revenue</th>
                                <th class="border-0 text-end">Avg. Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $index => $product)
                            <tr @if(in_array($product->id, $topProductIds)) class="highlight-row" @endif>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $product->product_name }}</td>
                                <td class="text-end">{{ number_format($product->total_quantity) }}</td>
                                <td class="text-end fw-bold text-primary">PKR {{ number_format($product->total_revenue, 2) }}</td>
                                <td class="text-end">PKR {{ $product->total_quantity > 0 ? number_format($product->total_revenue / $product->total_quantity, 2) : '0.00' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No product sales data available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-light border-top">
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Highlighted rows indicate your **top 10 performing products** by revenue.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* General body styling for a cleaner look */
    body {
        background-color: #f8f9fa; /* Light background for the page */
    }

    /* Modern Progress Bars */
    .progress {
        border-radius: 8px; /* Slightly smaller radius for sleekness */
        background-color: #e9ecef; /* Lighter background for empty progress */
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.08); /* Softer inner shadow */
        overflow: hidden; /* Ensure content stays within border-radius */
    }
    
    .progress-bar {
        border-radius: 8px;
        transition: width 0.8s ease-in-out; /* Smoother animation */
        box-shadow: 0 2px 5px rgba(0,0,0,0.15); /* More pronounced shadow for bar */
        position: relative;
        overflow: hidden; /* Important for gradients */
    }
    
    .product-progress:hover .progress-bar {
        transform: scaleY(1.05); /* Subtle hover effect */
        box-shadow: 0 4px 10px rgba(0,0,0,0.2); /* More intense shadow on hover */
    }
    
    /* Enhanced Color variants with stronger contrasts and modern tones */
    .bg-success { background: linear-gradient(90deg, #28a745, #218838) !important; } /* Deeper green */
    .bg-info { background: linear-gradient(90deg, #17a2b8, #138496) !important; } /* More vibrant cyan */
    .bg-primary { background: linear-gradient(90deg, #007bff, #0056b3) !important; } /* Standard strong blue */
    .bg-secondary { background: linear-gradient(90deg, #6c757d, #5a6268) !important; } /* Darker grey */
    
    /* Card styling */
    .card {
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease; /* Smooth transition for shadow as well */
        box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); /* Default subtle shadow */
    }
    
    .card:hover {
        transform: translateY(-3px); /* More noticeable lift */
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); /* Enhanced shadow on hover */
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.05) !important; /* Lighter border for header */
    }

    /* Table styling */
    .table-responsive {
        border-radius: 12px; /* Match card border-radius */
        overflow: hidden; /* Important for hiding scrollbars that appear if not enough space */
    }

    .table {
        margin-bottom: 0; /* Remove default table margin */
    }

    .highlight-row {
        background-color:rgb(204, 255, 237); /* A slightly softer highlight blue */
        font-weight: 500; /* Make highlighted rows slightly bolder */
    }
    
    .table th {
        font-weight: 700; /* Bolder table headers */
        text-transform: uppercase;
        font-size: 0.7rem; /* Slightly smaller for cleaner look */
        letter-spacing: 0.7px; /* A bit more letter spacing */
        color: #495057; /* Darker grey for better readability */
        padding: 1rem 0.75rem; /* More padding */
        vertical-align: middle; /* Align text vertically in middle */
    }

    .table td {
        padding: 0.8rem 0.75rem; /* Consistent padding for table cells */
        vertical-align: middle;
        font-size: 0.9rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: #e9f5ff; /* Lighter, more modern hover color */
    }

    /* Button Styling */
    .btn-primary {
        background: linear-gradient(90deg, #007bff, #0056b3); /* Primary button gradient */
        border: none;
        box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 123, 255, 0.3);
        background: linear-gradient(90deg, #0056b3, #003f7f); /* Darker on hover */
    }

    .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(0, 123, 255, 0.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            const width = bar.style.width; // Capture the calculated width (e.g., "75%")
            bar.style.width = '0'; // Set to 0 for initial animation
            setTimeout(() => {
                bar.style.width = width; // Animate to the actual width
            }, 150); // Small delay to ensure the 0% is rendered first
        });

        // Example of handling time range filters (you'll need to implement actual data loading)
        document.querySelectorAll('.time-range-filter').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.time-range-filter').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                const range = this.dataset.range;
                console.log('Fetching data for range:', range);
                // In a real application, you would make an AJAX call here
                // e.g., fetchData(range);
            });
        });
    });
</script>

@endsection