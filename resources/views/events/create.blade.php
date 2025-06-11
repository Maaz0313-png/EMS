@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Create New Event</h1>
                <p class="mt-2 text-gray-600">Fill in the details below to create your event</p>
            </div>

            <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Title -->
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Title *
                        </label> <input type="text" id="title" name="title" value="{{ old('title') }}" required
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}"
                            placeholder="Enter event title">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Description *
                        </label>
                        <textarea id="description" name="description" rows="4" required
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}"
                            placeholder="Describe your event...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Date *
                        </label> <input type="date" id="date" name="date" value="{{ old('date') }}" required
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('date') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}">
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Time -->
                    <div>
                        <label for="time" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Time *
                        </label> <input type="time" id="time" name="time" value="{{ old('time') }}" required
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('time') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}">
                        @error('time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div class="md:col-span-2">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Location *
                        </label> <input type="text" id="location" name="location" value="{{ old('location') }}"
                            required
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('location') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}"
                            placeholder="Event venue or address">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Capacity *
                        </label> <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}"
                            required min="1"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('capacity') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}"
                            placeholder="Maximum attendees">
                        @error('capacity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Ticket Price ($) *
                        </label> <input type="number" id="price" name="price" value="{{ old('price') }}" required
                            min="0" step="0.01"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('price') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}"
                            placeholder="0.00">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Image -->
                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            Event Image
                        </label> <input type="file" id="image" name="image" accept="image/*"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 {{ $errors->has('image') ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500' }}">
                        <p class="mt-1 text-sm text-gray-500">Upload an image for your event (JPEG, PNG, JPG, GIF, max 2MB)
                        </p>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('events.index') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md font-medium transition duration-200">
                        Cancel
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md font-medium transition duration-200">
                        Create Event
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
