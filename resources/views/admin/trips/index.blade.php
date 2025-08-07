@extends('layouts.admin-layout')

@section('title', 'Manage Trips')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('trips.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm transition">
            + Add New Trip
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4">Image</th>
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Location</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4">Created</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($trips as $trip)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            @if ($trip->image)
                                <img src="{{ asset('storage/' . $trip->image) }}"
                                    class="h-10 w-16 object-cover rounded shadow">
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $trip->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $trip->location }}</td>
                        <td class="px-6 py-4 font-semibold text-blue-700">${{ number_format($trip->price, 2) }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $trip->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-3 items-center">
                                {{-- View --}}
                                {{-- target="_blank" --}}
                                <a href="{{ route('trips.view', $trip->id) }}"
                                    class="text-indigo-600 hover:underline text-sm" >

                                    View
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('trips.edit', $trip->id) }}"
                                    class="text-blue-600 hover:underline text-sm">
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('trips.destroy', $trip->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this trip?');"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    <div class="mt-6">
        {{ $trips->links() }}
    </div>
@endsection
