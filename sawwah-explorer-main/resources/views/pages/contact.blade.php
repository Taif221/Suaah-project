@extends('layouts.user-layout')

@section('title', __('messages.contact_us'))

@section('content')
<section class="max-w-3xl mx-auto py-12 px-4" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <h2 class="text-3xl font-bold text-center text-[#3D303C] mb-8">
        {{ __('messages.contact_us') }}
    </h2>

    {{-- نموذج التواصل --}}
    <form method="POST" action="mailto:info@example.com" enctype="text/plain" class="space-y-6 bg-[#F5F5F5] p-6 rounded-xl shadow-sm">
        <div>
            <label for="name" class="block text-sm font-medium text-[#3D303C] mb-1">
                {{ __('messages.name') }}
            </label>
            <input type="text" name="name" id="name" required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary-400 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-[#3D303C] mb-1">
                {{ __('messages.email') }}
            </label>
            <input type="email" name="email" id="email" required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary-400 focus:outline-none">
        </div>

        <div>
            <label for="message" class="block text-sm font-medium text-[#3D303C] mb-1">
                {{ __('messages.message') }}
            </label>
            <textarea name="message" id="message" rows="5" required
                      class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary-400 focus:outline-none"></textarea>
        </div>

        <button type="submit"
                class="bg-[#C9BCB7] hover:bg-[#B2A49D] text-white px-6 py-2 rounded shadow transition-all">
            {{ __('messages.send_email') }}
        </button>
    </form>

    {{-- خط فاصل --}}
    <hr class="my-10 border-t border-[#C9BCB7]">

    {{-- زر التواصل عبر واتساب --}}
    <div class="text-center">
        <a href="https://wa.me/966500000000" target="_blank"
           class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-full text-sm shadow transition-all">
            {{ __('messages.whatsapp') }}
        </a>
    </div>
</section>
@endsection
