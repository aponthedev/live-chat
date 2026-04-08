@extends('Template::layouts.master')
@section('content')
    <div class="table-inbox" id="active-visitor">
        <div class="card custom--card">
            <div class="card-header">
                <h2 class="card-header__title">
                    <i class="fa-solid fa-users"></i>
                    @lang('Active Visitor')
                </h2>
            </div>
            <div class="card-body p-0">
                <div class="table-inbox table-responsive">
                    <table class="table table__custom table-striped table-hover table--responsive--lg">
                        <thead>
                            <tr>
                                <th>@lang('Visitor')</th>
                                <th>@lang('IP')</th>
                                <th>@lang('Visited Page')</th>
                                <th>@lang('Referrer Page')</th>
                                <th>@lang('Browser')</th>
                                <th>@lang('OS')</th>
                                <th>@lang('Active Time')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activeVisitors as $visitor)
                                @include('Template::partials.visitor')
                            @endforeach
                            <tr class="empty {{ $activeVisitors->count() > 0 ? 'd-none' : '' }}">
                                <td class="text-center" colspan="100%">
                                    @include('Template::partials.empty', [
                                        'title' => 'No Active Visitor Found',
                                    ])
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="table-inbox mt-4" id="idle-visitor">

        <div class="card custom--card">
            <div class="card-header">
                <h2 class="card-header__title">
                    <i class="fa-solid fa-lightbulb"></i>
                    @lang('Idle Visitor')
                </h2>
            </div>
            <div class="card-body p-0">
                <div class="table-inbox table-responsive">
                    <table class="table table__custom table-striped table-hover table--responsive--lg">
                        <thead>
                            <tr>
                                <th>@lang('Visitor')</th>
                                <th>@lang('IP')</th>
                                <th>@lang('Visited Page')</th>
                                <th>@lang('Referrer Page')</th>
                                <th>@lang('Browser')</th>
                                <th>@lang('OS')</th>
                                <th>@lang('Active Time')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($idleVisitors as $visitor)
                                @include('Template::partials.visitor')
                            @endforeach
                            <tr class="empty {{ $idleVisitors->count() > 0 ? 'd-none' : '' }}">
                                <td class="text-center" colspan="100%">
                                    @include('Template::partials.empty', [
                                        'title' => 'No Idle Visitor Found',
                                    ])
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            'use strict';

            @if (gs('realtime_driver') == Status::PUSHER)
                pusherConnection(
                    'admin-chat-{{ auth()->user()->organization_id }}',
                    'PusherChatConversation',
                    messageReceived
                );
            @endif

            function formatTime(seconds) {
                const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
                const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
                const s = String(seconds % 60).padStart(2, '0');
                return `${h}:${m}:${s}`;
            }

            function updateVisitorStatus() {
                const now = Math.floor(Date.now() / 1000); // current time in seconds

                $('.visitor').each(function() {
                    const row = $(this);
                    const sessionStart = Number(row.data('session-started'));
                    const lastActivity = Number(row.data('last-activity')) || sessionStart;

                    if (!sessionStart) return;

                    // Update active time display
                    const diffSeconds = now - sessionStart;
                    row.find('.active-time').text(formatTime(diffSeconds));

                    const diffLastActivity = now - lastActivity;

                    // Status thresholds
                    const ACTIVE_LIMIT = 10 * 60; // 10 minutes
                    const IDLE_LIMIT = 30 * 60; // 30 minutes

                    // Move between Active and Idle tables
                    if (diffLastActivity <= ACTIVE_LIMIT) {
                        // Active: move to active table if not already there
                        if (row.closest('#idle-visitor').length) {
                            row.appendTo('#active-visitor tbody');
                            $('#active-visitor').find('.empty').addClass('d-none');
                        }
                    } else if (diffLastActivity > ACTIVE_LIMIT && diffLastActivity <= IDLE_LIMIT) {
                        // Idle: move to idle table if not already there
                        if (row.closest('#active-visitor').length) {
                            row.appendTo('#idle-visitor tbody');
                            $('#idle-visitor').find('.empty').addClass('d-none');
                        }
                    } else {
                        // Remove visitor: last activity > 30 min
                        row.remove();
                        if ($('#active-visitor tbody tr.visitor').length == 0) {
                            $('#active-visitor').find('.empty').removeClass('d-none');
                        }
                        if ($('#idle-visitor tbody tr.visitor').length == 0) {
                            $('#idle-visitor').find('.empty').removeClass('d-none');
                        }
                    }
                });
            }

            // Run every second
            setInterval(updateVisitorStatus, 1000);
            updateVisitorStatus();

            // Open visitor conversation when clicking a row (except referrer/visited cells)
            $(document).on('click', 'tr.visitor', function(e) {
                if ($(e.target).closest('td.referrer, td.visited').length) return;

                const route = $(this).data('route');
                if (!route) return;

                e.preventDefault();
                e.stopPropagation();
                window.location.href = route;
            });


            function messageReceived(response) {
                let data = response.message;
                let activity = data.chat?.activity_info || {};
                let visitor = data.chat?.visitor || {};
                if (!visitor.id || response.sender == 'admin') return;

                const visitorId = visitor.id;
                let chatContainer = $('.visitor' + visitorId);

                const now = Math.floor(Date.now() / 1000);

                // Always fallback to NOW
                const sessionStarted = visitor.session_started_at_number ?? now;
                const lastActivity = visitor.last_activity_at_number ?? now;

                if (chatContainer.length === 0) {
                    //  NEW VISITOR
                    const visitorRow = `
                        <tr class="visitor visitor${visitorId}"
                            data-session-started="${sessionStarted}"
                            data-last-activity="${lastActivity}"
                            data-id="${data.chat.id}"
                            data-route="{{ route('user.chat.conversation') }}?chat_id=${data.chat.id}"
                            >
                            <td data-label="@lang('Visitor')">
                                <a href="{{ route('user.chat.conversation') }}?chat_id=${data.chat.id}" class="customer-history visitor-country">
                                    <figure>
                                        <img src="${countryImage(visitor.country_code)}" alt="@lang('Image')" title="${visitor.country}" data-bs-toggle="tooltip">
                                    </figure>
                                    <span>${visitor.uid || 'N/A'}</span>
                                </a>
                            </td>
                            <td data-label="@lang('IP')">${visitor.ip || ''}</td>
                            <td data-label="@lang('Visited Page')" class="visited">${
                                (activity.visited_page_url ?? false)?
                                    `<a href="${activity.visited_page_url}" target="_blank">
                                                            <i class="las la-external-link-alt"></i>
                                                            ${activity.visited_page_title ?? activity.visited_page_url}
                                                        </a>`:
                                    `@lang('No page data')`

                                }
                            </td>
                            <td data-label="@lang('Referrer Page')" class="referrer">${
                                (activity.referer_page_url ?? false)?
                                `<a href="${activity.referer_page_url}" target="_blank">
                                                        <i class="las la-external-link-alt"></i>
                                                        ${activity.referer_page_title ?? activity.referer_page_url}
                                                    </a>`:
                                `@lang('No referrer')`
                            }</td>
                            <td data-label="@lang('Browser')">
                                <span>
                                    ${(visitor.browser ?? false)?
                                    `<i class="lab la-${visitor.browser.toLowerCase()}"></i>
                                                        ${visitor.browser}`:
                                    `@lang('No browser data')`
                            }
                            </span>
                            </td>
                            <td data-label="@lang('OS')">
                                <span>
                                    ${(visitor.os ?? false)?
                                    `<i class="lab la-${visitor.os.toLowerCase()}"></i>
                                                        ${visitor.os}`:
                                    `@lang('No OS data')`
                            }
                                    </span>
                            </td>
                            <td class="active-time" data-label="@lang('Active Time')">00:00:00</td>
                        </tr>
                    `;

                    const row = $(visitorRow);
                    $('#active-visitor tbody').prepend(row);
                    $('#active-visitor').find('.empty').addClass('d-none');

                    //  FORCE first tick immediately
                    updateSingleRowTimer(row, now);

                    window.enableTooltips();

                } else {
                    //  EXISTING VISITOR
                    chatContainer
                        .data('last-activity', now)
                        .attr('data-last-activity', now);

                    if (chatContainer.closest('#idle-visitor').length) {
                        chatContainer.appendTo('#active-visitor tbody');
                    }
                }
            }

            function updateSingleRowTimer(row, now) {
                const sessionStart = Number(row.data('session-started'));
                if (!sessionStart) return;

                const diffSeconds = now - sessionStart;
                row.find('.active-time').text(formatTime(diffSeconds));
            }

            function countryImage(countryCode) {
                if (countryCode) {
                    let code = countryCode.toLowerCase();
                    return "{{ asset('assets/images/country/') }}/" + code + ".svg";
                }
                return "{{ asset('assets/images/default.png') }}";
            }


        })(jQuery);
    </script>
@endpush
