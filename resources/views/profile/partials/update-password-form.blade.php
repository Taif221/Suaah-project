<section class="bg-white rounded-lg shadow-sm p-6">
    <header class="mb-6">
        <h2 class="text-xl font-bold text-dark-700">
            {{ __('messages.update_password') }}
        </h2>

        <p class="mt-1 text-sm text-dark-400">
            {{ __('messages.update_password_desc') }}
        </p>
    </header>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        {{-- كلمة المرور الحالية --}}
        <div>
            <x-input-label for="update_password_current_password" :value="__('messages.current_password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                          class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        {{-- كلمة المرور الجديدة --}}
        <div>
            <x-input-label for="update_password_password" :value="__('messages.new_password')" />
            <x-text-input id="update_password_password" name="password" type="password"
                          class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        {{-- تأكيد كلمة المرور --}}
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('messages.confirm_password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                          class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- زر الحفظ --}}
        <div class="flex items-center gap-4">
            <x-primary-button class="bg-primary-500 hover:bg-primary-600">
                {{ __('messages.save') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-dark-500">
                    {{ __('messages.saved') }}
                </p>
            @endif
        </div>
    </form>
</section>
