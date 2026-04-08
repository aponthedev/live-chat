@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4 mb-4">
        <div class="col-12">
            <div class="row gy-4">
                <div class="col-xxl-4 col-sm-6">
                    <x-widget style="7" link="{{ route('admin.report.transaction', $organization->id) }}" title="Balance"
                        icon="las la-money-bill-wave-alt" value="{{ showAmount($organization->balance) }}" bg="indigo"
                        type="2" />
                </div>

                <div class="col-xxl-4 col-sm-6">
                    <x-widget style="7" link="{{ route('admin.deposit.list', $organization->id) }}" title="Deposits"
                        icon="las la-wallet" value="{{ showAmount($totalDeposit) }}" bg="17" type="2" />
                </div>

                <div class="col-xxl-4 col-sm-6">
                    <x-widget style="7" link="{{ route('admin.users.all', $organization->id) }}" title="Total Agents"
                        icon="las la-users" value="{{ $totalUsers }}" bg="18" type="2" />
                </div>
                <div class="col-xxl-4 col-sm-6">
                    <x-widget style="7" link="{{ route('admin.users.active', $organization->id) }}"
                        title="Active Agents" icon="las la-user" value="{{ $totalActiveUsers }}" bg="1"
                        type="2" />
                </div>
                <div class="col-xxl-4 col-sm-6">
                    <x-widget style="7" link="javascript:void(0)"
                        title="Total Visitors" icon="las la-users" value="{{ $total_visitors }}" bg="3"
                        type="2" />
                </div>
                <div class="col-xxl-4 col-sm-6">
                    <x-widget style="7" link="javascript:void(0)"
                        title="Total Chats" icon="las la-comment-dots" value="{{ $total_chats }}" bg="4"
                        type="2" />
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <button data-bs-toggle="modal" data-bs-target="#addSubModal"
                        class="w-100 btn btn--success btn--shadow w-100 btn-lg bal-btn" data-act="add">
                        <i class="las la-plus-circle"></i> @lang('Balance')
                    </button>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <button data-bs-toggle="modal" data-bs-target="#addSubModal"
                        class="w-100 btn btn--danger btn--shadow w-100 btn-lg bal-btn" data-act="sub">
                        <i class="las la-minus-circle"></i> @lang('Balance')
                    </button>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <a href="{{ route('admin.report.login.history', $organization->id) }}"
                        class="btn btn--primary btn--shadow w-100 btn-lg">
                        <i class="las la-list-alt"></i>@lang('Logins')
                    </a>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <a href="{{ route('admin.users.notification.log', [$organization->id, 'organization']) }}"
                        class="btn btn--secondary btn--shadow w-100 btn-lg">
                        <i class="las la-bell"></i>@lang('Notifications')
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4 flex-wrap-reverse">
        <div class="col-xxl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('Information of') {{ $organization->name }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.organization.update', [$organization->id]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Organization Name')</label>
                                    <input class="form-control" type="text" name="name"
                                        value="{{ $organization->name }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label>@lang('Country') <span class="text--danger">*</span></label>
                                    <select name="country" class="form-control select2">
                                        @foreach ($countries as $key => $country)
                                            <option data-mobile_code="{{ $country->dial_code }}"
                                                value="{{ $key }}" @selected($user->country_code == $key)>
                                                {{ __($country->country) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Address')</label>
                                    <input type="text" name="address" value="{{ $organization->address }}"
                                        id="adrress" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Mobile Number')</label>
                                    <div class="input-group ">
                                        <span class="input-group-text mobile-code">+{{ $user->dial_code }}</span>
                                        <input type="number" name="mobile" value="{{ $user->mobile }}" id="mobile"
                                            class="form-control checkUser" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xxl-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 ">
                            @lang('Active Plan')
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    @if ($organization->pricingPlan)
                        <ul class="coupon-list">
                            <li class="coupon-list-item">
                                <span class="label">@lang('Plan Name')</span>
                                <span class="value">{{ $organization->pricingPlan->name }}</span>
                            </li>
                            <li class="coupon-list-item">
                                <span class="label">@lang('Expired Date')</span>
                                <span class="value">{{ $organization->plan_expired_at }}</span>
                            </li>
                        </ul>
                    @else
                        <div class="text-center py-3">
                            @lang('No active plan')
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="addSubModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="type"></span> <span>@lang('Balance')</span></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.organization.add.sub.balance', $organization->id) }}"
                    class="balanceAddSub disableSubmission" method="POST">
                    @csrf
                    <input type="hidden" name="act">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Amount')</label>
                            <div class="input-group">
                                <input type="number" step="any" name="amount" class="form-control"
                                    placeholder="@lang('Please provide positive amount')" required>
                                <div class="input-group-text">{{ __(gs('cur_text')) }}</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Remark')</label>
                            <textarea class="form-control" placeholder="@lang('Remark')" name="remark" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-sm btn-outline--success"><i
            class="las la-user"></i>@lang('Organizer Profile')</a>
    <a href="{{ route('admin.users.login', $user->id) }}" target="_blank" class="btn btn-sm btn-outline--primary"><i
            class="las la-sign-in-alt"></i>@lang('Login as Organizer')</a>
@endpush

@push('style')
    <style>
        .coupon-list {}

        .coupon-list-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .coupon-list-item:not(:last-child) {
            border-bottom: 1px solid rgba(140, 140, 140, 0.125);
            margin-bottom: 8px;
            padding-bottom: 8px;
        }

        .coupon-list-item .label,
        .coupon-list-item .value {
            font-size: 0.875rem;
            font-weight: 400;
        }

        .coupon-list-item .value {
            color: #000;
            font-weight: 500;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict"

            $('.bal-btn').on('click', function() {

                $('.balanceAddSub')[0].reset();

                var act = $(this).data('act');
                $('#addSubModal').find('input[name=act]').val(act);
                if (act == 'add') {
                    $('.type').text('Add');
                } else {
                    $('.type').text('Subtract');
                }
            });


            let mobileElement = $('.mobile-code');
            $('select[name=country]').on('change', function() {
                mobileElement.text(`+${$('select[name=country] :selected').data('mobile_code')}`);
            });

        })(jQuery);
    </script>
@endpush
