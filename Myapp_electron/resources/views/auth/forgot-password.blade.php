@extends('admin.authentication.master')

@section('title', __('app.forgot_password'))

@section('content')
<section>
    <div class="container-fluid p-0">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="login-card">
                    <div class="login-main">

                        <form class="theme-form login-form" method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <h4>{{ __('app.forgot_password') }}</h4>
                            <h6>{{ __('app.forgot_password_hint') }}</h6>

                            {{-- Session Status --}}
                            @if(session('status'))
                                <div class="alert alert-success mb-3">
                                    {{ session('status') }}
                                </div>
                            @endif

                            {{-- Email --}}
                            <div class="form-group">
                                <label>{{ __('app.email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="icon-email"></i></span>
                                    <input class="form-control @error('email') is-invalid @enderror"
                                           type="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           required
                                           autofocus
                                           placeholder="{{ __('app.email') }}">
                                </div>
                                @error('email')
                                    <div class="text-danger mt-1" style="font-size:13px;">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="form-group">
                                <button class="btn btn-primary btn-block" type="submit">
                                    {{ __('app.send_reset_link') }}
                                </button>
                            </div>

                            <p class="text-center mt-2">
                                {{ __('app.remember_password') }}
                                <a class="ms-1" href="{{ route('login') }}">{{ __('app.sign_in') }}</a>
                            </p>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection