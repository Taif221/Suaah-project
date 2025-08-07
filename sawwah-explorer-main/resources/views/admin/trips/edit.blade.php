@extends('layouts.admin-layout')

@section('title', 'Edit Trip')

@section('content')
    <form action="{{ route('trips.update', $trip->id) }}" method="POST" enctype="multipart/form-data"
          class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="title" value="{{ old('title', $trip->title) }}"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Location</label>
            <input type="text" name="location" value="{{ old('location', $trip->location) }}"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" name="price" step="0.01" value="{{ old('price', $trip->price) }}"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="4"
                      class="mt-1 w-full border-gray-300 rounded shadow-sm">{{ old('description', $trip->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Current Image</label><br>
            @if ($trip->image)
                <img src="{{ asset('storage/' . $trip->image) }}" alt="Trip Image"
                     class="h-32 w-auto rounded shadow mb-2">
            @else
                <p class="text-gray-500 text-sm">No image uploaded.</p>
            @endif
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Replace Image (optional)</label>
            <input type="file" name="image" accept="image/*"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm">
        </div>

        <div class="text-right">

               <a href="{{ route('trips.index') }}"
                   class="inline-block text-sm text-gray-600 hover:text-blue-600 transition underline">
                    ← Back to List
                </a>
                
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                Update Trip
            </button>
        </div>
    </form>
@endsection
