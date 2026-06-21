<button
    type="button"
    class="btn btn-danger"
    x-data=""
    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
>{{ __('app.delete_account') }}</button>

<x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
    <form method="post" action="{{ route('profile.destroy') }}" class="p-4">
        @csrf
        @method('delete')

        <h5>{{ __('app.delete_account_confirm_title') }}</h5>

        <p class="mt-1 text-sm f-light">
            {{ __('app.delete_account_confirm_desc') }}
        </p>

        <div class="mt-3">
            <x-input-label for="password" value="{{ __('app.password') }}" class="sr-only" />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="form-control mt-1"
                placeholder="{{ __('app.password') }}"
            />

            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <div class="mt-3 d-flex justify-content-end">
            <button type="button" class="btn btn-light" x-on:click="$dispatch('close')">
                {{ __('app.cancel') }}
            </button>

            <button type="submit" class="btn btn-danger ms-3">
                {{ __('app.delete_account') }}
            </button>
        </div>
    </form>
</x-modal>