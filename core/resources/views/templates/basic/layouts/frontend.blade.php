@extends('Template::layouts.app')
@section('main')
    <!-- ==================== Scroll to Top start ==================== -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
        </svg>
    </div>
    <!-- ==================== Scroll to Top End Here ==================== -->
    
    @include('Template::partials.header')

    <main>
        @yield('content')
    </main>

    @include('Template::partials.footer')
    
@endsection
