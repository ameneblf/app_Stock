<form method="post" action="{{ route('password.update') }}" class="theme-form">
    @csrf
    @method('put')

    <div class="row">
        <div class="col-md-4 mb-3">
            <x-input-label for="current_password" :value="__('app.current_password')" />
            <x-text-input id="current_password" name="current_password" type="password" class="form-control mt-1" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="col-md-4 mb-3">
            <x-input-label for="password" :value="__('app.new_password')" />
            <x-text-input id="password" name="password" type="password" class="form-control mt-1" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="col-md-4 mb-3">
            <x-input-label for="password_confirmation" :value="__('app.confirm_password')" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="form-control mt-1" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>

        @if (session('status') === 'password-updated')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm mb-0"
            >{{ __('app.saved') }}</p>
        @endif
    </div>
</form>