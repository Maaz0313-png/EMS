@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-ticket-perforated me-2"></i>Create Ticket</h2>
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="card p-4 mb-4">
            @csrf
            <div class="mb-3">
                <label for="event_id" class="form-label">Event</label>
                <select class="form-select" id="event_id" name="event_id" required>
                    <option value="">Select event</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="user_id" class="form-label">User</label>
                <select class="form-select" id="user_id" name="user_id" required>
                    <option value="">Select user</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="active">Active</option>
                    <option value="used">Used</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">Create Ticket</button>
            </div>
        </form>
    </div>
@endsection
