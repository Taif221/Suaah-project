<x-app-layout>
    <section class="max-w-6xl mx-auto py-10 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <div class="bg-light-50 shadow-sm rounded-lg overflow-hidden border border-light-200">

            {{-- صورة الرحلة --}}
            @php
                $image = $trip->image;
                $isLocal = $image && !Str::startsWith($image, ['http://', 'https://']);
            @endphp

            @if ($image)
                <img src="{{ $isLocal ? asset('storage/' . $image) : $image }}"
                     alt="{{ $trip->title }}"
                     class="w-full h-64 object-cover">
            @else
                <div class="w-full h-64 bg-light-200 flex items-center justify-center text-light-600 text-sm">
                    {{ __('messages.no_image_1') }}
                </div>
            @endif

            {{-- تفاصيل الرحلة --}}
            <div class="p-6">
                <h1 class="text-3xl font-bold text-dark-700 mb-2">{{ $trip->title }}</h1>
                <div class="text-sm text-dark-400 mb-4">{{ $trip->location }}</div>

                <p class="text-dark-600 leading-relaxed mb-4">{{ $trip->description }}</p>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mt-6 gap-4">
                    <div class="text-lg font-semibold text-green-600">
                        {{ __('messages.price') }}: ${{ number_format($trip->price, 2) }}
                    </div>

                    {{-- زر الطلب --}}
                    @auth
                        <a href="{{ url('/request-trip/' . $trip->id) }}"
                           class="inline-block bg-primary-400 text-white px-5 py-2 rounded hover:bg-primary-500 transition">
                            {{ __('messages.request_this_trip') }}
                        </a>
                    @else
                        <div class="text-sm text-red-600">
                            {{ __('messages.please_login') }}
                            <a href="{{ route('login') }}" class="underline text-primary-400">
                                {{ __('messages.login') }}
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
