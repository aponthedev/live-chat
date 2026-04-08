@php
    $content = getContent('why_choose_us.content', true)?->data_values ?? null;
    $elements = getContent('why_choose_us.element')->pluck('data_values') ?? [];
@endphp

<section class="businesses-section my-130">
    <div class="container">
        <div class="text-center mb-80">
            <h2 class="section-title top-reveal">{{ __($content->heading ?? '') }}</h2>
        </div>
        <div class="row businesses-row">
            <div class="businesses-col col-xl-4 col-lg-6">
                <div class="businesses-item right-reveal">
                    <figure class="businesses-img">
                        <img src="{{ frontendImage('why_choose_us', ($content->image ?? ''), '410x470') }}"
                            alt="@lang('image')">
                    </figure>
                </div>
            </div>
            @foreach ($elements as $element)
                <div
                    class="businesses-col {{ $loop->first ? 'col-xl-8 col-lg-12 col-md-6' : 'col-xl-4 col-lg-6 col-md-6' }}">
                    <div class="businesses-item {{ $loop->first ? 'left-reveal' : 'bottom-reveal' }}">
                        <div>
                            <figure class="businesses-icon">
                                <img src="{{ frontendImage('why_choose_us', ($element->image ?? ''), '165x165') }}"
                                    alt="@lang('image')">
                            </figure>
                            <h3 class="businesses-title">{{ __($element->heading ?? '') }}</h3>
                            <p class="businesses-desc">{{ __($element->subheading ?? '') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
