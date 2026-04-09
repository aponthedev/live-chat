@php
    $content = getContent('pricing_plan.content', true)?->data_values ?? null;
    $pricingPlans = \App\Models\PricingPlan::active()->orderBy('monthly_price')->get();
    $maxSavePrice = \App\Models\PricingPlan::active()
        ->select('monthly_price', 'yearly_price')
        ->selectRaw('(monthly_price * 12) as yearly_by_month')
        ->orderBy('yearly_by_month', 'desc')
        ->first();
@endphp

<section class="pricing-section my-130 py-130">
    <div class="pricing-bg"><img src="{{ asset('assets/images/footer-bg.png') }}" alt="image"></div>
    <div class="container">
        @include('Template::partials.plan_header')
        <div class="row pricing-row">
            @foreach ($pricingPlans as $plan)
                @include('Template::partials.pricing_plan')
            @endforeach
        </div>
    </div>
</section>

@include('Template::partials.pricing_modal')
