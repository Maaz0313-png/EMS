@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="mb-4">
            <h1 class="display-4">My Orders</h1>
            <p class="lead">View and manage your event ticket purchases</p>
        </div>

        @if ($orders->count() > 0)
            <div class="row g-4">
                @foreach ($orders as $order)
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <h5 class="card-title me-3">Order #{{ $order->order_number }}</h5>
                                            <span
                                                class="badge me-2 
                                                {{ $order->status === 'completed'
                                                    ? 'bg-success'
                                                    : ($order->status === 'pending'
                                                        ? 'bg-warning'
                                                        : ($order->status === 'failed'
                                                            ? 'bg-danger'
                                                            : 'bg-secondary')) }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                            @if ($order->payment_status)
                                                <span
                                                    class="badge 
                                                    {{ $order->payment_status === 'paid'
                                                        ? 'bg-success'
                                                        : ($order->payment_status === 'pending'
                                                            ? 'bg-warning'
                                                            : 'bg-danger') }}">
                                                    {{ ucfirst($order->payment_status) }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-muted small">
                                            Ordered on {{ $order->created_at->format('F j, Y \a\t g:i A') }}
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <div class="h4">{{ $order->formatted_total }}</div>
                                        <div class="text-muted small">{{ $order->quantity }}
                                            {{ $order->quantity === 1 ? 'ticket' : 'tickets' }}</div>
                                    </div>
                                </div>

                                <!-- Event Details -->
                                <div class="d-flex align-items-start">
                                    @if ($order->event->image)
                                        <img src="{{ $order->event->image }}" alt="Event Image" class="rounded me-3"
                                            style="width: 64px; height: 64px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <p class="text-muted small mb-1">Event Date: {{ $order->event->date }}</p>
                                        <p class="text-muted small">Location: {{ $order->event->location }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <p class="mb-0">You have no orders at the moment.</p>
            </div>
        @endif
    </div>
@endsection
