@php
    $lang = app()->getLocale();
    $dir = $lang === 'ar' ? 'rtl' : 'ltr';
@endphp

<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- العنوان --}}
    <title>
        @hasSection('title')
            @yield('title') | {{ config('app.name') }}
        @else
            {{ $title ?? config('app.name') }}
        @endif
    </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-light-50 text-dark-700">

    <div class="min-h-screen flex">
        {{-- الشريط الجانبي --}}
        @include('components.user-sidebar')

        <main class="flex-1">
            {{-- شريط التنقل --}}
            @include('layouts.navigation')

            {{-- الهيدر إذا وُجد --}}
            @hasSection('header')
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endif

            {{-- المحتوى الرئيسي --}}
            <div class="py-8 px-4 sm:px-8">
                @hasSection('content')
                    @yield('content') {{-- لـ صفحات Blade --}}
                @else
                    {{ $slot ?? '' }} {{-- لـ Livewire --}}
                @endif
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>
