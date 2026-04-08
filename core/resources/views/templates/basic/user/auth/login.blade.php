@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'login';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp

    @include('Template::partials.social_login')

    <form method="POST" action="{{ route('user.login') }}" class="verify-gcaptcha account-form__form">
        @csrf

        <div class="row">
            <div class="col-12 form-group">
                <label class="form--label">@lang('Username or Email')</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form--control" required>
            </div>

            <div class="col-12 form-group">
                <label for="password" class="form--label">@lang('Password')</label>
                <div class="position-relative">
                    <input id="password" type="password" class="form--control" name="password" required>
                    <span class="password-show-hide toggle-password fa-regular fa-eye-slash" id="#password"></span>
                </div>
            </div>

            <x-captcha />

            <div class="col-12 form-group">
                <div class="d-flex flex-wrap gap-1 align-items-center justify-content-between">
                    <label for="remember" class="flex-align gap-2 py-2 form--check form--label ">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        @lang('Keep me login')
                    </label>
                    <a href="{{ route('user.password.request') }}" class="forgot-password form--label">Forgot Password?</a>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" id="recaptcha" class="btn btn--base w-100">
                    @lang('Submit')
                </button>
            </div>
            <div class="col-12">
                <p class="have-account">@lang('Don\'t have an account?')
                    <a href="{{ route('user.register') }}" class="have-account__link">
                        @lang('Sign Up Now')
                    </a>
                </p>
            </div>
        </div>
    </form>
@endsection
