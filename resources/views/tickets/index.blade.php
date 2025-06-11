@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="mb-4">
            <h1 class="display-4">My Tickets</h1>
            <p class="lead">View and manage your event tickets</p>
        </div>

        @if ($tickets->count() > 0)
            <div class="row g-4">
                @foreach ($tickets as $ticket)
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <h5 class="card-title me-3">{{ $ticket->event->title }}</h5>
                                            <span
                                                class="badge 
                                                {{ $ticket->status === 'active'
                                                    ? 'bg-success'
                                                    : ($ticket->status === 'used'
                                                        ? 'bg-primary'
                                                        : ($ticket->status === 'cancelled'
                                                            ? 'bg-danger'
                                                            : 'bg-secondary')) }}">
                                                {{ ucfirst($ticket->status) }}
                                            </span>
                                        </div>
                                        <p class="text-muted small mb-1">Ticket #{{ $ticket->ticket_number }}</p>
                                        <p class="text-muted small">
                                            Purchased on {{ $ticket->created_at->format('F j, Y \a\t g:i A') }}
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <div class="h5">{{ $ticket->event->formatted_price }}</div>
                                        @if ($ticket->order)
                                            <div class="text-muted small">Order #{{ $ticket->order->order_number }}</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Event Details -->
                                <div class="d-flex align-items-start">
                                    @if ($ticket->event->image)
                                        <img src="{{ $ticket->event->image }}" alt="Event Image" class="rounded me-3"
                                            style="width: 64px; height: 64px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <p class="text-muted small mb-1">Event Date: {{ $ticket->event->date }}</p>
                                        <p class="text-muted small">Location: {{ $ticket->event->location }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                <p class="mb-0">You have no tickets at the moment.</p>
            </div>
        @endif
    </div>
@endsection
