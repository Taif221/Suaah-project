@extends('layouts.admin-layout')

@section('title', 'User Suggestions')

@section('content')
    @if (session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <section class="pb-10">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Suggestion</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($suggestions as $suggestion)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-gray-800">{{ $suggestion->user->name }}</td>
                                <td class="px-6 py-4 text-gray-700 max-w-md truncate">
                                    {{ Str::limit($suggestion->content, 80) }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $suggestion->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center items-center gap-3">
                                        {{-- View --}}
                                        <a href="{{ route('suggestions.show', $suggestion->id) }}"
                                            class="text-blue-600 hover:underline text-sm">
                                            View
                                        </a>

                                        {{-- Delete --}}
                                        <form method="POST" action="{{ route('suggestions.destroy', $suggestion->id) }}"
                                            class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this suggestion?');">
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
                {{ $suggestions->links() }}
            </div>
        </div>
    </section>
@endsection
