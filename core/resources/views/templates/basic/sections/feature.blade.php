@php
    $content = getContent('feature.content', true)?->data_values ?? null;
    $elements = getContent('feature.element')->pluck('data_values') ?? [];
@endphp

<section class="services-section my-130">
    <div class="container">
        <div class="section-content mb-80">
            <h2 class="section-title right-reveal">{{ __($content->heading ?? '') }}</h2>
            <p class="section-desc right-reveal">{{ __($content->subheading ?? '') }}</p>
        </div>
        <div class="services-grid">
            @foreach ($elements as $element)
                <div class="services__wrap">

                    <div class="row services-row">
                        <div class="services-col col-xl-5 col-lg-6">
                            <figure class="services-img ">
                                <img src="{{ frontendImage('feature', $element->image ?? '', '700x640') }}"
                                    alt="@lang('image')">
                            </figure>
                        </div>
                        <div class="services-col col-xl-7 col-lg-6">
                            <div class="services-content ">
                                <div class="services-item">
                                    <div class="services-icon">
                                        <img class="services-icon__image"
                                            src="{{ frontendImage('feature', $element->icon ?? '', '65x60') }}"
                                            alt="@lang('image')">
                                    </div>
                                    <div class="services-text">
                                        <h3 class="services-title">{{ __($element->heading ?? '') }}</h3>
                                        <p class="services-desc">{{ __($element->subheading ?? '') }}</p>
                                        @php
                                            echo $element->features ?? '';
                                        @endphp
                                    </div>
                                </div>

                                @include('Template::partials.icons.check')

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
