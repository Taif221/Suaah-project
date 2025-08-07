@extends('layouts.admin-layout')

@section('title', 'Add New Trip')

@section('content')
    <form action="{{ route('trips.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Location</label>
            <input type="text" name="location" value="{{ old('location') }}"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" name="price" step="0.01" value="{{ old('price') }}"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="4"
                      class="mt-1 w-full border-gray-300 rounded shadow-sm">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Image</label>
            <input type="file" name="image" accept="image/*"
                   class="mt-1 w-full border-gray-300 rounded shadow-sm">
        </div>

        <div class="text-right">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                Create Trip
            </button>
        </div>
    </form>
@endsection
