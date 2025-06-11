@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-people me-2"></i>Event Attendance Report</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Tickets Sold</th>
                        <th>Capacity</th>
                        <th>Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>{{ $event->date->format('Y-m-d') }}</td>
                            <td>{{ $event->location }}</td>
                            <td>{{ $event->tickets_count }}</td>
                            <td>{{ $event->capacity }}</td>
                            <td>{{ $event->capacity > 0 ? round(($event->tickets_count / $event->capacity) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $events->links() }}</div>
    </div>
@endsection
