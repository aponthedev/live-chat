@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'email_verification';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
        $content->subheading = 'A 6 digit verification code sent to your email address:'. showEmailAddress(auth()->user()->email);
    @endphp
    <form action="{{ route('user.verify.email') }}" method="POST" class="submit-form account-form__form">
        @csrf
        <div class="row">
            <div class="col-12 form-group">
                @include('Template::partials.verification_code')
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn--base w-100">
                    @lang('Submit')
                </button>
            </div>

            <div class="col-12">
                <p class="have-account">
                    @lang('If you don\'t get any code'), <span class="countdown-wrapper">@lang('try again after') <span id="countdown"
                            class="fw-bold">--</span> @lang('seconds')</span> <a
                        href="{{ route('user.send.verify.code', 'email') }}"
                        class="try-again-link have-account__link d-none">
                        @lang('Try again')</a>
                        <span>|</span>
                        <a href="{{ route('user.logout') }}" class="try-again-link"><i class="fa fa-sign-out"
                            aria-hidden="true"></i> @lang('Logout') </a>
                </p>
            </div>
        </div>
    </form>
@endsection
@push('script')
    <script>
        var distance = Number(
            "{{ isset($user->ver_code_send_at) ? $user->ver_code_send_at->addMinutes(2)->timestamp - time() : '' }}");
        var x = setInterval(function() {
            distance--;
            document.getElementById("countdown").innerHTML = distance;
            if (distance <= 0) {
                clearInterval(x);
                document.querySelector('.countdown-wrapper').classList.add('d-none');
                document.querySelector('.try-again-link').classList.remove('d-none');
            }
        }, 1000);
    </script>
@endpush
