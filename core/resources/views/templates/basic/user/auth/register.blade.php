@extends('Template::layouts.auth')

@section('content')
    @if (gs('registration'))
        @php
            $sectionName = 'register';
            $content = getContent($sectionName . '.content', true)->data_values ?? null;
        @endphp

        @include('Template::partials.social_login')

        <form method="POST" action="{{ route('user.register') }}"
            class="verify-gcaptcha account-form__form disableSubmission">
            @csrf

            <div class="row">
                @if (session()->get('reference') != null)
                    <div class="col-sm-6 form-group">
                        <div class="form-group">
                            <label for="referenceBy" class="form--label">@lang('Reference by')</label>
                            <input type="text" name="referBy" id="referenceBy" class="form--control"
                                value="{{ session()->get('reference') }}" readonly>
                        </div>
                    </div>
                @endif

                <div class="form-group col-sm-6">
                    <label class="form--label">@lang('First Name')</label>
                    <input type="text" class="form--control" name="firstname" value="{{ old('firstname') }}" required>
                </div>
                <div class="form-group col-sm-6">
                    <label class="form--label">@lang('Last Name')</label>
                    <input type="text" class="form--control" name="lastname" value="{{ old('lastname') }}" required>
                </div>

                <div class="col-sm-12 form-group">
                    <label class="form--label">@lang('E-Mail Address')</label>
                    <input type="email" class="form--control checkUser" name="email"
                        value="{{ old('email', request()->email) }}" required>
                </div>

                <div class="col-sm-6 form-group">
                    <label class="form--label">@lang('Password')</label>

                    <div class="position-relative">
                        <input type="password"
                            class="form--control @if (gs('secure_password')) secure-password @endif" name="password"
                            id="password" required>
                        <span class="password-show-hide toggle-password fa-regular fa-eye-slash" id="#password"></span>
                    </div>
                </div>

                <div class="col-sm-6 form-group">
                    <label class="form--label">@lang('Confirm Password')</label>
                    <div class="position-relative">
                        <input type="password" class="form--control" name="password_confirmation" id="password_confirmation"
                            required>
                        <span class="password-show-hide toggle-password fa-regular fa-eye-slash"
                            id="#password_confirmation"></span>
                    </div>
                </div>

                <x-captcha />

                @if (gs('agree'))
                    @php
                        $policyPages = getContent('policy_pages.element', false, orderById: true);
                    @endphp

                    <div class="col-12 form-group">
                        <div class="contact__check d-flex flex-wrap flex-wrap justify-content-between">
                            <label for="agree" class="flex-align gap-2 py-2 form--check form--label ">
                                <input type="checkbox" id="agree" @checked(old('agree')) class="form-check-input"
                                    name="agree" required>
                                <span>@lang('I agree with')</span>
                                @foreach ($policyPages as $policy)
                                    <a href="{{ route('policy.pages', $policy->slug) }}"
                                        target="_blank">{{ __($policy->data_values->title) }}</a>
                                    @if (!$loop->last)
                                        ,
                                    @endif
                                @endforeach
                            </label>
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <button type="submit" id="recaptcha" class="btn btn--base w-100">
                        @lang('Submit')
                    </button>
                </div>

                <div class="col-12">
                    <p class="have-account">@lang('Already have an account?')
                        <a href="{{ route('user.login') }}" class="have-account__link">
                            @lang('Sign In')
                        </a>
                    </p>
                </div>
            </div>
        </form>

        <div class="modal fade custom--modal" id="existModalCenter" tabindex="-1" role="dialog" aria-labelledby="existModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="existModalCenterTitle">@lang('You are with us')</h1>
                    </div>
                    <div class="modal-body">
                        <h2 class="text-center h6">@lang('You already have an account please Login ')</h2>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--white btn--sm"
                            data-bs-dismiss="modal">@lang('Close')</button>
                        <a href="{{ route('user.login') }}" class="btn btn--base btn--sm">@lang('Login')</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        @php
            $sectionName = 'register_disable';
            $content = getContent($sectionName . '.content', true)->data_values ?? null;
        @endphp
        <div class="register__disable">
            @include('Template::partials.registration_disabled')
        </div>
    @endif
@endsection

@if (gs('registration'))

    @push('style')
        <style>
            .social-login-btn {
                border: 1px solid #cbc4c4;
            }
        </style>
    @endpush

    @if (gs('secure_password'))
        @push('script-lib')
            <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
        @endpush
    @endif

    @push('script')
        <script>
            "use strict";
            (function($) {

                $('.checkUser').on('focusout', function(e) {
                    var url = '{{ route('user.checkUser') }}';
                    var value = $(this).val();
                    var token = '{{ csrf_token() }}';

                    var data = {
                        email: value,
                        _token: token
                    }

                    $.post(url, data, function(response) {
                        if (response.data != false) {
                            $('#existModalCenter').modal('show');
                        }
                    });
                });
            })(jQuery);
        </script>
    @endpush

@endif
