@extends('Template::layouts.frontend')
@section('content')
    @include('Template::partials.breadcrumb')

    <section class="blog-section my-120">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                @forelse ($blogs as $blog)
                    @include('Template::partials.blog')
                @empty
                    <div class="blog-empty text-center">
                        <img src="{{ asset('assets/images/blog-empty.png') }}" alt="image">
                        <h2 class="h5 mt-3">@lang('No blog found')</h2>
                    </div>
                @endforelse

                @if ($blogs->hasPages())
                    <div class="pagination-wrapper">
                        {{ paginateLinks($blogs) }}
                    </div>
                @endif
            </div>
        </div>
    </section>


    @if ($sections?->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('Template::sections.' . $sec)
        @endforeach
    @endif
@endsection
