@extends('layouts.admin-layout')

@section('title', 'Manage Trip Requests')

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
                            <th class="px-6 py-4">Trip</th>
                            <th class="px-6 py-4">Message</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($requests as $req)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">{{ $req->user->name }}</td>
                                <td class="px-6 py-4">{{ $req->trip->title }}</td>
                                <td class="px-6 py-4 text-gray-600 max-w-md truncate">
                                    {{ $req->message ?: '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $req->status === 'approved' ? 'bg-green-100 text-green-700' :
                                           ($req->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $req->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form method="POST" action="{{ route('requests.update', $req->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" onchange="this.form.submit()"
                                                class="text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                                            <option {{ $req->status == 'pending' ? 'selected' : '' }} value="pending">Pending</option>
                                            <option {{ $req->status == 'approved' ? 'selected' : '' }} value="approved">Approved</option>
                                            <option {{ $req->status == 'rejected' ? 'selected' : '' }} value="rejected">Rejected</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $requests->links() }}
            </div>
        </div>
    </section>
@endsection
