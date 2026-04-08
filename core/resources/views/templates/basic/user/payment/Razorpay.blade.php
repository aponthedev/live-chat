@extends('Template::layouts.master')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card custom--card">
                    <div class="card-header">
                        <h5 class="card-header__title">@lang('Razorpay')</h5>
                    </div>
                    <div class="card-body text-center">
                        <ul class="list-group list-group--custom">
                            @php
                                $pricingPlan = $deposit->pricingPlan ?? '';
                            @endphp
                            @if ($pricingPlan)
                                <li class="list-group-item">
                                    <span class="label">@lang('Plan')</span>
                                    <span class="value">{{ __(ucwords($pricingPlan->name)) }}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="label">@lang('Plan Type')</span>
                                    <span class="value">{{ __($deposit->plan_type) }}</span>
                                </li>
                            @endif
                            <li class="list-group-item">
                                <span class="label">@lang('You have to pay')</span>
                                <span class="value">{{ showAmount($deposit->final_amount, currencyFormat: false) }}
                                    {{ __($deposit->method_currency) }}</span>
                            </li>
                            @if (!$pricingPlan)
                                <li class="list-group-item">
                                    <span class="label">@lang('You will get ')</span>
                                    <span class="value">{{ showAmount($deposit->amount) }}</span>
                                </li>
                            @endif
                        </ul>
                        <form action="{{ $data->url }}" method="{{ $data->method }}">
                            <input type="hidden" custom="{{ $data->custom }}" name="hidden">
                            <script src="{{ $data->checkout_js }}"
                                @foreach ($data->val as $key => $value)
                                data-{{ $key }}="{{ $value }}" @endforeach>
                            </script>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script>
        (function($) {
            "use strict";
            $('input[type="submit"]').addClass("mt-4 btn btn--base w-100");
        })(jQuery);
    </script>
@endpush
