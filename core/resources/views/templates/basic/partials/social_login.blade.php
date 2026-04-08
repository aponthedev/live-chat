@if (gs('socialite_credentials')->linkedin->status ||
        gs('socialite_credentials')->facebook->status == Status::ENABLE ||
        gs('socialite_credentials')->google->status == Status::ENABLE)
    <div class="row gy-4">
        @if (gs('socialite_credentials')->google->status == Status::ENABLE)
            <div class="col">
                <a href="{{ route('user.social.login', 'google') }}" class="account-form__social">
                    <span class="google-icon">
                        @lang('Google')
                    </span>
                    <img src="{{ asset(activeTemplate(true) . 'images/google.svg') }}" alt="Google">
                </a>
            </div>
        @endif
        @if (gs('socialite_credentials')->facebook->status == Status::ENABLE)
            <div class="col">
                <a href="{{ route('user.social.login', 'facebook') }}" class="account-form__social">
                    <span class="facebook-icon">
                        @lang('Facebook')
                    </span>
                    <img src="{{ asset(activeTemplate(true) . 'images/facebook.svg') }}" alt="Facebook">
                </a>
            </div>
        @endif
        @if (gs('socialite_credentials')->linkedin->status == Status::ENABLE)
            <div class="col">
                <a href="{{ route('user.social.login', 'linkedin') }}" class="account-form__social">
                    <span class="facebook-icon">
                        @lang('Linkedin')
                    </span>
                    <img src="{{ asset(activeTemplate(true) . 'images/linkdin.svg') }}" alt="Linkedin">
                </a>
            </div>
        @endif


        <div class="account-or">
            <span>Or</span>
            <svg width="584" height="1" viewBox="0 0 584 1" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="286" height="1" fill="url(#paint0_linear_10129_31092)"></rect>
                <rect x="298" width="286" height="1" fill="url(#paint1_linear_10129_31092)"></rect>
                <defs>
                    <linearGradient id="paint0_linear_10129_31092" x1="0" y1="0.5" x2="286"
                        y2="0.5" gradientUnits="userSpaceOnUse">
                        <stop offset="0.3" stop-color="#BE6B42" stop-opacity="0"></stop>
                        <stop offset="1" stop-color="#BE6B42"></stop>
                    </linearGradient>
                    <linearGradient id="paint1_linear_10129_31092" x1="298" y1="0.5" x2="584"
                        y2="0.5" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#BE6B42"></stop>
                        <stop offset="0.7" stop-color="#BE6B42" stop-opacity="0"></stop>
                    </linearGradient>
                </defs>
            </svg>

        </div>
    </div>
@endif
@push('style')
    <style>
        .social-login-btn {
            border: 1px solid #cbc4c4;
        }
    </style>
@endpush
