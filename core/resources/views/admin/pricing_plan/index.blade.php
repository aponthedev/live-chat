@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Monthly Price')</th>
                                    <th>@lang('Yearly Price')</th>
                                    <th>@lang('Agent Limit')</th>
                                    <th>@lang('Free Trial')</th>
                                    <th>@lang('AI Rewrite')</th>
                                    <th>@lang('AI Reply')</th>
                                    <th>@lang('Branding')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pricingPlans as $pricingPlan)
                                    <tr>
                                        <td>{{ __($pricingPlan->name) }}</td>
                                        <td>
                                            {{ showAmount($pricingPlan->monthly_price) }}
                                        </td>
                                        <td>
                                            {{ showAmount($pricingPlan->yearly_price) }}
                                        </td>
                                        <td>
                                            @if ($pricingPlan->agent_limit == -1)
                                                @lang('Unlimited')
                                            @else
                                                {{ $pricingPlan->agent_limit }}
                                            @endif
                                        </td>
                                        <td>{{ $pricingPlan->free_trial_days }}</td>
                                        <td>
                                            @if ($pricingPlan->ai_rewrite == Status::ENABLE)
                                                @lang('Yes')
                                            @else
                                                @lang('No')
                                            @endif
                                        </td>
                                        <td>
                                            @if ($pricingPlan->ai_auto_replay == Status::ENABLE)
                                                @lang('Yes')
                                            @else
                                                @lang('No')
                                            @endif
                                        </td>
                                        <td>
                                            @if ($pricingPlan->remove_branding == Status::ENABLE)
                                                @lang('No')
                                            @else
                                                @lang('Yes')
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                echo $pricingPlan->statusBadge;
                                            @endphp
                                        </td>

                                        <td>
                                            <div class="button--group">
                                                <a href="{{ route('admin.pricing.plan.edit', $pricingPlan->id) }}"
                                                    class="btn btn-sm btn-outline--primary">
                                                    <i class="la la-pencil"></i> @lang('Edit')
                                                </a>
                                                @if ($pricingPlan->status == Status::ENABLE)
                                                    <button data-question="@lang('Are you sure to disable this plan?')"
                                                        data-action="{{ route('admin.pricing.plan.status', $pricingPlan->id) }}"
                                                        class="btn btn-sm btn-outline--danger confirmationBtn">
                                                        <i class="la la-eye-slash"></i> @lang('Disable')
                                                    </button>
                                                @else
                                                    <button data-question="@lang('Are you sure to enable this plan?')"
                                                        data-action="{{ route('admin.pricing.plan.status', $pricingPlan->id) }}"
                                                        class="btn btn-sm btn-outline--success confirmationBtn">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @endif
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($pricingPlans->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($pricingPlans) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Title" />
    <a href="{{ route('admin.pricing.plan.create') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-plus"></i> @lang('Add New')
    </a>
@endpush
