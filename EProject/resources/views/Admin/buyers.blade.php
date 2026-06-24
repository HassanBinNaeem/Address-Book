@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Top Buyers Performance</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2" role="group" aria-label="Time Range">
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter active" data-range="7days">7D</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="30days">30D</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="90days">90D</button>
            <button type="button" class="btn btn-sm btn-outline-secondary time-range-filter" data-range="year">1Y</button>
        </div>
    </div>
</div>

<!-- Spending Performance Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 py-3">
                <h6 class="m-0 fw-bold"><i class="fas fa-medal me-2 text-warning"></i>Spending Performance by Top 5 Buyers</h6>
            </div>
            <div class="card-body p-4">
                @php
                    if (!($topBuyers instanceof \Illuminate\Support\Collection)) {
                        $topBuyers = collect($topBuyers);
                    }
                    $top5Buyers = $topBuyers->sortByDesc('total_spent')->take(5);
                    $maxSpent = $top5Buyers->max('total_spent');
                @endphp
                
                @forelse($top5Buyers as $buyer)
                @php
                    $percentage = ($maxSpent > 0) ? ($buyer->total_spent / $maxSpent) * 100 : 0;
                    $colorClass = match(true) {
                        $percentage >= 80 => 'bg-success',
                        $percentage >= 50 => 'bg-info',
                        $percentage >= 30 => 'bg-primary',
                        default => 'bg-secondary'
                    };
                @endphp
                
                <div class="mb-3 buyer-progress">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-dark fw-medium">{{ $buyer->name }}</span>
                        <span class="text-dark fw-bold">PKR {{ number_format($buyer->total_spent, 0) }}</span>
                    </div>
                    <div class="progress" style="height: 15px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated {{ $colorClass }}"
                             role="progressbar"
                             style="width: {{ number_format($percentage, 2) }}%;"
                             aria-valuenow="{{ $buyer->total_spent }}"
                             aria-valuemin="0"
                             aria-valuemax="{{ $maxSpent }}">
                        </div>
                    </div>
                    <small class="text-muted d-block mt-1">{{ number_format($percentage, 1) }}% of top buyer</small>
                </div>
                @empty
                <p class="text-center text-muted py-4">No buyer data available for this period.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Export Buttons -->
<div class="row mb-3">
    <div class="col-12 text-end">
        <div class="d-flex flex-wrap justify-content-end gap-2">
          
           <a href="{{ route('admin.buyers.export') }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
          
        </div>
    </div>
</div>

<!-- Buyers Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold"><i class="fas fa-users me-2 text-primary"></i>Detailed Buyer Transactions</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">#</th>
                                <th class="border-0">Buyer</th>
                                <th class="border-0">Email</th>
                                <th class="border-0 text-end">Orders</th>
                                <th class="border-0 text-end">Total Spent</th>
                                <th class="border-0 text-end">Avg. Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topBuyers as $index => $buyer)
                            <tr @if(in_array($buyer->id, $topBuyerIds)) class="highlight-row" @endif>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary text-white rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            {{ strtoupper(substr($buyer->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $buyer->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $buyer->email }}</td>
                                <td class="text-end">{{ $buyer->orders_count }}</td>
                                <td class="text-end fw-bold text-primary">PKR {{ number_format($buyer->total_spent, 2) }}</td>
                                <td class="text-end">PKR {{ $buyer->orders_count > 0 ? number_format($buyer->total_spent / $buyer->orders_count, 2) : '0.00' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No buyer data available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-light border-top">
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Highlighted rows indicate your <strong>top 10 buyers</strong> by spending.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Buyer-specific styling */
    .buyer-progress .progress-bar {
        background-image: linear-gradient(90deg, 
                        rgba(255,255,255,0.15) 25%,
                        transparent 25%,
                        transparent 50%,
                        rgba(255,255,255,0.15) 50%,
                        rgba(255,255,255,0.15) 75%,
                        transparent 75%,
                        transparent);
        background-size: 1rem 1rem;
    }
    
    .highlight-row {
        background-color:rgb(211, 245, 242);
    }
    
    .avatar {
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    /* Modern Progress Bars */
    .progress {
        border-radius: 8px;
        background-color: #e9ecef;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .progress-bar {
        border-radius: 8px;
        transition: width 0.8s ease-in-out;
        box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
    }
    
    .product-progress:hover .progress-bar {
        transform: scaleY(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    /* Enhanced Color variants */
    .bg-success { background: linear-gradient(90deg, #28a745, #218838) !important; }
    .bg-info { background: linear-gradient(90deg, #17a2b8, #138496) !important; }
    .bg-primary { background: linear-gradient(90deg,rgb(5, 89, 145), #0056b3) !important; }
    .bg-secondary { background: linear-gradient(90deg, #6c757d, #5a6268) !important; }
    
    /* Card styling */
    .card {
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    }
    
    /* Table styling */
    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }

    .table th {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.7px;
        color: #495057;
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }

    .table td {
        padding: 0.8rem 0.75rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: #e9f5ff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate progress bars
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0';
            setTimeout(() => {
                bar.style.width = width;
            }, 150);
        });

        // Time range filter handling
        document.querySelectorAll('.time-range-filter').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.time-range-filter').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                const range = this.dataset.range;
                console.log('Fetching data for range:', range);
                // AJAX call would go here
            });
        });
    });
</script>

@endsection