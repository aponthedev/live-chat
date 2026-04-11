@php
    $content = getContent('partner.content', true)?->data_values ?? null;
    $elements = getContent('partner.element')->pluck('data_values') ?? [];
    $slideElements = $elements;

    // Auto-duplicate slides to keep the loop smooth when items are few
    $minSlides = 10;
    if ($elements->count() > 0 && $elements->count() < $minSlides) {
        $repeat = (int) ceil($minSlides / $elements->count());
        $slideElements = collect();
        for ($i = 0; $i < $repeat; $i++) {
            $slideElements = $slideElements->merge($elements);
        }
    }
@endphp


<section class="brand-section">
    {{-- <img class="brand-bg-img" src="{{ frontendImage('partner', ($content->background_shape_image ?? ""), "1905x205") }}" alt="@lang('image')"> --}}
    <div class="container">
        <div class="text-center">
            <h2 class="brand-title top-reveal">{{ __($content->heading ?? '') }}</h2>
        </div>
        <div class="row brand-row justify-content-center bottom-reveal">
            <div class="brands-slider swiper">
                <div class="swiper-wrapper">
                    @foreach ($slideElements as $element)
                        <div class="swiper-slide">
                            <figure>
                                <img class="brand-image"
                                    src="{{ frontendImage('partner', $element->image ?? '', '120x25') }}"
                                    alt="@lang('image')">
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
