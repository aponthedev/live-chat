@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'email_verification';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
        $content->subheading = 'A 6 digit verification code sent to your email address:'. showEmailAddress($email);
    @endphp
    <form action="{{ route('user.password.verify.code') }}" method="POST" class="submit-form account-form__form">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="row">
            <div class="col-12 form-group">
                @include('Template::partials.verification_code')
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
            </div>
            <div class="col-12">
                <p class="have-account">
                    @lang('Please check including your Junk/Spam Folder. if not found, you can')
                    <a href="{{ route('user.password.request') }}" class="have-account__link">@lang('Try to send again')</a>
                </p>
            </div>
        </div>
    </form>
@endsection
