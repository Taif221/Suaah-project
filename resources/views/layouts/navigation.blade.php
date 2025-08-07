@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
@endphp

<nav x-data="{ open: false }" class="bg-primary-400 text-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <a href="{{ auth()->check() && auth()->user()->is_admin ? url('/admin') : url('/') }}">
                <x-application-logo class="h-9 w-auto text-white" />
            </a>

            <!-- Desktop -->
            <div class="hidden sm:flex sm:items-center gap-4">
                {{-- 🌐 Language Switcher --}}
                <div class="flex items-center gap-2">
                    🌐
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        @if (App::getLocale() !== $localeCode)
                            <a rel="alternate" hreflang="{{ $localeCode }}"
                               href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                               class="text-sm hover:underline text-white">
                                {{ $properties['native'] }}
                            </a>
                        @endif
                    @endforeach
                </div>

                {{-- Guest --}}
                @guest
                    <x-nav-link :href="route('login')" :active="request()->routeIs('login')">
                        {{ __('messages.login') }}
                    </x-nav-link>
                    <x-nav-link :href="route('register')" :active="request()->routeIs('register')">
                        {{ __('messages.register') }}
                    </x-nav-link>
                @endguest

                {{-- Authenticated --}}
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm text-white bg-white/10 rounded-md hover:bg-white/20 focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0L5.293 8.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="auth()->user()->is_admin ? url('/admin') : url('/dashboard')">
                                🧭 {{ __('messages.dashboard') }}
                            </x-dropdown-link>

                            {{-- <x-dropdown-link :href="route('profile.edit')">
                                👤 {{ __('messages.profile') }}
                            </x-dropdown-link> --}}

                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.closest('form').submit();">
                                    🚪 {{ __('messages.logout') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <!-- Mobile Toggle -->
            <div class="sm:hidden">
                <button @click="open = !open" class="p-2 text-white hover:bg-primary-500 rounded-md focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="sm:hidden hidden bg-primary-500">
        <div class="pt-4 pb-1 space-y-1 text-white px-4">
            @guest
                <x-responsive-nav-link :href="route('login')">{{ __('messages.login') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">{{ __('messages.register') }}</x-responsive-nav-link>
            @endguest

            @auth
                <div class="border-t border-white/20 pt-4">
                    <div class="text-base font-medium">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-white/80">{{ Auth::user()->email }}</div>
                </div>

                <x-responsive-nav-link :href="auth()->user()->is_admin ? url('/admin') : url('/dashboard')">
                    {{ __('messages.dashboard') }}
                </x-responsive-nav-link>
                {{-- <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('messages.profile') }}
                </x-responsive-nav-link> --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('messages.logout') }}
                    </x-responsive-nav-link>
                </form>
            @endauth
        </div>
    </div>
</nav>
