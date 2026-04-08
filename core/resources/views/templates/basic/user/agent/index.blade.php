@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'agent';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">

            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-agent">
                    <div class="setting-agent__header">
                        <div class="setting-agent__header-left">
                            @include('Template::partials.agent_menu')

                            <form method="GET" class="dash-inbox-header__search">
                                <div class="input-group input--group">
                                    <input type="search" name="search" class="form-control form--control form--control-sm"
                                        placeholder="@lang('Search by email')" value="{{ request('search') }}">
                                    <button class="input-group-text" type="submit">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11.285 11.3604L13.6004 13.6004M12.8537 7.62706C12.8537 10.5137 10.5137 12.8537 7.62706 12.8537C4.74045 12.8537 2.40039 10.5137 2.40039 7.62706C2.40039 4.74045 4.74045 2.40039 7.62706 2.40039C10.5137 2.40039 12.8537 4.74045 12.8537 7.62706Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                        </svg>

                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="setting-agent__header-right">
                            @if ($agents->hasPages())
                                <div class="pagination__wrapper">
                                    <span class="text--black fs-14">
                                        @lang('Page') {{ $agents->currentPage() }} @lang('of')
                                        {{ $agents->lastPage() }}
                                    </span>
                                    {{ paginateLinks($agents) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="setting-agent table-inbox">
                        <div class="setting-agent__body table--responsive">
                            <table class="table table__custom table-striped table--responsive--lg">
                                <thead>
                                    <tr>
                                        <th>@lang('Agent')</th>
                                        <th>@lang('Email')</th>
                                        <th>@lang('Role')</th>
                                        <th>@lang('Joined Date')</th>
                                        <th>@lang('Availability')</th>
                                        <th>@lang('Status')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($agents as $agent)
                                        @php
                                            $agentIsActive = $agent->status == Status::USER_ACTIVE;
                                        @endphp
                                        <tr>
                                            <td data-label="@lang('Agent')">
                                                <div class="customer-history">
                                                    <figure>
                                                        <img src="{{ $agent->imageLink }}" alt="@lang('Image')">
                                                    </figure>
                                                    <span>{{ __($agent->fullname) }}</span>
                                                </div>
                                            </td>
                                            <td data-label="@lang('Email')">
                                                <span>{{ $agent->email }}</span>
                                            </td>
                                            <td data-label="@lang('Role')">
                                                @php
                                                    echo $agent->roleBadge;
                                                @endphp
                                            </td>
                                            <td data-label="@lang('Joined Date')">
                                                {{ showDateTime($agent->created_at, 'M d, Y') }}
                                                @lang('at')
                                                {{ showDateTime($agent->created_at, 'h:i a') }}
                                            </td>
                                            <td data-label="@lang('Availability')">
                                                @php
                                                    $onlineTitle = $agentIsActive
                                                        ? ''
                                                        : 'Online status is unavailable while the user account is disabled.';
                                                @endphp
                                                <div class="form--switch"
                                                    @if ($onlineTitle) title="{{ __($onlineTitle) }}" @endif>
                                                    <input class="form-check-input online-status" type="checkbox"
                                                        role="switch" id="onlines{{ $agent->id }}"
                                                        @checked($agentIsActive && $agent->online_status) data-id="{{ $agent->id }}"
                                                        data-name="{{ $agent->fullname }}"
                                                        data-email="{{ $agent->email }}"
                                                        data-image="{{ $agent->imageLink }}" @disabled(auth()->user()->role == Status::AGENT || auth()->id() == $agent->id || $agent->has_organizer || !$agentIsActive)
                                                        @if ($onlineTitle) title="{{ __($onlineTitle) }}" @endif>
                                                </div>
                                            </td>
                                            <td data-label="@lang('Status')">
                                                <label class="form--switch ms-auto">
                                                    <input class="form-check-input agent-status" type="checkbox"
                                                        role="switch" id="active{{ $agent->id }}"
                                                        @checked($agent->status) data-id="{{ $agent->id }}"
                                                        @disabled(auth()->user()->role == Status::AGENT || auth()->id() == $agent->id || $agent->has_organizer)>
                                                </label>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center border-0" colspan="100%">
                                                @include('Template::partials.empty', [
                                                    'title' => 'No Agent Found',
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
    </div>

    @include('templates.basic.partials.member_invite_modal')
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";

            function setTooltip(el, title) {
                if (!el || !window.bootstrap || !bootstrap.Tooltip) {
                    if (el) {
                        if (title) {
                            el.setAttribute('title', title);
                        } else {
                            el.removeAttribute('title');
                        }
                    }
                    return;
                }

                const instance = bootstrap.Tooltip.getInstance(el);
                if (instance) {
                    instance.dispose();
                }

                if (title) {
                    el.setAttribute('title', title);
                    new bootstrap.Tooltip(el);
                } else {
                    el.removeAttribute('title');
                }
            }

            const canManageAgents =
                {{ auth()->user()->role == Status::MANAGER || auth()->user()->role == Status::ORGANIZER ? 'true' : 'false' }};
            const agentSearchBase = "{{ route('user.agent.index') }}";

            function getActiveAgentList() {
                let list = document.getElementById('active-agent-list');
                if (list) return list;
                const container = document.getElementById('activeAgentList');
                if (!container) return null;
                list = document.createElement('ul');
                list.className = 'sidebar-menu__list-inner';
                list.id = 'active-agent-list';
                container.appendChild(list);
                return list;
            }

            function setActiveAgentCount(count) {
                const el = document.getElementById('activeAgentCount');
                if (el) el.textContent = count;
            }

            function updateActiveAgentCountFromList(list) {
                if (!list) return;
                const count = list.querySelectorAll('li[data-agent-id]').length;
                setActiveAgentCount(count);
            }

            function addActiveAgent(agent) {
                const list = getActiveAgentList();
                if (!list) return;
                if (list.querySelector('li[data-agent-id="' + agent.id + '"]')) return;

                const li = document.createElement('li');
                li.setAttribute('data-agent-id', agent.id);

                const a = document.createElement('a');
                if (canManageAgents) {
                    a.href = agentSearchBase + '?search=' + encodeURIComponent(agent.email);
                } else {
                    a.href = 'javascript:void(0)';
                }

                const span = document.createElement('span');
                span.className = 'sites-location';

                const figure = document.createElement('figure');
                const img = document.createElement('img');
                img.src = agent.image;
                img.alt = 'image';
                const indicator = document.createElement('span');
                indicator.className = 'bg--success';
                figure.appendChild(img);
                figure.appendChild(indicator);

                span.appendChild(figure);
                span.appendChild(document.createTextNode(' ' + agent.name));
                a.appendChild(span);
                li.appendChild(a);
                list.appendChild(li);

                updateActiveAgentCountFromList(list);
            }

            function removeActiveAgent(id) {
                const list = getActiveAgentList();
                if (!list) return;
                const li = list.querySelector('li[data-agent-id="' + id + '"]');
                if (li) li.remove();
                updateActiveAgentCountFromList(list);
            }

            $('.agent-status').on('change', function() {
                let id = $(this).data('id');
                let btn = $(this);
                $(this).prop('disabled', true);
                let statusElement = $(this).siblings('.form-check-label');
                $.ajax({
                    url: "{{ route('user.agent.status') }}",
                    type: 'POST',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {

                            let onlineToggle = $('#onlines' + id);
                            let onlineLabel = onlineToggle.siblings('.form-check-label');
                            let onlineWrapper = onlineToggle.closest('label');
                            let lockedTitle =
                                'Online status is unavailable while the user account is disabled.';
                            if (response.status == "{{ Status::DISABLE }}") {
                                onlineToggle.prop('checked', false).prop('disabled', true);
                                setTooltip(onlineToggle.get(0), lockedTitle);
                                setTooltip(onlineWrapper.get(0), lockedTitle);
                                removeActiveAgent(id);
                            } else {
                                onlineToggle.prop('disabled', false);
                                setTooltip(onlineToggle.get(0), '');
                                setTooltip(onlineWrapper.get(0), '');
                                if (onlineToggle.prop('checked')) {
                                    addActiveAgent({
                                        id: id,
                                        name: onlineToggle.data('name'),
                                        email: onlineToggle.data('email'),
                                        image: onlineToggle.data('image')
                                    });
                                } else {
                                    removeActiveAgent(id);
                                }
                            }
                            notify('success', response.message);
                        } else {
                            notify('error', response.message);
                            btn.prop('checked', !btn.prop('checked'));
                        }
                        btn.prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        notify('error', error);
                        btn.prop('disabled', false);
                    }
                });
            });


            $('.online-status').on('change', function() {
                let id = $(this).data('id');
                let btn = $(this);
                $(this).prop('disabled', true);
                let statusElement = $(this).siblings('.form-check-label');

                $.ajax({
                    url: "{{ route('user.agent.online.status') }}",
                    type: 'POST',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.online_status == "{{ Status::ENABLE }}") {
                                addActiveAgent({
                                    id: id,
                                    name: btn.data('name'),
                                    email: btn.data('email'),
                                    image: btn.data('image')
                                });
                            } else {
                                removeActiveAgent(id);
                            }
                            notify('success', response.message);
                        } else {
                            notify('error', response.message);
                            btn.prop('checked', !btn.prop('checked'));
                        }
                        btn.prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        notify('error', error);
                        btn.prop('disabled', false);
                    }
                });
            });

        })(jQuery);
    </script>
@endpush
