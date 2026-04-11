 {{-- <div class="pricing-item" data-monthly="{{ showAmount($plan->monthly_price, currencyFormat: false) }}"
        data-yearly="{{ showAmount($plan->yearly_price, currencyFormat: false) }}" data-name="{{ __($plan->name) }}"
        data-trial="{{ $plan->free_trial_days }}"
        data-monthly-rewrite-credit="{{ $plan->ai_credit_limit_monthly == -1 ? 'Unlimited' : $plan->ai_credit_limit_monthly }}"
        data-yearly-rewrite-credit="{{ $plan->ai_credit_limit_yearly == -1 ? 'Unlimited' : $plan->ai_credit_limit_yearly }}"
        data-monthly-reply-credit="{{ $plan->ai_auto_replay_credit_monthly == -1 ? 'Unlimited' : $plan->ai_auto_replay_credit_monthly }}"
        data-yearly-reply-credit="{{ $plan->ai_auto_replay_credit_yearly == -1 ? 'Unlimited' : $plan->ai_auto_replay_credit_yearly }}"
        data-monthly-chat-history="{{ $plan->chat_history_monthly == -1 ? 'Unlimited' : $plan->chat_history_monthly }}"
        data-yearly-chat-history="{{ $plan->chat_history_yearly == -1 ? 'Unlimited' : $plan->chat_history_yearly }}">
        <div class="pricing-item__header">
            <h3 class="pricing-item__title">{{ __($plan->name) }}</h3>
            <div class="pricing-item__price">
                <span class="pricing-item__amount"><sup>{{ __(gs('cur_sym')) }}</sup>
                    <span class="pricing-plan-price">
                        {{ showAmount($plan->monthly_price, currencyFormat: false) }}
                    </span>
                </span>
                <span class="pricing-item__period">@lang('Per month')</span>
            </div>
        </div>
        <p class="pricing-item__desc">{{ __($plan->summary) }}</p>

        <div class="pricing-item__body">
            <h4 class="pricing-item__features-title">@lang('What you get :')</h4>
            <ul class="pricing-item__features">
                <li class="pricing-item__feature {{ $plan->ai_rewrite ? '' : 'cross' }}">@lang('AI re-write') :
                    {{ __($plan->ai_rewrite ? 'Yes' : 'No') }}</li>
                <li class="pricing-item__feature {{ $plan->ai_rewrite ? '' : 'cross' }}">@lang('AI re-write credit') :
                    <span
                        class="rewrite-credit">{{ $plan->ai_credit_limit_monthly == -1 ? 'Unlimited' : $plan->ai_credit_limit_monthly }}</span>
                </li>
                <li class="pricing-item__feature {{ $plan->ai_auto_replay ? '' : 'cross' }}">@lang('AI auto reply') :
                    {{ __($plan->ai_auto_replay ? 'Yes' : 'No') }}
                </li>
                <li class="pricing-item__feature {{ $plan->ai_auto_replay ? '' : 'cross' }} ">@lang('AI auto reply credit') :
                    <span
                        class="reply-credit">{{ $plan->ai_auto_replay_credit_monthly == -1 ? 'Unlimited' : $plan->ai_auto_replay_credit_monthly }}</span>
                </li>
                <li class="pricing-item__feature {{ $plan->remove_branding ? '' : 'cross' }}">@lang('Remove branding') :
                    {{ __($plan->remove_branding ? 'Yes' : 'No') }}
                </li>
                <li class="pricing-item__feature">@lang('The number of agents') :
                    {{ $plan->agent_limit == -1 ? 'Unlimited' : $plan->agent_limit }}</li>
                <li class="pricing-item__feature ">@lang('Chat history stored days') : <span
                        class="chat-history">{{ $plan->chat_history_monthly == -1 ? 'Unlimited' : $plan->chat_history_monthly }}</span>
                </li>
                <li class="pricing-item__feature {{ $plan->free_trial_days ? '' : 'cross' }}">@lang('Free trial days') :
                    {{ $plan->free_trial_days == 0 ? 'No' : $plan->free_trial_days }}</li>
            </ul>
        </div>
        <div class="pricing-item__footer w-100">
            @auth
                <button type="button" data-type="{{ Status::MONTHLY }}" data-id="{{ $plan->id }}"
                    class="pricing-item__button subscribe-plan">
                    @if ($plan->free_trial_days > 0 && !(myOrganization()->pricing_plan_id ?? false))
                        @lang('Start Free Trial')
                    @else
                        @lang('Get Started')
                    @endif
                    @include('Template::partials.icons.top_arrow')
                </button>
            @else
                <a href="{{ route('user.login') }}" class="btn btn--base w-100 justify-content-center">
                    @if ($plan->free_trial_days > 0 && !(myOrganization()->pricing_plan_id ?? false))
                        @lang('Start Free Trial')
                    @else
                        @lang('Get Started')
                    @endif
                    @include('Template::partials.icons.top_arrow')
                </a>
                @endif
            </div>
        </div>

    </div> --}}


 <div class="pricing-col col-xl-4 col-lg-6 col-md-6 bottom-reveal">
     <div class="pricing__item">
         <p class="pricing__item__subtitle">Starter Plan</p>
         <h3 class="pricing__item__title">$19.00 <span class="fs-16">/ Month</span></h3>
         <p class="pricing__item__desc">Get started with AI-powered presentations using basic templates and limited
             projects.</p>

         <a href="#" class="btn btn--base">Subscribe</a>

         <ul class="pricing__item__menu">
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>1000 AI credits for lead
                 generation
             </li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>Data available for 10 days</li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>No daily limit</li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>Priority processing queue</li>
         </ul>
     </div>
 </div>
 <div class="pricing-col col-xl-4 col-lg-6 col-md-6 bottom-reveal">
     <div class="pricing__item">
         <p class="pricing__item__subtitle">Starter Plan</p>
         <h3 class="pricing__item__title">$19.00 <span class="fs-16">/ Month</span></h3>
         <p class="pricing__item__desc">Get started with AI-powered presentations using basic templates and limited
             projects.</p>

         <a href="#" class="btn btn--base">Subscribe</a>

         <ul class="pricing__item__menu">
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>1000 AI credits for lead
                 generation
             </li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>Data available for 10 days</li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>No daily limit</li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>Priority processing queue</li>
         </ul>
     </div>
 </div>
 <div class="pricing-col col-xl-4 col-lg-6 col-md-6 bottom-reveal">
     <div class="pricing__item">
         <p class="pricing__item__subtitle">Starter Plan</p>
         <h3 class="pricing__item__title">$19.00 <span class="fs-16">/ Month</span></h3>
         <p class="pricing__item__desc">Get started with AI-powered presentations using basic templates and limited
             projects.</p>

         <a href="#" class="btn btn--base">Subscribe</a>

         <ul class="pricing__item__menu">
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>1000 AI credits for lead
                 generation
             </li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>Data available for 10 days</li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>No daily limit</li>
             <li class="pricing__item__list"><i class="fa-regular fa-circle-check"></i>Priority processing queue</li>
         </ul>
     </div>
 </div>
