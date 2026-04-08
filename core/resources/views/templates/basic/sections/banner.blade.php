@php
    $content = getContent('banner.content', true)?->data_values ?? null;
@endphp

<section class="banner-section bg-img" data-background-image="{{ frontendImage('banner', ($content->background_image ?? ""), "1920x1080") }}">
    <div class="container">
        <div class="banner-content">
            <div class="row gy-5">
                <div class="col-lg-6">
                    <div class="banner-content">
                        <h1 class="banner-title right-reveal">{{ __($content->heading ?? "") }}</h1>
                        <p class="banner-desc right-reveal">{{ __($content->subheading ?? "") }}</p>
                        <form action="{{ route('user.register') }}" method="GET" class="banner-form ">
                            <div class="input-group input--group right-reveal">
                                <input type="email" class="form-control form--control" name="email" value="" placeholder="@lang('Enter your email address')" required>
                                <button class="input-group-text" type="submit">
                                    @lang('Get Started')
                                    @include('Template::partials.icons.top_arrow')
                                </button>
                            </div>
                            <span class="banner-already right-reveal">@lang("Already have an account?") <a href="{{ route('user.login') }}">@lang('Sign in now')</a></span>
                        </form>
                        <div class="banner-trust right-reveal">
                            <img src="{{ frontendImage('banner', ($content->rating_image ?? ""), "125x30") }}" alt="@lang('image')">
                            <ul>
                                @php
                                    $rating = min($content->rating ?? 0, 5);
                                    $restRating = 5 - $rating;
                                @endphp

                                @for ($i = 0; $i < $rating; $i++)
                                    <li>
                                        <i class="fa-solid fa-star"></i>
                                    </li>
                                @endfor
                                @for ($i = 0; $i < $restRating; $i++)
                                    <li>
                                        <i class="fa-regular fa-star"></i>
                                    </li>
                                @endfor
                                <li>
                                    <span>{{ $rating ?? 5 }} @lang('Stars')</span>
                                </li>
                            </ul>
                        </div>
                        <div class="banner-avatar right-reveal">
                            <img class="banner-avatar__img" src="{{ frontendImage('banner', ($content->customer_image ?? ""), "125x40") }}" alt="@lang('image')">
                            <span>{{ __($content->rating_heading ?? "") }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="banner-image left-reveal">
                        <img src="{{ frontendImage('banner', ($content->banner_image ?? ""), "710x655") }}" alt="@lang('image')">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
