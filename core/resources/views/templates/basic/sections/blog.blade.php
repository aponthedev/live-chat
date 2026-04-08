@php
    $blogContent = getContent('blog.content', true)?->data_values ?? null;
    $blogs = getContent('blog.element', limit: 3, orderById: true) ?? [];
@endphp
<section class="blog my-120">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-4 mb-80">
            <div class="section-content">
                <h2 class="section-title right-reveal">{{ __($blogContent->heading ?? '') }}
                </h2>
                <p class="section-desc right-reveal">{{ __($blogContent->subheading ?? '') }}</p>
            </div>
            <div class="left-reveal">
                <a href="{{ route('blog') }}" class="btn btn--base">
                    @lang('View All')
                    @include('Template::partials.icons.top_arrow')
                </a>
            </div>
        </div>
        <div class="row gy-4 justify-content-center">
            @foreach ($blogs as $blog)
                @include('Template::partials.blog')
            @endforeach
        </div>
    </div>
</section>
