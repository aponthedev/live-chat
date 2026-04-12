@php
    $ctaContent = getContent('cta.content', true)?->data_values ?? null;
    $ctaElement = getContent('cta.element')->pluck('data_values') ?? [];
@endphp
{{-- <section class="call-to-action bottom-reveal">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="call-to-action__content">
                    <div class="call-to-action__content-left">
                        <h2 class="call-to-action__title">{{ __($ctaContent->heading ?? '') }}</h2>
                        <p class="call-to-action__desc">{{ __($ctaContent->description ?? '') }}</p>
                        <div class="mt-4 pt-2">
                            <a href="{{ url($ctaContent->button_url ?? '') }}" class="btn btn--base">
                                {{ __($ctaContent->button_name ?? '') }}
                                @include('Template::partials.icons.top_arrow')
                            </a>
                        </div>
                        <ul class="call-to-action__list">
                            @foreach ($ctaElement as $element)
                                @php
                                    $id = 'id_' . str_replace('-', '_', (string) Str::uuid());
                                @endphp
                                <li>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#{{ $id }})">
                                            <path
                                                  d="M12 23.25C18.2132 23.25 23.25 18.2132 23.25 12C23.25 5.7868 18.2132 0.75 12 0.75C5.7868 0.75 0.75 5.7868 0.75 12C0.75 18.2132 5.7868 23.25 12 23.25Z"
                                                  fill="#F48955"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M12 0.75C18.2132 0.75 23.25 5.78681 23.25 12C23.25 18.2132 18.2132 23.25 12 23.25C11.7637 23.25 11.5295 23.2418 11.2968 23.2275C17.1823 22.8644 21.8437 17.977 21.8437 12C21.8437 6.02302 17.1823 1.13559 11.2968 0.7725C11.5294 0.758156 11.7637 0.75 12 0.75Z"
                                                  fill="#BE6B42"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M6.73407 12.6682C6.25904 12.2311 6.22833 11.4916 6.66544 11.0166C7.10255 10.5416 7.84201 10.5109 8.31704 10.948L10.7135 13.1488L15.6646 8.4083C16.1296 7.96106 16.869 7.97541 17.3162 8.44031C17.7634 8.90522 17.7491 9.64467 17.2842 10.0919L11.5683 15.5645C11.1288 16.0178 10.4055 16.0407 9.93807 15.6106L6.73407 12.6682Z"
                                                  fill="white"></path>
                                        </g>
                                        <defs>
                                            <clipPath id="{{ $id }}">
                                                <rect width="24" height="24" fill="white"></rect>
                                            </clipPath>
                                        </defs>
                                    </svg>

                                    <span>{{ __($element->title ?? '') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="call-to-action__content-right">
                        <img src="{{ frontendImage('cta', $ctaContent->image ?? '', '755x400') }}"
                             alt="@lang('image')" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}

<section class="cta">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="cta__item">

                    <div class="cta__item__content text-center">
                        <h2 class="cta__item__title text-black">Start talking to your visitors today</h2>
                        <p class="cta__item__desc text--black">
                            Engage with your website visitors in real-time, answer their questions instantly,
                            and turn more conversations into customers....
                        </p>

                        <div class="d-flex align-items-center gap-2 justify-content-center">
                            <div class="cta__form">
                                <input type="text" class="form--control" placeholder="Enter your email">
                            </div>

                            <a href="#" class="cta__item__btn btn btn--white">Subscribe
                            </a>

                        </div>

                        {{-- <ul class="cta__list">
                            <li>
                                <span class="cta__list__icon"> <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0"
                                        y="0" viewBox="0 0 43.349 43.349" style="enable-background:new 0 0 512 512"
                                        xml:space="preserve" fill-rule="evenodd" class="">
                                        <g>
                                            <path
                                                d="M18.792 40.467C8.426 40.467 0 32.04 0 21.675S8.426 2.883 18.792 2.883c4.753 0 9.214 1.726 12.689 4.912a34.152 34.152 0 0 0-3.344 2.26 14.836 14.836 0 0 0-9.345-3.294c-8.215 0-14.914 6.699-14.914 14.914s6.699 14.913 14.914 14.913c11.43 0 18.216-12.218 13.3-21.717a51.384 51.384 0 0 1 3.002-2.584c1.645 2.84 2.49 6.061 2.49 9.387 0 10.366-8.426 18.793-18.792 18.793z"
                                                fill="currentColor" opacity="1" data-original="currentColor"
                                                class=""></path>
                                            <path
                                                d="M19.286 31.335a.502.502 0 0 1-.459-.317c-.035-.07-3.067-7.898-7.756-10.86-.917-.564-1.622-1.163-1.34-2.503.282-1.304 1.163-2.045 2.75-2.397 2.82-.6 5.853 3.772 6.98 5.57 3.95-5.746 11.847-14.772 23.341-15.83.554-.065.76.757.247.987-.176.07-16.606 7.58-23.27 25.068a.563.563 0 0 1-.493.282z"
                                                fill="currentColor" opacity="1" data-original="currentColor"
                                                class=""></path>
                                        </g>
                                    </svg></span> Cancel or upgrade anytime
                            </li>
                            <li>
                                <span class="cta__list__icon"> <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0"
                                        y="0" viewBox="0 0 43.349 43.349" style="enable-background:new 0 0 512 512"
                                        xml:space="preserve" fill-rule="evenodd" class="">
                                        <g>
                                            <path
                                                d="M18.792 40.467C8.426 40.467 0 32.04 0 21.675S8.426 2.883 18.792 2.883c4.753 0 9.214 1.726 12.689 4.912a34.152 34.152 0 0 0-3.344 2.26 14.836 14.836 0 0 0-9.345-3.294c-8.215 0-14.914 6.699-14.914 14.914s6.699 14.913 14.914 14.913c11.43 0 18.216-12.218 13.3-21.717a51.384 51.384 0 0 1 3.002-2.584c1.645 2.84 2.49 6.061 2.49 9.387 0 10.366-8.426 18.793-18.792 18.793z"
                                                fill="currentColor" opacity="1" data-original="currentColor"
                                                class=""></path>
                                            <path
                                                d="M19.286 31.335a.502.502 0 0 1-.459-.317c-.035-.07-3.067-7.898-7.756-10.86-.917-.564-1.622-1.163-1.34-2.503.282-1.304 1.163-2.045 2.75-2.397 2.82-.6 5.853 3.772 6.98 5.57 3.95-5.746 11.847-14.772 23.341-15.83.554-.065.76.757.247.987-.176.07-16.606 7.58-23.27 25.068a.563.563 0 0 1-.493.282z"
                                                fill="currentColor" opacity="1" data-original="currentColor"
                                                class=""></path>
                                        </g>
                                    </svg></span> Unlimited chats and agents
                            </li>
                            <li>
                                <span class="cta__list__icon"> <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0"
                                        y="0" viewBox="0 0 43.349 43.349" style="enable-background:new 0 0 512 512"
                                        xml:space="preserve" fill-rule="evenodd" class="">
                                        <g>
                                            <path
                                                d="M18.792 40.467C8.426 40.467 0 32.04 0 21.675S8.426 2.883 18.792 2.883c4.753 0 9.214 1.726 12.689 4.912a34.152 34.152 0 0 0-3.344 2.26 14.836 14.836 0 0 0-9.345-3.294c-8.215 0-14.914 6.699-14.914 14.914s6.699 14.913 14.914 14.913c11.43 0 18.216-12.218 13.3-21.717a51.384 51.384 0 0 1 3.002-2.584c1.645 2.84 2.49 6.061 2.49 9.387 0 10.366-8.426 18.793-18.792 18.793z"
                                                fill="currentColor" opacity="1" data-original="currentColor"
                                                class=""></path>
                                            <path
                                                d="M19.286 31.335a.502.502 0 0 1-.459-.317c-.035-.07-3.067-7.898-7.756-10.86-.917-.564-1.622-1.163-1.34-2.503.282-1.304 1.163-2.045 2.75-2.397 2.82-.6 5.853 3.772 6.98 5.57 3.95-5.746 11.847-14.772 23.341-15.83.554-.065.76.757.247.987-.176.07-16.606 7.58-23.27 25.068a.563.563 0 0 1-.493.282z"
                                                fill="currentColor" opacity="1" data-original="currentColor"
                                                class=""></path>
                                        </g>
                                    </svg></span> Works on any website
                            </li>
                        </ul> --}}
                    </div>

                    {{-- <div class="cta__thumb">
                        <img src="{{ asset('assets/images/cta_thumb.png') }}" alt="image">
                    </div> --}}
                </div>
            </div>
        </div>

    </div>
</section>
