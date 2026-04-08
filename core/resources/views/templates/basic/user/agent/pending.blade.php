@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'agent';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">

            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-agent">
                    <div class="setting-agent__header">
                        <div class="setting-agent__header-left">
                            @include('Template::partials.agent_menu')

                            <form method="GET" class="dash-inbox-header__search">
                                <div class="input-group input--group">
                                    <input type="search" name="search" class="form-control form--control form--control-sm"
                                        placeholder="@lang('Search by email')" value="{{ request('search') }}">
                                    <button class="input-group-text" type="submit">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        @if ($agents->hasPages())
                            <div class="d-flex align-items-center gap-3">
                                {{ paginateLinks($agents) }}
                            </div>
                        @endif
                    </div>
                    <div class="setting-agent__body">
                        <table class="table table-striped table--responsive--lg">
                            <thead>
                                <tr>
                                    <th>@lang('Email')</th>
                                    <th>@lang('Role')</th>
                                    <th>@lang('Invited Date')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($agents as $agent)
                                    <tr>
                                        <td data-label="@lang('Email')">
                                            <span>{{ $agent->email }}</span>
                                        </td>
                                        <td data-label="@lang('Role')">
                                            @php
                                                echo $agent->roleBadge;
                                            @endphp
                                        </td>
                                        <td data-label="@lang('Joined Date')">
                                            {{ showDateTime($agent->created_at, 'M d, Y') }}
                                            @lang('at')
                                            {{ showDateTime($agent->created_at, 'h:i a') }}
                                        </td>
                                        <td data-label="@lang('Action')">
                                            <button class="btn btn-outline--danger btn--xs confirmationBtn"
                                                data-question="@lang('Are you sure to delete this member?')"
                                                data-action="{{ route('user.agent.invitation.delete', $agent->id) }}">
                                                @lang('Delete')
                                                @include('Template::partials.icons.trash', ['size' => 16])
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center border-0" colspan="100%">
                                            @include('Template::partials.empty', [
                                                'title' => 'No Invitation Found',
                                            ])
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('templates.basic.partials.member_invite_modal')
    <x-confirmation-modal :isUser="true" />
@endsection
