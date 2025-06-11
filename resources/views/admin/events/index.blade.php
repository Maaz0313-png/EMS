@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-calendar-event me-2"></i>Manage Events</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Owner</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->id }}</td>
                            <td>{{ $event->title }}</td>
                            <td>{{ $event->date->format('Y-m-d') }}</td>
                            <td>{{ $event->location }}</td>
                            <td>
                                @if ($event->approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>{{ $event->user->name ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-info"
                                    title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-outline-primary"
                                    title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('events.destroy', $event) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this event?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                                @if (!$event->approved)
                                    <form action="{{ route('admin.events.approve', $event) }}" method="POST"
                                        class="d-inline ms-1">
                                        @csrf
                                        <button class="btn btn-sm btn-success" title="Approve"><i
                                                class="bi bi-check2-circle"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
