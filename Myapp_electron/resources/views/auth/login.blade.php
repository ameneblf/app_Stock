@extends('admin.authentication.master')

@section('title')
    {{ __('app.login') }}
@endsection

@section('content')
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-7">
                <img class="bg-img-cover bg-center"
                     src="{{ asset('assets/images/login/4.jpg') }}"
                     alt="loginpage" />
            </div>
            <div class="col-xl-5 p-0">
                <div class="login-card">
                    <form class="theme-form login-form" method="POST" action="{{ route('login') }}">
                        @csrf

                        <h4>{{ __('app.login') }}</h4>
                        <h6>{{ __('app.welcome_back') }}</h6>

                        @if(session('status'))
                            <div class="alert alert-success mb-3">{{ session('status') }}</div>
                        @endif

                        <div class="form-group">
                            <label>{{ __('app.email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="icon-email"></i></span>
                                <input class="form-control @error('email') is-invalid @enderror"
                                       type="email" name="email"
                                       value="{{ old('email') }}"
                                       required autofocus
                                       placeholder="Test@gmail.com" />
                            </div>
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>{{ __('app.password') }}</label>
                            <div class="input-group" style="position: relative;">
                                <span class="input-group-text"><i class="icon-lock"></i></span>
                                <input class="form-control @error('password') is-invalid @enderror"
                                       type="password" name="password"
                                       id="password-input"
                                       required
                                       placeholder="*********" />
                                <span id="toggle-password"
                                      style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; z-index: 10; color: #999;">
                                    <i id="eye-icon" class="fa fa-eye"></i>
                                </span>
                            </div>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="checkbox">
                                <input id="checkbox1" type="checkbox" name="remember" />
                                <label class="text-muted" for="checkbox1">{{ __('app.remember_me') }}</label>
                            </div>
                            @if(Route::has('password.request'))
                                <a class="link" href="{{ route('password.request') }}">{{ __('app.forgot_password') }}</a>
                            @endif
                        </div>

                        <div class="form-group">
                            <button class="btn btn-primary btn-block" type="submit">{{ __('app.sign_in') }}</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById('toggle-password').addEventListener('click', function () {
        const input = document.getElementById('password-input');
        const icon  = document.getElementById('eye-icon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>

@endsection