@php
    $content = getContent('how_it_work.content', true)?->data_values ?? null;
    $elements = getContent('how_it_work.element', orderById: true)->pluck('data_values') ?? [];
@endphp

{{-- <section class="works-section">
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
                            <img class="work-image__img"
                                src="{{ frontendImage('how_it_work', $element->image ?? '', '410x470') }}"
                                alt="@lang('image')">
                        </div>
                        <h3 class="work-title">{{ __($element->heading ?? '') }}</h3>
                        <p class="work-desc">{{ __($element->subheading ?? '') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section> --}}
<div class="how-work-section my-120">
    <div class="how-work-section-bg"><img src="{{ asset('assets/images/how-it-work__bg.png') }}" alt="image"></div>
    <div class="container">
        <div class="d-flex flex-wrap justify-content-center gap-4 mb-80">
            <div class="section-content text-center">
                <h2 class="section-title right-reveal text-white">{{ __($content->heading ?? '') }}</h2>
                <p class="section-desc right-reveal text--white">{{ __($content->subheading ?? '') }}</p>
            </div>

        </div>

        <div class="how-work-wrapper pb-0">
            <span class="bg-color"></span>
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-3 col-sm-6">
                    <div class="how-work-item">
                        <div class="how-work-item-shape">
                            <img src="{{asset('assets/images/arrow.png')}}"
                                alt="img">
                        </div>
                        <span class="how-work-item__icon">
                            <i class="las la-user-plus"></i> <span class="how-work-item__number">1</span>
                        </span>
                        <div class="how-work-item__content">
                            <h4 class="how-work-item__title">
                                Sign up account
                            </h4>
                            <p class="how-work-item__desc">
                                Sign up your new account &amp; complete your profile
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="how-work-item">
                        <div class="how-work-item-shape">
                            <img src="{{asset('assets/images/arrow.png')}}"
                                alt="img">
                        </div>
                        <span class="how-work-item__icon">
                            <i class="las la-paper-plane"></i> <span class="how-work-item__number">2</span>
                        </span>

                        <div class="how-work-item__content">
                            <h4 class="how-work-item__title">
                                Request for permission
                            </h4>
                            <p class="how-work-item__desc">
                                Choose affiliate plan &amp; request to admin for affiliate permission
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 ">
                    <div class="how-work-item">
                        <div class="how-work-item-shape">
                            <img src="{{asset('assets/images/arrow.png')}}"
                                alt="img">
                        </div>
                        <span class="how-work-item__icon">
                            <i class="las la-clipboard-list"></i> <span class="how-work-item__number">3</span>
                        </span>

                        <div class="how-work-item__content">
                            <h4 class="how-work-item__title">
                                Approved request
                            </h4>
                            <p class="how-work-item__desc">
                                You get a mail after approved your request &amp; start your work
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 ">
                    <div class="how-work-item">
                        <span class="how-work-item__icon">
                            <i class="las la-clipboard-list"></i> <span class="how-work-item__number">4</span>
                        </span>

                        <div class="how-work-item__content">
                            <h4 class="how-work-item__title">
                                Approved request
                            </h4>
                            <p class="how-work-item__desc">
                                You get a mail after approved your request &amp; start your work
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
