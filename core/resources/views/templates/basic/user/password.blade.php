@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'lock';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">

            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-widget">
                    <div class="setting-widget__body">
                        <form method="post" id="settingForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="current_password" class="form--label">
                                            @include('Template::partials.icons.lock')
                                            @lang('Current Password')
                                        </label>
                                        <div class="position-relative">
                                            <input id="current_password" type="password" class="form--control"
                                                name="current_password" required autocomplete="current-password">
                                            <span class="password-show-hide toggle-password fa-regular fa-eye-slash"
                                                id="#current_password"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="password" class="form--label">
                                            @include('Template::partials.icons.lock')
                                            @lang('Password')
                                        </label>
                                        <div class="position-relative">
                                            <input id="password" type="password"
                                                class="form--control @if (gs('secure_password')) secure-password @endif"
                                                name="password" required>
                                            <span class="password-show-hide toggle-password fa-regular fa-eye-slash"
                                                id="#password"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="password_confirmation" class="form--label">
                                            @include('Template::partials.icons.lock')
                                            @lang('Confirm Password')
                                        </label>
                                        <div class="position-relative">
                                            <input id="password_confirmation" type="password" class="form--control"
                                                name="password_confirmation" required>
                                            <span class="password-show-hide toggle-password fa-regular fa-eye-slash"
                                                id="#password_confirmation"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">

                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="setting-widget__footer">
                        <button type="submit" class="btn btn--base btn--md" form="settingForm">
                            @lang('Submit')
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@if (gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif
