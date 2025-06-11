@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-pencil me-2"></i>Edit Ticket</h2>
        <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="card p-4 mb-4">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="event_id" class="form-label">Event</label>
                <select class="form-select" id="event_id" name="event_id" required>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @if ($ticket->event_id == $event->id) selected @endif>
                            {{ $event->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="user_id" class="form-label">User</label>
                <select class="form-select" id="user_id" name="user_id" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @if ($ticket->user_id == $user->id) selected @endif>
                            {{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="active" @if ($ticket->status == 'active') selected @endif>Active</option>
                    <option value="used" @if ($ticket->status == 'used') selected @endif>Used</option>
                    <option value="cancelled" @if ($ticket->status == 'cancelled') selected @endif>Cancelled</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Ticket</button>
            </div>
        </form>
    </div>
@endsection
