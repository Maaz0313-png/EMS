@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-calendar-event me-2"></i>Event Details</h2>
        <div class="card mb-4">
            @if ($event->image)
                <img src="{{ Storage::url($event->image) }}" class="card-img-top" style="max-height:300px;object-fit:cover;"
                    alt="Event image">
            @endif
            <div class="card-body">
                <h3 class="card-title">{{ $event->title }}</h3>
                <p class="card-text">{{ $event->description }}</p>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Date:</strong> {{ $event->date->format('Y-m-d') }}
                        {{ $event->time ? 'at ' . $event->time->format('H:i') : '' }}</li>
                    <li class="list-group-item"><strong>Location:</strong> {{ $event->location }}</li>
                    <li class="list-group-item"><strong>Capacity:</strong> {{ $event->capacity }}</li>
                    <li class="list-group-item"><strong>Price:</strong> {{ $event->formatted_price }}</li>
                    <li class="list-group-item"><strong>Status:</strong> {!! $event->approved
                        ? '<span class="badge bg-success">Approved</span>'
                        : '<span class="badge bg-warning text-dark">Pending</span>' !!}</li>
                    <li class="list-group-item"><strong>Owner:</strong> {{ $event->user->name ?? 'N/A' }}</li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline-primary"><i
                            class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                        onsubmit="return confirm('Delete this event?')" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                    @if (!$event->approved)
                        <form action="{{ route('admin.events.approve', $event) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Approve</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('admin.events.index') }}" class="btn btn-link"><i class="bi bi-arrow-left me-1"></i>Back to
            Events</a>
    </div>
@endsection
