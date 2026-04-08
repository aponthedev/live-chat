@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'reset_password';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp
    <form method="POST" action="{{ route('user.password.update') }}" class="account-form__form">
        @csrf
        <div class="row">
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="col-12 form-group">
                <label class="form--label">@lang('Password')</label>
                <div class="position-relative">
                    <input type="password"
                        class="form--control @if (gs('secure_password')) secure-password @endif"
                        name="password" required>
                    <span class="password-show-hide toggle-password fa-regular fa-eye-slash" id="#password"></span>
                </div>
            </div>
            <div class="col-12 form-group">
                <label class="form--label">@lang('Confirm Password')</label>
                <div class="position-relative">
                    <input type="password" class="form--control" name="password_confirmation" required>
                    <span class="password-show-hide toggle-password fa-regular fa-eye-slash" id="#password_confirmation"></span>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn--base w-100"> @lang('Submit')</button>
            </div>
        </div>
    </form>
@endsection

@if (gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif
