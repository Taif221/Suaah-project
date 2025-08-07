{{-- resources/views/livewire/pages/tourist-areas.blade.php --}}
<section class="max-w-6xl mx-auto py-12 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <h2 class="text-3xl font-bold text-center text-dark-700 mb-10">
        {{ __('messages.choose_destination') }}
    </h2>

    {{-- القائمة المنسدلة --}}
    <select wire:model.live="selectedDestinationId"
            class="w-full mb-10 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-primary-400">
        <option value="">{{ __('messages.select_destination') }}</option>
        @foreach ($destinations as $dest)
            <option value="{{ $dest->id }}">
                {{ app()->getLocale() === 'ar' ? $dest->name_ar : $dest->name_en }}
            </option>
        @endforeach
    </select>

    {{-- عرض الأماكن --}}
    @if ($trips)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($trips as $trip)
                <div class="bg-light-300 border border-primary-300 rounded-2xl shadow hover:shadow-md transition p-5">
                    @php
                        $image = $trip->image;
                        $hasImage = !empty($image);
                        $isLocal = $hasImage && !Str::startsWith($image, ['http://', 'https://']);
                    @endphp

                    @if ($hasImage)
                        <img src="{{ $isLocal ? asset('storage/' . $image) : $image }}"
                             alt="{{ $trip->title }}"
                             class="w-full h-48 object-cover rounded mb-4">
                    @else
                        <div class="w-full h-48 bg-light-100 flex items-center justify-center text-light-600 rounded mb-4">
                            {{ __('messages.no_image') }}
                        </div>
                    @endif

                    <h3 class="text-lg font-bold text-dark-800 mb-1">{{ $trip->title }}</h3>
                    <p class="text-sm text-dark-700 opacity-80 mb-2">{{ $trip->description ?? '' }}</p>
                    <span class="inline-block text-xs px-2 py-1 bg-primary-400 text-white rounded">
                        {{ __('messages.category') }}: {{ ucfirst($trip->category) ?? __('messages.unknown') }}
                    </span>
                </div>
            @empty
                <p class="text-dark-400 text-center mt-4">
                    {{ __('messages.no_places_found') }}
                </p>
            @endforelse
        </div>
    @else
        <p class="text-dark-400 text-center mt-4">
            {{ __('messages.please_select_destination') }}
        </p>
    @endif
</section>
