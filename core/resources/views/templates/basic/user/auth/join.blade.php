@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = 'member_join';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp

    @if ($organization->organizer->status == Status::DISABLE)
        <div class="account-page-form">
            <div class="account-heading text-center">
                <h3 class="account-heading__title">@lang('Organization Suspended')</h3>
                <p class="account-heading__desc">@lang('Your organization has been suspended. Please contact your organization administrator.')</p>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('user.join.agent') }}" class="verify-gcaptcha account-form__form">
            @csrf
            <input type="hidden" name="invitation_id" class="form--control" value="{{ $invitation->id }}" readonly>

            <div class="row">
                <div class="account-heading text-center">
                    @if ($organization->image)
                        <span class="account-heading__logo org_logo mx-auto">
                            <img src="{{ getImage(getFilePath('organization') . '/' . $organization->image) }}"
                                alt="@lang('organization')" />
                        </span>
                    @endif
                    <p class="account-heading__desc">
                        <span class="text--dark fw-bold">{{ __($organization->name) }}</span> @lang('has invited you to join their workspace let’s get started together!')
                    </p>
                </div>

                <div class="form-group col-sm-6">
                    <label class="form--label">@lang('First Name')</label>
                    <input type="text" class="form--control" name="firstname" value="{{ old('firstname') }}" required>
                </div>
                <div class="form-group col-sm-6">
                    <label class="form--label">@lang('Last Name')</label>
                    <input type="text" class="form--control" name="lastname" value="{{ old('lastname') }}" required>
                </div>

                <div class="col-sm-12 form-group">
                    <label class="form--label">@lang('E-Mail Address')</label>
                    <input type="email" class="form--control checkUser" name="email" value="{{ $invitation->email }}"
                        required readonly>
                </div>

                <div class="col-sm-6 form-group">
                    <label class="form--label">@lang('Password')</label>

                    <div class="position-relative">
                        <input type="password"
                            class="form--control @if (gs('secure_password')) secure-password @endif" name="password"
                            id="password" required>
                        <span class="password-show-hide toggle-password fa-regular fa-eye-slash" id="#password"></span>
                    </div>
                </div>

                <div class="col-sm-6 form-group">
                    <label class="form--label">@lang('Confirm Password')</label>
                    <div class="position-relative">
                        <input type="password" class="form--control" name="password_confirmation" id="password_confirmation"
                            required>
                        <span class="password-show-hide toggle-password fa-regular fa-eye-slash"
                            id="#password_confirmation"></span>
                    </div>
                </div>

                <x-captcha />

                @if (gs('agree'))
                    @php
                        $policyPages = getContent('policy_pages.element', false, orderById: true);
                    @endphp

                    <div class="col-12 form-group">
                        <div class="contact__check d-flex flex-wrap flex-wrap justify-content-between">
                            <label for="remember" class="flex-align gap-2 py-2 form--check form--label ">
                                <input type="checkbox" id="agree" @checked(old('agree')) class="form-check-input"
                                    name="agree" required>
                                <label for="remember">@lang('I agree with')</label>
                                @foreach ($policyPages as $policy)
                                    <a href="{{ route('policy.pages', $policy->slug) }}"
                                        target="_blank">{{ __($policy->data_values->title) }}</a>
                                    @if (!$loop->last)
                                        ,
                                    @endif
                                @endforeach
                            </label>
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <button type="submit" id="recaptcha" class="btn btn--base w-100">
                        @lang('Submit')
                    </button>
                </div>
            </div>
        </form>
    @endif
@endsection

@if (gs('secure_password'))
    @push('script-lib')
        <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
    @endpush
@endif
