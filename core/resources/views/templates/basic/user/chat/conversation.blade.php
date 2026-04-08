@extends('Template::layouts.master')
@section('content')
    <div class="chat-container">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h2 class="h5 mb-0">@lang('Active Chats')</h2>
            <div class="inbox-group-btns">
                <button class="conversation_slide-prev " type="button"><i class="fa-solid fa-chevron-left"></i>
                    @lang('Prev') </button>
                <button class="conversation_slide-next " type="button">@lang('Next')<i
                        class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="conversation_slide swiper">
            <div class="swiper-wrapper">
                @if (!blank($chats))
                    @foreach ($chats as $chat)
                        @php
                            $activeAgents = $chat->chatUsers()->active()->get();
                            $chatAgentsId = $activeAgents
                                ->flatMap(fn($chatUser) => [$chatUser->user_id, $chatUser->ref_user_id])
                                ->filter()
                                ->values()
                                ->unique()
                                ->toArray();
                            $emails =
                                $chat->visitor?->chats?->pluck('email')->filter()->unique()->values()->toArray() ?? [];
                        @endphp
                        <div class="swiper-slide" id="visitorChat{{ $chat->id }}" data-last-id=""
                            data-chat-id="{{ $chat->id }}">
                            <div class="inbox-content {{ $chat->id == request()->chat_id ? 'active' : '' }}">
                                <div class="inbox-header">
                                    <div class="customer-history visitor-country justify-content-start">
                                        <figure>
                                            <img src="{{ countryImage($chat->visitor?->country_code) }}"
                                                alt="@lang('image')">
                                        </figure>
                                        <span>{{ __($chat->name ?? $chat->visitor?->uid) }}</span>
                                    </div>
                                    <div class="inbox-header__right">
                                        <div class="ms-auto position-relative z-2 d-flex gap-1">
                                            <button class="inbox-arrow-btn chat-sidebar-toggle">
                                                <i class="fa-solid fa-angles-left"></i>
                                            </button>
                                            <button class="inbox-arrow-btn forward" data-chat="{{ $chat->id }}">
                                                <i class="fa-solid fa-share-from-square"></i>
                                            </button>
                                            <button type="button" class="inbox-arrow-btn close-conversation"
                                                data-chat="{{ $chat->id }}">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="inbox-main">
                                    <div class="inbox-main-content">
                                        <div class="inbox-body conversation-wraper">
                                            @foreach ($chat->conversations as $conversation)
                                                @php
                                                    $activity = $conversation->activity_info;
                                                @endphp

                                                @if ($conversation->user_id || $conversation->send_by == 'system')
                                                    <div class="inbox-me admin">
                                                        <div class="profile-message">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <figure class="avatar-profile">
                                                                    <img width="50"
                                                                        src="{{ getImage(getFilePath('userProfile') . '/' . $conversation->user?->image, avatar: true) }}"
                                                                        alt="@lang('image')">

                                                                </figure>
                                                                <div class="profile-message-text">
                                                                    <small
                                                                        class="admin__name">{{ $conversation->user?->fullname ?? __('System Support') }}</small>
                                                                    @if ($conversation->image_link)
                                                                        <div class="profile-message-image">
                                                                            <img src="{{ $conversation->image_link }}"
                                                                                alt="@lang('image')">
                                                                        </div>
                                                                    @endif
                                                                    @if ($conversation->message)
                                                                        <div>
                                                                            @php echo nl2br($conversation->message) @endphp
                                                                        </div>
                                                                    @endif
                                                                    @if (($activity->type ?? '') == 'forward')
                                                                        <ul class="d-grid gap-1">
                                                                            <li>
                                                                                <strong>@lang('Forwarded'):&nbsp;</strong>
                                                                                @lang('Conversation forwarded from')
                                                                            </li>
                                                                            <li>
                                                                                <strong>{{ $activity->forward_by }}:&nbsp;</strong>
                                                                                @lang('to')
                                                                                <span>{{ $activity->forward_to }}</span>
                                                                            </li>
                                                                            @if ($activity->note)
                                                                                <li class="d-flex flex-wrap gx-2">
                                                                                    <strong>@lang('Note'):
                                                                                        &nbsp;</strong>
                                                                                    <span>{{ __($activity->note) }}</span>
                                                                                </li>
                                                                            @endif
                                                                        </ul>
                                                                    @endif
                                                                    <span
                                                                        class="message-time">{{ showDateTime($conversation->created_at) }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="inbox-user visitor {{ $activity->type ?? '' }}">
                                                        <div class="profile-message">
                                                            <div class="d-flex gap-2">
                                                                <figure class="avatar-profile">
                                                                    <img width="50"
                                                                        src="{{ asset('assets/images/avatar.png') }}"
                                                                        alt="@lang('image')">
                                                                </figure>

                                                                <div class="profile-message-text">
                                                                    @if ($conversation->image_link)
                                                                        <img src="{{ $conversation->image_link }}"
                                                                            alt="@lang('image')">
                                                                    @endif
                                                                    @if ($conversation->message)
                                                                        @php echo nl2br($conversation->message) @endphp
                                                                    @endif
                                                                    @if (($activity->type ?? '') == 'page_visited')
                                                                        <p>
                                                                            <span>@lang('Visitor navigation to') </span>
                                                                            <a
                                                                                href="{{ $activity->visited_page_url ?? '' }}">{{ $activity->visited_page_title ?? '' }}</a>
                                                                        </p>
                                                                    @elseif (($activity->type ?? '') == 'widget_visibility')
                                                                        <p>
                                                                            {{ $activity->visibility ?? '' }}
                                                                        </p>
                                                                    @elseif (($activity->type ?? '') == 'new_conversation')
                                                                        <p>@lang('Name'):
                                                                            {{ __($activity->name ?? '') }}</p>
                                                                        <p>@lang('Email'):
                                                                            <a
                                                                                href="mailto:{{ $activity->email ?? '' }}">{{ $activity->email ?? '' }}</a>
                                                                        </p>
                                                                    @endif
                                                                    <span
                                                                        class="message-time">{{ showDateTime($conversation->created_at) }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="inbox-footer">
                                            <form enctype="multipart/form-data"
                                                class="message-form {{ in_array($user->id, $chatAgentsId) ? '' : 'd-none' }}">
                                                @csrf
                                                <input type="hidden" value="{{ $chat->id }}" name="chat_id">

                                                <div class="d-flex justify-content-center">
                                                    <textarea name="message" class="message active__message" required placeholder="@lang('Write a message...')"></textarea>
                                                    <div class="inbox-fill-icon">
                                                        <label for="image{{ $chat->id }}" class="image-upload-input">
                                                            <i class="fa-solid fa-paperclip"></i>
                                                            <input type="file" name="image"
                                                                id="image{{ $chat->id }}" class="image"
                                                                accept=".jpg,.jpeg,.png" hidden>
                                                        </label>
                                                        <div class="inbox-fill-upload-img">
                                                            <img src="" alt="">
                                                            <span class="inbox-fill-upload-close">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </span>
                                                        </div>

                                                        <div class="error-msg d-none text--danger"></div>
                                                        <button type="button" class="emoji-btn">
                                                            <i class="fa-regular fa-face-grin"></i>
                                                        </button>
                                                        <button type="button" class="ai-rewrite"
                                                            title="{{ __($organization->ai_credit == 0 ? 'You have no credit left' : '') }}"
                                                            data-chat="{{ $chat->id }}" @disabled($organization->ai_credit == 0)>
                                                            <span>
                                                                <span class="gemini-icon">
                                                                    @include('Template::partials.icons.gemini')
                                                                </span>
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <button class="message__send" type="submit">
                                                        <i class="fa-solid fa-paper-plane"></i>
                                                        @lang('Send')
                                                    </button>
                                                </div>
                                            </form>

                                            @if (!in_array($user->id, $chatAgentsId))
                                                <form enctype="multipart/form-data" class="join-form">
                                                    @csrf
                                                    <input type="hidden" value="{{ $chat->id }}" name="chat_id">
                                                    <div
                                                        class="join__form d-flex align-items-center justify-content-center gap-2">
                                                        @if (!$user->isAgent())
                                                            <select name="user_id" id="user_id{{ $chat->id }}"
                                                                class="select2 form-select form--select">
                                                                @foreach ($agents as $agent)
                                                                    <option value="{{ $agent->id }}"
                                                                        @selected($agent->id == $user->id)
                                                                        data-icon="{{ $agent->imageLink }}">
                                                                        {{ $agent->fullname }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        @endif

                                                        <div class="error-msg d-none text-dager"></div>

                                                        <button class="btn btn--base btn--sm">
                                                            <svg width="16" height="16" viewBox="0 0 16 16"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M3.02159 7.2885C3.02159 4.14661 5.56859 1.59961 8.71048 1.59961C11.8524 1.59961 14.3994 4.14661 14.3994 7.2885C14.3994 8.10629 14.2268 8.88378 13.9161 9.58655L14.4004 12.9768L11.495 12.2505C10.6719 12.7134 9.72203 12.9774 8.71048 12.9774M1.60004 10.8441C1.60004 11.3552 1.70788 11.8411 1.90204 12.2803L1.59937 14.3993L3.41509 13.9453C3.92947 14.2346 4.52309 14.3996 5.15526 14.3996C7.11875 14.3996 8.71048 12.8077 8.71048 10.8441C8.71048 8.88037 7.11875 7.2885 5.15526 7.2885C3.19176 7.2885 1.60004 8.88037 1.60004 10.8441Z"
                                                                    stroke="#181609" stroke-width="1.5"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                </path>
                                                            </svg>
                                                            @lang('Join')
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Sidebar -->
                                    <div class="inbox-sidebar chat-sidebar">
                                        <div class="inbox-sidebar__header">
                                            <div class="profile-id">
                                                <figure>
                                                    <img src="{{ countryImage($chat->visitor?->country_code) }}"
                                                        alt="@lang('image')">
                                                </figure>
                                                <span>{{ __($chat->visitor?->uid) }}</span>
                                            </div>
                                        </div>

                                        <div class="inbox-sidebar__body">
                                            <h5 class="sidebar-title">@lang('About')</h5>
                                            <ul class="profile-about">
                                                <li>
                                                    <span>
                                                        @include('Template::partials.icons.user_circle2')
                                                        @lang('Name')
                                                    </span>
                                                    <span
                                                        class="visitor-name">{{ __($chat->name ?? $chat->visitor?->uid) }}</span>
                                                </li>
                                                <li>
                                                    <span>
                                                        @include('Template::partials.icons.email')
                                                        @lang('Email')
                                                    </span>
                                                    <span class="visitor-emails">
                                                        @foreach ($emails as $email)
                                                            @continue(!$email)
                                                            <a href="mailto:{{ $email }}">{{ $email }}</a>
                                                            <a href="mailto:{{ $email }}">{{ $email }}</a>
                                                        @endforeach
                                                    </span>
                                                </li>
                                                <li>
                                                    <span>
                                                        @include('Template::partials.icons.location')
                                                        @lang('IP')
                                                    </span>
                                                    <span>{{ $chat->visitor?->visitor_ip }}</span>
                                                </li>
                                                <li>
                                                    <span>
                                                        @include('Template::partials.icons.country')
                                                        @lang('Country')
                                                    </span>
                                                    <span>{{ __($chat->visitor?->country ?: 'N/A') }}</span>
                                                </li>
                                                <li>
                                                    <span>
                                                        @include('Template::partials.icons.browser_outline')
                                                        @lang('Browser')
                                                    </span>
                                                    <span>
                                                        <i
                                                            class="lab la-{{ strtolower($chat->visitor->browser ?? '') }}"></i>
                                                        {{ __($chat->visitor?->browser) }}
                                                    </span>
                                                </li>
                                                <li>
                                                    <span>
                                                        @include('Template::partials.icons.os')
                                                        @lang('OS')
                                                    </span>
                                                    <span>
                                                        <i class="lab la-{{ strtolower($chat->visitor->os ?? '') }}"></i>
                                                        {{ __($chat->visitor?->os) }}
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>


        <div class="empty-active-chat {{ blank($chats) ? '' : 'd-none' }}">
            @include('Template::partials.empty', ['title' => 'Not active chat found'])
        </div>
    </div>

    {{-- forward modal --}}
    <div id="forwardModal" class="modal fade custom--modal" tabindex="-1" aria-labelledby="forwardModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        <i class="fa-solid fa-share-from-square"></i>
                        @lang('Forward Chat')
                    </h2>
                </div>
                <form class="forward-form">
                    @csrf
                    <input type="hidden" value="" name="chat_id" id="forward_chat_id">

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form--label"> @lang('Forward User')</label>
                            <select name="user_id" id="user_id" class="form-select form--select select2" required>
                                <option value="">@lang('Select One')</option>
                                @foreach ($agents as $agent)
                                    @continue($agent->id == $user->id)
                                    <option value="{{ $agent->id }}" data-icon="{{ $agent->imageLink }}">
                                        {{ $agent->fullname }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form--label">@lang('Note')</label>
                            <textarea name="note" id="note" class="form--control" maxlength="255"></textarea>
                        </div>
                        <div class="error-msg d-none text-dager"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--sm btn--white"
                            data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="btn btn--sm btn--base">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- chat remove confirmation modal --}}
    <div id="removeConfirmationModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation Alert!')</h5>
                </div>
                <div class="modal-body">
                    <p class="question">@lang('Are you sure you want to remove this chat?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--white btn--sm "
                        data-bs-dismiss="modal">@lang('No')</button>
                    <button type="submit" class="btn btn--base btn--sm" id="removeConfirm">@lang('Yes')</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script-lib')
    <script type="module" src="{{ asset('assets/global/js/emoji/picker.js') }}"></script>
@endpush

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

            const userId = "{{ $user->id }}";
            let aiCredit = "{{ $organization->ai_credit }}";
            let requestChatId = "{{ request()->chat_id }}";
            let activeConversations = JSON.parse(`@php echo json_encode(array_values(getAllActiveChatIds())); @endphp`);
            let avatar = "{{ asset('assets/images/avatar.png') }}";
            let isShowTypingText = "{{ gs('show_typing_text') }}";

            const chatMainContainer = $('.chat-container');

            window.dispatchEvent(new CustomEvent('updateActiveChatId', {
                detail: {
                    chat_id:"{{ request()->chat_id ?? 0 }}"
                }
            }));

            function scrollConversationToBottom(chatContainer) {
                const conversation = chatContainer.find('.conversation-wraper');
                if (!conversation.length) return;

                const el = conversation[0];
                const doScroll = () => {
                    el.scrollTop = el.scrollHeight;
                };

                requestAnimationFrame(doScroll);
                setTimeout(doScroll, 50);
            }

            function bindConversationImageScroll(chatContainer) {
                const conversation = chatContainer.find('.conversation-wraper');
                if (!conversation.length) return;

                conversation.find('img').each(function() {
                    if (this.complete) return;
                    $(this).one('load', function() {
                        scrollConversationToBottom(chatContainer);
                    });
                });
            }

            function initConversationScroll() {
                chatMainContainer.find('.swiper-slide').each(function() {
                    const container = $(this);
                    scrollConversationToBottom(container);
                    bindConversationImageScroll(container);
                });
            }

            function messageReceived(response) {
                let data = response.message;
                let activity = data.activity_info || {};
                let chatContainer = chatMainContainer.find('#visitorChat' + data.chat_id);

                if (!chatContainer.length) return;

                let lastConversationId = chatContainer.data('last-id');
                if (lastConversationId == data.id) return;

                if ((response.sender == 'admin' && (response.senderId == userId && activity?.user_type !=
                        'admin_as_agent'))) return;

                if (activity?.type == 'typeing_visibility') {
                    visitorTypingVisibility(data, activity, chatContainer);
                    return;
                }

                chatContainer.data('last-id', data.id);
                chatContainer.find('.typing-message').remove();

                let messageHtml = "";

                // ADMIN MESSAGE
                if (data.user_id > 0 || data.send_by == "system") {

                    messageHtml = `
                        <div class="inbox-me admin">
                            <div class="profile-message">
                                <div class="d-flex justify-content-end gap-2">

                                    <figure class="avatar-profile">
                                        <img width="50" src="${data.user?.image_link ?? avatar}" alt="@lang('image')">
                                    </figure>

                                    <div class="profile-message-text">
                                        <small class="admin__name">
                                            ${data.user?.fullname ? data.user.fullname : 'System Support'}
                                        </small>
                        `;

                    if (data.image_link) {
                        messageHtml +=
                            `<div class="profile-message-image"><img src="${data.image_link}" alt="@lang('image')"></div>`;
                    }

                    if (data.message) {
                        messageHtml += `<div>${nl2brSafe(data.message)}</div>`;
                    }

                    if (activity.type === 'forward') {
                        messageHtml += `
                                <ul class="d-grid gap-1">
                                    <li>
                                        <strong>@lang('Forwarded'):&nbsp;</strong>
                                        @lang('Conversation forwarded from')
                                    </li>
                                    <li>
                                        <strong>${activity.forward_by}:&nbsp;</strong>
                                        @lang('to')
                                        <span>${activity.forward_to}</span>
                                    </li>
                                    ${activity.note ? `
                                                                                                        <li class="d-flex flex-wrap gx-2">
                                                                                                            <strong>@lang('Note'): &nbsp;</strong>
                                                                                                            <span>${activity.note}</span>
                                                                                                        </li>
                                                                                                    ` : ""}
                                </ul>
                            `;
                    }

                    messageHtml += `
                                        <span class="message-time">
                                            ${showDateTime(data.created_at)}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                }

                // VISITOR MESSAGE
                else {

                    messageHtml = `
                        <div class="inbox-user visitor ${ activity?.type }">
                            <div class="profile-message">
                                <div class="d-flex gap-2">

                                    <figure class="avatar-profile">
                                        <img width="50" src="${ avatar }" alt="@lang('image')">
                                    </figure>

                                    <div class="profile-message-text">
                        `;

                    if (data.image_link) {
                        messageHtml += `<img src="${data.image_link}" alt="@lang('image')">`;
                    }

                    if (data.message) {
                        messageHtml += `${nl2brSafe(data.message)}`;
                    }

                    if (activity.type === 'page_visited') {
                        messageHtml += `
                                <p>
                                    <span>@lang('Visitor navigation to')</span>
                                    <a href="${activity.visited_page_url ?? '#'}" target="_blank">
                                        ${activity.visited_page_title ?? ''}
                                    </a>
                                </p>
                            `;
                    } else if (activity.type == 'widget_visibility') {
                        messageHtml += `<p>${activity.visibility ?? ''}</p>`;
                    } else if (activity.type == 'new_conversation') {
                        messageHtml += `
                                <p>@lang('Name'): ${activity?.name}</p>
                                <p>@lang('Email'): <a href="mailto:${activity?.email}">${activity?.email}</a></p>
                            `;
                    }

                    messageHtml += `
                            <span class="message-time">
                                ${showDateTime(data.created_at)}
                            </span>
                        </div>
                    </div>
                </div>
                </div>
                `;
                }

                const conversation = chatContainer.find('.conversation-wraper');
                conversation.append(messageHtml);
                scrollConversationToBottom(chatContainer);
                bindConversationImageScroll(chatContainer);
                refreshTooltip();

                if (activity.type == 'new_conversation') {
                    const sidebar = conversation.parents('.inbox-main').siblings('.inbox-sidebar');
                    sidebar.find('.visitor-emails').append(`
                        <a href="mailto:${activity?.email}">${activity?.email}</a>
                    `)
                    sidebar.find('.visitor-name').text(activity?.name)
                }
            }


            function visitorTypingVisibility(data, activity, chatContainer) {
                const conversation = chatContainer.find('.conversation-wraper');

                if (activity?.visibility == "typing") {
                    let message = "";
                    if (isShowTypingText = "{{ Status::YES }}") {
                        message = data?.message ?? "";
                    }
                    let textElement = conversation.find('.typing-message').find('.typing-message-text');
                    if (textElement.length > 0) {
                        textElement.text(message);
                        return;
                    }
                    let messageHtml = `
                        <div class="typing-message inbox-user visitor">
                            <div class="profile-message">
                                <div class="d-flex gap-2">
                                    <figure class="avatar-profile">
                                        <img width="50" src="${ avatar }" alt="@lang('image')">
                                    </figure>
                                    <div class="profile-message-text">
                                        <span class="typing-message-text">${message}</span>
                                        <div class="spinner">
                                            <div class="bounce1"></div>
                                            <div class="bounce2"></div>
                                            <div class="bounce3"></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    conversation.append(messageHtml);
                    scrollConversationToBottom(chatContainer);
                    bindConversationImageScroll(chatContainer);
                } else {
                    conversation.find('.typing-message').remove();
                }
            }


            function showDateTime(date, format = 'Y-m-d h:i A') {
                if (!date) return '-';

                const d = new Date(date);
                if (isNaN(d.getTime())) return '-';

                const pad = (n) => String(n).padStart(2, '0');

                const map = {
                    Y: d.getFullYear(),
                    m: pad(d.getMonth() + 1),
                    d: pad(d.getDate()),
                    H: pad(d.getHours()),
                    h: pad((d.getHours() % 12) || 12),
                    i: pad(d.getMinutes()),
                    s: pad(d.getSeconds()),
                    A: d.getHours() >= 12 ? 'PM' : 'AM',
                    a: d.getHours() >= 12 ? 'pm' : 'am',
                };

                return format.replace(/Y|m|d|H|h|i|s|A|a/g, (key) => map[key]);
            }

            function nl2brSafe(text) {
                if (!text) return '';
                const escaped = $('<div>').text(text).html(); // escape HTML
                return escaped.replace(/\r?\n/g, '<br>');
            }


            chatMainContainer.on('submit', '.join-form', function(e) {
                e.preventDefault();
                let button = $(this).find('button');
                let chatId = $(this).find('input[name="chat_id"]').val();

                button.prop('disabled', true);

                let form = this;

                $(form).find('.error-msg').html('').addClass('d-none');

                let formData = new FormData(form);

                $.ajax({
                    url: "{{ route('user.chat.conversation.join') }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success(response) {
                        button.prop('disabled', false);

                        if (response?.status === "error" && response?.message?.error?.length > 0) {
                            let errorlist = "<ul>"; // your ul>

                            response.message.error.forEach(err => {
                                errorlist += `<li class="text-danger">${err}</li>`;
                            });
                            errorlist += "</ul>"

                            $(form).find('.error-msg').html(errorlist).removeClass('d-none');
                            return;
                        }

                        $("#visitorChat" + chatId).find('.message-form').removeClass('d-none');
                        $(form).remove();

                        let exists = $(document).find(".incoming-chat" + chatId);
                        if (exists.length > 0) {
                            exists.remove();

                            let existsList = $(document).find(".incoming-chat");
                            if (existsList.length == 0) {
                                $(document).find("#incoming-chat-list").remove();
                            }
                            $('#incomingChatCount').text(existsList.length);
                            $('#incomingChatCount').attr('data-count', existsList.length);
                        }
                    },
                    error(xhr) {
                        button.prop('disabled', false);
                        console.error(xhr.responseText);
                    }
                });
            });


            chatMainContainer.on('submit', '.message-form', function(e) {
                e.preventDefault();
                let button = $(this).find('button');
                button.prop('disabled', true);
                let form = this;

                $(form).find('.error-msg').html('').addClass('d-none');

                let formData = new FormData(form);

                $.ajax({
                    url: "{{ route('user.chat.conversation.store') }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success(response) {
                        button.prop('disabled', false);

                        if (response?.status === "error" && response?.message?.error?.length > 0) {
                            let errorlist = "<ul>"; // your ul>

                            response.message.error.forEach(err => {
                                errorlist += `<li class="text-danger">${err}</li>`;
                            });
                            errorlist += "</ul>"

                            $(form).find('.error-msg').html(errorlist).removeClass('d-none');
                            return;
                        }


                        $(form).find('textarea').val('');
                        $(form).find('.image').val('');
                        $(form).find('.inbox-fill-upload-img img').attr('src', '');
                        $(form).find('.inbox-fill-upload-img').hide();
                        $(form).find('.image-upload-input').removeClass('d-none');


                        messageReceived(response.data)
                    },
                    error(xhr) {
                        button.prop('disabled', false);
                        console.error(xhr.responseText);
                    }
                });
            });

            // Enter submits, Shift+Enter inserts newline
            chatMainContainer.on('keydown', '.message-form textarea', function(e) {
                if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
                    e.preventDefault();
                    $(this).closest('form').trigger('submit');
                }
            });

            let removeChatId = null;
            let conversationSwiper = null;

            function applyConversationSwiperSizing() {
                if (!conversationSwiper) return;
                const slideCount = chatMainContainer.find('.conversation_slide .swiper-wrapper > .swiper-slide')
                    .length;
                const safeSlideCount = slideCount || 1;
                const width = window.innerWidth || document.documentElement.clientWidth || 0;

                let baseSlides = 1;
                if (width >= 1850) {
                    baseSlides = 3;
                } else if (width >= 1800) {
                    baseSlides = 2;
                } else if (width >= 768) {
                    baseSlides = 2;
                }

                conversationSwiper.params.slidesPerView = Math.min(safeSlideCount, baseSlides);
                conversationSwiper.params.allowTouchMove = slideCount > baseSlides;
                conversationSwiper.update();
            }

            function updateActiveChatEmptyState() {
                const slideCount = chatMainContainer.find('.conversation_slide .swiper-wrapper > .swiper-slide')
                    .length;
                const hasChats = slideCount > 0;
                const emptyState = $('.empty-active-chat');
                const conversationSlider = $('.conversation_slide');
                const sliderButtons = $('.inbox-group-btns');

                if (hasChats) {
                    emptyState.addClass('d-none');
                    conversationSlider.removeClass('d-none');
                    sliderButtons.removeClass('d-none');
                } else {
                    emptyState.removeClass('d-none');
                    conversationSlider.addClass('d-none');
                    sliderButtons.addClass('d-none');
                }
            }


            chatMainContainer.on('click', '.close-conversation', function(e) {
                e.preventDefault();
                removeChatId = $(this).data('chat');
                $('#removeConfirmationModal').modal('show');
            });

            $('#removeConfirm').on('click', function(e) {
                e.preventDefault();
                $('#removeConfirmationModal').modal('hide');
                let chatId = removeChatId;

                activeConversations = activeConversations.filter(id => id != chatId);

                window.dispatchEvent(new CustomEvent('activeConversationsUpdated', {
                    detail: {
                        activeConversations
                    }
                }));

                const removedSlideEl = document.getElementById('visitorChat' + chatId);
                const removedIndex = (conversationSwiper && removedSlideEl) ?
                    Array.from(conversationSwiper.slides).indexOf(removedSlideEl) :
                    null;

                chatMainContainer.find('#visitorChat' + chatId).remove();
                updateActiveChatEmptyState();

                if (conversationSwiper) {
                    requestAnimationFrame(() => {
                        conversationSwiper.update();
                        applyConversationSwiperSizing();
                        const totalSlides = conversationSwiper.slides.length;
                        if (totalSlides === 0) {
                            conversationSwiper.slideTo(0, 0);
                            updateActiveChatEmptyState();
                            return;
                        }

                        const safeIndex = (removedIndex === null || removedIndex < 0) ?
                            Math.min(conversationSwiper.activeIndex, totalSlides - 1) :
                            Math.min(removedIndex, totalSlides - 1);
                        conversationSwiper.slideTo(safeIndex, 0);
                        updateActiveChatEmptyState();
                    });
                }

                $.ajax({
                    url: '{{ route('user.chat.conversation.close') }}',
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        chat_id: chatId
                    },
                    success: function() {
                        $(this).prop('disabled', false);
                        if (activeConversations.length == 0) {
                            $('#activeChatList').remove();
                        } else {
                            $('#activeChatList').find('.active-chat' + chatId).remove();
                        }
                        $('#activeChatCount').data('count', activeConversations.length).text(
                            activeConversations.length);
                    },
                    error(xhr) {
                        $(this).prop('disabled', false);
                    }
                });
            });


            //
            $('.forward-form').on('submit', function(e) {
                e.preventDefault();
                let form = this;

                $(form).find('.error-msg').html('').addClass('d-none');
                $(form).find('button').prop('disabled', true);

                let formData = new FormData(form);

                $.ajax({
                    url: '{{ route('user.chat.conversation.forward') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $(form).find('button').prop('disabled', false);

                        if (response?.status === "error" && response?.message?.error?.length > 0) {
                            let errorlist = "<ul>"; // ul>

                            response.message.error.forEach(err => {
                                errorlist += `<li class="text-danger">${err}</li>`;
                            });
                            errorlist += "</ul>"

                            $(form).find('.error-msg').html(errorlist).removeClass('d-none');
                            return;
                        }
                        messageReceived(response.data)
                        forwardModal.modal('hide');
                    },
                    error(xhr) {
                        button.prop('disabled', false);
                        console.error(xhr.responseText);
                    }
                });

            });



            // emoji js
            let currentTextarea = null;
            let picker = null;
            let isPickerVisible = false;

            // Create emoji picker (hidden initially)
            picker = document.createElement('emoji-picker');
            $(picker).css({
                'position': 'absolute',
                'display': 'none',
                'z-index': '1000'
            });
            $('body').append(picker);

            // Toggle emoji picker when button clicked
            chatMainContainer.on('click', '.emoji-btn', function(e) {
                e.preventDefault();

                currentTextarea = $(this).closest('form').find('textarea');


                if (isPickerVisible) {
                    $(picker).hide();
                    isPickerVisible = false;
                } else {
                    // Position picker near the button
                    const rect = this.getBoundingClientRect();
                    $(picker).css({
                        'top': (rect.bottom + $(window).scrollTop() + 5 - 430) + 'px',
                        'left': rect.left + 'px',
                        'display': 'block'
                    });
                    isPickerVisible = true;
                }
            });

            // When emoji is selected
            $(picker).on('emoji-click', function(event) {
                const emoji = event.originalEvent.detail.unicode;
                const textarea = currentTextarea[0];

                // Get cursor position
                const startPos = textarea.selectionStart;
                const endPos = textarea.selectionEnd;
                const textBefore = textarea.value.substring(0, startPos);
                const textAfter = textarea.value.substring(endPos);

                // Insert emoji at cursor position
                textarea.value = textBefore + emoji + textAfter;

                // Set cursor position after the emoji
                const newCursorPos = startPos + emoji.length;
                textarea.setSelectionRange(newCursorPos, newCursorPos);

                // Focus textarea
                currentTextarea.focus();

                // Close picker
                $(picker).hide();
                isPickerVisible = false;
            });

            // Close picker when clicking outside
            $(document).on('click', function(e) {
                if (
                    isPickerVisible &&
                    !$(picker).is(e.target) &&
                    $(picker).has(e.target).length === 0 &&
                    !$(e.target).closest('.emoji-btn').length
                ) {
                    $(picker).hide();
                    isPickerVisible = false;
                }
            });


            let forwardModal = $('#forwardModal');
            $(document).on('click', '.forward', function() {
                let chatId = $(this).data('chat');

                forwardModal.modal('show');
                forwardModal.find('form')[0].reset();
                forwardModal.find('#forward_chat_id').val(chatId);
                $('#forwardModal').find('.error-msg').html('').addClass('d-none');

            });

            if ('{{ request()->chat_id }}' != '') {
                window.history.pushState({}, '', `{{ route('user.chat.conversation') }}`);
            }

            // update chat active
            $('.inbox-content').on('click', function() {
                let chatId = $(this).parent().data('chat-id');
                $('.inbox-content').removeClass('active');
                $(this).addClass('active');
                $('.active-chat').removeClass('active');
                $('.active-chat' + chatId).addClass('active');
                scrollConversationToBottom($(this).closest('.swiper-slide'));

                window.dispatchEvent(new CustomEvent('updateActiveChatId', {
                    detail: {
                        chat_id: chatId
                    }
                }));
            });

            // remove active state when clicking outside any chat item
            $(document).on('click', function(e) {
                const isChatItem = $(e.target).closest('.inbox-content, .active-chat').length > 0;
                if (!isChatItem) {
                    $('.inbox-content').removeClass('active');
                    $('.active-chat').removeClass('active');

                    window.dispatchEvent(new CustomEvent('updateActiveChatId', {
                        detail: {
                            chat_id: 0
                        }
                    }));
                }
            });


            // ai rewrite
            $('.ai-rewrite').on('click', function() {
                let chatId = $(this).data('chat');

                let messageInput = $('#visitorChat' + chatId).find('form .message');
                let message = messageInput.val();
                if (!message.length) {
                    messageInput.focus();
                    return;
                }
                $(this).find('.gemini-icon').addClass('animation');
                getAiMessage(chatId, message, 'rewrite');
            });


            function getAiMessage(chatId, message, mode) {
                let messageInput = $('#visitorChat' + chatId).find('form .message');
                $('.ai-rewrite').prop('disabled', true);
                messageInput.prop('disabled', true);

                $.ajax({
                    url: "{{ route('user.chat.ai.message') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        chat_id: chatId,
                        message,
                        mode
                    },
                    success(response) {
                        let data = response.data;
                        aiCredit = data.credit;
                        if (!data.status) {
                            notify('error', [data.message]);
                        } else if (data.message.length) {
                            messageInput.val(data.message);
                        }
                        if (aiCredit == 0) {
                            $('.ai-rewrite').prop('disabled', true);
                            $('.ai-rewrite').attr('title', "@lang('You have no credit left')");
                            refreshTooltip();
                        }
                    },
                    error(xhr) {
                        console.error(xhr.responseText);
                    },
                    complete() {
                        messageInput.prop('disabled', false);
                        $('.ai-rewrite').prop('disabled', false);
                    }
                });
            }

            function refreshTooltip() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                    '[title], [data-title], [data-bs-title]'))
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                });
            }

            // image upload preview
            $(document).on('change', '.image', function(e) {

                let file = e.target.files[0];
                let container = $(this).closest('.message-form');
                let previewBox = container.find('.inbox-fill-upload-img');
                let imageUploadInput = container.find('.image-upload-input');
                let previewImg = previewBox.find('img');

                if (file) {

                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        notify('error', 'Only JPG, JPEG, or PNG files are allowed.');
                        $(this).val('');
                        previewImg.attr('src', '');
                        previewBox.hide();
                        imageUploadInput.removeClass('d-none');
                        return;
                    }

                    // optional size validation (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        notify('error', 'Maximum allowed size is 2MB.');
                        $(this).val('');
                        previewImg.attr('src', '');
                        previewBox.hide();
                        imageUploadInput.removeClass('d-none');
                        return;
                    }

                    let reader = new FileReader();

                    reader.onload = function(event) {
                        previewImg.attr('src', event.target.result);
                        previewBox.show();
                        imageUploadInput.addClass('d-none');
                    };

                    reader.readAsDataURL(file);
                }

            });


            // Close preview
            $(document).on('click', '.inbox-fill-upload-close', function() {

                let container = $(this).closest('.message-form');

                container.find('.image').val('');
                container.find('.inbox-fill-upload-img img').attr('src', '');
                container.find('.inbox-fill-upload-img').hide();
                container.find('.image-upload-input').removeClass('d-none');

            });

            const conversationContainer = document.querySelector('.conversation_slide');
            const activeSlideEl = conversationContainer
                ?.querySelector('.swiper-slide .inbox-content.active')
                ?.closest('.swiper-slide');
            const slideEls = conversationContainer ?
                Array.from(conversationContainer.querySelectorAll('.swiper-wrapper > .swiper-slide')) : [];
            const activeSlideIndex = activeSlideEl ? slideEls.indexOf(activeSlideEl) : 0;

            function focusActiveConversation() {
                const currentActiveSlide = conversationContainer
                    ?.querySelector('.swiper-slide .inbox-content.active')
                    ?.closest('.swiper-slide');
                if (!currentActiveSlide) return;

                const messageBox = currentActiveSlide.querySelector('textarea.active__message');
                if (messageBox) {
                    messageBox.focus({
                        preventScroll: true
                    });
                    return;
                }

                const activeBox = currentActiveSlide.querySelector('.inbox-content');
                if (!activeBox) return;
                activeBox.setAttribute('tabindex', '-1');
                activeBox.focus({
                    preventScroll: true
                });
            }

            const slideCount = chatMainContainer.find('.conversation_slide .swiper-wrapper > .swiper-slide')
                .length;
            const safeSlideCount = slideCount || 1;

            conversationSwiper = new Swiper('.conversation_slide', {
                spaceBetween: 24,
                slidesPerView: Math.min(safeSlideCount, 3),
                allowTouchMove: safeSlideCount > 3,
                initialSlide: 0,
                navigation: {
                    nextEl: ".conversation_slide-next",
                    prevEl: ".conversation_slide-prev",
                },
                breakpoints: {
                    0: {
                        slidesPerView: Math.min(safeSlideCount, 1),
                        allowTouchMove: safeSlideCount > 1,
                    },
                    768: {
                        slidesPerView: Math.min(safeSlideCount, 2),
                        allowTouchMove: safeSlideCount > 2,
                    },
                    1800: {
                        slidesPerView: Math.min(safeSlideCount, 2),
                        allowTouchMove: safeSlideCount > 2,
                    },
                    1850: {
                        slidesPerView: Math.min(safeSlideCount, 3),
                        allowTouchMove: safeSlideCount > 3,
                    },
                },
            });

            updateActiveChatEmptyState();
            applyConversationSwiperSizing();

            if (activeSlideIndex > 0) {
                requestAnimationFrame(() => {
                    conversationSwiper.slideTo(activeSlideIndex, 600);
                });
            }

            setTimeout(initConversationScroll, 200);

        })(jQuery);
    </script>
@endpush
