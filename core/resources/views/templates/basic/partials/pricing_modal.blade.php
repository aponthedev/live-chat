<div class="modal custom--modal fade" id="subscribeModal" tabindex="-1" role="dialog" aria-labelledby="subscribeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="subscribeModalLabel">
                    @include('Template::partials.icons.agent')
                    @lang('Subscribe Plan')
                </h1>
            </div>
            <form action="{{ route('user.pricing.plan.subscribe') }}" method="POST">
                @csrf
                <input type="hidden" name="plan_id" class="plan-id">
                <input type="hidden" name="plan_type" class="plan-type">
                <div class="modal-body">
                    <ul class="invite-members invite-members-form m-0">
                        <li>
                            <strong>
                                @lang('Plan')
                            </strong>
                            <div class="plan-name"></div>
                        </li>

                        <li>
                            <strong>
                                @lang('Amount')
                            </strong>
                            <div>
                                {{ gs('cur_sym') }}
                                <span class="plan-amount"></span>
                            </div>
                        </li>

                        @auth
                            @if (myOrganization()->pricing_plan_id ?? false)
                                <li class="payment-method-section">
                                    <strong>
                                        @lang('Payment')
                                    </strong>

                                    <select name="payment_method" class="form-select select2"
                                        data-minimum-results-for-search="-1">
                                        <option value="wallet">@lang('Wallet')
                                            ({{ showAmount(myOrganization()->balance) }})
                                        </option>
                                        <option value="direct">@lang('Direct Payment')</option>
                                    </select>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--sm btn--white"
                        data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn--sm btn--base">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
    <script>
        $(function() {
            "use strict";
            $('.monthly').on('click', function() {
                updatePlanPrice("{{ Status::MONTHLY }}");
            });

            $('.yearly').on('click', function() {
                updatePlanPrice("{{ Status::YEARLY }}");
            });

            const pricingItems = $('.pricing-item');

            function updatePlanPrice(planType) {
                pricingItems.each(function() {
                    const item = $(this);
                    item.find('.pricing-plan-price').text(item.data(planType));
                    item.find('.pricing-item__period').text(planType == "{{ Status::MONTHLY }}" ?
                        "@lang('Per month')" : "@lang('Per year')");
                    item.find('.pricing-item__button').data('type', planType);

                    item.find('.rewrite-credit').text(planType == "{{ Status::MONTHLY }}" ? item.data('monthly-rewrite-credit') : item.data('yearly-rewrite-credit'));
                    item.find('.reply-credit').text(planType == "{{ Status::MONTHLY }}" ? item.data('monthly-reply-credit') : item.data('yearly-reply-credit'));
                    item.find('.chat-history').text(planType == "{{ Status::MONTHLY }}" ? item.data('monthly-chat-history') : item.data('yearly-chat-history'));

                });
            }

            let subscribeModal = $('#subscribeModal');

            $('.subscribe-plan').on('click', function() {
                let parent = $(this).closest('.pricing-item');
                let planId = $(this).data('id');
                let planType = $(this).data('type');
                let planName = parent.data('name');
                let amount = parent.data(planType);
                let trial = parent.data('trial');

                // Update modal fields
                subscribeModal.find('.plan-id').val(planId);
                subscribeModal.find('.plan-type').val(planType);
                subscribeModal.find('.plan-name').text(planName);
                subscribeModal.find('.plan-amount').text(amount + ' ' + (planType ==
                    "{{ Status::MONTHLY }}" ?
                    "@lang('per month')" : "@lang('per year')"));
                if (trial == 0) {
                    $('.payment-method-section').addClass('d-none');
                } else {
                    $('.payment-method-section').removeClass('d-none');
                }

                // Show modal
                subscribeModal.modal('show');
            });
        });
    </script>
@endpush
