<section class="bg-white rounded-lg shadow-sm p-6">
    <header class="mb-6">
        <h2 class="text-xl font-bold text-dark-700">
            {{ __('messages.profile_information') }}
        </h2>
        <p class="mt-1 text-sm text-dark-400">
            {{ __('messages.profile_info_desc') }}
        </p>
    </header>

    {{-- فورم إعادة إرسال رابط التحقق --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- فورم تعديل الملف الشخصي --}}
    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        {{-- الاسم --}}
        <div>
            <x-input-label for="name" :value="__('messages.name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                          :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- البريد الإلكتروني --}}
        <div>
            <x-input-label for="email" :value="__('messages.email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                          :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- حالة التحقق من البريد --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 text-sm text-dark-600">
                    {{ __('messages.email_not_verified') }}
                    <button form="send-verification"
                            class="underline text-sm text-primary-600 hover:text-primary-700">
                        {{ __('messages.click_to_resend') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('messages.verification_link_sent') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- زر الحفظ --}}
        <div class="flex items-center gap-4">
            <x-primary-button class="bg-primary-500 hover:bg-primary-600">
                {{ __('messages.save') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-dark-500">
                    {{ __('messages.saved') }}
                </p>
            @endif
        </div>
    </form>
</section>
