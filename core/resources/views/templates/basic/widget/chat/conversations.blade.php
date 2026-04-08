<div class="chat-conversation-page" id="visitorChat{{ $chat->id }}" data-page="1">
    @foreach ($conversations as $conversation)
        @php
            $activity = $conversation->activity_info;
        @endphp
        @if ($conversation->user_id || $conversation->send_by == 'system')
            <div class="inbox-me admin">
                <div class="profile-message">
                    <div class="d-flex gap-2">
                        <figure class="avatar-profile">
                            <img width="50"
                                src="{{ $conversation->user?->image_link ?? asset('assets/images/avatar.png') }}"
                                alt="@lang('image')">
                        </figure>

                        <div class="profile-message-text">
                            <small class="admin__name">
                                {{ $conversation->user?->fullname ?? __('System Support') }}
                            </small>

                            @if ($conversation->image_link)
                                <div class="profile-message-image">
                                    <img src="{{ $conversation->image_link }}" alt="@lang('image')">
                                </div>
                            @endif
                            @if (($activity->type ?? '') == 'forward')
                                <ul class="d-grid gap-1">
                                    <li>
                                        <strong>@lang('Forwarded'):&nbsp;</strong>
                                        @lang('Conversation forwarded to')
                                        <span>{{ $activity->forward_to }}</span>
                                    </li>
                                </ul>
                            @endif

                            @if ($conversation->message)
                                <div>
                                    @php echo nl2br($conversation->message) @endphp
                                </div>
                            @endif

                            <span class="message-time">
                                {{ showDateTime($conversation->created_at) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="inbox-user visitor">
                <div class="profile-message">
                    <div class="d-flex justify-content-end gap-2">
                        <figure class="avatar-profile">
                            <img width="50" src="{{ asset('assets/images/avatar.png') }}" alt="@lang('image')">
                        </figure>

                        <div class="profile-message-text">

                            @if ($conversation->image_link)
                                <div class="profile-message-image">
                                    <img src="{{ $conversation->image_link }}" alt="@lang('image')">
                                </div>
                            @endif
                            @if ($conversation->message)
                                <div>
                                    @php echo nl2br($conversation->message) @endphp
                                </div>
                            @endif

                            @if (($activity->type ?? '') == 'new_conversation')
                                <p>@lang('Name'): {{ __($activity->name ?? '') }}</p>
                                <p>@lang('Email'): {{ __($activity->email ?? '') }}</p>
                            @endif

                            <span class="message-time">
                                {{ showDateTime($conversation->created_at) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @if ($chat->status == Status::NO)
        <p class="text-center mt-3">
            <small>@lang('Conversation ended on') {{ showDateTime($conversation->created_at) }}</small>
        </p>
    @endif


</div>

@if ($chat->status == Status::NO)
    <div class="new-conversatoin_bt">
        <button type="button" id="new-conversatoin-btn" data-page="home" class="new-conversatoin-btn">
            @lang('New Conversation')
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M14.047 1.95267L6.93773 9.06198M2.18083 5.48979L13.2514 1.64897C13.9332 1.41244 14.5873 2.06652 14.3507 2.74828L10.5099 13.8189C10.2468 14.5773 9.1818 14.5981 8.88928 13.8505L7.13135 9.35804C7.04356 9.13366 6.86604 8.95615 6.64167 8.86835L2.14919 7.11042C1.40163 6.8179 1.42242 5.75291 2.18083 5.48979Z"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
        </button>
    </div>
@else
    <div class="conversation-form">
        <form enctype="multipart/form-data" id="message-form" class="message-form">
            @csrf
            <textarea name="message" id="message" class="textarea-form" maxlength="1000" required
                placeholder="@lang('Write a message...')"></textarea>
            <div class="conversation-attachment">
                <label for="image" class="image-upload-input">
                    <svg width="16" height="18" viewBox="0 0 16 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M6.95547 1.31719C8.71172 -0.439062 11.5617 -0.439062 13.318 1.31719C15.0742 3.07344 15.0742 5.92344 13.318 7.67969L8.19297 12.8047C7.11797 13.8797 5.37734 13.8797 4.30234 12.8047C3.22734 11.7297 3.22734 9.98906 4.30234 8.91406L9.07734 4.14531C9.46797 3.75469 10.1023 3.75469 10.493 4.14531C10.8836 4.53594 10.8836 5.17031 10.493 5.56094L5.71797 10.3328C5.42422 10.6266 5.42422 11.1016 5.71797 11.3922C6.01172 11.6828 6.48672 11.6859 6.77734 11.3922L11.9023 6.26719C12.8773 5.29219 12.8773 3.70781 11.9023 2.73281C10.9273 1.75781 9.34297 1.75781 8.36797 2.73281L3.24297 7.85781C1.58359 9.51719 1.58359 12.2078 3.24297 13.8672C4.90234 15.5266 7.59297 15.5266 9.25234 13.8672L13.3211 9.80156C13.7117 9.41094 14.3461 9.41094 14.7367 9.80156C15.1273 10.1922 15.1273 10.8266 14.7367 11.2172L10.668 15.2797C8.22734 17.7203 4.27109 17.7203 1.83047 15.2797C-0.610156 12.8391 -0.610156 8.88281 1.83047 6.44219L6.95547 1.31719Z"
                            fill="black" />
                    </svg>
                </label>
                <div class="inbox-fill-upload-img">
                    <img src="" alt="">
                    <span class="inbox-fill-upload-close">
                        <svg width="10" height="10" viewBox="0 0 12 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.70859 0.296093C1.31797 -0.0945315 0.683594 -0.0945315 0.292969 0.296093C-0.0976562 0.686718 -0.0976562 1.32109 0.292969 1.71172L4.58672 6.00234L0.296093 10.2961C-0.0945315 10.6867 -0.0945315 11.3211 0.296093 11.7117C0.686718 12.1023 1.32109 12.1023 1.71172 11.7117L6.00234 7.41797L10.2961 11.7086C10.6867 12.0992 11.3211 12.0992 11.7117 11.7086C12.1023 11.318 12.1023 10.6836 11.7117 10.293L7.41797 6.00234L11.7086 1.70859C12.0992 1.31797 12.0992 0.683594 11.7086 0.292969C11.318 -0.0976562 10.6836 -0.0976562 10.293 0.292969L6.00234 4.58672L1.70859 0.296093Z"
                                fill="red"></path>
                        </svg>
                    </span>
                </div>

                <button type="button" id="emoji-btn">
                    😄
                </button>
                <input type="file" name="image" id="image" class="image" accept=".jpg,.jpeg,.png" hidden>
                <button class="message-submit-btn" id="message-submit-btn" type="submit">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M21.0703 2.92998L10.4063 13.5939M3.271 8.23566L19.8769 2.47443C20.8995 2.11964 21.8807 3.10076 21.5259 4.1234L15.7646 20.7293C15.37 21.8669 13.7725 21.8981 13.3337 20.7768L10.6968 14.038C10.5651 13.7015 10.2988 13.4352 9.96226 13.3035L3.22354 10.6666C2.10219 10.2278 2.13338 8.63034 3.271 8.23566Z"
                            stroke="#181609" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
            <div class="error-msg d-none text-dager"></div>
        </form>
    </div>
@endif
