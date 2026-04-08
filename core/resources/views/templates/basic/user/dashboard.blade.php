@extends('Template::layouts.master')
@section('content')
    @php
        $isExpired = ($organization->plan_expired_at ?? false) < now();
    @endphp
    <div class="notice"></div>

    @if (!$organization->pricing_plan_id)
        <div class="alert alert--danger mb-4 notification-alert">
            <div class="alert__icon">
                <i class="las la-credit-card text--danger"></i>
            </div>
            <div class="alert__content d-flex flex-wrap gap-3 justify-content-between w-100">
                <div>
                    <h6 class="alert__title">@lang('No Active Plan')</h6>
                    <p class="alert__desc">
                        @lang('You have not subscribed to any pricing plan yet. Subscribe now to unlock widget and chat features.')
                    </p>
                </div>
                <div>
                    <a href="{{ route('pricing') }}" class="btn btn--base btn--sm">
                        @lang('Start Free Trial')
                    </a>
                </div>
            </div>
        </div>
    @endif

    @if ($organization->pricing_plan_id && $isExpired)
        <div class="alert alert--danger mb-4 notification-alert">
            <div class="alert__icon">
                <i class="las la-credit-card text--danger"></i>
            </div>
            <div class="alert__content d-flex flex-wrap gap-3 justify-content-between w-100">
                <div>
                    <h6 class="alert__title">@lang('Your Plan Has Expired')</h6>
                    <p class="alert__desc">
                        @lang('Your subscription plan has expired. Please renew or upgrade your plan to continue using widget and chat features.')
                    </p>
                </div>
                <div>
                    <a href="{{ route('pricing') }}" class="btn btn--base btn--sm">
                        @lang('Renew Plan')
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="row gy-4">
        <div class="col-sm-6 @role('manager|organizer') col-xxl-3 @else col-xxl-4 @endrole">
            <div class="dashboard-card bg-img"
                data-background-image="{{ getImage(activeTemplate(true) . 'images/dashboard-card-bg.png') }}">
                <div class="dashboard-card-header">
                    @include('Template::partials.icons.agent', ['size' => 24])
                    @lang('Visitors')
                </div>
                <div class="dashboard-card-content">
                    <div class="dashboard-card-left">
                        <p>@lang('Today')</p>
                        <div class="dashboard-card-number">
                            <h6>{{ $todayVisitorCount }}</h6>
                            <span class="{{ $visitorChange < 0 ? 'text--danger' : 'text--success' }}">
                                @if ($visitorChange < 0)
                                    @include('Template::partials.icons.decrease')
                                @else
                                    @include('Template::partials.icons.increase')
                                @endif
                                {{ getAmount($visitorPercentageChange) }}%
                            </span>
                        </div>
                    </div>
                    <div class="dashboard-card-right">
                        @lang('Last 7 days')
                        <span class="{{ $visitorChange < 0 ? 'text--danger' : 'text--success' }}">
                            @if ($visitorChange < 0)
                                @include('Template::partials.icons.down_arrow')
                            @else
                                @include('Template::partials.icons.up_arrow')
                            @endif
                            {{ abs(getAmount($visitorChange)) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-sm-6 @role('manager|organizer') col-xxl-3 @else col-xxl-4 @endrole">
            <div class="dashboard-card bg-img"
                data-background-image="{{ getImage(activeTemplate(true) . 'images/dashboard-card-bg.png') }}">
                <div class="dashboard-card-header">
                    @include('Template::partials.icons.conversations')
                    @lang('Chats')
                </div>
                <div class="dashboard-card-content">
                    <div class="dashboard-card-left">
                        <p>@lang('Today')</p>
                        <div class="dashboard-card-number">
                            <h6>{{ $todayChatCount }}</h6>
                            <span class="{{ $chatChange < 0 ? 'text--danger' : 'text--success' }}">
                                @if ($chatChange < 0)
                                    @include('Template::partials.icons.decrease')
                                @else
                                    @include('Template::partials.icons.increase')
                                @endif
                                {{ getAmount($chatPercentageChange) }}%
                            </span>
                        </div>
                    </div>
                    <div class="dashboard-card-right">
                        @lang('Last 7 days')
                        <span class="{{ $chatChange < 0 ? 'text--danger' : 'text--success' }}">
                            @if ($chatChange < 0)
                                @include('Template::partials.icons.down_arrow')
                            @else
                                @include('Template::partials.icons.up_arrow')
                            @endif
                            {{ getAmount($chatChange) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
        @role('manager|organizer')
            <div class="col-sm-6 col-xxl-3">
                <div class="dashboard-card bg-img"
                    data-background-image="{{ getImage(activeTemplate(true) . 'images/dashboard-card-bg.png') }}">
                    <div class="dashboard-card-header d-flex flex-wrap align-items-center gap-1 justify-content-between">
                        <div>
                            @include('Template::partials.icons.deposit')
                            @lang('Balance')
                        </div>

                        <div>
                            <a href="{{ route('user.deposit.index') }}"
                                class="btn btn--outline--base btn--xs">@lang('Add Funds')</a>
                        </div>
                    </div>
                    <div class="dashboard-card-content">
                        <div class="dashboard-card-left">
                            <p>@lang('Current Balance')</p>
                            <div class="dashboard-card-number">
                                <h6>
                                    {{ showAmount($organization->balance ?? 0) }}
                                </h6>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endrole
        <div class="col-sm-6 @role('manager|organizer') col-xxl-3 @else col-xxl-4 @endrole">

            <div class="dashboard-card bg-img"
                data-background-image="{{ getImage(activeTemplate(true) . 'images/dashboard-card-bg.png') }}">
                <div class="dashboard-card-header d-flex flex-wrap align-items-center gap-1 justify-content-between">
                    <div>
                        @include('Template::partials.icons.website')
                        @lang('Active Plan')
                    </div>
                    <div>
                        @if ($plan && $isExpired)
                            <span class="btn btn--outline--danger btn--xs">
                                @lang('Expired')
                            </span>
                        @endif
                        <a href="{{ route('pricing') }}" class="btn btn--outline--base btn--xs">
                            @lang('Upgrade')
                        </a>
                    </div>
                </div>
                <div class="dashboard-card-content">
                    <div class="dashboard-card-left">
                        @if ($plan)
                            <p>{{ __($plan->name) }}</p>
                        @else
                            <p class="dashboard-card-notice">
                                @lang(' No active plan found. Please choose a plan to access this feature.')
                            </p>
                        @endif

                        <div class="dashboard-card-number">
                            <h6>{{ $organization->plan_expired_at ? showDateTime($organization->plan_expired_at, 'd M Y') : '' }}
                            </h6>
                            <span class="{{ $plan && $isExpired ? 'text--danger' : 'text--success' }}">
                                {{ __($plan && $isExpired ? 'Expired' : ($plan ? 'Expire on' : '')) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4 mt-4">
        <div class="col-xxl-6">
            <div class="card custom--card dashboard__card average-chat-card">
                <div class="card-header">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.history')
                        <span>@lang('Average Chat Duration')</span>
                    </h4>
                    <div class="dropdown">
                        @include('Template::partials.date_filter', [
                            'value' => $defaultDateRange,
                            'id' => 'avg-chat-date',
                        ])
                    </div>
                </div>
                <div class="card-body">
                    <div class="average-chat-meta">
                        <div class="average-chat-stat average-chat-stat--shortest">
                            <span class="average-chat-badge average-chat-badge--shortest">
                                @include('Template::partials.icons.check')
                            </span>
                            <div class="average-chat-label">@lang('Shortest')</div>
                            <div class="average-chat-value" id="avgChatShortest">--</div>
                        </div>
                        <div class="average-chat-stat average-chat-stat--average">
                            <span class="average-chat-badge average-chat-badge--average">
                                @include('Template::partials.icons.check')
                            </span>
                            <div class="average-chat-label">@lang('Average')</div>
                            <div class="average-chat-value" id="avgChatAverage">--</div>
                        </div>
                        <div class="average-chat-stat average-chat-stat--longest">
                            <span class="average-chat-badge average-chat-badge--longest">
                                @include('Template::partials.icons.check')
                            </span>
                            <div class="average-chat-label">@lang('Longest')</div>
                            <div class="average-chat-value" id="avgChatLongest">--</div>
                        </div>
                    </div>
                    <div class="table-wrapper-body">
                        <div id="avgChatDurationChart" class="h-100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6">
            <div class="card custom--card dashboard__card h-100">
                <div class="card-header">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.agent')
                        <span>@lang('Visitors')</span>
                    </h4>
                    <div class="dropdown">
                        @include('Template::partials.date_filter', [
                            'value' => $defaultDateRange,
                            'id' => 'visitor-date',
                        ])
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-wrapper-body">
                        <div id="visitorChart" class="h-100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6">
            <div class="card custom--card dashboard__card missed-chat-card">
                <div class="card-header">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.history')
                        <span>@lang('Missed Chats')</span>
                    </h4>
                    <div class="dropdown">
                        @include('Template::partials.date_filter', [
                            'value' => $defaultDateRange,
                            'id' => 'missed-chat-date',
                        ])
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-wrapper-body">
                        <div id="missedChatChart" class="h-100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6">
            <div class="card custom--card dashboard__card h-100">
                <div class="card-header">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.history')
                        <span>@lang('History')</span>
                    </h4>
                    <div class="dropdown">
                        <a href="{{ route('user.chat.list') }}" class="btn btn--outline--base btn--xs">
                            @lang('View All')
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-wrapper-body table__wrapper__body">
                        <table class="table table-striped table--responsive--md">
                            <thead class="position-sticky top-0">
                                <tr>
                                    <th>@lang('Visitor')</th>
                                    <th>@lang('Agent')</th>
                                    <th>@lang('Time')</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($chats as $chat)
                                    <tr>
                                        <td data-label="@lang('Visitor')">
                                            <a href="{{ route('user.chat.conversation') }}?chat_id={{ $chat->id }}"
                                                class="customer-history visitor-country">
                                                <figure>
                                                    <img src="{{ countryImage($chat->visitor?->country_code) }}"
                                                        alt="@lang('Image')">
                                                </figure>
                                                <span>{{ __($chat->name ?? $chat->visitor?->uid) }}</span>
                                            </a>
                                        </td>
                                        <td data-label="@lang('Agent')">
                                            @foreach ($chat->chatUsers ?? [] as $agent)
                                                <div class="customer-history">
                                                    <figure>
                                                        <img src="{{ $agent->user?->imageLink }}"
                                                            alt="@lang('image')">
                                                    </figure>
                                                    <span>{{ $agent->user?->fullname }}</span>
                                                </div>
                                            @endforeach
                                        </td>
                                        <td data-label="@lang('Time')">
                                            {{ showDateTime($chat->created_at) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">
                                            @include('Template::partials.empty', [
                                                'title' => 'No chat found',
                                            ])
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .average-chat-card .card-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .average-chat-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .average-chat-stat {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.03);
        }

        .average-chat-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .average-chat-badge svg {
            width: 14px;
            height: 14px;
            stroke: #fff;
        }

        .average-chat-badge--shortest {
            background: #ff9257;
        }

        .average-chat-badge--average {
            background: #58c3ff;
        }

        .average-chat-badge--longest {
            background: #f2d04f;
        }

        .average-chat-label {
            font-size: 13px;
            color: #666;
        }

        .average-chat-value {
            font-size: 16px;
            font-weight: 600;
            color: #1d1e25;
        }

        #avgChatDurationChart {
            min-height: 320px;
        }

        #missedChatChart {
            min-height: 320px;
        }
    </style>
@endpush

@push('script-lib')
    <script src="{{ asset(activeTemplate(true) . 'js/echarts.js') }}"></script>
    <script src="{{ asset(activeTemplate(true) . 'js/chart.js') }}"></script>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            let baseColor = "#{{ gs('base_color') }}";

            $('#visitor-date').on('date-filter:change', function(e, payload) {
                const date = payload?.value || '';
                loadVisitorChat(date);
            });

            const visitorDate = $('#visitor-date').find('.date-range-value').val() || "";
            loadVisitorChat(visitorDate);

            function loadVisitorChat(date) {
                $.ajax({
                    url: "{{ route('user.visitor.chart') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        date
                    },
                    success: function(response) {
                        const el = document.getElementById('visitorChart');
                        if (el) {
                            const inst = echarts.getInstanceByDom(el);
                            if (inst) inst.dispose();
                        }

                        renderDotLineChart({
                            elementId: 'visitorChart',
                            data: response.values || [],
                            colors: [baseColor],
                            xAxisData: response.labels || [],
                            unitLabel: "@lang('visitors')",
                        });
                    }
                });
            }

            const avgChatDate = $('#avg-chat-date').find('.date-range-value').val() || "";
            loadAverageChatDuration(avgChatDate);

            $('#avg-chat-date').on('date-filter:change', function(e, payload) {
                const date = payload?.value || '';
                loadAverageChatDuration(date);
            });

            const missedChatDate = $('#missed-chat-date').find('.date-range-value').val() || "";
            loadMissedChat(missedChatDate);

            $('#missed-chat-date').on('date-filter:change', function(e, payload) {
                const date = payload?.value || '';
                loadMissedChat(date);
            });

            function formatShortTime(totalSeconds) {
                const safeSeconds = Math.max(Number(totalSeconds) || 0, 0);
                const hours = Math.floor(safeSeconds / 3600);
                const minutes = Math.floor((safeSeconds % 3600) / 60);
                const seconds = safeSeconds % 60;

                if (hours > 0) {
                    return `${hours}:${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
                }
                return `${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
            }

            function setAverageChatValues(shortestValues, averageValues, longestValues) {
                if (!shortestValues.length) {
                    $('#avgChatShortest').text("--");
                    $('#avgChatAverage').text("--");
                    $('#avgChatLongest').text("--");
                    return;
                }

                const nonZeroShortest = shortestValues.filter((v) => Number(v) > 0);
                const nonZeroAverage = averageValues.filter((v) => Number(v) > 0);
                const nonZeroLongest = longestValues.filter((v) => Number(v) > 0);

                if (!nonZeroShortest.length || !nonZeroAverage.length || !nonZeroLongest.length) {
                    $('#avgChatShortest').text("--");
                    $('#avgChatAverage').text("--");
                    $('#avgChatLongest').text("--");
                    return;
                }

                const shortest = Math.min(...nonZeroShortest);
                const longest = Math.max(...nonZeroLongest);
                const average = Math.round(
                    nonZeroAverage.reduce((sum, v) => sum + v, 0) / nonZeroAverage.length
                );

                $('#avgChatShortest').text(formatShortTime(shortest));
                $('#avgChatAverage').text(formatShortTime(average));
                $('#avgChatLongest').text(formatShortTime(longest));
            }

            function loadAverageChatDuration(date) {
                $.ajax({
                    url: "{{ route('user.chat.avg_duration.chart') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        date
                    },
                    success: function(response) {
                        const chartElement = document.getElementById('avgChatDurationChart');
                        if (!chartElement) return;

                        const labels = response.labels || [];
                        const shortestSeries = response.shortest || [];
                        const averageSeries = response.average || [];
                        const longestSeries = response.longest || [];

                        setAverageChatValues(shortestSeries, averageSeries, longestSeries);

                        const instance = echarts.getInstanceByDom(chartElement);
                        if (instance) {
                            instance.dispose();
                        }

                        const chart = echarts.init(chartElement, null, {
                            renderer: "svg",
                            useDirtyRect: false,
                        });

                        const option = {
                            grid: {
                                left: 40,
                                right: 20,
                                top: 20,
                                bottom: 40,
                            },
                            tooltip: {
                                trigger: "axis",
                                axisPointer: {
                                    type: "line"
                                },
                                formatter: function(params) {
                                    const lines = params.map((item) => {
                                        return `${item.seriesName}: ${formatShortTime(item.value)}`;
                                    });
                                    return `${params[0].axisValue}<br/>${lines.join("<br/>")}`;
                                },
                            },
                            legend: {
                                show: false
                            },
                            xAxis: {
                                type: "category",
                                data: labels,
                                axisLine: {
                                    lineStyle: {
                                        color: "#C5C5D3",
                                        type: "dashed"
                                    },
                                },
                                axisLabel: {
                                    color: "#606576",
                                    fontSize: 12,
                                    fontWeight: 400,
                                },
                                axisTick: {
                                    show: false
                                },
                            },
                            yAxis: {
                                type: "value",
                                axisLabel: {
                                    color: "#606576",
                                    formatter: function(value) {
                                        return formatShortTime(value);
                                    },
                                },
                                splitLine: {
                                    lineStyle: {
                                        color: "#f4f4f4",
                                        type: "dashed"
                                    },
                                },
                            },
                            series: [{
                                    name: "@lang('Shortest')",
                                    type: "line",
                                    smooth: true,
                                    symbol: "circle",
                                    symbolSize: 8,
                                    data: shortestSeries,
                                    lineStyle: {
                                        color: "#ff9257",
                                        width: 2
                                    },
                                    itemStyle: {
                                        color: "#ff9257"
                                    },
                                    areaStyle: {
                                        color: "rgba(255, 146, 87, 0.18)"
                                    },
                                },
                                {
                                    name: "@lang('Average')",
                                    type: "line",
                                    smooth: true,
                                    symbol: "circle",
                                    symbolSize: 8,
                                    data: averageSeries,
                                    lineStyle: {
                                        color: "#58c3ff",
                                        width: 2
                                    },
                                    itemStyle: {
                                        color: "#58c3ff"
                                    },
                                    areaStyle: {
                                        color: "rgba(88, 195, 255, 0.2)"
                                    },
                                },
                                {
                                    name: "@lang('Longest')",
                                    type: "line",
                                    smooth: true,
                                    symbol: "circle",
                                    symbolSize: 8,
                                    data: longestSeries,
                                    lineStyle: {
                                        color: "#f2d04f",
                                        width: 2
                                    },
                                    itemStyle: {
                                        color: "#f2d04f"
                                    },
                                    areaStyle: {
                                        color: "rgba(242, 208, 79, 0.22)"
                                    },
                                },
                            ],
                        };

                        chart.setOption(option);
                        window.addEventListener("resize", () => chart.resize());
                    }
                });
            }

            function loadMissedChat(date) {
                $.ajax({
                    url: "{{ route('user.chat.missed.chart') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        date
                    },
                    success: function(response) {
                        const chartElement = document.getElementById('missedChatChart');
                        if (!chartElement) return;

                        const labels = response.labels || [];
                        const values = response.values || [];

                        const instance = echarts.getInstanceByDom(chartElement);
                        if (instance) {
                            instance.dispose();
                        }

                        const chart = echarts.init(chartElement, null, {
                            renderer: "svg",
                            useDirtyRect: false,
                        });

                        const option = {
                            grid: {
                                left: 40,
                                right: 20,
                                top: 20,
                                bottom: 40,
                            },
                            tooltip: {
                                trigger: "axis",
                                axisPointer: {
                                    type: "line"
                                },
                                formatter: function(params) {
                                    const value = params[0]?.value ?? 0;
                                    return `${params[0]?.axisValue || ""}<br/>${value} @lang('missed')`;
                                },
                            },
                            legend: {
                                show: false
                            },
                            xAxis: {
                                type: "category",
                                data: labels,
                                axisLine: {
                                    lineStyle: {
                                        color: "#C5C5D3",
                                        type: "dashed"
                                    },
                                },
                                axisLabel: {
                                    color: "#606576",
                                    fontSize: 12,
                                    fontWeight: 400,
                                },
                                axisTick: {
                                    show: false
                                },
                            },
                            yAxis: {
                                type: "value",
                                axisLabel: {
                                    color: "#606576",
                                },
                                splitLine: {
                                    lineStyle: {
                                        color: "#f4f4f4",
                                        type: "dashed"
                                    },
                                },
                            },
                            series: [{
                                name: "@lang('Missed')",
                                type: "line",
                                smooth: true,
                                symbol: "circle",
                                symbolSize: 8,
                                data: values,
                                lineStyle: {
                                    color: "#ff7f45",
                                    width: 2
                                },
                                itemStyle: {
                                    color: "#ff7f45"
                                },
                                areaStyle: {
                                    color: "rgba(255, 127, 69, 0.2)"
                                },
                            }, ],
                        };

                        chart.setOption(option);
                        window.addEventListener("resize", () => chart.resize());
                    }
                });
            }

        })(jQuery);
    </script>
@endpush
