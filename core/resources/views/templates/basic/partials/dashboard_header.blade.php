@php
    $languages = \App\Models\Language::get();
    $defaultLanguage = $languages->where('code', app()->getLocale())->first();
    $organization = myOrganization();
@endphp

<div class="dashboard-header">
    <div class="dashboard-header__inner flex-between">
        <div class="dashboard-header__left">
            <div class="dashboard-header-bar">
                <div class="navigation-bar"><i class="fa-solid fa-bars"></i></div>
                <a href="{{ route('home') }}" class="sidebar-logo__link"><img src="{{ siteLogo() }}"
                        alt="@lang('logo')"></a>
            </div>
        </div>
        <div class="dashboard-header__right flex-align">
            <div class="dropdown lang-box">
                <button class="header-not" data-bs-toggle="dropdown">
                    @include('Template::partials.icons.bell')
                    @if ($userNotificationCount > 0)
                        <span class="not-dot">{{ $userNotificationCount <= 9 ? $userNotificationCount : '9+' }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-menu">
                    <div class="notification-menu-top">
                        <h5 class="title">@lang('Notifications')</h5>
                    </div>

                    <div class="dropdown-menu__body">
                        @if (!$userNotifications->isEmpty())
                            <ul>
                                @foreach ($userNotifications as $notification)
                                    <li class="notification-menu-item">
                                        <a href="{{ route('user.notification.read', $notification->id) }}"
                                            class="notification-menu-link">
                                            <span class="notification-menu-thumb">
                                                <img src="{{ $notification->sender?->imageLink ?? siteFavicon() }}"
                                                    alt="@lang('image')" />
                                            </span>
                                            <span class="notification-menu-content">
                                                <h6 class="name">
                                                    @if ($notification->sender)
                                                        {{ __($notification->sender?->fullname ?? null) }}
                                                    @else
                                                        {{ __(@explode('|', $notification->title)[0]) }}
                                                    @endif
                                                </h6>
                                                <div class="d-flex align-items-center gap-2">
                                                    <p class="desc flex-grow-1">
                                                        @if ($notification->sender)
                                                            {{ __($notification->title) }}
                                                        @else
                                                            {{ @explode('|', $notification->title)[1] }}
                                                        @endif
                                                    </p>
                                                    <span
                                                        class="time">{{ diffForHumans($notification->created_at) }}</span>
                                                </div>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            @include('Template::partials.empty', ['title' => 'No Notifications'])
                        @endif
                    </div>

                    <div class="dropdown-menu__footer">
                        <a href="{{ route('user.notifications') }}" class="view-all-message">
                            @lang('View All Notifications')
                        </a>
                    </div>
                </div>
            </div>

            @if (gs('multi_language'))
                <div class="dropdown lang-box">
                    <button class="lang-box-btn header-not" data-bs-toggle="dropdown">
                        <img src="{{ getImage(getFilePath('language') . '/' . $defaultLanguage?->image, getFileSize('language')) }}"
                            alt="@lang('Language')">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @foreach ($languages as $item)
                            <li class="lang-box-item">
                                <a href="{{ route('lang', $item->code) }}" class="lang-box-link">
                                    <div class="thumb">
                                        <img src="{{ getImage(getFilePath('language') . '/' . $item->image, getFileSize('language')) }}"
                                            alt="@lang('Language')">
                                    </div>
                                    <span class="text">{{ __($item->name) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="dashboard-header__user-info d-none d-sm-block">
                @include('Template::partials.icons.seperator')
            </div>
            <div class="user-info">
                <div class="dropdown profile--dropdown">
                    <button class="header-user header-not" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        @include('Template::partials.icons.user')
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="dropdown-menu__header">
                            <div class="user-meta mb-2">
                                <img class="user-meta__thumb" src="{{ auth()->user()->imageLink }}"
                                    alt="@lang('image')">
                                <div class="user-meta__content">
                                    <p class="user-meta__name">{{ auth()->user()->fullname }}</p>
                                </div>
                            </div>
                            <div class="user-credit">
                                <div class="user-credit__item">
                                    <span class="label">
                                        @include('Template::partials.icons.gemini')
                                        @lang('Reply Credit')
                                    </span>
                                    <span class="value">
                                        @if ($organization->ai_auto_replay_credit == -1)
                                            @lang('Unlimited')
                                        @else
                                            {{ getAmount($organization->ai_auto_replay_credit) }}
                                        @endif
                                    </span>
                                </div>
                                <div class="user-credit__item">
                                    <span class="label">
                                        @include('Template::partials.icons.gemini')
                                        @lang('Rewrite Credit')
                                    </span>
                                    <span class="value">
                                        @if ($organization->ai_credit == -1)
                                            @lang('Unlimited')
                                        @else
                                            {{ getAmount($organization->ai_credit) }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown-menu__body">
                            <a class="dropdown-item" href="{{ route('user.profile.setting') }}">
                                <i class="las la-user"></i>
                                <span>@lang('Profile Setting')</span>
                            </a>

                            @role('manager|organizer')
                                <a class="dropdown-item" href="{{ route('user.deposit.history') }}">
                                    <i class="las la-wallet"></i>
                                    <span>@lang('Deposits')</span>
                                </a>

                                <a class="dropdown-item" href="{{ route('user.transactions') }}">
                                    <i class="las la-exchange-alt"></i>
                                    <span>@lang('Transactions')</span>
                                </a>

                                <a class="dropdown-item" href="{{ route('ticket.index') }}">
                                    <i class="las la-ticket-alt"></i>
                                    <span>@lang('Support Ticket')</span>
                                </a>
                            @endrole

                            <a class="dropdown-item" href="{{ route('user.change.password') }}">
                                <i class="las la-lock"></i>
                                <span>@lang('Change Password')</span>
                            </a>

                            <a class="dropdown-item" href="{{ route('user.twofactor') }}">
                                <i class="las la-key"></i>
                                <span>@lang('2FA Security')</span>
                            </a>

                            <a class="dropdown-item logout" href="{{ route('user.logout') }}">
                                <i class="las la-sign-out-alt"></i>
                                <span>@lang('Sign Out')</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
