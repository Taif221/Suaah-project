@extends('layouts.user-layout')

@section('title', __('messages.profile'))

@section('content')
<section class="max-w-4xl mx-auto space-y-10" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    {{-- تحديث المعلومات الشخصية --}}
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-xl font-bold text-dark-700 mb-4">
            {{ __('messages.update_profile_info') }}
        </h2>
        @include('profile.partials.update-profile-information-form')
    </div>

    {{-- تغيير كلمة المرور --}}
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-xl font-bold text-dark-700 mb-4">
            {{ __('messages.update_password') }}
        </h2>
        @include('profile.partials.update-password-form')
    </div>

    {{-- حذف الحساب --}}
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-xl font-bold text-dark-700 mb-4 text-red-700">
            {{ __('messages.delete_account') }}
        </h2>
        @include('profile.partials.delete-user-form')
    </div>
</section>
@endsection
