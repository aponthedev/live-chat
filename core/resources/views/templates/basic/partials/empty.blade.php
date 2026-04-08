@props(['title' => 'No data found', 'subTitle' => false])
<div class="empty-message">
    <img class="empty-message-icon" src="{{ asset('assets/images/no-data.gif') }}" alt="@lang('image')">
    <div class="empty-message-content">
        <h6 class="empty-message-title">
            {{ __($title) }}
        </h6>
        @if ($subTitle)
            <p class="empty-message-subtitle mt-1">
                {{ __($subTitle) }}
            </p>
        @endif
    </div>
</div>
