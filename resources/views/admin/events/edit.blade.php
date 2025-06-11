@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-pencil me-2"></i>Edit Event</h2>
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data"
            class="card p-4 mb-4">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title"
                    value="{{ old('title', $event->title) }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $event->description) }}</textarea>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date"
                        value="{{ old('date', $event->date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="time" class="form-label">Time</label>
                    <input type="time" class="form-control" id="time" name="time"
                        value="{{ old('time', $event->time ? $event->time->format('H:i') : '') }}">
                </div>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" id="location" name="location"
                    value="{{ old('location', $event->location) }}" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control" id="capacity" name="capacity"
                        value="{{ old('capacity', $event->capacity) }}" min="1" required>
                </div>
                <div class="col-md-6">
                    <label for="price" class="form-label">Price ($)</label>
                    <input type="number" class="form-control" id="price" name="price"
                        value="{{ old('price', $event->price) }}" min="0" step="0.01" required>
                </div>
            </div>
            @if ($event->image)
                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img src="{{ Storage::url($event->image) }}" alt="Current event image" class="img-thumbnail mb-2"
                        style="max-width:120px;">
                </div>
            @endif
            <div class="mb-3">
                <label for="image" class="form-label">Event Image (optional)</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <div class="form-text">Max 2MB. JPEG, PNG, JPG, GIF.</div>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.events.show', $event) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Event</button>
            </div>
        </form>
    </div>
@endsection
