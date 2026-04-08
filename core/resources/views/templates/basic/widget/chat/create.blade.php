<div class="chat__home">
    <p class="chat__home-info">@lang('Please fill out the form below to start chatting with the next available agent.')</p>
    <form action="" class="new-conversation-form" id="new-conversation-form">
        <input type="hidden" name="chat_id" id="chat-id" value="{{ $chatId ?? '' }}">
        <div class="form-group">
            <label for="chat-name">@lang('Name')</label>
            <input type="text" name="name" id="chat-name" value="{{ $chat->name ?? '' }}" class="form-control"
                maxlength="255" required>
        </div>
        <div class="form-group mt-2">
            <label for="chat-email">@lang('Email')</label>
            <input type="email" name="email" id="chat-email" value="{{ $chat->email ?? '' }}" maxlength="255"
                class="form-control" required>
        </div>
        <div class="error-msg d-none text-dager mt-1"></div>

        <div class="form-group mt-2">
            <button type="submit" id="new-conversation-submit" class="chat-btn">
                <span>@lang('Start Chat')</span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.047 1.95267L6.93773 9.06198M2.18083 5.48979L13.2514 1.64897C13.9332 1.41244 14.5873 2.06652 14.3507 2.74828L10.5099 13.8189C10.2468 14.5773 9.1818 14.5981 8.88928 13.8505L7.13135 9.35804C7.04356 9.13366 6.86604 8.95615 6.64167 8.86835L2.14919 7.11042C1.40163 6.8179 1.42242 5.75291 2.18083 5.48979Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </div>
    </form>
</div>

