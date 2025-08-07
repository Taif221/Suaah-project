{{-- resources/views/components/user-sidebar.blade.php --}}
@php
    $lang = app()->getLocale();
    $dir = $lang === 'ar' ? 'rtl' : 'ltr';
@endphp

<aside class="w-64 bg-primary-100 text-dark-700 p-6 hidden md:block border-e border-primary-200" dir="{{ $dir }}">
    <h2 class="text-xl font-bold mb-6 text-dark-800">
        {{ __('messages.user_menu') }}
    </h2>

    <nav class="space-y-2 text-sm">
        {{-- الرئيسية --}}
        <a href="{{ url('/') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->is('/') ? 'bg-primary-200 font-semibold' : '' }}">
            🏠 {{ __('messages.home') }}
        </a>

        {{-- وجهاتي --}}
        <a href="{{ route('my-requests') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->routeIs('my-requests') ? 'bg-primary-200 font-semibold' : '' }}">
            📍 {{ __('messages.my_requests') }}
        </a>

        {{-- اقتراح --}}
        <a href="{{ route('suggestions.create') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->routeIs('suggestions.create') ? 'bg-primary-200 font-semibold' : '' }}">
            💡 {{ __('messages.submit_suggestion') }}
        </a>

        {{-- المناطق السياحية --}}
        <a href="{{ route('tourist-areas') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->routeIs('tourist-areas') ? 'bg-primary-200 font-semibold' : '' }}">
            🗺️ {{ __('messages.tourist_areas') }}
        </a>

        {{-- آراء الزوار --}}
        <a href="{{ route('reviews') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->routeIs('reviews') ? 'bg-primary-200 font-semibold' : '' }}">
            💬 {{ __('messages.reviews') }}
        </a>

        {{-- تواصل معنا --}}
        <a href="{{ route('contact') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->routeIs('contact') ? 'bg-primary-200 font-semibold' : '' }}">
            📞 {{ __('messages.contact_us') }}
        </a>

        {{-- الملف الشخصي --}}
        <a href="{{ route('profile.edit') }}"
           class="block px-3 py-2 rounded hover:bg-primary-200 {{ request()->routeIs('profile.edit') ? 'bg-primary-200 font-semibold' : '' }}">
            👤 {{ __('messages.profile') }}
        </a>

        {{-- تسجيل الخروج --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full text-left px-3 py-2 rounded hover:bg-red-100 text-red-600 transition">
                🚪 {{ __('messages.logout') }}
            </button>
        </form>
    </nav>
</aside>
