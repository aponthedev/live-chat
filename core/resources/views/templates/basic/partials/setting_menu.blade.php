<div class="dash-inbox__left">
    <ul class="dash-inbox-list">
        @role('manager|organizer')
            <li>
                <a href="{{ route('user.organization.setting') }}" class="{{ menuActive('user.organization.setting') }}">
                    @include('Template::partials.icons.organization')
                    <span>@lang('Organization Setting')</span>
                </a>
            </li>
            <li>
                <a href="{{ route('user.widget.setting') }}" class="{{ menuActive('user.widget.setting') }}">
                    @include('Template::partials.icons.widget')
                    <span>@lang('Widget Setting')</span>
                </a>
            </li>
            <li>
                <a href="{{ route('user.organization.ai.automation') }}"
                    class="{{ menuActive('user.organization.ai.automation') }}">
                    @include('Template::partials.icons.gemini')
                    <span>@lang('AI Automation')</span>
                </a>
            </li>
            <li>
                <a href="{{ route('user.agent.index') }}" class="{{ menuActive('user.agent.*') }}">
                    @include('Template::partials.icons.agent')
                    <span>@lang('Agent')</span>
                </a>
            </li>
        @endrole
        <li>
            <a class="dropdown-toggle" data-bs-toggle="collapse" href="#account_settings" role="button"
                aria-expanded="true" aria-controls="account_settings">
                <span>
                    @include('Template::partials.icons.user_circle', ['size' => '20'])
                    <span>@lang('Account Settings')</span>
                </span>
            </a>
            <div class="collapse show    multi-collapse {{ request()->routeIs('user.profile.setting') || request()->routeIs('user.change.password') || request()->routeIs('user.twofactor') ? 'show' : '' }}"
                id="account_settings">
                <div class="ms-4 mt-2 d-grid gap-1">
                    <a href="{{ route('user.profile.setting') }}"
                        class="{{ menuActive('user.profile.setting') }}">@lang('Profile Setting')</a>
                    <a href="{{ route('user.change.password') }}"
                        class="{{ menuActive('user.change.password') }}">@lang('Change Password')</a>
                    <a href="{{ route('user.twofactor') }}"
                        class="{{ menuActive('user.twofactor') }}">@lang('2FA Security')</a>
                </div>
            </div>
        </li>
    </ul>
</div>
