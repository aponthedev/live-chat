@extends('Template::layouts.master')
@section('content')
    <div class="row">
        <div class="col-md-12 mt-4">
            <div class="card custom--card">
                <div class="card-header">
                    <div class="card-header__left">
                        <h4 class="card-header__title">
                            @include('Template::partials.icons.transaction')
                            {{ __($pageTitle) }}
                        </h4>
                    </div>

                    <div class="card-header__right">
                        <a class="filter-dropdown__btn" href="#offcanvasRight" data-bs-toggle="offcanvas" role="button">
                            @include('Template::partials.icons.filter')
                            <span>@lang('Filters')</span>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-inbox">
                        <table class="table table-striped table--responsive--lg">
                            <thead>
                                <tr>
                                    <th>@lang('Trx')</th>
                                    <th>@lang('Transacted')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Post Balance')</th>
                                    <th>@lang('Detail')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $trx)
                                    <tr>
                                        <td>
                                            <strong>{{ $trx->trx }}</strong>
                                        </td>

                                        <td>
                                            {{ showDateTime($trx->created_at) }}<br>{{ diffForHumans($trx->created_at) }}
                                        </td>

                                        <td>
                                            <span
                                                class="fw-bold @if ($trx->trx_type == '+') text--success @else text--danger @endif">
                                                {{ $trx->trx_type }} {{ showAmount($trx->amount) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ showAmount($trx->post_balance) }}
                                        </td>


                                        <td>{{ __($trx->details) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">
                                            @include('Template::partials.empty')
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    @if ($transactions->hasPages())
                        <div class="pagination-wrapper">
                            {{ paginateLinks($transactions) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"
        aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h6 id="offcanvasRightLabel">@lang('Filter Transactions')</h6>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="@lang('Close')"></button>
        </div>
        <div class="offcanvas-body">
            <form action="">
                <div class="form-group">
                    <label class="form--label" for="search">@lang('Transaction Number')</label>
                    <input type="search" name="search" id="search" value="{{ request()->search }}"
                        class="form-control form--control">
                </div>
                <div class="form-group select2-parent">
                    <label class="form--label d-block" for="trx_type">@lang('Type')</label>
                    <select name="trx_type" id="trx_type" class="form--select form-select select2"
                        data-minimum-results-for-search="-1">
                        <option value="">@lang('All')</option>
                        <option value="+" @selected(request()->trx_type == '+')>@lang('Plus')</option>
                        <option value="-" @selected(request()->trx_type == '-')>@lang('Minus')</option>
                    </select>
                </div>
                <div class="form-group select2-parent">
                    <label class="form--label d-block" for="remark">@lang('Remark')</label>
                    <select class="form--select form-select select2" data-minimum-results-for-search="-1" name="remark"
                        id="remark">
                        <option value="">@lang('All')</option>
                        @foreach ($remarks as $remark)
                            <option value="{{ $remark->remark }}" @selected(request()->remark == $remark->remark)>
                                {{ __(keyToTitle($remark->remark)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-end">
                    <button class="btn btn--md btn--base px-5" type="submit">
                        @lang('Apply Filter')
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
