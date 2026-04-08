@extends('Template::layouts.app')
@section('main')
    @include('Template::partials.dashboard_header')

    <div class="dashboard">
        @include('Template::partials.sidenav')

        <div class="dashboard__right">
            <div class="dashboard-body">
                @yield('content')
            </div>
        </div>
    </div>
@endsection

@push('script-lib')
    @if (gs('realtime_driver') == Status::PUSHER)
        @php
            $pusherConfig = gs('pusher_config');
        @endphp
        <script src="{{ asset('assets/global/js/pusher.min.js') }}"></script>
        <script>
            window.my_pusher = {
                'app_key': "{{ base64_encode($pusherConfig->pusher_app_key ?? '') }}",
                'app_cluster': "{{ base64_encode($pusherConfig->pusher_app_cluster ?? '') }}",
                'base_url': "{{ route('home') }}",
                'csrf_token': "{{ csrf_token() }}",
                'organization_id': "{{ auth()->user()->organization_id }}",
                'user_id': "{{ auth()->id() }}",
                'visitor_uid': "",
            }
        </script>
        <script src="{{ asset('assets/global/js/pusher_broadcasting.js') }}"></script>
    @endif

    <script>
        (function($) {
            "use strict";

            let userActive = true;
            let activeChatId = 0;

            let activeConversationIds = JSON.parse(`@php echo json_encode(array_values(getAllActiveChatIds())); @endphp`);

            @if (gs('realtime_driver') == Status::PUSHER)
                pusherConnection(
                    'admin-chat-{{ auth()->user()->organization_id }}',
                    'PusherChatConversation',
                    messageReceived
                );
            @endif


            window.addEventListener('activeConversationsUpdated', (e) => {
                let data = e.detail;
                activeConversationIds = data.activeConversations;
            });

            window.addEventListener('updateActiveChatId', (e) => {
                let data = e.detail;
                activeChatId = data.chat_id;
                if (activeChatId) {
                    removeIncomingChat(activeChatId);
                }
            });





            function updateIncomingChatLists(chat) {

                let html = `<ul class="sidebar-menu__list-inner" id="incoming-chat-list">`;
                let isExistListUl = $('#incomingChatList').find('#incoming-chat-list').length;
                let isExistIncomingChat = $('#incomingChatList').find('.incoming-chat' + chat.id).length;
                if (isExistIncomingChat) {
                    return;
                }
                if (isExistListUl) {
                    html = "";
                }
                html += `
                    <li class="incoming-chat${ chat.id } incoming-chat">
                        <a href="{{ route('user.chat.conversation') }}?chat_id=${chat.id}">
                            <span class="sites-location">
                                <figure>
                                    <img src="${countryImage(chat?.visitor?.country_code)}" alt="@lang('image')">
                                    <span class="bg--success"></span>
                                </figure>
                                ${chat?.name ? chat.name : chat?.visitor?.uid}
                            </span>
                        </a>
                    </li>
                `;
                if (!isExistListUl) {
                    html += "</ul>";
                }

                if (isExistListUl) {
                    $('#incomingChatList').find('#incoming-chat-list').append(html);
                } else {
                    $('#incomingChatList').html(html);
                }
                let count = parseInt($('#incomingChatCount').attr('data-count')) + 1;
                $('#incomingChatCount').attr('data-count', count);
                $('#incomingChatCount').text(count);
                evaluateIncomingAlertSound();
            }



            function messageReceived(response) {
                let message = response?.message;
                let chatId = message?.chat_id || 0;
                let activity = message.activity_info || {};

                if (activity?.type === 'forward' && activity?.user_id == "{{ auth()->id() }}") {
                    updateIncomingChatLists(message.chat);
                    startIncomingAlertSound();
                    return;
                }

                const isJoinedChat = activeConversationIds.some(id => id.toString() === chatId.toString());
                if (isJoinedChat) {
                    if (message?.send_by == "visitor" && (activeChatId != message.chat_id || userActive == false)) {
                        updateIncomingChatLists(message.chat);
                        startIncomingAlertSound();
                    }
                }

                if (message?.chat?.visitor && response.sender == "visitor") {
                    updateActiveMonitorUsers(message?.chat?.visitor, message?.chat);

                    if(message?.send_by == "visitor" && !activeConversationIds.includes(message.chat_id)) {
                        if(message?.chat?.join_status !=  "{{ Status::YES }}") {
                            startIncomingAlertSound();
                            updateIncomingChatLists(message.chat);
                        } else {
                            removeIncomingChat(message.chat_id);
                        }
                    }
                }

                if (response?.sender == "admin" && activity?.type == 'join') {
                    removeIncomingChat(message.chat_id);
                }

                if (activeChatId == message.chat_id && userActive == true) {
                    removeIncomingChat(message.chat_id);
                }
            }


            function removeIncomingChat(chatId) {
                let existIncomingChat = $('#incomingChatList').find('.incoming-chat' + chatId);
                if(existIncomingChat.length) {
                    existIncomingChat.remove();
                    let count = parseInt($('#incomingChatCount').attr('data-count')) - 1;
                    $('#incomingChatCount').attr('data-count', count);
                    $('#incomingChatCount').text(count);
                    evaluateIncomingAlertSound();
                }
            }

            function countryImage(countryCode) {
                if (countryCode) {
                    let code = countryCode.toLowerCase();
                    return "{{ asset('assets/images/country/') }}/" + code + ".svg";
                }
                return "{{ asset('assets/images/default.png') }}";
            }



            document.addEventListener("visibilitychange", function() {
                if (document.hidden) {
                    userActive = false;
                } else {
                    userActive = true;
                    if (activeChatId) {
                        removeIncomingChat(activeChatId);
                    }
                }
            });

            let audioUnlocked = false;
            let notificationSound;
            let incomingAlertPlaying = false;

            document.addEventListener('click', () => {
                if (!audioUnlocked) {
                    notificationSound = new Audio(
                        `{{ asset(getFilePath('notification')) }}/{{ gs('notification_sound') }}`);
                    notificationSound.volume = 0;
                    notificationSound.play().catch(() => {}); // unlock
                    audioUnlocked = true;
                }
            }, {
                once: true
            });

            function playSound() {
                if (!audioUnlocked) return;

                notificationSound.loop = false;
                notificationSound.currentTime = 0;
                notificationSound.volume = 1;
                notificationSound.play().catch(() => {});
            }

            function startIncomingAlertSound() {
                if (!audioUnlocked || incomingAlertPlaying) return;

                incomingAlertPlaying = true;
                notificationSound.loop = true;
                notificationSound.currentTime = 0;
                notificationSound.volume = 1;
                notificationSound.play().catch(() => {
                    incomingAlertPlaying = false;
                });
            }

            function stopIncomingAlertSound() {
                if (!audioUnlocked || !incomingAlertPlaying) return;

                incomingAlertPlaying = false;
                notificationSound.pause();
                notificationSound.currentTime = 0;
                notificationSound.loop = false;
            }

            function evaluateIncomingAlertSound() {
                const incomingCount = $('#incomingChatList').find('.incoming-chat').length;
                if (incomingCount > 0) {
                    startIncomingAlertSound();
                } else {
                    stopIncomingAlertSound();
                }
            }


            // live monitoring count update ---------------------
            let allActiveVisitors = JSON.parse(`@php echo json_encode(array_values($liveActiveVisitors)); @endphp`);


            function updateLiveMonitoringCount() {
                const now = Math.floor(Date.now() / 1000);
                const ACTIVE_LIMIT = 30 * 60;

                allActiveVisitors = allActiveVisitors.filter(visitor => {
                    const lastActivity = visitor.last_activity_at_number || visitor.session_started_at_number;

                    return (now - lastActivity) <= ACTIVE_LIMIT;
                });
                $('#liveMonitoringCount').text(allActiveVisitors.length);
            }

            function updateActiveMonitorUsers(visitor, chat = null) {

                const existingVisitor = allActiveVisitors.find(v => v.uid === visitor.uid);

                if (existingVisitor) {
                    existingVisitor.last_activity_at_number = visitor.last_activity_at_number;
                    existingVisitor.session_started_at_number = visitor.session_started_at_number;

                } else {
                    allActiveVisitors.push({
                        id: visitor.id,
                        uid: visitor.uid,
                        last_activity_at_number: visitor.last_activity_at_number,
                        session_started_at_number: visitor.session_started_at_number,
                    });
                    $('#liveMonitoringCount').text(allActiveVisitors.length);
                }
            }

            setInterval(updateLiveMonitoringCount, 1000);

        })(jQuery);
    </script>
@endpush
