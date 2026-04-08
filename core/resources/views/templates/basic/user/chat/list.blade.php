@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @include('Template::partials.inbox_header')

        <div class="dash-inbox-main">
            @include('Template::partials.inbox_menu')

            <div class="dash-inbox__right">
                <div class="table-inbox table-responsive">
                    <table class="table table__custom table-striped table--responsive--lg">
                        <thead>
                            <tr>
                                <th>@lang('Visitor')</th>
                                <th>@lang('IP')</th>
                                <th>@lang('Agent')</th>
                                <th>@lang('Total Messages')</th>
                                <th>@lang('Duration')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Updated')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($chats as $chat)
                                <tr>
                                    <td data-label="@lang('Visitor')">
                                        <a href="{{ route('user.chat.conversation') }}?chat_id={{ $chat->id }}"
                                            class="customer-history">
                                            <figure>
                                                <img src="{{ countryImage($chat->visitor?->country_code) }}"
                                                    alt="@lang('Image')">
                                            </figure>
                                            <span>{{ __($chat->name ?? $chat->visitor?->uid) }}</span>
                                        </a>
                                    </td>
                                    <td data-label="@lang('IP')">{{ $chat->visitor?->visitor_ip }}</td>
                                    <td data-label="@lang('Agent')">
                                        <div class="d-grid gap-2">
                                            @foreach ($chat->chatUsers ?? [] as $agent)
                                                <div class="customer-history agent__profile">
                                                    <figure>
                                                        <img src="{{ $agent->user?->imageLink }}" alt="@lang('image')">
                                                    </figure>
                                                    <span>{{ $agent->user?->fullname }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td data-label="@lang('Total Messages')">
                                        {{ showAmount($chat->conversations->count(), 0, currencyFormat: false) }}</td>
                                    <td data-label="@lang('Duration')">
                                        {{ $chat->created_at->diffForHumans($chat->visitor?->last_activity_at, true) }}</td>
                                    <td data-label="@lang('Status')">
                                        @php
                                            echo $chat->statusBadge;
                                        @endphp
                                    </td>
                                    <td data-label="@lang('Updated')">
                                        {{ showDateTime($chat->visitor?->last_activity_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center" colspan="100%">
                                        @include('Template::partials.empty', ['title' => 'No chat found'])
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"
        aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h6 id="offcanvasRightLabel">@lang('Filter Chats')</h6>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="@lang('Close')"></button>
        </div>
        <div class="offcanvas-body">
            <form action="">
                <div class="form-group">
                    <label class="form--label">@lang('Status')</label>
                    <select name="status" class="form-select form--select select2" data-minimum-results-for-search="-1">
                        <option value="">@lang('All Chats')</option>
                        <option value="{{ Status::YES }}" @selected(request('status') == Status::YES)>@lang('Open Chats')</option>
                        <option value="{{ Status::NO }}" @selected(request('status') == Status::NO && request('status') != '')>@lang('Closed Chats')</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="filter-member-status" class="form--label">@lang('Date')</label>
                    @include('Template::partials.date_filter', [
                        'value' => request()->date,
                        'id' => 'chat-date',
                    ])
                </div>
                @if (!request()->routeIs('user.chat.my'))
                    <div class="form-group">
                        <label class="form--label">@lang('Agent')</label>
                        <select name="user_id" class="form-select form--select select2">
                            <option value="">@lang('All Agents')</option>
                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}" data-icon="{{ $agent->imageLink }}"
                                    @selected(request('user_id') == $agent->id)>{{ $agent->fullname }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="form-group">
                    <label class="form--label">@lang('Country')</label>
                    <select name="country" class="form-select form--select select2">
                        <option value="">@lang('All Countries')</option>
                        @foreach ($countries as $key => $country)
                            <option value="{{ $country->country }}" data-icon="{{ countryImage($key) }}"
                                @selected(request('country') == $country->country)>
                                {{ __($country->country) }}
                            </option>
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


@push('script-lib')
    <script src="{{ asset(activeTemplate(true) . 'js/echarts.js') }}"></script>
    <script src="{{ asset(activeTemplate(true) . 'js/chart.js') }}"></script>
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush
