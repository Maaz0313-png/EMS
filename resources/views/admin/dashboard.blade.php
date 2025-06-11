@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h1 class="display-5 mb-4">
                            <i class="bi bi-shield-lock text-primary me-2"></i>
                            Admin Dashboard
                        </h1>
                        <p class="lead">Welcome, <strong>{{ Auth::user()->name }}</strong>! You have administrative access.
                        </p>
                        <hr>
                        <div class="row g-4 mt-3">
                            @if (auth()->user()->hasPermission('manage_events'))
                                <div class="col-md-6">
                                    <a href="{{ route('admin.events') }}" class="btn btn-outline-primary w-100 mb-2">
                                        <i class="bi bi-calendar-event me-2"></i>Manage Events
                                    </a>
                                </div>
                            @endif
                            @if (auth()->user()->hasPermission('manage_users'))
                                <div class="col-md-6">
                                    <a href="{{ route('admin.users') }}" class="btn btn-outline-info w-100 mb-2">
                                        <i class="bi bi-people me-2"></i>Manage Users
                                    </a>
                                </div>
                            @endif
                            @if (auth()->user()->hasPermission('manage_tickets'))
                                <div class="col-md-6">
                                    <a href="{{ route('admin.tickets') }}" class="btn btn-outline-success w-100 mb-2">
                                        <i class="bi bi-ticket-perforated me-2"></i>Manage Tickets
                                    </a>
                                </div>
                            @endif
                            @if (auth()->user()->hasPermission('manage_payments'))
                                <div class="col-md-6">
                                    <a href="{{ route('admin.payments') }}" class="btn btn-outline-warning w-100 mb-2">
                                        <i class="bi bi-cash-coin me-2"></i>Manage Payments
                                    </a>
                                </div>
                            @endif
                            @if (auth()->user()->hasPermission('view_reports'))
                                <div class="col-md-6">
                                    <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary w-100 mb-2">
                                        <i class="bi bi-bar-chart-line me-2"></i>View Reports
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('events.index') }}" class="btn btn-link">
                                <i class="bi bi-arrow-left me-1"></i>Back to Events
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
