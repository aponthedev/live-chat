@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'suspended';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp

    <div class="suspended-content">
        <div class="register-disable-image">
            <img src="{{ frontendImage($sectionName, $content->image ?? '', '500x600') }}" alt="@lang('image')">
        </div>
        @if ($user->isOrganizer())
            <h2 class="register-disable-title">{{ __($content->heading_for_organizer ?? '') }}</h2>
            <p class="register-disable-desc">{{ __($content->subheading_for_organizer ?? '') }}</p>
        @else
            <h2 class="register-disable-title">{{ __($content->heading_for_agent ?? '') }}</h2>
            <p class="register-disable-desc">{{ __($content->subheading_for_agent ?? '') }}</p>
        @endif
        <div class="d-flex flex-wrap gap-3 justify-content-center align-item-center">
            @if ($user->isOrganizer())
                <a href="{{ route('pricing') }}" class="btn btn--base">
                    <i class="las la-wallet"></i> @lang('Subscribe Now')
                </a>
            @endif
            <a href="{{ route('user.logout') }}" class="btn btn--danger">
                <i class="las la-sign-out-alt"></i> @lang('Logout')
            </a>
        </div>
    </div>
@endsection
