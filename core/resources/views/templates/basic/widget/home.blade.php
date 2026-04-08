@php
    $organization = $organization ?? ($visitor->organization ?? null);
    $widgetStyle = $organization->widget_style ?? (object)[];
    $homeHeading = $widgetStyle->home_heading ?? null;
    $homeMessage = $widgetStyle->home_message ?? null;
    $homeUserImage = $widgetStyle->home_user_image ?? null;
@endphp
<div class="chat__home">
    <!-- Header -->
    <div class="chat-header">
        <div class="widget-header">
            <h4 class="widget-header-title">
                @if($homeHeading)
                    {{ $homeHeading }}
                @else
                    <span>@lang('Hello')!,</span> @lang('We\'re here to help')
                @endif
            </h4>
        </div>
        <div class="widget-body">
            <div class="profile-message-info" role="button" id="new-conversatoin-btn" data-page="home">
                <div class="d-flex gap-6">
                    <figure class="avatar-profile">
                        <img src="{{ $homeUserImage ? getImage(getFilePath('widgetImage') . '/' . $homeUserImage, getFileSize('widgetImage')) : asset('assets/images/avatar.png') }}"
                            alt="@lang('image')">
                    </figure>
                    <p class="profile-message-info-text">
                        @if($homeMessage)
                            {!! nl2br(e($homeMessage)) !!}
                        @else
                            @lang('We\'re online and ready to assist you. Send us a message to start the conversation.')
                        @endif
                    </p>
                </div>
                <div class="chat-btn">
                    @lang('Let’s chat with us')
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M14.047 1.95267L6.93773 9.06198M2.18083 5.48979L13.2514 1.64897C13.9332 1.41244 14.5873 2.06652 14.3507 2.74828L10.5099 13.8189C10.2468 14.5773 9.1818 14.5981 8.88928 13.8505L7.13135 9.35804C7.04356 9.13366 6.86604 8.95615 6.64167 8.86835L2.14919 7.11042C1.40163 6.8179 1.42242 5.75291 2.18083 5.48979Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>
@include('templates.' . activeTemplateName() . '.widget.partials.menu')

