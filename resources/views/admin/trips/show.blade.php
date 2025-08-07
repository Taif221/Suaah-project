@extends('layouts.admin-layout')

@section('title', 'Trip Details')

@section('content')
    <div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg overflow-hidden">
        {{-- صورة الرحلة --}}
        @if ($trip->image)
            <img src="{{ asset('storage/' . $trip->image) }}" alt="Trip Image"
                 class="w-full h-64 object-cover">
        @else
            <div class="w-full h-64 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                No image available.
            </div>
        @endif

        {{-- المحتوى --}}
        <div class="p-6 space-y-4">
            <h2 class="text-3xl font-bold text-gray-800">{{ $trip->title }}</h2>
            <div class="text-sm text-gray-500">{{ $trip->location }}</div>

            <div class="text-gray-700 leading-relaxed border-t pt-4">
                {{ $trip->description ?: 'No description provided.' }}
            </div>

            <div class="text-lg font-semibold text-green-600">
                Price: ${{ number_format($trip->price, 2) }}
            </div>

            {{-- أزرار الإدارة --}}
            <div class="flex flex-wrap items-center gap-3 mt-6 border-t pt-4">
                <a href="{{ route('trips.index') }}"
                   class="inline-block text-sm text-gray-600 hover:text-blue-600 transition underline">
                    ← Back to List
                </a>

                <a href="{{ route('trips.edit', $trip->id) }}"
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm transition">
                    Edit Trip
                </a>

                <form method="POST" action="{{ route('trips.destroy', $trip->id) }}"
                      onsubmit="return confirm('Are you sure you want to delete this trip?');"
                      class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm transition">
                        Delete Trip
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
