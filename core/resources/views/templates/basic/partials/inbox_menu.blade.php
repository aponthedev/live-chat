<div class="dash-inbox__left">
    <ul class="dash-inbox-list">
        <li>
            <a href="{{ route('user.chat.list') }}" class="{{ menuActive('user.chat.list') }}">
                @include('Template::partials.icons.chats')
                <span>@lang('All Chats')</span>
            </a>
        </li>
        <li>
            <a href="{{ route('user.chat.my') }}" class="{{ menuActive('user.chat.my') }}">
                @include('Template::partials.icons.conversations', ['size' => 20])
                <span>@lang('My Chats')</span>
            </a>
        </li>
    </ul>
</div>
