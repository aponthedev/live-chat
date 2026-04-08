@extends('Template::layouts.master')
@section('content')
    <div class="row gy-4">
        <div class="col-xxl-12">
            <div class="card custom--card dashboard__card">
                <div class="card-header d-flex flex-wrap align-items-center gap-2 justify-content-between">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.conversations')
                        <span>@lang('Chat Volume')</span>
                    </h4>
                    <div class="d-flex align-items-center gap-2">
                        @include('Template::partials.date_filter', [
                            'value' => $defaultDateRange,
                            'id' => 'chat-volume-date',
                        ])
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-wrapper-body">
                        <div id="chatVolumeChart" class="h-100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-12">
            <div class="card custom--card dashboard__card average-chat-card">
                <div class="card-header d-flex flex-wrap align-items-center gap-2 justify-content-between">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.history')
                        <span>@lang('Average Chat Duration')</span>
                    </h4>
                    <div class="d-flex align-items-center gap-2">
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
        <div class="col-xxl-12">
            <div class="card custom--card dashboard__card average-chat-card">
                <div class="card-header d-flex flex-wrap align-items-center gap-2 justify-content-between">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.history')
                        <span>@lang('First Response Time')</span>
                    </h4>
                    <div class="d-flex align-items-center gap-2">
                        @include('Template::partials.date_filter', [
                            'value' => $defaultDateRange,
                            'id' => 'first-response-date',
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
                            <div class="average-chat-value" id="firstResponseShortest">--</div>
                        </div>
                        <div class="average-chat-stat average-chat-stat--average">
                            <span class="average-chat-badge average-chat-badge--average">
                                @include('Template::partials.icons.check')
                            </span>
                            <div class="average-chat-label">@lang('Average')</div>
                            <div class="average-chat-value" id="firstResponseAverage">--</div>
                        </div>
                        <div class="average-chat-stat average-chat-stat--longest">
                            <span class="average-chat-badge average-chat-badge--longest">
                                @include('Template::partials.icons.check')
                            </span>
                            <div class="average-chat-label">@lang('Longest')</div>
                            <div class="average-chat-value" id="firstResponseLongest">--</div>
                        </div>
                    </div>
                    <div class="table-wrapper-body">
                        <div id="firstResponseChart" class="h-100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-12">
            <div class="card custom--card dashboard__card missed-chat-card">
                <div class="card-header d-flex flex-wrap align-items-center gap-2 justify-content-between">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.history')
                        <span>@lang('Missed Chats')</span>
                    </h4>
                    <div class="d-flex align-items-center gap-2">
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
        <div class="col-xxl-12">
            <div class="card custom--card dashboard__card h-100">
                <div class="card-header d-flex flex-wrap align-items-center gap-2 justify-content-between">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.agent')
                        <span>@lang('Visitors')</span>
                    </h4>
                    <div class="d-flex align-items-center gap-2">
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
        <div class="col-xxl-7">
            <div class="card custom--card dashboard__card h-100">
                <div class="card-header">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.country')
                        <span>@lang('Top Visitor Countries')</span>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-wrapper-body">
                        <div id="topVisitorCountry" class="h-100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-5">
            <div class="card custom--card dashboard__card h-100">
                <div class="card-header">
                    <h4 class="card-header__title">
                        @include('Template::partials.icons.browser')
                        <span>@lang('Top Visitor OS')</span>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-wrapper-body">
                        <div id="topVisitorOs" class="h-100"></div>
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

        #avgChatDurationChart,
        #chatVolumeChart,
        #firstResponseChart,
        #missedChatChart {
            min-height: 320px;
        }

        .chart-fullscreen-fallback,
        .chart-fullscreen-active {
            position: fixed;
            inset: 0;
            z-index: 1060;
            width: 100vw;
            height: 100vh;
            background: #fff;
            overflow: hidden;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .chart-fullscreen-fallback .card-body,
        .chart-fullscreen-active .card-body {
            height: calc(100vh - 96px);
            width: 100%;
        }

        .chart-fullscreen-fallback .table-wrapper-body,
        .chart-fullscreen-active .table-wrapper-body,
        .chart-fullscreen-fallback .table-wrapper-body>div,
        .chart-fullscreen-active .table-wrapper-body>div {
            height: 100%;
            width: 100%;
        }

        .chart-fullscreen-fallback .card-header,
        .chart-fullscreen-active .card-header {
            width: 100%;
        }

        .daterangepicker {
            z-index: 1075;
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

            $('#chat-volume-date').on('date-filter:change', function(e, payload) {
                const date = payload?.value || '';
                loadChatVolume(date);
            });

            const visitorDate = $('#visitor-date').find('.date-range-value').val() || "";
            loadVisitorChat(visitorDate);

            const chatVolumeDate = $('#chat-volume-date').find('.date-range-value').val() || "";
            loadChatVolume(chatVolumeDate);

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

            function loadChatVolume(date) {
                $.ajax({
                    url: "{{ route('user.chat.volume.chart') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        date
                    },
                    success: function(response) {
                        const el = document.getElementById('chatVolumeChart');
                        if (el) {
                            const inst = echarts.getInstanceByDom(el);
                            if (inst) inst.dispose();
                        }

                        renderDotLineChart({
                            elementId: 'chatVolumeChart',
                            data: response.values || [],
                            colors: [baseColor],
                            xAxisData: response.labels || [],
                            unitLabel: "@lang('chats')",
                        });
                    }
                });
            }

            renderBarChart({
                elementId: "topVisitorCountry",
                data: JSON.parse(`@php echo json_encode($visitorCountry['values']); @endphp`) || [],
                colors: [baseColor],
                xAxisData: JSON.parse(`@php echo json_encode($visitorCountry['labels']); @endphp`) || [],
                unitLabel: "@lang('visitors')",
                sliceX: true,
                showTooltip: true
            });

            renderPieChart({
                elementId: "topVisitorOs",
                data: JSON.parse(`@php echo json_encode($visitorOs); @endphp`) || [],
                labelSuffix: "Visitors",
                showValueName: 'visitors'
            });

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

            const firstResponseDate = $('#first-response-date').find('.date-range-value').val() || "";
            loadFirstResponse(firstResponseDate);

            $('#first-response-date').on('date-filter:change', function(e, payload) {
                const date = payload?.value || '';
                loadFirstResponse(date);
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

            function setFirstResponseValues(shortestValues, averageValues, longestValues) {
                if (!shortestValues.length) {
                    $('#firstResponseShortest').text("--");
                    $('#firstResponseAverage').text("--");
                    $('#firstResponseLongest').text("--");
                    return;
                }

                const nonZeroShortest = shortestValues.filter((v) => Number(v) > 0);
                const nonZeroAverage = averageValues.filter((v) => Number(v) > 0);
                const nonZeroLongest = longestValues.filter((v) => Number(v) > 0);

                if (!nonZeroShortest.length || !nonZeroAverage.length || !nonZeroLongest.length) {
                    $('#firstResponseShortest').text("--");
                    $('#firstResponseAverage').text("--");
                    $('#firstResponseLongest').text("--");
                    return;
                }

                const shortest = Math.min(...nonZeroShortest);
                const longest = Math.max(...nonZeroLongest);
                const average = Math.round(
                    nonZeroAverage.reduce((sum, v) => sum + v, 0) / nonZeroAverage.length
                );

                $('#firstResponseShortest').text(formatShortTime(shortest));
                $('#firstResponseAverage').text(formatShortTime(average));
                $('#firstResponseLongest').text(formatShortTime(longest));
            }

            function loadFirstResponse(date) {
                $.ajax({
                    url: "{{ route('user.chat.first_response.chart') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        date
                    },
                    success: function(response) {
                        const chartElement = document.getElementById('firstResponseChart');
                        if (!chartElement) return;

                        const labels = response.labels || [];
                        const shortestSeries = response.shortest || [];
                        const averageSeries = response.average || [];
                        const longestSeries = response.longest || [];

                        setFirstResponseValues(shortestSeries, averageSeries, longestSeries);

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
                    }
                });
            }


        })(jQuery);
    </script>
@endpush
