@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="bi bi-cash-coin me-2"></i>Manage Payments</h2>
        <form method="GET" action="{{ route('admin.payments.search') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="order_number" class="form-control" placeholder="Order Number"
                    value="{{ request('order_number') }}">
            </div>
            <div class="col-md-4">
                <input type="email" name="email" class="form-control" placeholder="User Email"
                    value="{{ request('email') }}">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments ?? [] as $payment)
                        <tr>
                            <td>{{ $payment->order_number }}</td>
                            <td>{{ $payment->user->name ?? 'N/A' }}</td>
                            <td>{{ $payment->event->title ?? 'N/A' }}</td>
                            <td>{{ $payment->formatted_total }}</td>
                            <td><span
                                    class="badge bg-{{ $payment->payment_status === 'paid' ? 'success' : ($payment->payment_status === 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($payment->payment_status) }}</span>
                            </td>
                            <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-info"
                                    title="View"><i class="bi bi-eye"></i></a>
                                @if ($payment->payment_status === 'paid')
                                    <form action="{{ route('admin.payments.refund', $payment) }}" method="POST"
                                        class="d-inline ms-1" onsubmit="return confirm('Refund this payment?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" title="Refund"><i
                                                class="bi bi-arrow-counterclockwise"></i> Refund</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if (isset($payments))
            <div class="mt-3">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
