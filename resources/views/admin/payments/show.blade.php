@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-cash-coin me-2"></i>Payment Details</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Payment #{{ $payment->id }}</h5>
                <p class="card-text"><strong>User:</strong> {{ $payment->user->name ?? 'N/A' }}
                    ({{ $payment->user->email ?? '' }})</p>
                <p class="card-text"><strong>Event:</strong> {{ $payment->event->title ?? 'N/A' }}</p>
                <p class="card-text"><strong>Amount:</strong> ${{ number_format($payment->amount, 2) }}</p>
                <p class="card-text"><strong>Status:</strong> <span
                        class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($payment->status) }}</span>
                </p>
                <p class="card-text"><strong>Created At:</strong> {{ $payment->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-link"><i class="bi bi-arrow-left me-1"></i>Back to
            Payments</a>
    </div>
@endsection
