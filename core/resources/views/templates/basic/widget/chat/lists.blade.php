<div class="chat-container">
    @if ($chats->count() > 0)
        <div class="chat-container__header">
            <h6 class="text-black fw-semibold mb-0">
                @lang('Recent Chats')
            </h6>
        </div>
        <div class="chat-container__body">
            @foreach ($chats as $chat)
                @php
                    $lastConversation = $chat->conversations[0] ?? null;
                    if (!$lastConversation) {
                        continue;
                    }
                @endphp
                <div class="chat-conversation-page" id="chat-conversation-page{{ $chat->id }}"
                    data-chat="{{ $chat->id }}" role="button" data-page="chats">
                    <div class="chat-conversation-content">
                        <div class="d-flex justify-content-between">
                            @if ($lastConversation?->send_by == 'system')
                                <div class="support-name">@lang('Customer Support')</div>
                            @else
                                <div class="support-name">{{ $lastConversation?->user?->fullname }}</div>
                            @endif
                            <div class="support-time">
                                {{ showDateTime($lastConversation?->created_at) }}
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <p class="support-message">{{ __($lastConversation->message ?? '') }}</p>
                            <div class="d-flex align-items-center justify-content-between g-2">
                                <span class="unseen-count {{ $chat->unseen_conversations_count ? '' : 'd-none' }}"
                                    data-count="{{ $chat->unseen_conversations_count }}">{{ $chat->unseen_conversations_count }}</span>

                                <button type="button" class="support-message-btn">></button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="chat-container__footer">
            <button class="chat-btn" type="button" id="new-conversatoin-btn" data-page="chats">
                @lang('New Conversation')
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.047 1.95267L6.93773 9.06198M2.18083 5.48979L13.2514 1.64897C13.9332 1.41244 14.5873 2.06652 14.3507 2.74828L10.5099 13.8189C10.2468 14.5773 9.1818 14.5981 8.88928 13.8505L7.13135 9.35804C7.04356 9.13366 6.86604 8.95615 6.64167 8.86835L2.14919 7.11042C1.40163 6.8179 1.42242 5.75291 2.18083 5.48979Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </div>
    @else
        <div class="chat-container-empty">
            <h6 class="chat-container-empty__title">@lang('No Chats Found')</h6>
            <button class="chat-btn" type="button" id="new-conversatoin-btn" data-page="chats">
                @lang('New Conversation')
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.047 1.95267L6.93773 9.06198M2.18083 5.48979L13.2514 1.64897C13.9332 1.41244 14.5873 2.06652 14.3507 2.74828L10.5099 13.8189C10.2468 14.5773 9.1818 14.5981 8.88928 13.8505L7.13135 9.35804C7.04356 9.13366 6.86604 8.95615 6.64167 8.86835L2.14919 7.11042C1.40163 6.8179 1.42242 5.75291 2.18083 5.48979Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </div>
    @endif
</div>
