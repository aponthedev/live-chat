@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'forget_password';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp
    <form method="POST" action="{{ route('user.password.email') }}" class="verify-gcaptcha account-form__form">
        @csrf
        <div class="row">
            <div class="col-12 form-group">
                <label class="form--label">@lang('Email or Username')</label>
                <input type="text" class="form--control" name="value" value="{{ old('value') }}" required
                    autofocus="off">
            </div>

            <x-captcha path="{{activeTemplate()}}partials" />

            <div class="col-12">
                <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
            </div>
        </div>
    </form>
@endsection
