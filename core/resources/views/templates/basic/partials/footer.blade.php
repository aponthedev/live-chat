@include('Template::sections.cta')


@php
    $socialContents = getContent('social_icon.element', orderById: true)->pluck('data_values');
    $policyPages = getContent('policy_pages.element', orderById: true);
    $contact = getContent('contact_us.content', true)?->data_values ?? null;
    $footerContent = getContent('footer.content', true)?->data_values ?? null;
    $subscribeContent = getContent('subscribe.content', true)?->data_values ?? null;
@endphp

{{-- <footer class="footer-area bg-img" data-background-image="{{ frontendImage('footer', ($footerContent->background_shape_image ?? ""), "1875x700") }}">
    <div class="container">
        <div class="d-flex flex-wrap gap-4 justify-content-between">
            <div class="footer-item__logo">
                <a href="{{ route('home') }}"> <img src="{{ siteLogo() }}" alt="@lang('logo')"></a>
                <p class="footer-item__desc">
                    {{ __($footerContent->description ?? '') }}
                </p>
            </div>
            <div class="footer-item__forms">
                <h3 class="footer-item__title h5">{{ __($subscribeContent->heading ?? '') }}</h3>
                <form action="#" id="subscribeForm">
                    <div class="input-group input--group">
                        <input type="search" class="form-control form--control" id="subscribeEmail" placeholder="@lang('Enter your email address')" required>
                        <button class="input-group-text" type="submit">
                            @lang('Subscribe')
                        </button>
                    </div>
                </form>
                <i class="form-text">{{ __($subscribeContent->subheading ?? '') }}</i>
            </div>
        </div>

        <div class="row justify-content-between gy-5 py-5">
            <div class="col-xl-3 col-md-4 col-sm-6 col-xsm-6">
                <div class="footer-item">
                    <h3 class="footer-item__title h5">@lang('Quick Links')</h3>
                    <ul class="footer-menu">
                        <li class="footer-menu__item"><a href="{{ route('home') }}"
                                class="footer-menu__link">@lang('Home')</a></li>
                        <li class="footer-menu__item"><a href="{{ route('pricing') }}"
                                class="footer-menu__link">@lang('Pricing')</a></li>
                        <li class="footer-menu__item"><a href="{{ route('blog') }}"
                                class="footer-menu__link">@lang('Blog')</a></li>
                        <li class="footer-menu__item"><a href="{{ route('contact') }}"
                                class="footer-menu__link">@lang('Contact')</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-md-4 col-sm-6 col-xsm-6">
                <div class="footer-item">
                    <h3 class="footer-item__title h5">@lang('Policy Links')</h3>
                    <ul class="footer-menu">
                        @foreach ($policyPages ?? [] as $policyPage)
                            <li class="footer-menu__item">
                                <a class="footer-menu__link"
                                    href="{{ route('policy.pages', $policyPage?->slug) }}">{{ __($policyPage?->data_values?->title ?? '') }}</a>
                            </li>
                        @endforeach
                        <li class="footer-menu__item">
                            <a class="footer-menu__link"
                                href="{{ route('cookie.policy') }}">@lang('Cookie Policy')</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xsm-6">
                <div class="footer-item address-footer ms-xl-5">
                    <h3 class="footer-item__title h5">{{ __($contact->phone_email_section_heading ?? '') }}</h3>
                    <ul class="footer-address">
                        <li class="footer-address__item">
                            <span class="footer-address__title">@lang('Email Address'):</span>
                            <a href="mailto:{{ $contact->email_address ?? '' }}"
                                class="footer-address__link">{{ $contact->email_address ?? '' }}</a>
                        </li>
                        <li class="footer-address__item">
                            <span class="footer-address__title">@lang('Phone Number'):</span>
                            <a href="tel:{{ preg_replace('/[^+\d]/', '', $contact->contact_number ?? '') }}"
                                class="footer-address__link">{{ $contact->contact_number ?? '' }}</a>
                        </li>
                        <li class="footer-address__item">
                            <span class="footer-address__title">@lang('Address'):</span>
                            <a href="{{ $contact->google_map_address ?? '' }}" target="_blank"
                                class="footer-address__link">{{ __($contact->address ?? '') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Top End-->

    <!-- bottom Footer -->
    <div class="container">
        <div class="bottom-footer">
            <div class="d-flex flex-wrap gap-4 align-items-center justify-content-between">
                <p class="bottom-footer-text">
                    @lang('Copyright') &copy; {{ date('Y') }}<a href="{{ route('home') }}" class="text--base">{{ gs('site_name') }}.</a> @lang('All Rights Reserved.')
                </p>
                <ul class="social-list">
                    @foreach ($socialContents ?? [] as $socialContent)
                        <li class="social-list__item">
                            <a href="{{ $socialContent->url ?? '' }}" class="social-list__link flex-center"
                                target="_blank">
                                @php echo $socialContent->social_icon ?? ""; @endphp
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</footer> --}}


<footer class="footer">
    <div class="footer__bg"><img src="{{ asset('assets/images/footer-bg.png') }}" alt="image"></div>
    <div class="footer__img1"><img src="{{ asset('assets/images/chat-icon (1).png') }}" alt="image"></div>
    <div class="footer__img2"><img src="{{ asset('assets/images/chat-icon (1).png') }}" alt="image"></div>
    <div class="container">
        <div class="footer__wrap">
            <div class="row">
                <div class="col-xl-3">
                    <div class="footer__left">
                        <a class="footer__logo" href="#">
                            <img src="{{ asset('assets/images/logo_icon/logo.png') }}" alt="image">
                        </a>
                        <p class="footer__desc">"Perfect for small teams and early stage websites getting started with
                            ViserChat."</p>

                        <div class="newsletter">
                            <h6 class="newsletter__title">Subscribe to our newsletter</h6>
                            <div class="subscribe__form">

                                <input type="text" class="form-control form--control subscribe__form__input"
                                    placeholder="Enter your email address">
                                <button class="btn btn--base subscribe__btn">Subscribe</button>
                            </div>

                            <p class="newsletter__bottom">Get the latest news about ViserChat updates and discounts</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 d-flex justify-content-center">
                    <ul class="footer__manu">
                        <li>
                            <h3 class="footer__manu__title">Quick Links</h3>
                        </li>
                        <li><a class="footer__manu__link" href="#">Home</a></li>
                        <li><a class="footer__manu__link" href="#">Pricing</a></li>
                        <li><a class="footer__manu__link" href="#">Blog</a></li>
                        <li><a class="footer__manu__link" href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="col-xl-3 d-flex justify-content-center">
                    <ul class="footer__manu">
                        <li>
                            <h3 class="footer__manu__title">Policy Links</h3>
                        </li>
                        <li><a class="footer__manu__link" href="#">Home</a></li>
                        <li><a class="footer__manu__link" href="#">Pricing</a></li>
                        <li><a class="footer__manu__link" href="#">Blog</a></li>
                        <li><a class="footer__manu__link" href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="col-xl-3">
                    <ul class="footer__manu">
                        <li>
                            <h3 class="footer__manu__title">Contact with us</h3>
                        </li>
                        <li>
                            <p class="info__name">Email</p><a class="footer__manu__link"
                                href="#">support@viserchat.com</a>
                        </li>
                        <li>
                            <p class="info__name">Phone:</p><a class="footer__manu__link"
                                href="#">+523-00000000</a>
                        </li>
                        <li>
                            <p class="info__name">Address:</p><a class="footer__manu__link" href="#">
                                77 Spencer Street, COOLUM, 4573</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

    </div>
</footer>

@push('script')
    <script>
        (function($) {
            "use strict";
            $('#subscribeForm').on('submit', function(e) {
                e.preventDefault();
                var subscribeEmail = $('#subscribeEmail');
                var url = "{{ route('subscribe') }}";
                var value = subscribeEmail.val();
                var token = '{{ csrf_token() }}';

                var data = {
                    email: value,
                    _token: token
                }

                $.post(url, data, function(response) {
                    notify(response.status, response.message);
                    if (response.status == 'success') {
                        subscribeEmail.val('');
                    }
                });
            });
        })(jQuery);
    </script>
@endpush
