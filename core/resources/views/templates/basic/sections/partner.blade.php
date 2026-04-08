@php
    $content = getContent('partner.content', true)?->data_values ?? null;
    $elements = getContent('partner.element')->pluck('data_values') ?? [];
@endphp


<section class="brand-section">
    <img class="brand-bg-img" src="{{ frontendImage('partner', ($content->background_shape_image ?? ""), "1905x205") }}" alt="@lang('image')">
    <div class="container">
        <div class="text-center">
            <h2 class="brand-title top-reveal">{{ __($content->heading ?? "") }}</h2>
        </div>
        <div class="row brand-row justify-content-center bottom-reveal">
            @foreach ($elements as $element)

            <div class="col">
                <figure>
                    <img class="brand-image" src="{{ frontendImage('partner', ($element->image ?? ""), "120x25") }}" alt="@lang('image')">
                </figure>
            </div>
            @endforeach
        </div>
    </div>
</section>
