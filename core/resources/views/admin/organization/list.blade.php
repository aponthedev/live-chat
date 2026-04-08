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
                                    <th>@lang('Active Agents')</th>
                                    <th>@lang('Active Plan')</th>
                                    <th>@lang('Expired Date')</th>
                                    <th>@lang('Widget Status')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($organizations as $organization)
                                    <tr>
                                        <td>
                                            {{ __($organization->name) }}
                                        </td>
                                        <td>
                                            {{ $organization->users_count }}
                                        </td>
                                        <td>
                                            {{ __($organization->pricingPlan?->name ?? '-') }}
                                        </td>
                                        <td>
                                            @if ($organization->plan_expired_at)
                                                {{ showDateTime($organization->plan_expired_at) }}
                                                <br>
                                                {{ diffForHumans($organization->plan_expired_at) }}
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                echo $organization->widgetStatusBadge;
                                            @endphp
                                        </td>
                                        <td>
                                            @php
                                                echo $organization->statusBadge;
                                            @endphp
                                        </td>
                                        <td>
                                            <div class="button--group">
                                                <a href="{{ route('admin.organization.detail', $organization->id) }}"
                                                    class="btn btn-sm btn-outline--primary">
                                                    <i class="las la-desktop"></i> @lang('Details')
                                                </a>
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
                @if ($organizations->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($organizations) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <x-confirmation-modal />
@endsection


@push('breadcrumb-plugins')
    <x-search-form placeholder="Name" />
@endpush
