@extends('Template::layouts.master')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card custom--card">
                    <div class="card-header">
                        <h5 class="card-header__title">@lang('Paystack')</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('ipn.' . $deposit->gateway->alias) }}" method="POST" class="text-center">
                            @csrf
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
                            <button type="button" class="btn btn--base w-100 mt-3"
                                id="btn-confirm">@lang('Pay Now')</button>
                            <script src="//js.paystack.co/v1/inline.js" data-key="{{ $data->key }}" data-email="{{ $data->email }}"
                                data-amount="{{ round($data->amount) }}" data-currency="{{ $data->currency }}" data-ref="{{ $data->ref }}"
                                data-custom-button="btn-confirm"></script>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
