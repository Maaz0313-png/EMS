@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-people me-2"></i>Manage Users</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary" title="Edit"><i
                                        class="bi bi-pencil"></i></a>
                                <form action="#" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                                <a href="#" class="btn btn-sm btn-outline-warning" title="Reset Password"><i
                                        class="bi bi-key"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
