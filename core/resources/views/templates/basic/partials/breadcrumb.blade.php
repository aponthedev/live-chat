@php
    $breadcrumbContent = getContent('breadcrumb.content', true);
@endphp
<section class="page-banner bg-img"
    data-background-image="{{ frontendImage('breadcrumb', $breadcrumbContent?->data_values?->background_image ?? '', '1920x250') }}">
    <div class="container">
        <h3 class="page-banner__title">{{ __($pageTitle) }}</h3>
        <ul class="breadcrumb custom--breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">
                    @lang('Home')
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __($pageTitle) }}
            </li>
        </ul>
    </div>
</section>
