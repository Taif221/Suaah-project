@extends('layouts.user-layout')

@section('title', __('messages.my_requests'))

@section('content')
    <section class="max-w-5xl mx-auto py-10 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <h1 class="text-2xl font-bold text-dark-800 mb-6">
            {{ __('messages.my_requests') }}
        </h1>

        @if($requests->isEmpty())
            <p class="text-dark-500">
                {{ __('messages.no_trip_requests') }}
            </p>
        @else
            <div class="space-y-4">
                @foreach($requests as $request)
                    <div class="p-4 bg-light-50 border border-primary-200 shadow-sm rounded-lg">
                        <h2 class="text-lg font-semibold text-dark-800">
                            {{ $request->trip->title }}
                        </h2>

                        <p class="text-sm text-dark-500">
                            {{ __('messages.location') }}: {{ $request->trip->location }}
                        </p>

                        <p class="text-sm text-dark-500">
                            {{ __('messages.status') }}:
                            <span class="inline-block px-2 py-1 rounded text-white text-xs
                                @switch($request->status)
                                    @case('pending') bg-yellow-500 @break
                                    @case('approved') bg-green-600 @break
                                    @default bg-red-600
                                @endswitch">
                                {{ __('messages.status_' . $request->status) }}
                            </span>
                        </p>

                        @if ($request->message)
                            <p class="text-sm text-dark-400 mt-2">
                                <strong>{{ __('messages.your_message') }}:</strong>
                                {{ $request->message }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
