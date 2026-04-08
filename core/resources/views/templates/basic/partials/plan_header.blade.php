<div class="section-content text-center">
    <h2 class="section-title top-reveal">{{ __($content->heading ?? '') }}</h2>
    <p class="section-desc top-reveal">{{ __($content->subheading ?? '') }}</p>
</div>
<div class="pricing-nav mt-80">
    <div class="pricing-bp">
        <input class="pricing-bp__input visually-hidden plan-interval" type="checkbox" name="pricing-bp" id="pricing-bp">
        <label class="pricing-bp__label monthly" for="pricing-bp">@lang('Monthly')</label>
        <label class="pricing-bp__label yearly" for="pricing-bp">@lang('Yearly')</label>
    </div>
    @if ($maxSavePrice)
        <p class="text-center pricing-nav__desc top-reveal">
            <img src="{{ getImage(activeTemplate(true) . '/images/money-bag.png') }}" alt="@lang('image')">
            @lang('Save up to')
            <span class="fw-semibold">
                {{ showAmount($maxSavePrice->yearly_by_month - $maxSavePrice->yearly_price, currencyFormat: false) }}
            </span>
            @lang('on an annual plan')
        </p>
    @endif
</div>
