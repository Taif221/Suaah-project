@extends('layouts.user-layout')

@section('title', __('messages.reviews'))

@section('content')
    <section class="max-w-6xl mx-auto py-12 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <h2 class="text-3xl font-bold text-center text-dark-700 mb-10">
            {{ __('messages.reviews') }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($reviews as $review)
                <div class="bg-light-300 border border-primary-300 rounded-2xl shadow hover:shadow-md transition-all p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-dark-800 truncate">
                            {{ $review->name }}
                        </h3>
                        <span class="text-xs bg-primary-400 text-white px-2 py-1 rounded">
                            🇸🇦 {{ __('messages.nationality') }}
                        </span>
                    </div>
                    <p class="text-sm text-dark-700 leading-relaxed opacity-90">
                        {{ $review->comment }}
                    </p>
                </div>
            @empty
                <div class="col-span-full text-center text-dark-400 text-sm">
                    {{ __('messages.no_reviews_available') }}
                </div>
            @endforelse
        </div>
    </section>
@endsection
