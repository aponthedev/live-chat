@extends('Template::layouts.frontend')
@section('content')
    @php
        $content = $contactContent->data_values;
    @endphp
    <section class="contact-section">
        <div class="contact-shape">
            <img src="{{ frontendImage('contact_us', $content->background_shape_image ?? '', '1920x725') }}"
                alt="@lang('image')">
        </div>
        <div class="container">
            <div class="contact-shape-img">
                <img src="{{ frontendImage('contact_us', $content->top_shape_image ?? '', '135x135') }}"
                    alt="@lang('image')">
                <img src="{{ frontendImage('contact_us', $content->bottom_shape_image ?? '', '135x135') }}"
                    alt="@lang('image')">
            </div>
            <div class="section-content">
                <h2 class="section-title top-reveal">
                    {{ __($content->heading ?? '') }}
                </h2>
                <p class="section-desc top-reveal">
                    {{ __($content->subheading ?? '') }}
                </p>
            </div>
            <div class="contact-wrapper bottom-reveal">

                <img class="contact-image" src="{{ frontendImage('contact_us', $content->form_image ?? '', '395x730') }}"
                    alt="@lang('image')">

                <form method="post" class="contact-form verify-gcaptcha">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form--label">@lang('Full Name')</label>
                                <input name="name" type="text" class="form--control"
                                    value="{{ old('name', $user?->fullname) }}" placeholder="@lang('Enter your full name')"
                                    @if ($user && $user->profile_complete) readonly @endif required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form--label">@lang('Email Address')</label>
                                <input name="email" type="email" class="form--control"
                                    value="{{ old('email', $user?->email) }}" placeholder="@lang('Enter your email address')"
                                    @if ($user) readonly @endif required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form--label">@lang('Subject')</label>
                                <input name="subject" type="text" class="form--control" placeholder="@lang('Enter your subject')"
                                    value="{{ old('subject') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form--label">@lang('Your Message')</label>
                                <textarea name="message" class="form--control" rows="5" required placeholder="@lang('Write your message here...')">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <x-captcha />
                            <button type="submit" class="btn btn--base w-100">
                                @lang('Submit Your Message')
                                @include('Template::partials.icons.top_arrow')
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="contact-info mb-130 mt-80">
        <div class="container">
            <div class="contact-info-content">
                <div class="contact-info-item bottom-reveal">
                    <img src="{{ frontendImage('contact_us', $content->phone_email_section_image ?? '', '80x80') }}"
                        alt="@lang('image')">
                    <h3 class="info-title">
                        {{ __($content->phone_email_section_heading ?? '') }}
                    </h3>
                    <ul>
                        <li>
                            <span>@lang('Email'):</span>
                            <a
                                href="mailto:{{ $content->email_address ?? '' }}"><u>{{ $content->email_address ?? '' }}</u></a>
                        </li>
                        <li>
                            <span>@lang('Phone Number'):</span>
                            <a href="tel:{{ preg_replace('/[^+\d]/', '', $contact->contact_number ?? '') }}">{{ $content->contact_number ?? '' }}</a>
                        </li>
                    </ul>
                </div>
                <div class="contact-info-world bottom-reveal">
                    <a href="{{ $content->google_map_address ?? '' }}" target="_blank">
                        <img src="{{ frontendImage('contact_us', $content->map_image ?? '', '515x240') }}"
                            alt="@lang('image')">
                    </a>
                </div>
                <div class="contact-info-item bottom-reveal">
                    <img src="{{ frontendImage('contact_us', $content->address_section_image ?? '', '80x80') }}"
                        alt="@lang('image')">
                    <h3 class="info-title">
                        {{ __($content->address_section_heading ?? '') }}
                    </h3>
                    <ul>
                        <li>
                            <span>@lang('Address'):</span>
                            <a href="{{ $content->google_map_address ?? '' }}"
                                target="_blank">{{ __($content->address ?? '') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if (isset($sections->secs) && $sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('Template::sections.' . $sec)
        @endforeach
    @endif
@endsection
