@extends('Template::layouts.frontend')
@section('content')
    <section class="pricing-section py-130 bg-img"
             data-background-image="{{ frontendImage('pricing_plan', $content->background_image ?? '', '1875x1345') }}">
        <div class="container">
            @include('Template::partials.plan_header')
            <div class="row pricing-row">
                @foreach ($pricingPlans as $plan)
                    @include('Template::partials.pricing_plan')
                @endforeach
            </div>
        </div>
    </section>

    <x-confirmation-modal isUser="true" />


    @if ($sections?->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('Template::sections.' . $sec)
        @endforeach
    @endif

    @include('Template::partials.pricing_modal')
@endsection
