@php
    $counterContent = getContent('counter.content', true)?->data_values ?? null;
    $counterElements = getContent('counter.element')->pluck('data_values') ?? [];
@endphp


<div class="section-content text-center">
    <h2 class="section-title top-reveal pt-2">{{ __($counterContent->heading ?? '') }}</h2>
    <p class="section-desc top-reveal">{{ __($counterContent->subheading ?? '') }}</p>
</div>
<div class="row counter-row mt-80 justify-content-center">
    @foreach ($counterElements as $element)
        @php
            $counterType = explode('_', ($element->counter_type ?? ""));
        @endphp
        <div class="counter-col col-xl-4 col-lg-6 bottom-reveal">
            <div class="counter-item bg-img"
                data-background-image="{{ frontendImage('counter', $element->background_image ?? '', '415x375') }}">
                <figure>
                    <img src="{{ frontendImage('counter', $element->counter_image ?? '', '200x40') }}"
                        alt="@lang('image')">
                </figure>
                <div class="mt-auto">
                    <h3 class="counter-item__title">
                        @if (isset($counterType[1]))
                            {{ $counterType[0] }}
                        @endif
                        <span class="odometer"
                            data-odometer-final="{{ $element->counter_digit ?? 0 }}">0</span>
                        {{ $counterType[1] ?? ($counterType[0] ?? '') }}
                    </h3>
                    <p class="counter-item__subtitle">{{ __($element->title ?? '') }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
