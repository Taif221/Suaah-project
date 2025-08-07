<section class="space-y-6 bg-white shadow-sm rounded-lg p-6">
    <header>
        <h2 class="text-xl font-bold text-dark-700">
            {{ __('messages.delete_account') }}
        </h2>

        <p class="mt-1 text-sm text-dark-400 leading-relaxed">
            {{ __('messages.delete_account_warning') }}
        </p>
    </header>

    <x-danger-button
        x-data
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700"
    >
        {{ __('messages.delete_account') }}
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="POST" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('DELETE')

            <h2 class="text-lg font-semibold text-dark-700">
                {{ __('messages.delete_account_confirm') }}
            </h2>

            <p class="mt-2 text-sm text-dark-500 leading-relaxed">
                {{ __('messages.delete_account_password_info') }}
            </p>

            <div class="mt-4">
                <x-input-label for="password" value="{{ __('messages.password') }}" class="sr-only" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full mt-1"
                    placeholder="{{ __('messages.password') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('messages.cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 bg-red-600 hover:bg-red-700">
                    {{ __('messages.confirm_delete') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
