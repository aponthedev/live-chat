@extends('Template::layouts.app')
@section('main')
    <nav class="navbar contact-header">
        <div class="container justify-content-center">
            <div class="text-center">
                <a class="navbar-brand logo-wrapper" href="{{ route('home') }}">
                    <img src="{{ siteLogo('dark') }}" alt="@lang('logo')" class="img-fluid">
                </a>
            </div>
        </div>
    </nav>

    <div class="account-wrapper">
        <img class="account-shape"
            src="{{ frontendImage($sectionName, $content->background_shape_image ?? '', '1920x725') }}"
            alt="@lang('bg shape')">
        <div class="container">
            <form class="process-content" action="{{ route('user.organization.step.store', $step) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @if ($step != 4)
                    <div class="process-body">
                        <div class="process-header">
                            <div class="process-header-left">
                                <h2 class="process-header-title">{{ __($content->heading ?? '') }}</h2>
                                <p class="process-header-desc">
                                    {{ __($content->subheading ?? '') }}
                                </p>
                            </div>
                            <div class="process-header-right">
                                <span class="proces-step">@lang('Step') {{ $step }} / 4</span>
                            </div>
                        </div>

                        @yield('content')

                    </div>

                    <div class="process-footer">
                        <a href="{{ $step == 1 ? 'javascript:void(0)' : route('user.organization.step', --$step) }}"
                            class="process-back {{ $step == 1 ? 'disabled' : '' }}">@lang('Back') </a>
                        <button type="submit" class="btn btn--base">
                            @lang('Next')
                            @include('Template::partials.icons.right_arrow')
                        </button>
                    </div>
                @else
                    <div class="process-body">
                        @yield('content')
                    </div>
                @endif
            </form>
        </div>
    </div>
@endsection
