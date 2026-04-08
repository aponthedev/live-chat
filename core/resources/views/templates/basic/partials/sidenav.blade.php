@php
    $activeAgents = \App\Models\User::where('organization_id', organizationId())
        ->where('status', Status::USER_ACTIVE)
        ->where('online_status', Status::YES)
        ->get();

    $activeChats = \App\Models\Chat::with([
        'chatUsers',
        'conversations' => function ($query) {
            $query->orderBy('id')->get();
        },
        'visitor',
        'visitor.chats:visitor_id,email',
    ])
        ->where('organization_id', organizationId())
        ->whereIn('id', getAllActiveChatIds() ?: [])
        ->groupBy('visitor_id')
        ->get();

    $forwardChats = \App\Models\ForwardChat::inactive()
        ->where('user_id', auth()->id())
        ->with('chat', 'chat.visitor')
        ->orderBy('id', 'desc')
        ->get();

    $incomingChats = \App\Models\Chat::where('organization_id', organizationId())
        ->where('join_status', Status::INCOMING_CHAT)
        ->whereHas('visitor', function ($query) {
            $query->where('last_activity_at', '>', now()->subMinutes(30));
        })
        ->groupBy('visitor_id')
        ->orderBy('id', 'desc')
        ->get();
@endphp

<div class="sidebar-menu flex-between">
    <span class="sidebar-menu__close d-lg-none d-block"><i class="fas fa-times"></i></span>
    <div class="sidebar-menu__inner">
        {{-- LEFT SIDE --}}
        <div class="sidebar-menu__left">

            <div class="sidebar-menu__left-header">

                <ul class="sidebar-analytics">
                    <li>
                        <a href="{{ route('user.chat.live') }}" class="{{ menuActive('user.chat.live') }}">
                            <span class="position-relative">
                                <span class="liveMonitoringCount"
                                    id="liveMonitoringCount">{{ count($liveActiveVisitors) }}</span>
                                @include('Template::partials.icons.monitoring')
                            </span>
                            @lang('Monitoring')
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.chat.conversation') }}"
                            class="{{ menuActive('user.chat.conversation') }}">
                            @include('Template::partials.icons.conversations')
                            @lang('Active Chats')
                        </a>
                    </li>
                </ul>

                <div class="sidebar-menu__list">

                    {{-- ACTIVE CHATS --}}
                    <div class="sidebar-menu__list-item">
                        <button class="sidebar-menu__list-btn dropdown-toggle" type="button" data-bs-toggle="collapse"
                            data-bs-target="#activeChatList">
                            <span>
                                @lang('Active Chats')
                                (<span id="activeChatCount"
                                    data-count="{{ $activeChats->count() }}">{{ $activeChats->count() }}</span>)
                            </span>
                        </button>

                        <div class="collapse show" id="activeChatList">

                            @if (!blank($activeChats))
                                <ul class="sidebar-menu__list-inner" id="active-chat-list">

                                    @foreach ($activeChats as $activeChat)
                                        <li>
                                            <a href="{{ route('user.chat.conversation') }}?chat_id={{ $activeChat->id }}"
                                                class="{{ $activeChat->id == request()->chat_id ? 'active' : '' }} active-chat active-chat{{ $activeChat->id }}">

                                                <span class="sites-location">
                                                    <figure>
                                                        <img
                                                            src="{{ countryImage($activeChat->visitor?->country_code) }}">
                                                        <span class="bg--success"></span>
                                                    </figure>

                                                    {{ $activeChat->visitor?->name ?: $activeChat->visitor?->uid }}
                                                </span>

                                            </a>
                                        </li>
                                    @endforeach

                                </ul>
                            @endif

                        </div>
                    </div>


                    {{-- INCOMING CHATS --}}
                    <div class="sidebar-menu__list-item">

                        <button class="sidebar-menu__list-btn dropdown-toggle" type="button" data-bs-toggle="collapse"
                            data-bs-target="#incomingChatList">

                            <span>
                                @lang('Incoming Chats')
                                (<span id="incomingChatCount"
                                    data-count="{{ $forwardChats->count() + $incomingChats->count() }}">
                                    {{ $forwardChats->count() + $incomingChats->count() }}
                                </span>)
                            </span>

                        </button>

                        <div class="collapse show" id="incomingChatList">

                            @if (!blank($forwardChats))
                                <ul class="sidebar-menu__list-inner" id="incoming-chat-list">

                                    @foreach ($forwardChats as $forwardChat)
                                        <li class="incoming-chat{{ $forwardChat->chat_id }} incoming-chat">

                                            <a
                                                href="{{ route('user.chat.conversation') }}?chat_id={{ $forwardChat->chat_id }}">

                                                <span class="sites-location">

                                                    <figure>
                                                        <img
                                                            src="{{ countryImage($forwardChat->chat?->visitor?->country_code) }}">
                                                        <span class="bg--success"></span>
                                                    </figure>

                                                    {{ $forwardChat->chat?->visitor?->name ?: $forwardChat->chat?->visitor?->uid }}

                                                </span>

                                            </a>

                                        </li>
                                    @endforeach

                                </ul>
                            @endif


                            @if (!blank($incomingChats))

                                @if (blank($forwardChats))
                                    <ul class="sidebar-menu__list-inner" id="incoming-chat-list">
                                @endif

                                @foreach ($incomingChats as $incomingChat)
                                    <li class="incoming-chat{{ $incomingChat->id }} incoming-chat">

                                        <a
                                            href="{{ route('user.chat.conversation') }}?chat_id={{ $incomingChat->id }}">

                                            <span class="sites-location">

                                                <figure>
                                                    <img
                                                        src="{{ countryImage($incomingChat->visitor?->country_code) }}">
                                                    <span class="bg--success"></span>
                                                </figure>

                                                {{ $incomingChat->visitor?->name ?: $incomingChat->visitor?->uid }}

                                            </span>

                                        </a>

                                    </li>
                                @endforeach

                                @if (blank($forwardChats))
                                    </ul>
                                @endif

                            @endif

                        </div>
                    </div>


                    {{-- ACTIVE AGENTS --}}
                    <div class="sidebar-menu__list-item">

                        <button class="sidebar-menu__list-btn dropdown-toggle" type="button" data-bs-toggle="collapse"
                            data-bs-target="#activeAgentList">

                            <span>
                                @lang('Active Agents')
                                (<span id="activeAgentCount">{{ $activeAgents->count() }}</span>)
                            </span>

                        </button>

                        <div class="collapse show" id="activeAgentList">

                            @if (!blank($activeAgents))
                                <ul class="sidebar-menu__list-inner" id="active-agent-list">

                                    @foreach ($activeAgents as $activeAgent)
                                        <li data-agent-id="{{ $activeAgent->id }}">

                                            <a
                                                @role('manager|organizer')
                                                href="{{ route('user.agent.index') }}?search={{ $activeAgent->email }}"
                                                @else
                                                href="javascript:void(0)"
                                                @endrole>

                                                <span class="sites-location">

                                                    <figure>
                                                        <img src="{{ $activeAgent->imageLink }}">
                                                        <span class="bg--success"></span>
                                                    </figure>

                                                    {{ $activeAgent->fullname }}

                                                </span>

                                            </a>

                                        </li>
                                    @endforeach

                                </ul>
                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- LEFT FOOTER --}}
            <div class="sidebar-menu__left-footer">
                <div class="user-status  user-status-btn {{ auth()->user()->online_status ? 'online' : 'offline' }}"
                    data-user-id="{{ auth()->id() }}" data-name="{{ auth()->user()->fullname }}"
                    data-email="{{ auth()->user()->email }}" data-image="{{ auth()->user()->imageLink }}">
                    <div class="user-status__thumb">
                        <img src="{{ auth()->user()->imageLink }}" alt="@lang('image')">
                        <span id="userStatusIndicator" class="user-status__indicator"></span>
                    </div>
                    <div class="user-status__content">
                        <div class="user-status__content-left">
                            <p class="user-status__username">{{ auth()->user()->fullname }}</p>
                            @php
                                echo auth()->user()->roleBadge;
                            @endphp
                        </div>
                        <div class="user-status__content-right">
                            <div class="form--switch">
                                <input id="userOnlineToggle" class="form-check-input" type="checkbox" role="switch"
                                    @checked(auth()->user()->online_status) data-url="{{ route('user.status.change') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="sidebar-menu__right">

            <ul>

                <li>
                    <a href="{{ route('user.home') }}" class="{{ menuActive('user.home') }}">
                        @include('templates.basic.partials.icons.home')
                        <span>@lang('Home')</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.chat.list') }}" class="{{ menuActive('user.chat.list') }}">
                        @include('templates.basic.partials.icons.conversations')
                        <span>@lang('Inbox')</span>
                    </a>
                </li>

                @role('manager|organizer')
                    <li>
                        <a href="{{ route('user.analytics') }}" class="{{ menuActive('user.analytics') }}">
                            @include('Template::partials.icons.analytics')
                            <span>@lang('Analytics')</span>
                        </a>
                    </li>
                @endrole
                <li>
                    <a href="{{ auth()->user()->isAgent() ? route('user.profile.setting') : route('user.organization.setting') }}"
                        class="{{ menuActive([
                            'user.organization.setting',
                            'user.widget.setting',
                            'user.agent.setting',
                            'user.profile.setting',
                            'user.change.password',
                            'user.twofactor',
                        ]) }}">

                        @include('Template::partials.icons.setting')
                        <span>@lang('Setting')</span>

                    </a>
                </li>

            </ul>

        </div>
    </div>
</div>

@push('script')
    <script>
        (function($) {
            "use strict";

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

            $(document).on('change', '#userOnlineToggle', function() {
                const toggle = $(this);
                const btn = toggle.closest('.user-status-btn');
                toggle.prop('disabled', true);

                $.ajax({
                    url: toggle.data('url'),
                    type: 'GET',
                    success: function(response) {
                        if (response?.success) {
                            const isOnline = response.online_status == "{{ Status::ENABLE }}";
                            const indicator = $('#userStatusIndicator');
                            const text = $('#userStatusText');

                            if (isOnline) {
                                toggle.prop('checked', true);
                                indicator.removeClass('bg--danger').addClass('bg--success');
                                addActiveAgent({
                                    id: btn.data('user-id'),
                                    name: btn.data('name'),
                                    email: btn.data('email'),
                                    image: btn.data('image')
                                });
                            } else {
                                toggle.prop('checked', false);
                                indicator.removeClass('bg--success').addClass('bg--danger');
                                removeActiveAgent(btn.data('user-id'));
                            }
                            notify('success', response.message);
                        } else {
                            notify('error', response?.message || 'Unable to update status');
                            toggle.prop('checked', !toggle.prop('checked'));
                        }
                        toggle.prop('disabled', false);
                    },
                    error: function() {
                        notify('error', 'Unable to update status');
                        toggle.prop('checked', !toggle.prop('checked'));
                        toggle.prop('disabled', false);
                    }
                });
            });
        })(jQuery);
    </script>
@endpush
