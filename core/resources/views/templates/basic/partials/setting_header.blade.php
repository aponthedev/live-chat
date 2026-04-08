@php
    $organization = myOrganization();
@endphp

<div class="dash-inbox-header">
    <div class="dash-inbox-header__left">
        <div>
            @include('Template::partials.icons.setting')
            <span>@lang('Settings')</span>
        </div>
        <button class="inbox-sidebar-toggle">
            <i class="fa-solid fa-angles-right"></i>
        </button>
    </div>
    <div class="dash-inbox-header__right">
        <h3 class="h5 d-flex align-items-center gap-2 mb-0">
            @include('Template::partials.icons.' . $iconName, ['size' => 32])
            {{ __($pageTitle) }}
            @if (request()->routeIs('user.organization.ai.automation'))
                <i class="las la-info-circle" title="@lang('Provide your business information so our AI can respond accurately to your website visitors. Fill in details about your products, pricing, policies, etc. This ensures a professional and consistent experience for your customers.')"></i>
            @endif
        </h3>

        @if (request()->routeIs('user.agent.index') || request()->routeIs('user.agent.pending'))
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="invite-btn" data-bs-toggle="modal" data-bs-target="#inviteMember">
                    @lang('Invite Member')
                </button>
            </div>
        @endif
        @if (request()->routeIs('user.organization.ai.automation'))
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="invite-btn information-btn" data-info=""
                    data-route="{{ route('user.organization.information.store') }}" data-title="@lang('Add New Information')">
                    @lang('Add New')
                </button>
            </div>
        @endif
    </div>
</div>
