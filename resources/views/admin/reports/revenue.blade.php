@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-currency-dollar me-2"></i>Revenue Report</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Tickets Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($report as $row)
                        <tr>
                            <td>{{ $row['event']->title }}</td>
                            <td>{{ $row['event']->date->format('Y-m-d') }}</td>
                            <td>{{ $row['event']->location }}</td>
                            <td>{{ $row['tickets'] }}</td>
                            <td>${{ number_format($row['revenue'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="alert alert-info mt-3">Total Revenue: <strong>${{ number_format($totalRevenue, 2) }}</strong></div>
    </div>
@endsection
