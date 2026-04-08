@extends('Template::layouts.frontend')

@section('content')
    @include('Template::partials.breadcrumb')

    @if($sections != null)
        @foreach(json_decode($sections) as $sec)
            @include('Template::sections.'.$sec)
        @endforeach
    @endif
@endsection
