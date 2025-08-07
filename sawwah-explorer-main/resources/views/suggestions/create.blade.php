@extends('layouts.user-layout')

@section('title', __('messages.submit_suggestion'))

@section('content')
    <section class="max-w-2xl mx-auto py-10 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <h1 class="text-2xl font-bold text-dark-800 mb-6">
            {{ __('messages.submit_suggestion') }}
        </h1>

        <form method="POST" action="{{ route('suggestions.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="content" class="block text-sm font-medium text-dark-700 mb-1">
                    {{ __('messages.your_suggestion') }}
                </label>
                <textarea id="content" name="content" rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-primary-400 focus:border-primary-400"
                          placeholder="{{ __('messages.suggestion_placeholder') }}">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="bg-primary-400 hover:bg-primary-500 text-white px-6 py-2 rounded transition font-semibold">
                {{ __('messages.submit') }}
            </button>
        </form>
    </section>
@endsection
