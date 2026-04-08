<!doctype html>
<html lang="{{ config('app.locale') }}" itemscope itemtype="http://schema.org/WebPage">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{ gs()->siteName(__($pageTitle)) }}</title>
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/global/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/widget.css') }}?v={{ time() }}">
    @php
        $widgetStyle = $organization->widget_style ?? (object) [];
        $widgetBackgroundColor = $widgetStyle->background_color ?? '#6ec1f2';
        $widgetTextColor = $widgetStyle->text_color ?? '#181609';
    @endphp

    <style>
        :root {
            --base: {{ $widgetBackgroundColor }};
            --widget-text-color: {{ $widgetTextColor }};
        }

        .widget_we_are_here svg {
            color: var(--base);
        }
    </style>
</head>

<body class="vh-100" id="chat-widget-body">
    <div class="preloader-wrapper" id="preloader">
        <div class="preloader">
            <div class="wrapper">
                <div class="loader">
                    <div class="dot"></div>
                </div>
                <div class="loader">
                    <div class="dot"></div>
                </div>
                <div class="loader">
                    <div class="dot"></div>
                </div>
                <div class="loader">
                    <div class="dot"></div>
                </div>
                <div class="loader">
                    <div class="dot"></div>
                </div>
                <div class="loader">
                    <div class="dot"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="chat-widget-main">
        <div class="chat-widget-content">
            <div id="chat-widget-content-body">
                @include('Template::widget.home')
                @yield('content')
            </div>
            @if (($organization->pricingPlan?->remove_branding ?? false) != Status::YES)
                <div class="chat-footer">
                    <p class="widget-powered">
                        @lang('Powered by')
                        <a href="{{ route('home') }}" target="_blank">
                            <img src="{{ siteLogo('dark') }}" alt="@lang('logo')">
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>

    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/global/js/emoji/picker.js') }}"></script>

    @php
        $widgetStyleData = [
            'type' => $widgetStyle->type ?? Status::CIRCLE,
            'position' => $widgetStyle->position ?? Status::BOTTOM_RIGHT,
            'bar_text' => $widgetStyle->bar_text ?? '',
            'image' =>
                $widgetStyle->image ?? ''
                    ? getImage(getFilePath('widgetImage') . '/' . $widgetStyle->image, getFileSize('widgetImage'))
                    : '',
            'background_color' => $widgetBackgroundColor,
            'text_color' => $widgetTextColor,
        ];
    @endphp


    @if (gs('realtime_driver') == Status::PUSHER)
        @php
            $pusherConfig = gs('pusher_config');
        @endphp
        <script src="{{ asset('assets/global/js/pusher.min.js') }}"></script>
        <script>
            window.my_pusher = {
                'app_key': "{{ base64_encode($pusherConfig->pusher_app_key ?? '') }}",
                'app_cluster': "{{ base64_encode($pusherConfig->pusher_app_cluster ?? '') }}",
                'base_url': "{{ route('home') }}/api/chat",
                'csrf_token': "",
                'visitor_uid': "{{ $visitor->uid ?? '' }}"
            }
        </script>
        <script src="{{ asset('assets/global/js/pusher_broadcasting.js') }}"></script>
    @endif

    <script>
        (function($) {
            'use strict';

            $(document).ready(function() {

                const setUid = "{{ $setUid ?? false }}";
                let visitorUID = '{{ request()->visitorUID }}';
                let chatId = '{{ request()->chatId }}';
                let userActiveSession = "";
                let visitorConversationExist = false;
                let currentPage = 'home';
                let unseenMessageCount = '{{ $unseenMessageCount }}';
                let userActive = false;
                let isShowTypingText = "{{ gs('show_typing_text') }}";
                let avatar = "{{ asset('assets/images/avatar.png') }}";
                let backBtnHtml = `<svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.292969 5.29609C-0.0976562 5.68672 -0.0976562 6.32109 0.292969 6.71172L5.29297 11.7117C5.68359 12.1023 6.31797 12.1023 6.70859 11.7117C7.09922 11.3211 7.09922 10.6867 6.70859 10.2961L2.41484 6.00234L6.70547 1.70859C7.09609 1.31797 7.09609 0.683594 6.70547 0.292969C6.31484 -0.0976562 5.68047 -0.0976562 5.28984 0.292969L0.289844 5.29297L0.292969 5.29609Z" fill="white"/>
                                </svg>`;

                visitorUID = "{{ $visitor->uid ?? '' }}";

                //
                dataSentToWidgetLoadingSite({
                    type: 'VISITOR_UID',
                    id: "{{ $visitor->uid ?? '' }}",
                    sound_url: "{{ asset(getFilePath('notification')) }}/{{ gs('notification_sound') }}"
                });


                dataSentToWidgetLoadingSite({
                    type: 'WIDGET_STATUS',
                    status: "{{ $status }}",
                    status_type: "{{ $type }}",
                    message: "{{ $message }}",
                    agent_active: "{{ $activeAgentCount }}",
                    widget_color: "{{ $widgetBackgroundColor }}",
                    widget_style: JSON.parse(`<?php echo json_encode($widgetStyleData); ?>`)
                });

                if (unseenMessageCount > 0) {
                    dataSentToWidgetLoadingSite({
                        type: 'UPDATE_UNREAD_COUNT',
                        count: unseenMessageCount
                    });
                }

                // data receive from chat widget loaded domain/site
                window.addEventListener('message', (event) => {
                    const data = event.data;

                    if (!data || !data.type) return;

                    // chat window maximized
                    if (data.type === 'CHAT_WINDOW_MAXIMIZED') {

                        let requestData = {
                            url: "{{ route('api.chat.widget.visibility.store') }}",
                            method: 'POST',
                            body: {
                                visibility: 'Visitor maximized the chat window',
                                chat_id: chatId,
                                active_session: data.userActiveSession,
                            }
                        };
                        storeChatWidgetVisibility(requestData);
                    }

                    // chat window manimized
                    if (data.type === 'CHAT_WINDOW_MINIMIZED') {

                        let requestData = {
                            url: "{{ route('api.chat.widget.visibility.store') }}",
                            method: 'POST',
                            body: {
                                visibility: 'Visitor minimized the chat window',
                                chat_id: chatId,
                                active_session: data.userActiveSession,
                            }
                        };
                        storeChatWidgetVisibility(requestData);
                    }

                    // user visibility change
                    if (data.type === 'USER_VISIBILITY_CHANGE') {
                        userActive = data.user_active;
                    }


                    // navigate page
                    if (data && data.type == "HOST_PAGE_LOADED") {

                        let route = "{{ route('api.chat.navigate.store') }}";
                        userActiveSession = data.userActiveSession;

                        let requestData = {
                            url: route,
                            method: 'POST',
                            body: {
                                visited_page_url: data.url,
                                visited_page_title: data.title,
                                referer_page_url: data.referer,
                                active_session: data.userActiveSession,
                                chat_id: chatId
                            }
                        };

                        navigateStore(requestData);
                    }


                    // back function
                    if (data && data.type == "CHAT_BACK_CLICKED" && data?.backPage) {

                        if (data.backPage == 'home') {
                            homePage();
                        }

                        if (data.backPage == 'chats') {
                            chatListPage();
                        }
                    }

                });

                // data sent to widget loaded domain/site
                function dataSentToWidgetLoadingSite(data) {
                    window.parent.postMessage(data, '*');
                }




                // chat widget page functionality ----------------- ====
                const chatWidgetBody = $('#chat-widget-body');
                const chatWidgetContainer = chatWidgetBody.find('#chat-widget-content-body');

                chatWidgetBody.on('click', '#new-conversatoin-btn', async (e) => {
                    e.preventDefault();

                    let backPage = $(e.currentTarget).data('page') ?? 'home';

                    if (visitorConversationExist) {
                        loadChatConversationData(chatId, backPage);
                        return;
                    }

                    let data = {
                        url: "{{ route('api.chat.widget.conversation.create') }}",
                        method: 'POST'
                    }
                    $('#preloader').fadeIn(300);

                    let response = await serverRequest(data);

                    if (response?.status == 'success') {
                        let html = response.data.html;
                        chatWidgetContainer.html(html);

                        let headerBackButton = `
                            <div id="back-btn" style="padding-inline: 8px;" data-back-page="${backPage}">
                                <span  style="padding-inline: 8px;" >
                                    ${backBtnHtml}
                                    </span>
                                <span style="font-size: 14px; padding-top: 2px; font-family: 'Inter', sans-serif;"> Form </span>
                            </div>
                        `;

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: true,
                            title: headerBackButton
                        });
                        currentPage = 'conversation_create';
                    }
                    $('#preloader').delay(300).fadeOut(300);
                });

                chatWidgetBody.on('submit', '#new-conversation-form', async (e) => {
                    e.preventDefault();

                    let chatId = $(e.currentTarget).find('#chat-id').val();
                    let name = $(e.currentTarget).find('#chat-name').val();
                    let email = $(e.currentTarget).find('#chat-email').val();
                    let submitBtn = $(e.currentTarget).find('#new-conversation-submit');

                    submitBtn.prop('disabled', true);
                    chatWidgetContainer.find('.error-msg').html("").addClass('d-none');

                    let data = {
                        url: "{{ route('api.chat.widget.conversation.store') }}",
                        method: 'POST',
                        body: {
                            chat_id: chatId,
                            name: name,
                            email: email
                        }
                    }
                    $('#preloader').fadeIn(300);
                    let response = await serverRequest(data);

                    if (response?.status == 'success') {
                        let html = response.data.html;
                        chatWidgetContainer.html(html);

                        let headerBackButton = `
                            <div id="back-btn" style="padding-inline: 8px;" data-back-page="home">
                            <span  style="padding-inline: 8px;" >
                                    ${backBtnHtml}
                                    </span>
                                <span style="font-size: 14px; padding-top: 2px; font-family: 'Inter', sans-serif;"> Conversation </span>
                            </div>
                        `;

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: true,
                            title: headerBackButton
                        });

                        visitorConversationExist = true;
                        currentPage = 'conversation';

                        setTimeout(() => {
                            scrollConversationToBottom();
                        }, 0);

                    } else {
                        submitBtn.prop('disabled', false);

                        if (response?.status === "error" && response?.message?.error?.length > 0) {
                            let errorlist = "<ul>"; // your ul>

                            response.message.error.forEach(err => {
                                errorlist += `<li class="text-danger">${err}</li>`;
                            });
                            errorlist += "</ul>"

                            chatWidgetContainer.find('.error-msg').html(errorlist).removeClass(
                                'd-none');
                        }

                    }

                    $('#preloader').delay(300).fadeOut(300);
                });

                // image upload preview
                $(document).on('change', '.image', function(e) {

                    let file = e.target.files[0];
                    let container = $(this).closest('.message-form');
                    let previewBox = container.find('.inbox-fill-upload-img');
                    let imageUploadInput = container.find('.image-upload-input');
                    let previewImg = previewBox.find('img');
                    let errorBox = container.find('.error-msg');

                    errorBox.html('').addClass('d-none').addClass('text-danger');

                    if (file) {

                        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];

                        if (!allowedTypes.includes(file.type)) {
                            errorBox.html('Only JPG, JPEG, or PNG files are allowed.').removeClass(
                                'd-none');
                            $(this).val('');
                            previewImg.attr('src', '');
                            previewBox.removeClass('is-visible');
                            imageUploadInput.removeClass('d-none');
                            return;
                        }

                        // optional size validation (2MB)
                        if (file.size > 2 * 1024 * 1024) {
                            errorBox.html('Maximum allowed file size is 2MB.').removeClass('d-none');
                            $(this).val('');
                            previewImg.attr('src', '');
                            previewBox.removeClass('is-visible');
                            imageUploadInput.removeClass('d-none');
                            return;
                        }

                        let reader = new FileReader();

                        reader.onload = function(event) {
                            previewImg.attr('src', event.target.result);
                            previewBox.addClass('is-visible');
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
                    container.find('.inbox-fill-upload-img').removeClass('is-visible');
                    container.find('.image-upload-input').removeClass('d-none');

                });

                chatWidgetBody.on('submit', '#message-form', async (e) => {
                    e.preventDefault();

                    chatWidgetContainer.find('.error-msg').html("").addClass('d-none');

                    let messageInput = $(e.currentTarget).find('#message');
                    let imageInput = $(e.currentTarget).find('#image'); // file input
                    let message = messageInput.val();
                    let imageFile = imageInput[0].files[0]; // get actual file
                    let submitBtn = $(e.currentTarget).find('#message-submit-btn');

                    if (message === "" && !imageFile) {
                        messageInput.focus();
                        return;
                    }

                    submitBtn.prop('disabled', true);

                    // Build FormData for multipart/form-data
                    let formData = new FormData();
                    formData.append('chat_id', chatId);
                    formData.append('message', message);

                    if (imageFile) {
                        formData.append('image', imageFile); // single file
                    }

                    // Optional extra fields
                    formData.append('active_session', userActiveSession);
                    formData.append('current_chat_id', chatId);
                    formData.append('visitor_conversation_exits', visitorConversationExist);

                    let response = await serverRequestWithFileData(
                        "{{ route('api.chat.widget.conversation.message') }}",
                        formData
                    );

                    if (response?.status === 'success') {
                        messageInput.val("");
                        messageInput.blur();
                        imageInput.val(""); // reset file input
                        $(e.currentTarget).find('.inbox-fill-upload-img img').attr('src', '');
                        $(e.currentTarget).find('.inbox-fill-upload-img').removeClass('is-visible');
                        $(e.currentTarget).find('.image-upload-input').removeClass('d-none');
                        messageReceived(response.data);
                        submitBtn.prop('disabled', false);
                    } else {
                        submitBtn.prop('disabled', false);

                        let errorlist = "<ul>";
                        (response.message?.error || []).forEach(err => {
                            errorlist += `<li class="text-danger">${err}</li>`;
                        });
                        errorlist += "</ul>";

                        chatWidgetContainer.find('.error-msg').html(errorlist).removeClass(
                            'd-none');
                    }
                });




                chatWidgetBody.on('click', '.chat-conversation-page', async (e) => {
                    e.preventDefault();
                    let chatId = $(e.currentTarget).data('chat');
                    let backPage = $(e.currentTarget).data('page') ?? 'home';
                    if (visitorConversationExist) {
                        loadChatConversationData(chatId, backPage);
                        return;
                    }

                    let data = {
                        url: "{{ route('api.chat.widget.conversation.create') }}",
                        method: 'POST'
                    }
                    $('#preloader').fadeIn(300);

                    let response = await serverRequest(data);

                    if (response?.status == 'success') {
                        let html = response.data.html;
                        chatWidgetContainer.html(html);

                        let headerBackButton = `
                            <div class="d-flex align-items-center" id="back-btn" data-back-page="${backPage}">
                                <span  style="padding-inline: 8px;" >
                                    ${backBtnHtml}
                                    </span>
                                <span style="font-size: 14px; padding-top: 2px; font-family: 'Inter', sans-serif;"> Form </span>
                            </div>
                        `;

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: true,
                            title: headerBackButton
                        });
                        currentPage = 'conversation_create';
                    }
                    $('#preloader').delay(300).fadeOut(300);
                })


                chatWidgetBody.on('click', '#home-page-btn', async (e) => {
                    e.preventDefault();

                    if (currentPage == 'home') return;

                    homePage();
                })


                chatWidgetBody.on('click', '#chat-list-page-btn', async (e) => {
                    e.preventDefault();

                    if (currentPage == 'chats') return;

                    chatListPage();
                })

                // FOCUS
                chatWidgetBody.on('focus', '#message-form #message', function(e) {
                    let message = (isShowTypingText == "{{ Status::YES }}") ? $(this).val() : "";
                    messageTyping('typing', message);
                });

                // message keyup/typing
                chatWidgetBody.on('keyup', '#message-form #message', function(e) {
                    let message = $(this).val();
                    if (isShowTypingText == "{{ Status::YES }}") {
                        messageTyping('typing', message);
                    }
                });

                // Enter submits, Shift+Enter inserts newline
                chatWidgetBody.on('keydown', '#message-form #message', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
                        e.preventDefault();
                        $(this).closest('form').trigger('submit');
                    }
                });

                // FOCUS OUT
                chatWidgetBody.on('blur', '#message-form #message', function(e) {
                    messageTyping('typing_off');
                });

                // chat widget clickable functionality ------------- ==


                async function navigateStore(data) {
                    let response = await serverRequest(data);

                    let chat = response?.data?.chat;

                    if (chat?.id) {
                        chatId = chat.id;
                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_CHAT_ID',
                            id: chatId
                        });

                        if (chat?.name?.length > 0 && chat?.email?.length > 0) {
                            visitorConversationExist = true;
                        }
                    }
                }


                async function storeChatWidgetVisibility(data) {
                    let response = await serverRequest(data);
                }

                async function loadChatConversationData(chat_id, backPage = "") {
                    let data = {
                        url: "{{ route('api.chat.widget.conversations') }}",
                        method: 'GET',
                        body: {
                            chat_id
                        }
                    }

                    let response = await serverRequest(data);

                    if (response?.status == 'success') {
                        let html = response.data.html;
                        chatWidgetContainer.html(html);

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: false,
                            title: ""
                        });

                        let headerBackButton = `
                            <div class="d-flex align-items-center" id="back-btn" data-back-page="${backPage}">
                                <span  style="padding-inline: 8px;" >
                                    ${backBtnHtml}
                                    </span>
                                <span style="font-size: 14px; padding-top: 2px; font-family: 'Inter', sans-serif;"> Conversations </span>
                            </span>
                        `;

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: true,
                            title: headerBackButton
                        });

                        currentPage = 'conversation';

                        dataSentToWidgetLoadingSite({
                            type: 'STOP_TITLE_BLINKING',
                            isElement: true,
                            title: headerBackButton
                        });

                        setTimeout(() => {
                            scrollConversationToBottom();
                        }, 0);
                    }
                }

                async function homePage() {
                    let data = {
                        url: "{{ route('api.chat.widget.home') }}",
                        method: 'POST',
                        body: {
                            chat_id: chatId
                        }
                    }

                    $('#preloader').fadeIn(300);

                    let response = await serverRequest(data);
                    if (response?.status == 'success') {
                        let html = response.data.html;
                        chatWidgetContainer.html(html);

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: false,
                            title: ""
                        });

                        currentPage = 'home';
                    }
                    $('#preloader').delay(300).fadeOut(300);
                }

                async function chatListPage() {
                    let data = {
                        url: "{{ route('api.chat.widget.chats') }}",
                        method: 'GET'
                    }

                    $('#preloader').fadeIn(300);

                    let response = await serverRequest(data);

                    if (response?.status == 'success') {
                        let html = response.data.html;
                        chatWidgetContainer.html(html);

                        let headerBackButton = `
                            <div class="d-flex align-items-center" id="back-btn" data-back-page="home">
                                <span  style="padding-inline: 8px;" >
                                    ${backBtnHtml}
                                    </span>
                                <span style="font-size: 14px; padding-top: 2px; font-family: 'Inter', sans-serif;"> Chats </span>
                            </div>
                        `;

                        dataSentToWidgetLoadingSite({
                            type: 'UPDATE_HEADER_TITLE',
                            isElement: true,
                            title: headerBackButton
                        });

                        currentPage = 'chats';
                    }
                    $('#preloader').delay(300).fadeOut(300);
                }


                async function messageTyping(type, message = "") {
                    let data = {
                        url: "{{ route('api.chat.widget.conversation.typing') }}",
                        method: 'POST',
                        body: {
                            type,
                            message
                        }
                    }

                    let response = await serverRequest(data);
                }



                async function serverRequest(data = {}) {
                    if ("{{ $status }}" == "disabled") {
                        return;
                    }

                    try {
                        const method = (data.method || "GET").toUpperCase();
                        let url = data.url;

                        const options = {
                            method,
                            headers: {
                                "X-Visitor-UID": visitorUID,
                                "Accept": "application/json",
                            },
                        };
                        let bodyData = {
                            ...data.body,
                            active_session: userActiveSession,
                            current_chat_id: chatId,
                            visitor_conversation_exits: visitorConversationExist
                        }


                        if (method === "GET") {
                            const qs = new URLSearchParams(bodyData || {}).toString();
                            if (qs) url += (url.includes("?") ? "&" : "?") + qs;
                        } else {
                            options.headers["Content-Type"] = "application/json";
                            options.body = JSON.stringify(bodyData || {});
                        }

                        const response = await fetch(url, options);

                        if (!response.ok) {
                            const errorText = await response.text();
                            throw {
                                status: response.status,
                                message: errorText
                            };
                        }
                        return await response.json();
                    } catch (error) {

                    }
                }


                async function serverRequestWithFileData(url, formData) {

                    if ("{{ $status }}" == "disabled") {
                        return;
                    }

                    try {
                        const options = {
                            method: "POST",
                            headers: {
                                "X-Visitor-UID": visitorUID,
                                "Accept": "application/json",
                            },
                            body: formData,
                        };

                        const response = await fetch(url, options);

                        if (!response.ok) {
                            const errorText = await response.text();
                            throw {
                                status: response.status,
                                message: errorText
                            };
                        }

                        return await response.json();
                    } catch (error) {}
                }


                function showNewMessageNotification(message, send_by) {
                    dataSentToWidgetLoadingSite({
                        type: 'NEW_MESSAGE',
                        message,
                        send_by
                    });
                }



                // chat data rceive / socket data receice
                function messageReceived(response) {
                    let data = response.message;
                    let activity = data.activity_info || {};

                    let chatContainer = chatWidgetContainer.find('#visitorChat' + data.chat_id);

                    if ((response.sender == 'visitor' && response.visitorUID != visitorUID) || data
                        .show_to_visitor != "{{ Status::YES }}") return;

                    if (currentPage == "chats") {
                        let newChatId = data.chat_id;
                        let chatListContainer = chatWidgetContainer.find('#chat-conversation-page' + newChatId);
                        let unseenCount = chatListContainer.find('.unseen-count').data('count') + 1;
                        chatListContainer.find('.unseen-count').data('count', unseenCount);
                        chatListContainer.find('.unseen-count').text(unseenCount);
                        showNewMessageNotification(data.message, data.send_by);
                        return;
                    }

                    if (currentPage != 'conversation') {
                        showNewMessageNotification(data.message, data.send_by);
                        return;
                    }

                    if (currentPage != "chats" && currentPage != "conversation" || userActive == false) {
                        showNewMessageNotification(data.message, data.send_by);
                    }

                    let messageHtml = "";
                    const messageTime = getMessageTime(data);

                    // ADMIN MESSAGE
                    if (data.user_id > 0 || data.send_by == "system") {
                        messageHtml = `
                            <div class="inbox-me admin">
                                <div class="profile-message">
                                    <div class="d-flex gap-2">
                                        <figure class="avatar-profile">
                                            <img width="50" src="${data.user?.image_link ?? avatar }" alt="image">
                                        </figure>

                                        <div class="profile-message-text">
                                            <small class="admin__name">
                                                ${data.user?.fullname ?? 'System Support'}
                                            </small>
                            `;

                        if (activity.type == 'forward') {
                            messageHtml += `
                                    <ul class="d-grid gap-1">
                                        <li>
                                            <strong>Forwarded:&nbsp;</strong>
                                            Conversation forwarded to
                                            <span>${activity.forward_to ?? ''}</span>
                                        </li>
                                    </ul>
                                `;
                        }

                        if (data.image_link) {
                            messageHtml += `<div><img src="${data.image_link}" alt="image"></div>`;
                        }

                        if (data.message) {
                            messageHtml += `<div>${nl2brSafe(data.message)}</div>`;
                        }

                        messageHtml += `
                                        <span class="message-time">
                                            ${messageTime}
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
                        <div class="inbox-user visitor">
                            <div class="profile-message">
                                <div class="d-flex justify-content-end gap-2">
                                    <figure class="avatar-profile">
                                        <img width="50" src="${ avatar }" alt="@lang('avatar')">
                                    </figure>

                                    <div class="profile-message-text">
                        `;

                        if (data.image_link) {
                            messageHtml +=
                                `<div class="profile-message-image"><img src="${data.image_link}" alt="image"></div>`;
                        }

                        if (data.message) {
                            messageHtml += `<div>${nl2brSafe(data.message)}</div>`;
                        }

                        if (activity.type === 'page_visited') {
                            messageHtml += `
                                <p>
                                    <span>Visitor navigation to </span>
                                    <a href="${activity.visited_page_url ?? '#'}" target="_blank">
                                        ${activity.visited_page_title ?? ''}
                                    </a>
                                </p>
                            `;
                        } else if (activity.type == 'widget_visibility') {
                            messageHtml += `
                                <p>${activity.visibility ?? ''}</p>
                            `;
                        } else if (activity.type == 'new_conversation') {
                            messageHtml += `
                                <p>Name: ${activity?.name ?? ''}</p>
                                <p>Email: ${activity?.email ?? ''}</p>
                            `;
                        }

                        messageHtml += `
                                        <span class="message-time">
                                            ${messageTime}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                    }

                    chatContainer.append(messageHtml);
                    scrollConversationToBottom();
                }

                function showDateTime(date, format = 'Y-m-d h:i A') {
                    if (!date) return '-';

                    const d = parseDateTime(date);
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

                function parseDateTime(date) {
                    if (!date) return new Date(NaN);
                    if (date instanceof Date) return date;
                    if (typeof date === 'number') return new Date(date);
                    if (typeof date !== 'string') return new Date(NaN);

                    const direct = new Date(date);
                    if (!isNaN(direct.getTime())) return direct;

                    const match = date.match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})(?::(\d{2}))?$/);
                    if (!match) return new Date(NaN);

                    const [, year, month, day, hour, minute, second] = match;
                    return new Date(
                        Number(year),
                        Number(month) - 1,
                        Number(day),
                        Number(hour),
                        Number(minute),
                        Number(second || 0)
                    );
                }

                function getMessageTime(data) {
                    if (data?.created_at_formatted) return data.created_at_formatted;
                    return showDateTime(data?.created_at);
                }

                function scrollConversationToBottom() {
                    if (!chatWidgetContainer || !chatWidgetContainer.length) return;
                    const scrollEl = chatWidgetContainer.find('.chat-conversation-page, .chat-container__body')
                        .first();
                    if (!scrollEl.length) return;
                    scrollEl.scrollTop(scrollEl[0].scrollHeight);
                }


                function nl2brSafe(text) {
                    if (!text) return '';
                    const escaped = $('<div>').text(text).html(); // escape HTML
                    return escaped.replace(/\r?\n/g, '<br>');
                }

                // emoji js
                // emoji js
                const emojiBtn = chatWidgetBody.find('#emoji-btn');
                const messageTextarea = chatWidgetBody.find('#message');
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
                chatWidgetBody.on('click', '#emoji-btn', function(e) {
                    e.preventDefault();

                    // Check if element exists
                    if ($(this).length === 0) {
                        return;
                    }

                    if (isPickerVisible) {
                        $(picker).hide();
                        isPickerVisible = false;
                    } else {
                        // Position picker near the button
                        const rect = this.getBoundingClientRect();
                        $(picker).css({
                            'top': (rect.bottom + $(window).scrollTop() + 5 - 430) + 'px',
                            'right': 10 + 'px',
                            'display': 'block'
                        });
                        isPickerVisible = true;
                    }
                });

                // When emoji is selected
                $(picker).on('emoji-click', function(event) {
                    const emoji = event.originalEvent.detail.unicode;
                    const textarea = chatWidgetBody.find('#message')[0];

                    // Check if textarea exists
                    if (!textarea) {
                        console.error('Message textarea not found');
                        return;
                    }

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
                    $(textarea).focus();

                    // Close picker
                    $(picker).hide();
                    isPickerVisible = false;
                });

                // Close picker when clicking outside
                $(document).on('click', function(e) {
                    if (isPickerVisible &&
                        !$(picker).is(e.target) &&
                        $(picker).has(e.target).length === 0 &&
                        !$(e.target).is('#emoji-btn')) {
                        $(picker).hide();
                        isPickerVisible = false;
                    }
                });


                //
                @if (gs('realtime_driver') == Status::PUSHER)
                    pusherConnection(`chat-${visitorUID}`, 'PusherChatConversation', messageReceived);
                @endif
            });


            // remove loader
            $(window).on('load', function() {
                $('#preloader').delay(300).fadeOut(300);
            });

            $(document).on('click', '.widget-powered a', function(e) {
                e.preventDefault();
                window.top.open(this.href, '_blank');
            });

        })(jQuery);
    </script>

</body>

</html>
