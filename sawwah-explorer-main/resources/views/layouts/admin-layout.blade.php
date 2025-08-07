<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white border-r shadow-sm hidden md:block">
            <div class="p-6 border-b">
                <h1 class="text-xl font-bold text-blue-600">Sawwah Admin</h1>
            </div>
            <nav class="mt-6 space-y-2 px-4">
                <a href="{{ url('/admin') }}"
                    class="{{ request()->is('admin') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:text-blue-600' }} block px-3 py-2 rounded transition">Dashboard</a>
                <a href="{{ url('/admin/trips') }}"
                    class="{{ request()->is('admin/trips*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:text-blue-600' }} block px-3 py-2 rounded transition">Trips</a>
                <a href="{{ url('/admin/requests') }}"
                    class="{{ request()->is('admin/requests*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:text-blue-600' }} block px-3 py-2 rounded transition">Trip
                    Requests</a>
                <a href="{{ url('/admin/suggestions') }}"
                    class="{{ request()->is('admin/suggestions*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:text-blue-600' }} block px-3 py-2 rounded transition">Suggestions</a>
                <a href="{{ route('logout') }}" class="block px-3 py-2 text-red-600 hover:text-red-800"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
            </nav>
        </aside>

        {{-- Content --}}
        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif
            <header class="mb-8 border-b pb-4">
                <h1 class="ellipsis-one-line text-2xl font-bold text-blue-500 tracking-tight leading-tight">
                    @yield('title', 'Admin')
                </h1>
            </header>

            @yield('content')
        </main>
    </div>
</body>

</html>
