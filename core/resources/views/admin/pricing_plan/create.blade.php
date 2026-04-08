@extends('admin.layouts.app')
@section('panel')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card bg-card-style">
                <div class="card-body">
                    <form action="{{ route('admin.pricing.plan.store', $pricingPlan->id ?? null) }}" method="POST">
                        @csrf
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Name')</p>
                                <p class="note">@lang('The name of the pricing plan (e.g., Basic, Pro, Premium).')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="text" name="name"
                                    value="{{ old('name', $pricingPlan->name ?? '') }}" required>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Summary')</p>
                                <p class="note">@lang('The summary of the pricing plan.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="text" name="summary"
                                    value="{{ old('summary', $pricingPlan->summary ?? '') }}" required>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Monthly Price')</p>
                                <p class="note">@lang('The subscription cost charged on a monthly basis.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <div class="input-group">
                                    <input class="form-control" type="number" step="any" name="monthly_price"
                                        value="{{ old('monthly_price', $pricingPlan->monthly_price ?? '') }}" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Yearly Price')</p>
                                <p class="note">@lang('The subscription cost charged annually (often discounted from monthly pricing).')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <div class="input-group">
                                    <input class="form-control" type="number" step="any" name="yearly_price"
                                        value="{{ old('yearly_price', $pricingPlan->yearly_price ?? '') }}" required>
                                    <span class="input-group-text">{{ gs('cur_text') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Agent Limit')</p>
                                <p class="note">@lang('The number of agents included in the plan. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="number" name="agent_limit"
                                    value="{{ old('agent_limit', $pricingPlan->agent_limit ?? '') }}" required>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Chat History Monthly')</p>
                                <p class="note">@lang('How many days chat history will be show the organizer. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <div class="input-group">
                                    <input class="form-control" type="number" step="any" name="chat_history_monthly"
                                        value="{{ old('chat_history_monthly', $pricingPlan->chat_history_monthly ?? '') }}" required>
                                    <span class="input-group-text">@lang('Days')</span>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Chat History Yearly')</p>
                                <p class="note">@lang('How many days chat history will be show the organizer. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <div class="input-group">
                                    <input class="form-control" type="number" step="any" name="chat_history_yearly"
                                        value="{{ old('chat_history_yearly', $pricingPlan->chat_history_yearly ?? '') }}" required>
                                    <span class="input-group-text">@lang('Days')</span>
                                </div>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Free Trial Days')</p>
                                <p class="note">@lang('How many days free trial will be given. Set 0 for no free trial.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <div class="input-group">
                                    <input class="form-control" type="number" step="any" name="free_trial_days"
                                        value="{{ old('free_trial_days', $pricingPlan->free_trial_days ?? '') }}" required>
                                    <span class="input-group-text">@lang('Days')</span>
                                </div>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('AI Rewrite Credit Limit Monthly')</p>
                                <p class="note">@lang('The AI rewrite/reply credit limit for this plan. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="number" step="any" name="ai_credit_limit_monthly"
                                    value="{{ old('ai_credit_limit_monthly', $pricingPlan->ai_credit_limit_monthly ?? '') }}" required>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('AI Rewrite Credit Limit Yearly')</p>
                                <p class="note">@lang('The AI rewrite/reply credit limit for this plan. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="number" step="any" name="ai_credit_limit_yearly"
                                    value="{{ old('ai_credit_limit_yearly', $pricingPlan->ai_credit_limit_yearly ?? '') }}" required>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('AI Auto Reply Credit Limit Monthly')</p>
                                <p class="note">@lang('The AI auto reply credit limit for this plan. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="number" step="any" name="ai_auto_replay_credit_monthly"
                                    value="{{ old('ai_auto_replay_credit_monthly', $pricingPlan->ai_auto_replay_credit_monthly ?? '') }}" required>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('AI Auto Reply Credit Limit Yearly')</p>
                                <p class="note">@lang('The AI auto reply credit limit for this plan. Set -1 for unlimited.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input class="form-control" type="number" step="any" name="ai_auto_replay_credit_yearly"
                                    value="{{ old('ai_auto_replay_credit_yearly', $pricingPlan->ai_auto_replay_credit_yearly ?? '') }}" required>
                            </div>
                        </div>

                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('AI Rewrite')</p>
                                <p class="note">@lang('The AI rewrite included in the plan.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input type="checkbox" data-width="100%" data-size="large" data-onstyle="-success"
                                    data-offstyle="-danger" data-bs-toggle="toggle" data-height="35"
                                    data-on="@lang('Enable')" data-off="@lang('Disable')" name="ai_rewrite"
                                    @checked(old('ai_rewrite', $pricingPlan->ai_rewrite ?? false))>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('AI Auto Reply')</p>
                                <p class="note">@lang('The AI auto replay included in the plan.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input type="checkbox" data-width="100%" data-size="large" data-onstyle="-success"
                                    data-offstyle="-danger" data-bs-toggle="toggle" data-height="35"
                                    data-on="@lang('Enable')" data-off="@lang('Disable')" name="ai_auto_replay"
                                    @checked(old('ai_auto_replay', $pricingPlan->ai_auto_replay ?? false))>
                            </div>
                        </div>
                        <div class="field-wrapper">
                            <div class="field-wrapper-label">
                                <p class="title">@lang('Remove Branding')</p>
                                <p class="note">@lang('Remove branding from the widget for this plan.')</p>
                            </div>
                            <div class="field-wrapper-view">
                                <input type="checkbox" data-width="100%" data-size="large" data-onstyle="-success"
                                    data-offstyle="-danger" data-bs-toggle="toggle" data-height="35"
                                    data-on="@lang('Enable')" data-off="@lang('Disable')" name="remove_branding"
                                    @checked(old('remove_branding', $pricingPlan->remove_branding ?? false))>
                            </div>
                        </div>

                        <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-back route="{{ route('admin.pricing.plan.index') }}" />
@endpush

@push('style')
    <style>
        .card.bg-card-style .card-heading {
            padding: 12px 16px;
            background-color: rgb(0, 0, 0, 5%);
            border-radius: 8px;
            margin-bottom: 24px
        }

        .card.bg-card-style .card-body {}

        .field-wrapper {
            display: flex;
            align-items: center;
            gap: 16px 24px;
            flex-wrap: wrap;
        }

        .field-wrapper:not(:last-child) {
            margin-bottom: 24px;
        }

        .field-wrapper-label {
            width: 320px;
        }

        .field-wrapper-label .title {
            color: black;
            font-weight: 600;
        }

        .field-wrapper-label .note {
            font-size: 0.75rem;
        }

        .field-wrapper-view {
            flex: 1;
            max-width: 700px;
        }

        .field-wrapper .image-upload-wrapper {
            height: 150px;
            position: relative;
            width: 160px;
        }

        @media (max-width: 767px) {
            .field-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .field-wrapper-label {
                width: 100%;
            }
            ..field-wrapper-view {
                width: 100%;
            }
        }
    </style>
@endpush
