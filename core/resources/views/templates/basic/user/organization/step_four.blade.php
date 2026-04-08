@extends('Template::layouts.step')

@section('content')
    @php
        $sectionName = 'organization_step_four';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp

    <div class="process-four mt-80">
        <div class="text-center">
            <h2 class="process-header-title">{{ __($content->heading ?? "") }}</h2>
            <p class="process-header-desc">{{ __($content->subheading ?? "") }}</p>
            <figure>
                <img src="{{ frontendImage($sectionName, $content->image ?? '', '1920x725') }}" alt="@lang('image')">
            </figure>
            <p>
                {{ __($content->message ?? "") }}
            </p>
            <button type="submit" class="btn btn--base">@lang('Start Free Trial & Conversation')</button>
        </div>
    </div>
@endsection
