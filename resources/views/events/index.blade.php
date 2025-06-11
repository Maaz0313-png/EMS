@extends('layouts.app')

@section('content')
    <div class="container mt-4"> <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="display-4">
                    <i class="bi bi-calendar-event me-3 text-primary"></i>
                    Upcoming Events
                </h1>
                <p class="lead">Discover and join amazing events happening near you.</p>
            </div>
            @auth
                <a href="{{ route('events.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>
                    Create Event
                </a>
            @endauth
        </div>

        <!-- Search and Filters -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-search me-2"></i>
                    Find Events
                </h5>
                <form method="GET" action="{{ route('events.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                            placeholder="Search events..." class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label for="location" class="form-label">
                            <i class="bi bi-geo-alt me-1"></i>
                            Location
                        </label>
                        <input type="text" id="location" name="location" value="{{ request('location') }}"
                            placeholder="Event location..." class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="date" class="form-label">
                            <i class="bi bi-calendar3 me-1"></i>
                            Date
                        </label>
                        <input type="date" id="date" name="date" value="{{ request('date') }}"
                            class="form-control">
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-search me-2"></i>
                            Search Events
                        </button>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Events List -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse ($events as $event)
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->title }}</h5>
                            <p class="card-text">{{ Str::limit($event->description, 100) }}</p>
                            <p class="text-muted">Location: {{ $event->location }}</p>
                            <p class="text-muted">Date: {{ $event->date->format('F j, Y') }}</p>
                            <a href="{{ route('events.show', $event->id) }}" class="btn btn-link">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No events found. Try adjusting your search or filters.</p>
            @endforelse
        </div>
    </div>
@endsection
