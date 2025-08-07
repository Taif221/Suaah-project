{{-- resources/views/livewire/pages/tourist-areas.blade.php --}}

<section class="max-w-6xl mx-auto py-12 px-4"
         dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">

    {{-- عنوان الصفحة --}}
    <h2 class="text-3xl font-bold text-center text-dark-700 mb-10">
        {{ __('messages.choose_destination') }}
    </h2>

    {{-- القائمة المنسدلة --}}
    <select wire:model.live="selectedDestinationId"
            class="w-full mb-10 px-4 py-2 border border-gray-300 rounded
                   focus:outline-none focus:ring-2 focus:ring-primary-400">
        <option value="">{{ __('messages.select_destination') }}</option>
        @foreach ($destinations as $d)
            <option value="{{ $d->id }}">
                {{ app()->isLocale('ar') ? $d->name_ar : $d->name_en }}
            </option>
        @endforeach
    </select>

    {{-- لم يتم اختيار وجهة بعد --}}
    @unless ($destination)
        <p class="text-dark-400 text-center">
            {{ __('messages.please_select_destination') }}
        </p>
        @return
    @endunless

    {{-- صورة Hero + نبذة --}}
    <div class="mb-12">
        <img src="{{ asset('storage/' . $destination->hero_image) }}"
             alt="{{ $destination->name_en }}"
             class="w-full h-64 object-cover rounded-2xl shadow mb-6">

        <p class="text-dark-700 leading-relaxed text-center md:text-justify">
            {{ app()->isLocale('ar') ? $destination->intro_ar : $destination->intro_en }}
        </p>
    </div>

    {{-- ========= الفنادق ========= --}}
    <h3 class="text-2xl font-semibold text-primary-500 mb-6">
        {{ __('messages.hotels') }}
    </h3>

    @forelse ($destination->hotels as $hotel)
        <div class="mb-6 p-5 border border-primary-300 bg-light-300
                    rounded-2xl shadow-sm hover:shadow transition">

            <div class="flex flex-col md:flex-row md:items-center md:gap-6">
                <div class="flex-1">
                    <h4 class="text-lg font-bold mb-1">
                        {{ app()->isLocale('ar') ? $hotel->name_ar : $hotel->name_en }}
                    </h4>

                    <p class="text-sm text-dark-700 opacity-80 mb-2">
                        {{ $hotel->category }}★ –
                        {{ number_format($hotel->price_per_night / 100) }}
                        {{ $hotel->currency }} /
                        {{ __('messages.night') }}
                    </p>

                    @if ($hotel->description_ar || $hotel->description_en)
                        <p class="text-sm text-dark-600">
                            {{ app()->isLocale('ar') ? $hotel->description_ar : $hotel->description_en }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-dark-400 mb-12">
            {{ __('messages.no_hotels_found') }}
        </p>
    @endforelse

    {{-- ========= الرحلات / الفعاليات ========= --}}
    <h3 class="text-2xl font-semibold text-primary-500 mb-6">
        {{ __('messages.activities') }}
    </h3>

    @forelse ($destination->trips as $trip)
        @php
            $image = $trip->image;
            $hasImage = filled($image);
            $isLocal  = $hasImage && !Str::startsWith($image, ['http://', 'https://']);
        @endphp

        <div class="mb-6 p-5 border border-primary-300 bg-light-300
                    rounded-2xl shadow-sm hover:shadow transition">

            {{-- صورة الرحلة --}}
            @if ($hasImage)
                <img src="{{ $isLocal ? asset('storage/' . $image) : $image }}"
                     alt="{{ $trip->title }}"
                     class="w-full h-48 object-cover rounded mb-4">
            @else
                <div class="w-full h-48 bg-light-100 flex items-center
                            justify-center text-light-600 rounded mb-4">
                    {{ __('messages.no_image') }}
                </div>
            @endif

            {{-- معلومات الرحلة --}}
            <h4 class="text-lg font-bold text-dark-800 mb-1">
                {{ $trip->title }}
            </h4>

            @if ($trip->description)
                <p class="text-sm text-dark-700 opacity-80 mb-2">
                    {{ $trip->description }}
                </p>
            @endif

            <div class="flex items-center gap-2 text-xs">
                <span class="px-2 py-1 bg-primary-400 text-white rounded">
                    {{ __('messages.category') }}: {{ ucfirst($trip->category ?? __('messages.unknown')) }}
                </span>

                <span class="px-2 py-1 bg-primary-200 text-dark-700 rounded">
                    {{ number_format($trip->price / 100) }} {{ $trip->currency }}
                </span>
            </div>
        </div>
    @empty
        <p class="text-dark-400">
            {{ __('messages.no_places_found') }}
        </p>
    @endforelse
</section>
