@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-ticket-perforated me-2"></i>Ticket Details</h2>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Event: {{ $ticket->event->title ?? 'N/A' }}</h5>
                <p class="card-text"><strong>User:</strong> {{ $ticket->user->name ?? 'N/A' }}
                    ({{ $ticket->user->email ?? '' }})</p>
                <p class="card-text"><strong>Status:</strong> <span
                        class="badge bg-{{ $ticket->status === 'active' ? 'success' : ($ticket->status === 'used' ? 'primary' : 'danger') }}">{{ ucfirst($ticket->status) }}</span>
                </p>
                <p class="card-text"><strong>Created At:</strong> {{ $ticket->created_at->format('Y-m-d H:i') }}</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('admin.tickets.edit', $ticket) }}" class="btn btn-outline-primary"><i
                            class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST"
                        onsubmit="return confirm('Delete this ticket?')" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
        </div>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-link"><i class="bi bi-arrow-left me-1"></i>Back to
            Tickets</a>
    </div>
@endsection
