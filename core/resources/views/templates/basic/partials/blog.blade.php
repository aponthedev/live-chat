<div class="col-lg-4 col-md-6 bottom-reveal">
    {{-- <div class="blog-item">
        <div class="blog-item__thumb">
            <a href="{{ route('blog.details', $blog->slug) }}">
                <img src="{{ frontendImage('blog', 'thumb_' . ($blog->data_values->image ?? ''), '688x440') }}"
                    alt="@lang('image')">
            </a>
        </div>
        <div class="blog-item__content">
            <span class="badge badge--base">
                {{ showDateTime($blog->created_at, 'M d, Y') }}
            </span>
            <h3 class="blog-item__title">
                <a href="{{ route('blog.details', $blog->slug) }}">{{ __($blog->data_values->title ?? '') }}</a>
            </h3>
            <p class="blog-item__desc">
                @php
                    echo strLimit(strip_tags($blog->data_values?->description ?? null), 150);
                @endphp
            </p>
            <a href="{{ route('blog.details', $blog->slug) }}" class="blog-item__btn">
                @lang('Read More')
                @include('Template::partials.icons.right_arrow_round')
            </a>
        </div>
    </div> --}}


    <div class="blog__item">

        <a href="#" class="blog__thumb">
            <img src="{{ frontendImage('blog', 'thumb_' . ($blog->data_values->image ?? ''), '688x440') }}"
                alt="@lang('image')">
            <span class="badge badge--base blog__badge">
                {{ showDateTime($blog->created_at, 'M d, Y') }}
            </span>
        </a>

        <div class="blog-item__content">
            <h3 class="blog-item__title">
                <a href="{{ route('blog.details', $blog->slug) }}">{{ __($blog->data_values->title ?? '') }}</a>
            </h3>
            <p class="blog-item__desc">
                @php
                    echo strLimit(strip_tags($blog->data_values?->description ?? null), 150);
                @endphp
            </p>
            <a href="{{ route('blog.details', $blog->slug) }}" class="blog-item__btn">
                @lang('Read More <i class="fa-solid fa-arrow-right-long"></i>')


            </a>
        </div>

    </div>
</div>
