<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="theme-form" enctype="multipart/form-data">
    @csrf
    @method('patch')

    <div class="row">
        <div class="col-md-12 mb-3 d-flex align-items-center" style="gap:16px;">
            <img id="avatar-preview" class="img-fluid rounded-circle" style="width:64px;height:64px;object-fit:cover;"
                 src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('assets/images/user/7.jpg') }}"
                 alt="{{ $user->name }}" />
            <div>
                <x-input-label for="avatar" :value="__('app.avatar')" />
                <input id="avatar" name="avatar" type="file" accept="image/*" class="form-control mt-1"
                       onchange="document.getElementById('avatar-preview').src = window.URL.createObjectURL(this.files[0])" />
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <x-input-label for="name" :value="__('app.name')" />
            <x-text-input id="name" name="name" type="text" class="form-control mt-1" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="col-md-6 mb-3">
            <x-input-label for="email" :value="__('app.email')" />
            <x-text-input id="email" name="email" type="email" class="form-control mt-1" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2">
                        {{ __('app.email_unverified') }}

                        <button form="send-verification" class="btn-link p-0 border-0 bg-transparent">
                            {{ __('app.resend_verification') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm txt-success">
                            {{ __('app.verification_link_sent') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>

        @if (session('status') === 'profile-updated')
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