@extends('Template::layouts.frontend')
@section('content')
@include('Template::partials.breadcrumb')
    <section class="blog-detials py-120">
        <div class="container">
            <div class="row gy-5 justify-content-center">
                <div class="col-12">
                    <div class="blog-details">
                        <div class="blog-details__thumb">
                            <img src="{{ frontendImage('blog', $blog?->data_values?->image, '970x620') }}" class="fit-image"
                                alt="@lang('image')">
                            <span class="blog-item__date">
                                <span class="blog-item__date-icon">
                                    <i class="las la-clock"></i>
                                </span>
                                {{ showDateTime($blog->created_at, 'M d, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-7">
                    <div class="blog-details">

                        <h3 class="blog-details__title"> {{ __($blog?->data_values?->title) }} </h3>
                        <div class="blog-details__content">
                            @php echo $blog->data_values->description; @endphp
                        </div>
                        <div class="blog-details__share">
                            <h6 class="title">@lang('Share This')</h6>
                            <ul class="social-list">
                                <li class="social-list__item">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                        class="social-list__link flex-center" target="_blank">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a href="https://twitter.com/intent/tweet?text={{ $blog->data_values->title ?? null }}%0A{{ url()->current() }}"
                                        class="social-list__link flex-center" target="_blank">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(url()->current()) }}&amp;title={{ $blog?->data_values?->title ?? null }}&amp;summary={{ $blog?->data_values?->description ?? null }}"
                                        class="social-list__link flex-center" target="_blank">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>
                                <li class="social-list__item">
                                    <a href="http://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}&description={{ $blog?->data_values?->title ?? null }}&media={{ frontendImage('blog', $blog?->data_values?->image ?? null, '855x600') }}"
                                        class="social-list__link flex-center" target="_blank">
                                        <i class="fab fa-pinterest"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        @push('fbComment')
                            @php echo loadExtension('fb-comment') @endphp
                        @endpush
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="blog-sidebar-wrapper ms-xxl-3">
                        <div class="blog-sidebar">
                            <h3 class="blog-sidebar__title h4 fw-semibold"> @lang('Latest Blog') </h3>
                            <ul class="latest-blog-list">
                                @foreach ($latestBlogs as $latestBlog)
                                    <li class="latest-blog-list-item">
                                        <a class="latest-blog-list-item__thumb"
                                            href="{{ route('blog.details', $latestBlog?->slug) }}">
                                            <img src="{{ frontendImage('blog', 'thumb_' . $latestBlog?->data_values?->image, '688x440') }}"
                                                class="fit-image" alt="@lang('image')">
                                        </a>
                                        <div class="latest-blog-list-item__content">
                                            <h6 class="latest-blog-list-item__title">
                                                <a
                                                    href="{{ route('blog.details', $latestBlog?->slug) }}">{{ __(strlimit($latestBlog?->data_values?->title, 70)) }}</a>
                                            </h6>
                                            <span
                                                class="latest-blog-list-item__date">{{ showDateTime($latestBlog?->created_at, 'M d, Y') }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
