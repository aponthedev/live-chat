<div class="btn-group" role="group">
    <a href="{{ route('user.agent.index') }}"
        class="btn {{ request('role') == '' && !request()->routeIs('user.agent.pending') ? 'active' : '' }}">@lang('All')</a>
    <a href="{{ route('user.agent.index') }}?role={{ Status::MANAGER }}"
        class="btn {{ request('role') == Status::MANAGER ? 'active' : '' }}">@lang('Manager')</a>
    <a href="{{ route('user.agent.index') }}?role={{ Status::AGENT }}"
        class="btn {{ request('role') == Status::AGENT ? 'active' : '' }}">@lang('Agent')</a>
    <a href="{{ route('user.agent.pending') }}" class="btn {{ menuActive('user.agent.pending') }}">
        @lang('Pending')
        <span class="badge__agent">{{ $totalPendingAgents }}</span>
    </a>
</div>
