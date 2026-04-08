@extends('Template::layouts.app')
@section('main')
    <nav class="navbar contact-header">
        <div class="container">
            <a class="navbar-brand logo-wrapper" href="{{ route('home') }}">
                <img src="{{ siteLogo('dark') }}" alt="@lang('logo')" class="img-fluid">
            </a>
            <ul class="nav">
                <li> <a href="{{ route('home') }}">@lang('Home')</a> </li>
                <li> <a href="{{ route('contact') }}">@lang('Contact')</a> </li>
            </ul>
        </div>
    </nav>

    <div class="account-wrapper">
        <img class="account-shape"
            src="{{ frontendImage($sectionName, $content->background_shape_image ?? '', '1920x725') }}"
            alt="@lang('image')">
        <div class="account-wrapper-content">
            <div class="account-form">
                @if (!request()->routeIs('user.suspended') && !(request()->routeIs('user.register') && !gs('registration')))
                    <div class="account-heading mb-4 pb-2 text-center">
                        <h2 class="account-title">{{ __($content->heading ?? '') }}</h2>
                        @if ($content->subheading ?? "")
                            <p class="account-desc">{{ __($content->subheading ?? '') }}</p>
                        @endif
                    </div>
                @endif
                <div class="account-form__content ">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
@endsection
