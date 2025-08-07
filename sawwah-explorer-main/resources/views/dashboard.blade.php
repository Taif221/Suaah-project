<x-app-layout>
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        @include('components.user-sidebar')

        {{-- Main Content --}}
        <main class="flex-1 p-6 bg-light-50" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
            {{-- العنوان --}}
            <h2 class="text-2xl font-bold text-dark-800 mb-6">
                {{ __('messages.welcome_back') }}, {{ Auth::user()->name }}
            </h2>

            {{-- بطاقة المعلومات --}}
            <div class="bg-white shadow rounded-lg p-6">
                <p class="text-lg text-dark-700 font-medium mb-3">
                    {{ __('messages.logged_in_as') }}
                    <span class="font-semibold text-primary-600">
                        {{ Auth::user()->is_admin ? __('messages.admin') : __('messages.user') }}

                        {{-- if admin add herf to dashboard admin  --}}
                        @if (Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-primary-500 hover:underline">
                                {{ __('messages.admin_dashboard') }}
                            </a>
                        @endif
                    </span>
                </p>
                <p class="text-sm text-dark-500">
                    📧 <span class="font-medium">{{ __('messages.email') }}:</span>
                    {{ Auth::user()->email }}
                </p>
            </div>
        </main>
    </div>
</x-app-layout>
