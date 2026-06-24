@extends('admin.layout')

@section('content')
<div class="container mt-4 pb-5"> {{-- added pb-5 --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary-light text-dark">
            <h5 class="mb-0">Stripe Transactions</h5>
            <small>Real Time Payment Records</small>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Payment ID</th>
                            <th>Amount (PKR)</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments->data as $payment)
                            @php
                                $usd = $payment->amount / 100;
                                $pkr = $usd * $usdToPkrRate;
                            @endphp
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>PKR {{ number_format($usd, 2) }}</td>
                                <td>
                                    <span class="badge {{ $payment->status === 'succeeded' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                        {{ strtoupper($payment->status) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::createFromTimestamp($payment->created)->toDayDateTimeString() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
