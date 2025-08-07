<x-app-layout>
    <section class="max-w-4xl mx-auto py-10 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <div class="bg-light-50 shadow-sm border border-light-200 rounded-lg p-6">
            <h1 class="text-2xl font-bold text-dark-700 mb-4">
                {{ __('messages.request_trip') }}: {{ $trip->title }}
            </h1>

            <div class="mb-6 text-dark-600">
                <p class="mb-1"><strong>{{ __('messages.location') }}:</strong> {{ $trip->location }}</p>
                <p><strong>{{ __('messages.price') }}:</strong> ${{ number_format($trip->price, 2) }}</p>
            </div>

            <form method="POST" action="{{ route('request-trip.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="trip_id" value="{{ $trip->id }}">

                <div>
                    <label for="message" class="block text-sm font-medium text-dark-600 mb-1">
                        {{ __('messages.your_message_optional') }}
                    </label>
                    <textarea name="message" id="message" rows="4"
                              class="w-full border border-light-300 rounded px-4 py-2 focus:ring-primary-400 focus:border-primary-400 text-dark-700"
                              placeholder="{{ __('messages.message_placeholder') }}">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                        class="bg-primary-400 hover:bg-primary-500 text-white px-6 py-2 rounded shadow transition">
                    {{ __('messages.submit_request') }}
                </button>
            </form>
        </div>
    </section>
</x-app-layout>
