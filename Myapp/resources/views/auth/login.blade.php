@extends('admin.authentication.master')

@section('title')
    Login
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

                        <h4>Login</h4>
                        <h6>Welcome back! Log in to your account.</h6>

                        @if(session('status'))
                            <div class="alert alert-success mb-3">{{ session('status') }}</div>
                        @endif

                        <div class="form-group">
                            <label>Email Address</label>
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
                            <label>Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="icon-lock"></i></span>
                                <input class="form-control @error('password') is-invalid @enderror"
                                       type="password" name="password"
                                       required
                                       placeholder="*********" />
                                <div class="show-hide"><span class="show"></span></div>
                            </div>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="checkbox">
                                <input id="checkbox1" type="checkbox" name="remember" />
                                <label class="text-muted" for="checkbox1">Remember password</label>
                            </div>
                            @if(Route::has('password.request'))
                                <a class="link" href="{{ route('password.request') }}">Forgot password?</a>
                            @endif
                        </div>

                        <div class="form-group">
                            <button class="btn btn-primary btn-block" type="submit">Sign in</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection