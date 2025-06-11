@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Ticket Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Ticket #{{ $ticket->ticket_number }}</h1>
                    <p class="mt-2 text-gray-600">Purchased on {{ $ticket->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        {{ $ticket->status === 'active'
                            ? 'bg-green-100 text-green-800'
                            : ($ticket->status === 'used'
                                ? 'bg-blue-100 text-blue-800'
                                : ($ticket->status === 'cancelled'
                                    ? 'bg-red-100 text-red-800'
                                    : 'bg-gray-100 text-gray-800')) }}">
                        {{ ucfirst($ticket->status) }}
                    </span>
                    @if ($ticket->status === 'active')
                        <a href="{{ route('tickets.download', $ticket) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition duration-200">
                            Download Ticket
                        </a>
                    @endif
                </div>
            </div>
            <a href="{{ route('tickets.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                ← Back to Tickets
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Ticket Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Event Information -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Event Details</h2>

                    <div class="flex items-start space-x-4">
                        @if ($ticket->event->image)
                            <img src="{{ Storage::url($ticket->event->image) }}" alt="{{ $ticket->event->title }}"
                                class="w-24 h-24 object-cover rounded-lg">
                        @else
                            <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif

                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $ticket->event->title }}</h3>

                            <div class="space-y-2 text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>{{ $ticket->event->date->format('F j, Y') }} at
                                        {{ $ticket->event->time->format('g:i A') }}</span>
                                </div>

                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                    <span>{{ $ticket->event->location }}</span>
                                </div>

                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    <span>Organized by {{ $ticket->event->user->name }}</span>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('events.show', $ticket->event) }}"
                                    class="text-blue-600 hover:text-blue-700 font-medium">
                                    View Full Event Details →
                                </a>
                            </div>
                        </div>
                    </div>

                    @if ($ticket->event->description)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="font-semibold text-gray-900 mb-2">Event Description</h4>
                            <p class="text-gray-700 leading-relaxed">{{ Str::limit($ticket->event->description, 200) }}</p>
                        </div>
                    @endif
                </div>

                <!-- QR Code Section (for entry) -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Entry Code</h2>

                    <div class="text-center">
                        <!-- QR Code Placeholder -->
                        <div class="inline-block p-4 bg-gray-50 rounded-lg">
                            <div
                                class="w-32 h-32 bg-white border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V4a1 1 0 00-1-1H5a1 1 0 00-1 1v3a1 1 0 001 1zm12 0h2a1 1 0 001-1V4a1 1 0 00-1-1h-2a1 1 0 00-1 1v3a1 1 0 001 1zM5 20h2a1 1 0 001-1v-3a1 1 0 00-1-1H5a1 1 0 00-1 1v3a1 1 0 001 1z">
                                        </path>
                                    </svg>
                                    <p class="text-xs text-gray-500">QR Code</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <p class="text-sm text-gray-600 mb-2">Ticket Code:</p>
                            <p
                                class="text-lg font-mono font-bold text-gray-900 bg-gray-50 px-4 py-2 rounded-md inline-block">
                                {{ $ticket->ticket_number }}
                            </p>
                        </div>

                        <p class="text-xs text-gray-500 mt-2">
                            Present this code at the event entrance
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ticket Summary -->
            <div class="space-y-6">
                <!-- Ticket Info -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ticket Information</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ticket Number:</span>
                            <span class="font-medium text-gray-900">{{ $ticket->ticket_number }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $ticket->status === 'active'
                                    ? 'bg-green-100 text-green-800'
                                    : ($ticket->status === 'used'
                                        ? 'bg-blue-100 text-blue-800'
                                        : ($ticket->status === 'cancelled'
                                            ? 'bg-red-100 text-red-800'
                                            : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst($ticket->status) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Price:</span>
                            <span class="font-medium text-gray-900">{{ $ticket->event->formatted_price }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Purchase Date:</span>
                            <span class="font-medium text-gray-900">{{ $ticket->created_at->format('M j, Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Information -->
                @if ($ticket->order)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Information</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Order Number:</span>
                                <span class="font-medium text-gray-900">{{ $ticket->order->order_number }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Tickets:</span>
                                <span class="font-medium text-gray-900">{{ $ticket->order->quantity }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Amount:</span>
                                <span class="font-medium text-gray-900">{{ $ticket->order->formatted_total }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Order Status:</span>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $ticket->order->status === 'completed'
                                        ? 'bg-green-100 text-green-800'
                                        : ($ticket->order->status === 'pending'
                                            ? 'bg-yellow-100 text-yellow-800'
                                            : ($ticket->order->status === 'failed'
                                                ? 'bg-red-100 text-red-800'
                                                : 'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst($ticket->order->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('orders.show', $ticket->order) }}"
                                class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium transition duration-200 text-center block">
                                View Full Order
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>

                    <div class="space-y-3">
                        @if ($ticket->status === 'active')
                            <a href="{{ route('tickets.download', $ticket) }}"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition duration-200 text-center block">
                                Download Ticket
                            </a>
                        @endif

                        <a href="{{ route('events.show', $ticket->event) }}"
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium transition duration-200 text-center block">
                            View Event
                        </a>

                        <a href="{{ route('tickets.index') }}"
                            class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-md font-medium transition duration-200 text-center block">
                            All My Tickets
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
