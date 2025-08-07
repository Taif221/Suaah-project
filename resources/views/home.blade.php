<x-app-layout>

    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-primary-100 to-light-50 py-20">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-extrabold text-dark-700 mb-4 leading-tight">
                {{ __('messages.hero_heading', ['name' => 'Sawwah Explorer']) }}
            </h1>

            <p class="text-lg text-dark-400 mb-8 max-w-2xl mx-auto">
                {{ __('messages.hero_paragraph') }}
            </p>

            <a href="#trips"
                class="inline-block bg-primary-700 text-white px-8 py-3 text-base rounded-full shadow hover:bg-primary-800 transition">
                {{ __('messages.hero_button') }}
            </a>

            @guest
                <div class="mt-4 text-sm text-dark-300">
                    {!! __('messages.hero_guest', [
                        'link' => '<a href="' . route('login') . '" class="text-primary-600 underline">' . __('messages.login') . '</a>',
                    ]) !!}
                </div>
            @endguest
        </div>
    </section>





    {{-- Suggested Features --}}
    <section class="py-14 bg-white border-t" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-center text-dark-700 mb-10">
                {{ __('messages.why_sawwah') }}
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Feature 1 --}}
                <div class="bg-light-300 p-6 rounded-xl shadow-sm text-center hover:shadow-md transition-all">
                    <div class="mb-3 text-primary-400">
                        <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0-4.97-4.03-9-9-9s-9 4.03-9 9 4.03 9 9 9 9-4.03 9-9z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-dark-700 mb-2">{{ __('messages.curated_trips') }}</h3>
                    <p class="text-sm text-dark-500">
                        {{ __('messages.curated_trips_desc') }}
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="bg-light-300 p-6 rounded-xl shadow-sm text-center hover:shadow-md transition-all">
                    <div class="mb-3 text-primary-400">
                        <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 20h9M3 20h9m0 0v-9a4 4 0 00-8 0v9" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-dark-700 mb-2">{{ __('messages.user_suggestions') }}</h3>
                    <p class="text-sm text-dark-500">
                        {{ __('messages.user_suggestions_desc') }}
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="bg-light-300 p-6 rounded-xl shadow-sm text-center hover:shadow-md transition-all">
                    <div class="mb-3 text-primary-400">
                        <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m4 0V5a2 2 0 00-2-2H7a2 2 0 00-2 2v12m16 0H3" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-dark-700 mb-2">{{ __('messages.fast_booking') }}</h3>
                    <p class="text-sm text-dark-500">
                        {{ __('messages.fast_booking_desc') }}
                    </p>
                </div>
            </div>
        </div>
    </section>



    {{-- Trips List
    <section id="trips" class="py-12">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Available Trips</h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($trips as $trip)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition border">
                        @if ($trip->image)
                            @php
                                $image = $trip->image;
                                // الحالة 1: إذا كانت الصورة مسارًا داخليًا (مرفوعة)
                                $isLocal = !Str::startsWith($image, ['http://', 'https://']);
                            @endphp

                            <img src="{{ $isLocal ? asset('storage/' . $image) : $image }}" alt="{{ $trip->title }}"
                                class="w-full h-48 object-cover rounded-t-lg">
                        @else
                            <div
                                class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 rounded-t-lg">
                                No image
                            </div>
                        @endif


                        <div class="p-4">
                            <h2 class="text-lg font-semibold text-gray-800 mb-1 truncate max-w-full">
                                {{ $trip->title }}
                            </h2>
                            <p class="text-sm text-gray-500 mb-1">{{ $trip->location }}</p>
                            <p class="text-sm text-gray-700 font-semibold mb-3">Price:
                                ${{ number_format($trip->price, 2) }}</p>

                            <a href="{{ url('/trip/' . $trip->id) }}"
                                class="inline-block text-sm text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded transition">
                                View Details
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">No trips available at the moment.</p>
                @endforelse
            </div>
        </div>
    </section> --}}

    {{-- Trips List --}}
    <section id="trips" class="py-12" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-2xl font-bold text-dark-700 mb-6 text-center">
                {{ __('messages.available_trips') }}
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($trips as $trip)
                    <div class="bg-light-50 rounded-lg shadow hover:shadow-md transition border border-light-200">
                        @php
                            $image = $trip->image;
                            $isLocal = $image && !Str::startsWith($image, ['http://', 'https://']);
                        @endphp

                        @if ($image)
                            <img src="{{ $isLocal ? asset('storage/' . $image) : $image }}" alt="{{ $trip->title }}"
                                class="w-full h-48 object-cover rounded-t-lg">
                        @else
                            <div
                                class="w-full h-48 bg-light-200 flex items-center justify-center text-light-600 rounded-t-lg">
                                {{ __('messages.no_image') }}
                            </div>
                        @endif

                        <div class="p-4">
                            <h2 class="text-lg font-semibold text-dark-700 mb-1 truncate">
                                {{ $trip->title }}
                            </h2>
                            <p class="text-sm text-dark-400 mb-1">{{ $trip->location }}</p>
                            <p class="text-sm text-dark-600 font-semibold mb-3">
                                {{ __('messages.price') }}: ${{ number_format($trip->price, 2) }}
                            </p>

                            <a href="{{ url('/trip/' . $trip->id) }}"
                                class="inline-block text-sm text-white bg-primary-400 hover:bg-primary-500 px-4 py-2 rounded transition">
                                {{ __('messages.view_details') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-dark-500 text-center w-full">
                        {{ __('messages.no_trips_available') }}
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    @include('partials.testimonials')


    @include('partials.call-to-action')
    @include('partials.footer')


</x-app-layout>
