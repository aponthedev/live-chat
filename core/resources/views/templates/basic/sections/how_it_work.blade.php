@php
    $content = getContent('how_it_work.content', true)?->data_values ?? null;
    $elements = getContent('how_it_work.element', orderById: true)->pluck('data_values') ?? [];
@endphp

<section class="works-section py-130 section-bg">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-4 mb-80">
            <div class="section-content">
                <h2 class="section-title right-reveal">{{ __($content->heading ?? '') }}</h2>
                <p class="section-desc right-reveal">{{ __($content->subheading ?? '') }}</p>
            </div>
            <div class="left-reveal">
                <a href="{{ $content->button_url ?? '' }}" class="btn btn--base">
                    {{ __($content->button_name ?? '') }}
                    @include('Template::partials.icons.top_arrow')
                </a>
            </div>
        </div>
        <div class="row works-row">
            @foreach ($elements as $element)
                <div class="work-col bottom-reveal">
                    <div class="work-item">
                        <div class="work-stap">
                            <span>{{ __($element->step_name ?? '') }}</span>
                        </div>
                        <div class="work-image">
                            <img class="work-image__img" src="{{ frontendImage('how_it_work', $element->image ?? '', '410x470') }}"
                                alt="@lang('image')">
                        </div>
                        <h3 class="work-title">{{ __($element->heading ?? '') }}</h3>
                        <p class="work-desc">{{ __($element->subheading ?? '') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
