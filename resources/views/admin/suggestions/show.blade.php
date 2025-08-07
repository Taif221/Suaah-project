@extends('layouts.admin-layout')

@section('title', 'Suggestion Details')

@section('content')

    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-semibold mb-2">From: {{ $suggestion->user->name }}</h3>
                <p class="text-sm text-gray-500 mb-4">Submitted: {{ $suggestion->created_at->format('Y-m-d H:i') }}</p>

                <div class="border-t pt-4 text-gray-700">
                    {{ $suggestion->content }}
                </div>

                <div class="mt-6">
                    <a href="{{ route('suggestions.index') }}" class="text-sm text-blue-600 hover:underline">
                        ← Back to list
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
