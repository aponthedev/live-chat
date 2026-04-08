@extends('Template::layouts.master')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card custom--card">
                    <div class="card-header">
                        <h5 class="card-header__title">@lang('Flutterwave')</h5>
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
                        <button type="button" class="btn btn--base w-100 mt-3" id="btn-confirm"
                            onClick="payWithRave()">@lang('Pay Now')</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>
    <script>
        "use strict"
        var btn = document.querySelector("#btn-confirm");
        btn.setAttribute("type", "button");
        const API_publicKey = "{{ $data->API_publicKey }}";

        function payWithRave() {
            var x = getpaidSetup({
                PBFPubKey: API_publicKey,
                customer_email: "{{ $data->customer_email }}",
                amount: "{{ $data->amount }}",
                customer_phone: "{{ $data->customer_phone }}",
                currency: "{{ $data->currency }}",
                txref: "{{ $data->txref }}",
                onclose: function() {},
                callback: function(response) {
                    var txref = response.tx.txRef;
                    var status = response.tx.status;
                    var chargeResponse = response.tx.chargeResponseCode;
                    if (chargeResponse == "00" || chargeResponse == "0") {
                        window.location = '{{ url('ipn/flutterwave') }}/' + txref + '/' + status;
                    } else {
                        window.location = '{{ url('ipn/flutterwave') }}/' + txref + '/' + status;
                    }
                    // x.close(); // use this to close the modal immediately after payment.
                }
            });
        }
    </script>
@endpush
