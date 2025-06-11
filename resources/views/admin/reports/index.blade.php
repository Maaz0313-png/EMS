@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-bar-chart-line me-2"></i>Reports & Analytics</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.reports.attendance') }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-people me-2"></i>Event Attendance Report
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.reports.revenue') }}" class="btn btn-outline-success w-100 mb-2">
                    <i class="bi bi-currency-dollar me-2"></i>Revenue Report
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.reports.engagement') }}" class="btn btn-outline-info w-100 mb-2">
                    <i class="bi bi-graph-up-arrow me-2"></i>User Engagement Analytics
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.reports.activity') }}" class="btn btn-outline-secondary w-100 mb-2">
                    <i class="bi bi-clipboard-data me-2"></i>Activity Log
                </a>
            </div>
        </div>
    </div>
@endsection
