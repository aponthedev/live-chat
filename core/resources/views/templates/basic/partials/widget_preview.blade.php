@php
    $widgetStyle = $organization->widget_style ?? (object) [];
    $homeHeading = $widgetStyle->home_heading ?? null;
    $homeMessage = $widgetStyle->home_message ?? null;
    $homeUserImage = $widgetStyle->home_user_image ?? null;
    $backgroundColor = $widgetStyle->background_color ?? '#6ec1f2';
    $textColor = $widgetStyle->text_color ?? '#181609';
    $widgetPosition = $widgetStyle->position ?? 'bottom_right';
@endphp
<div class="widget-preview " style="--widget-color: {{ $backgroundColor }}; --widget-text-color: {{ $textColor }};">
    <div class="widget-preview-header">
        <div class="widget-preview-bar">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M1.70859 0.296093C1.31797 -0.0945315 0.683594 -0.0945315 0.292969 0.296093C-0.0976562 0.686718 -0.0976562 1.32109 0.292969 1.71172L4.58672 6.00234L0.296093 10.2961C-0.0945315 10.6867 -0.0945315 11.3211 0.296093 11.7117C0.686718 12.1023 1.32109 12.1023 1.71172 11.7117L6.00234 7.41797L10.2961 11.7086C10.6867 12.0992 11.3211 12.0992 11.7117 11.7086C12.1023 11.318 12.1023 10.6836 11.7117 10.293L7.41797 6.00234L11.7086 1.70859C12.0992 1.31797 12.0992 0.683594 11.7086 0.292969C11.318 -0.0976562 10.6836 -0.0976562 10.293 0.292969L6.00234 4.58672L1.70859 0.296093Z"
                    fill="white"></path>
            </svg>
        </div>
        <h4 class="widget-header-title">
            @if ($homeHeading)
                {{ $homeHeading }}
            @else
                @lang('Hello')!,</span> @lang('We\'re here to help')
            @endif
        </h4>
    </div>
    <div class="widget-preview-body">
        <div class="profile-message">
            <div class="d-flex gap-6">
                <figure class="avatar-profile">
                    <img src="{{ $homeUserImage ? getImage(getFilePath('widgetImage') . '/' . $homeUserImage, getFileSize('widgetImage')) : asset('assets/images/avatar.png') }}"
                        alt="@lang('image')">
                </figure>
                <p class="profile-message-text">
                    @if ($homeMessage)
                        {!! nl2br(e($homeMessage)) !!}
                    @else
                        @lang('We\'re online and ready to assist you. Send us a message to start the conversation.')
                    @endif
                </p>
            </div>
            <a href="javascript:void(0);" class="chat-btn">
                @lang('Let’s chat with us')
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.047 1.95267L6.93773 9.06198M2.18083 5.48979L13.2514 1.64897C13.9332 1.41244 14.5873 2.06652 14.3507 2.74828L10.5099 13.8189C10.2468 14.5773 9.1818 14.5981 8.88928 13.8505L7.13135 9.35804C7.04356 9.13366 6.86604 8.95615 6.64167 8.86835L2.14919 7.11042C1.40163 6.8179 1.42242 5.75291 2.18083 5.48979Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                </svg>
            </a>
        </div>
    </div>
    <div class="widget-preview-footer">
        <div class="widget-nav">
            <span class="active">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M7.1999 17.4004H16.7999M11.2581 2.62564L2.93811 8.25215C2.60045 8.4805 2.3999 8.85016 2.3999 9.24418V19.7745C2.3999 20.7829 3.25952 21.6004 4.3199 21.6004H19.6799C20.7403 21.6004 21.5999 20.7829 21.5999 19.7745V9.24418C21.5999 8.85016 21.3994 8.4805 21.0617 8.25216L12.7417 2.62564C12.2976 2.32531 11.7022 2.32531 11.2581 2.62564Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                @lang('Home')
            </span>
            <span>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M4.53275 10.9337C4.53275 6.22089 8.35325 2.40039 13.0661 2.40039C17.7789 2.40039 21.5994 6.22089 21.5994 10.9337C21.5994 12.1604 21.3406 13.3267 20.8745 14.3808L21.601 19.4662L17.2429 18.3767C16.0083 19.071 14.5834 19.4671 13.0661 19.4671M2.40042 16.2671C2.40042 17.0337 2.56218 17.7626 2.85343 18.4215L2.39941 21.5999L5.123 20.9189C5.89457 21.3529 6.78501 21.6004 7.73325 21.6004C10.6785 21.6004 13.0661 19.2126 13.0661 16.2671C13.0661 13.3215 10.6785 10.9337 7.73325 10.9337C4.78801 10.9337 2.40042 13.3215 2.40042 16.2671Z"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                @lang('Chat')
            </span>
        </div>

        @if (($organization->pricingPlan?->remove_branding ?? false) != Status::YES)
            <p class="widget-powered mt-3">
                @lang('Powered by')
                <a href="{{ route('home') }}">
                    <img src="{{ siteLogo('dark') }}" alt="@lang('logo')">
                </a>
            </p>
        @endif
    </div>
</div>
<div class="widget-preview-icon-stage" data-icon-position="{{ $widgetPosition }}">
    <button type="button" class="chate-icon">
        <svg width="20" height="20" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M7.59326 11.1187C8.96659 10.9994 10.7035 10.9993 13.0371 10.9993H16.2963C20.8597 10.9993 23.1415 10.9993 24.8844 11.8921C26.4176 12.6773 27.6641 13.9303 28.4453 15.4714C29.3334 17.2234 29.3334 19.517 29.3334 24.104V28.5249C29.3334 28.9831 29.3334 29.2121 29.3242 29.4057C29.1818 32.4308 27.415 35.0223 24.8791 36.3201L27.3928 38.1131C29.0336 39.2835 31.1898 37.5933 30.4409 35.7237C29.9103 34.3993 30.8871 32.9588 32.3155 32.9588H33.4186C37.2376 32.9588 40.3334 29.8673 40.3334 26.0536V18.3124C40.3334 13.1857 40.3334 10.6223 39.3342 8.66418C38.4555 6.94174 37.0532 5.54137 35.3284 4.66373C33.3674 3.66602 30.8006 3.66602 25.6667 3.66602H22C16.8662 3.66602 14.2993 3.66602 12.3385 4.66373C10.6136 5.54137 9.21131 6.94174 8.33248 8.66418C7.97115 9.37234 7.7405 10.1596 7.59326 11.1187Z"
                fill="{{ $textColor }}"></path>
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M26.7228 16.7799C27.4999 18.3258 27.4999 20.3496 27.4999 24.397V28.2978C27.4999 28.7019 27.4999 28.9041 27.4918 29.0748C27.3181 32.7973 24.38 35.7756 20.7074 35.9518C20.5389 35.9598 20.3166 35.9598 19.8718 35.9598L19.7576 35.96C18.3028 35.9694 16.8857 36.4297 15.6965 37.2791L15.6208 37.3337L11.8981 40.0291C10.6219 40.9531 8.94495 39.6186 9.5274 38.1428C9.93999 37.0972 9.18035 35.9598 8.06941 35.9598H7.21135C4.24112 35.9598 1.83325 33.5191 1.83325 30.5084V24.397C1.83325 20.3496 1.83325 18.3258 2.61033 16.7799C3.29387 15.4201 4.38457 14.3145 5.7261 13.6217C7.25121 12.834 9.24769 12.834 13.2407 12.834H16.0925C20.0856 12.834 22.0821 12.834 23.607 13.6217C24.9487 14.3145 26.0393 15.4201 26.7228 16.7799ZM9.16658 27.5007C10.1791 27.5007 10.9999 26.6799 10.9999 25.6673C10.9999 24.6548 10.1791 23.834 9.16658 23.834C8.15407 23.834 7.33325 24.6548 7.33325 25.6673C7.33325 26.6799 8.15407 27.5007 9.16658 27.5007ZM16.4999 25.6673C16.4999 26.6799 15.6791 27.5007 14.6666 27.5007C13.6541 27.5007 12.8333 26.6799 12.8333 25.6673C12.8333 24.6548 13.6541 23.834 14.6666 23.834C15.6791 23.834 16.4999 24.6548 16.4999 25.6673ZM20.1666 27.5007C21.1791 27.5007 21.9999 26.6799 21.9999 25.6673C21.9999 24.6548 21.1791 23.834 20.1666 23.834C19.154 23.834 18.3333 24.6548 18.3333 25.6673C18.3333 26.6799 19.154 27.5007 20.1666 27.5007Z"
                fill="{{ $textColor }}"></path>
        </svg>
    </button>
</div>
