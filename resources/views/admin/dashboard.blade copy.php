<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800 leading-tight">Admin Dashboard</h2>
        </div>
    </x-slot>

    {{-- Admin Navigation Bar --}}
    <section class="bg-gray-50 border-b py-4">
        <div class="max-w-6xl mx-auto px-4 flex flex-wrap gap-3">
            <a href="{{ url('/admin') }}"
                class="text-sm px-4 py-2 rounded {{ request()->is('admin') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }} hover:bg-blue-600 hover:text-white transition">
                Dashboard
            </a>
            <a href="{{ url('/admin/trips') }}"
                class="text-sm px-4 py-2 rounded {{ request()->is('admin/trips*') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }} hover:bg-blue-600 hover:text-white transition">
                Manage Trips
            </a>
            <a href="{{ url('/admin/requests') }}"
                class="text-sm px-4 py-2 rounded {{ request()->is('admin/requests*') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }} hover:bg-blue-600 hover:text-white transition">
                Trip Requests
            </a>
            <a href="{{ url('/admin/suggestions') }}"
                class="text-sm px-4 py-2 rounded {{ request()->is('admin/suggestions*') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }} hover:bg-blue-600 hover:text-white transition">
                Suggestions
            </a>
        </div>
    </section>

    {{-- Statistics --}}
    <section class="py-12">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Trips -->
                <div
                    class="bg-white border border-blue-100 shadow-sm rounded-lg p-6 text-center hover:shadow-md transition">
                    <div class="text-blue-600 text-4xl font-bold mb-2">{{ $tripCount }}</div>
                    <p class="text-gray-600 font-medium">Total Trips</p>
                </div>

                <!-- Trip Requests -->
                <div
                    class="bg-white border border-green-100 shadow-sm rounded-lg p-6 text-center hover:shadow-md transition">
                    <div class="text-green-600 text-4xl font-bold mb-2">{{ $requestCount }}</div>
                    <p class="text-gray-600 font-medium">Trip Requests</p>
                </div>

                <!-- Suggestions -->
                <div
                    class="bg-white border border-yellow-100 shadow-sm rounded-lg p-6 text-center hover:shadow-md transition">
                    <div class="text-yellow-600 text-4xl font-bold mb-2">{{ $suggestionCount }}</div>
                    <p class="text-gray-600 font-medium">User Suggestions</p>
                </div>

                <!-- Users -->
                <div
                    class="bg-white border border-indigo-100 shadow-sm rounded-lg p-6 text-center hover:shadow-md transition">
                    <div class="text-indigo-600 text-4xl font-bold mb-2">{{ $userCount }}</div>
                    <p class="text-gray-600 font-medium">Registered Users</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>