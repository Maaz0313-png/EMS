@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Order Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
                    <p class="mt-2 text-gray-600">Order placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        {{ $order->status === 'completed'
                            ? 'bg-green-100 text-green-800'
                            : ($order->status === 'pending'
                                ? 'bg-yellow-100 text-yellow-800'
                                : ($order->status === 'failed'
                                    ? 'bg-red-100 text-red-800'
                                    : 'bg-gray-100 text-gray-800')) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    @if ($order->payment_status)
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $order->payment_status === 'paid'
                                ? 'bg-green-100 text-green-800'
                                : ($order->payment_status === 'pending'
                                    ? 'bg-yellow-100 text-yellow-800'
                                    : 'bg-red-100 text-red-800') }}">
                            Payment {{ ucfirst($order->payment_status) }}
                        </span>
                    @endif
                </div>
            </div>
            <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                ← Back to Orders
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Event Information -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Event Details</h2>

                    <div class="flex items-start space-x-4">
                        @if ($order->event->image)
                            <img src="{{ Storage::url($order->event->image) }}" alt="{{ $order->event->title }}"
                                class="w-24 h-24 object-cover rounded-md border border-gray-300">
                        @else
                            <div
                                class="w-24 h-24 bg-gray-200 rounded-md border border-gray-300 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif

                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                <a href="{{ route('events.show', $order->event) }}" class="hover:text-blue-600">
                                    {{ $order->event->title }}
                                </a>
                            </h3>
                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    {{ $order->event->date->format('F j, Y') }} at
                                    {{ $order->event->time->format('g:i A') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                    {{ $order->event->location }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    Organized by {{ $order->event->user->name }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tickets -->
                @if ($order->tickets->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Your Tickets</h2>

                        <div class="space-y-4">
                            @foreach ($order->tickets as $ticket)
                                <div
                                    class="border border-gray-200 rounded-lg p-4 {{ $ticket->status === 'used' ? 'bg-gray-50' : 'bg-white' }}">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Ticket #{{ $ticket->ticket_number }}</h4>
                                            <div class="flex items-center space-x-4 mt-1">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                    {{ $ticket->status === 'active'
                                                        ? 'bg-green-100 text-green-800'
                                                        : ($ticket->status === 'used'
                                                            ? 'bg-gray-100 text-gray-800'
                                                            : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($ticket->status) }}
                                                </span>
                                                @if ($ticket->checked_in_at)
                                                    <span class="text-xs text-gray-500">
                                                        Used on {{ $ticket->checked_in_at->format('M j, Y \a\t g:i A') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-3">
                                            @if ($ticket->status === 'active')
                                                <a href="{{ route('tickets.download', $ticket) }}"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium transition duration-200">
                                                    Download
                                                </a>
                                            @endif
                                            <a href="{{ route('tickets.show', $ticket) }}"
                                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm font-medium transition duration-200">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Order Summary -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Summary</h2>

                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tickets ({{ $order->quantity }})</span>
                            <span class="text-gray-900">{{ $order->formatted_total }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price per ticket</span>
                            <span class="text-gray-900">{{ $order->event->formatted_price }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between font-semibold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-gray-900">{{ $order->formatted_total }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($order->stripe_payment_intent_id)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Payment Details</h2>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment ID</span>
                                <span class="text-gray-900 font-mono text-xs">{{ $order->stripe_payment_intent_id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Status</span>
                                <span class="text-gray-900">{{ ucfirst($order->payment_status) }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Actions</h2>

                    <div class="space-y-3">
                        @if ($order->isCompleted() && $order->tickets->count() > 0)
                            <a href="{{ route('tickets.download', $order->tickets->first()) }}"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md font-medium transition duration-200 text-center block">
                                Download All Tickets
                            </a>
                        @endif

                        <a href="{{ route('events.show', $order->event) }}"
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-md font-medium transition duration-200 text-center block">
                            View Event
                        </a>

                        @if ($order->status === 'pending' && $order->created_at->diffInHours(now()) < 24)
                            <form method="POST" action="{{ route('orders.cancel', $order) }}"
                                onsubmit="return confirm('Are you sure you want to cancel this order?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full bg-red-100 hover:bg-red-200 text-red-700 py-2 px-4 rounded-md font-medium transition duration-200">
                                    Cancel Order
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
