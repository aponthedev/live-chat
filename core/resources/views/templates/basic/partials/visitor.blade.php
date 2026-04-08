@php
    $activity = $visitor->chats[0]->activity_info ?? null;
@endphp

<tr class="visitor visitor{{ $visitor->id }}" data-session-started="{{ strtotime($visitor->session_started_at) }}"
    data-last-activity="{{ strtotime($visitor->last_activity_at) }}" data-id="{{ $visitor->chats[0]->id }}"
    data-route="{{ route('user.chat.conversation') }}?chat_id={{ $visitor->chats[0]->id }}">
    <td data-label="@lang('Visitor')">
        <a href="{{ route('user.chat.conversation') }}?chat_id={{ $visitor->chats[0]->id }}"
            class="customer-history visitor-country">
            <figure>
                <img src="{{ countryImage($visitor->country_code) }}" alt="@lang('Image')" data-bs-toggle="tooltip"
                    title="{{ __($visitor->country) }}">
            </figure>
            <span>{{ __($visitor->chats[0]?->name ?? $visitor->uid) }}</span>
        </a>
    </td>
    <td data-label="@lang('IP')">{{ $visitor->visitor_ip }}</td>
    <td data-label="@lang('Visited Page')" class="visited">
        @if ($activity->visited_page_url ?? false)
            <a href="{{ $activity->visited_page_url }}" target="_blank">
                <i class="las la-external-link-alt"></i>
                {{ Str::limit($activity->visited_page_title ?? $activity->visited_page_url, 40) }}
            </a>
        @else
            @lang('No page data')
        @endif
    </td>
    <td data-label="@lang('Referrer Page')" class="referrer">
        @if ($activity->referer_page_url ?? false)
            <a href="{{ $activity->referer_page_url }}" target="_blank">
                <i class="las la-external-link-alt"></i>
                {{ Str::limit($activity->referer_page_title ?? $activity->referer_page_url, 40) }}
            </a>
        @else
            @lang('No page data')
        @endif
    </td>
    <td data-label="@lang('Browser')">
        <span>
            @if ($visitor->browser ?? false)
                <i class="lab la-{{ strtolower($visitor->browser) }}"></i>
                {{ __($visitor->browser) }}
            @else
                @lang('No browser data')
            @endif
        </span>
    </td>
    <td data-label="@lang('OS')">
        <span>
            @if ($visitor->os ?? false)
                <i class="lab la-{{ strtolower($visitor->os) }}"></i>
                {{ __($visitor->os) }}
            @else
                @lang('No OS data')
            @endif
        </span>
    </td>
    <td data-label="@lang('Active Time')" class="active-time">{{ $visitor->session_started_at }}</td>
</tr>
