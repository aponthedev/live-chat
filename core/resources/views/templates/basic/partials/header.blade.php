@php
    $pages = App\Models\Page::where('is_default', Status::NO)
        ->where('tempname', activeTemplate())
        ->orderBy('id', 'DESC')
        ->get();
@endphp

<header class="header" id="header" data-direction="top">
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            {{-- <a class="navbar-brand logo-wrapper" href="{{ route('home') }}">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="img-fluid">
            </a> --}}

            <a href="#" class="navbar-brand logo-wrapper"><img src="{{ asset('assets/images/logo_icon/logo.png') }}"
                    alt="image"></a>
            <div class="navbar-btns d-flex align-items-center gap-3 order-1">
                @auth
                    <a href="{{ route('user.home') }}" class="btn btn--base">@lang('Dashboard')</a>
                @endauth
                @guest
                    <a href="{{ route('user.login') }}" class="btn btn--white">@lang('Login')</a>
                    <a href="{{ route('user.register') }}" class="btn btn--base header-started-btn">
                        @lang('Get Started')
                        <svg class="ms-2" width="9" height="9" viewBox="0 0 9 9" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.66838 0.750076L7.34971 0.749995M7.34971 0.749995L7.34971 6.35052M7.34971 0.749995L0.750048 7.34966"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            </path>
                        </svg>
                    </a>
                @endguest
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel" role="dialog">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                        <a class="navbar-brand logo-wrapper" href="{{ route('home') }}">
                            <img src="{{ asset('logo.png') }}" alt="Logo" class="img-fluid">
                        </a>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="navbar-nav justify-content-start flex-grow-1">
                        <ul class="navbar-nav nav_list mx-xl-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ menuActive('home') }}"
                                    href="{{ route('home') }}">@lang('Home')</a>
                            </li>
                            @foreach ($pages as $k => $data)
                                <li class="nav-item">
                                    <a class="nav-link {{ menuActive('pages', null, $data->slug) }}"
                                        href="{{ route('pages', [$data->slug]) }}">
                                        {{ __($data->name) }}
                                    </a>
                                </li>
                            @endforeach
                            <li class="nav-item">
                                <a class="nav-link {{ menuActive('pricing') }}" href="{{ route('pricing') }}">
                                    @lang('Pricing')
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ menuActive('blog') }}" href="{{ route('blog') }}">
                                    @lang('Blog')
                                </a>
                            </li>
                            @guest
                                <li class="nav-item">
                                    <a class="nav-link {{ menuActive('contact') }}" href="{{ route('contact') }}">
                                        <span class="nav-link__text">@lang('Contact')</span>
                                    </a>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
