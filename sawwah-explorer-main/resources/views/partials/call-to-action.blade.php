    {{-- Call to Action --}}
<section class="bg-dark-600 text-white py-16 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-4">Ready to explore the world with Sawwah?</h2>
        <p class="text-lg mb-6">Join us today and start planning your next adventure.</p>

        @guest
            <a href="{{ route('register') }}"
               class="inline-block bg-white text-primary-600 font-semibold px-6 py-3 rounded-full hover:bg-gray-100 transition">
                Create an Account
            </a>
        @else
            <a href="{{ url('/') }}"
               class="inline-block bg-white text-primary-600 font-semibold px-6 py-3 rounded-full hover:bg-gray-100 transition">
                Browse Trips
            </a>
        @endguest
    </div>
</section>