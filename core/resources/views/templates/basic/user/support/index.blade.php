@extends('Template::layouts.master')
@section('content')
    <div class="row">
        <div class="col-md-12 mt-4">
            <div class="card custom--card">
                <div class="card-header">
                    <div class="card-header__left">
                        <h4 class="card-header__title">
                            @include('Template::partials.icons.support')
                            {{ __($pageTitle) }}
                        </h4>
                    </div>

                    <div class="card-header__right">
                        <form class="dash-inbox-header__search">
                            <div class="input-group input--group">
                                <input type="search" name="search" class="form-control form--control form--control-sm"
                                       value="{{ request()->search }}" placeholder="@lang('Search by transactions')">
                                <button class="input-group-text">
                                    <i class="las la-search"></i>
                                </button>
                            </div>
                        </form>
                        <a href="{{ route('ticket.open') }}" class="btn btn--sm btn--base">
                            @lang('New Ticket')
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-inbox">
                        <table class="table table-striped table--responsive--lg">
                            <thead>
                                <tr>
                                    <th>@lang('Subject')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Priority')</th>
                                    <th>@lang('Last Reply')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($supports as $support)
                                    <tr>
                                        <td> <a href="{{ route('ticket.view', $support->ticket) }}" class="fw-bold">
                                                [@lang('Ticket')#{{ $support->ticket }}] {{ __($support->subject) }} </a>
                                        </td>
                                        <td>
                                            @php echo $support->statusBadge; @endphp
                                        </td>
                                        <td>
                                            @php echo $support->priorityBadge; @endphp
                                        </td>
                                        <td>{{ diffForHumans($support->last_reply) }} </td>

                                        <td>
                                            <a href="{{ route('ticket.view', $support->ticket) }}"
                                               class="btn btn--base btn--sm">
                                                <i class="fas fa-desktop"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center">
                                            @include('Template::partials.empty')
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    @if ($supports->hasPages())
                        <div class="pagination-wrapper">
                            {{ paginateLinks($supports) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
