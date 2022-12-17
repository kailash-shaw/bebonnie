<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Login - {{ env('APP_NAME') }}</title>
    @include('bebonnie.layouts.headerCss')

</head>

<body>
    @include('bebonnie.layouts.topHeader')

    <section class="main-content account-login">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="login-content">
                        <div class="sec-heading">
                            <h3>Login</h3>
                            @if (Session::has('alt'))
                            <p class="text-{{ Session::get('alt.type') }}">{{ Session::get('alt.msg') }}</p>
                            @endif
                        </div>
                        <form name="login" class="form" method="POST" accept="{{ route('login') }}" novalidate>
                            @csrf
                            <div class="input-control">
                                <label for="email" class="input-label" hidden>Email Address</label>
                                <input type="email" name="email" id="email" class="input-field"
                                    placeholder="Email Address" value="{{ old('email') }}" required>
                                @error('email')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="input-control">
                                <label for="password" class="input-label" hidden>Password</label>
                                <input type="password" name="password" id="password" class="input-field"
                                    placeholder="Password" value="{{ old('password') }}" required>
                                @error('password')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="input-control">
                                <a href="{{ route('forgotPassword') }}" class="text text-links">Forgot Password</a>
                                <input type="submit" name="submit" class="input-submit" value="Login">
                            </div>
                        </form>
                        <p class="sign-up">Need an account? <a href="{{ route('register') }}">Sign up</a></p>
                        <div class="method">
                            <div class="method-control">
                                <a href="#" class="method-action">
                                    <span class="google-icon"><img
                                            src="{{ asset('public/bebonnie') }}/Images/google-icon.png" alt="" /></span>
                                    <span>Continue with Google</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="page-img"><img src="{{ asset('public/bebonnie') }}/Images/login-page-img.png" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('bebonnie.layouts.footer')

    @include('bebonnie.layouts.footerJs')
</body>




</html>
