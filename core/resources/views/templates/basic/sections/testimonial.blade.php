@php
    $content = getContent('testimonial.content', true)?->data_values ?? null;
    $elements = getContent('testimonial.element')->pluck('data_values') ?? [];
@endphp

<section class="testimonials-section my-130">
    <div class="container">
        <div class="section-content text-center">
            <h2 class="section-title top-reveal pt-2">{{ __($content->heading ?? '') }}</h2>
            <p class="section-desc top-reveal">{{ __($content->subheading ?? '') }}</p>
        </div>
        <div class="mt-40 position-relative">
            <div class="row g-4 align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="testimonial-card testimonial-card--modern testimonial-card--image">
                        <div class="testimonial-image-slide swiper h-100">
                            <div class="swiper-wrapper">
                                @foreach ($elements as $element)
                                    <div class="swiper-slide">
                                        <div class="testimonial__media">
                                            <figure class="testimonial__avatar">
                                                <img src="{{ frontendImage('testimonial', $element->profile_image ?? '', '700x640') }}"
                                                    alt="@lang('image')">
                                            </figure>
                                            <img class="testimonial__brand"
                                                src="{{ frontendImage('testimonial', $element->logo ?? '', '225x40') }}"
                                                alt="brand">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="testimonial-content-slide swiper">
                        <div class="swiper-wrapper">
                            @foreach ($elements as $element)
                                <div class="swiper-slide">
                                    <div class="testimonial-card testimonial-card--modern h-100">
                                        <div class="testimonial__body">
                                            <div class="testimonial__quote-mark">
                                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="20"
                                                    height="20" x="0" y="0" viewBox="0 0 24 24"
                                                    style="enable-background:new 0 0 512 512" xml:space="preserve"
                                                    class="">
                                                    <g>
                                                        <g fill="#000" fill-rule="nonzero">
                                                            <path
                                                                d="M6.5 3C9.694 3 12 5.637 12 9.542c-.02 5.673-4.285 9.684-10.438 10.454-.57.072-.79-.72-.265-.953 2.36-1.05 3.553-2.382 3.707-3.7.115-.985-.42-1.848-1.093-2.01C2.168 12.914 1 10.743 1 8.5A5.5 5.5 0 0 1 6.5 3zM18.5 3C21.694 3 24 5.637 24 9.542c-.02 5.673-4.285 9.684-10.438 10.454-.57.072-.79-.72-.265-.953 2.36-1.05 3.553-2.382 3.707-3.7.115-.985-.42-1.848-1.093-2.01C14.168 12.914 13 10.743 13 8.5A5.5 5.5 0 0 1 18.5 3z"
                                                                fill="#000000" opacity="1" data-original="#000000"
                                                                class=""></path>
                                                        </g>
                                                    </g>
                                                </svg>
                                                @include('Template::partials.icons.quote')
                                            </div>
                                            <p class="testimonial__text">{{ $element->review }}</p>
                                            <div class="testimonial__meta">
                                                <h4 class="testimonial__name">{{ __($element->name ?? '') }}</h4>
                                                <span
                                                    class="testimonial__role">{{ __($element->designation ?? '') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="testimonial-pagination "></div>
                    </div>
                    <div class="testimonial-nav">
                        <button class="testimonial-prev"><i class="fa-solid fa-chevron-left"></i></button>
                        <button class="testimonial-next"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
