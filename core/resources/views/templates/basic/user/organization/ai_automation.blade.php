@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'gemini';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">
            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-agent">
                    <div class="setting-agent__header">
                        <div class="setting-agent__header-left">

                            <form method="GET" class="dash-inbox-header__search">
                                <div class="input-group input--group">
                                    <input type="search" name="search" class="form-control form--control form--control-sm"
                                        placeholder="@lang('Search')" value="{{ request('search') }}">
                                    <button class="input-group-text" type="submit">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        @if ($informations->hasPages())
                            <div class="d-flex align-items-center gap-3">
                                {{ paginateLinks($informations) }}
                            </div>
                        @endif
                    </div>
                    <div class="setting-agent table-inbox">
                        <div class="setting-agent__body table--responsive">
                            <table class="table table__custom table-striped table--responsive--lg">
                                <thead>
                                    <tr>
                                        <th>@lang('Content')</th>
                                        <th>@lang('Status')</th>
                                        <th>@lang('Action')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($informations as $information)
                                        <tr>
                                            <td data-label="@lang('Content')">
                                                {{ __(strLimit($information->content, 500)) }}
                                            </td>
                                            <td data-label="@lang('Status')">
                                                @php
                                                    echo $information->statusBadge;
                                                @endphp
                                            </td>
                                            <td data-label="@lang('Action')">
                                                <div class="d-flex flex-wrap justify-content-end align-items-center gap-2">
                                                    <button type="button" data-info="{{ $information }}"
                                                        data-title="@lang('Edit Information')"
                                                        data-route="{{ route('user.organization.information.store', $information->id) }}"
                                                        class="btn btn-outline--info btn--xs information-btn">
                                                        <i class="la la-pencil"></i> @lang('Edit')
                                                    </button>
                                                    @if ($information->status == Status::ENABLE)
                                                        <button data-question="@lang('Are you sure to disable this information?')"
                                                            data-action="{{ route('user.organization.information.status', $information->id) }}"
                                                            class="btn btn-outline--danger btn--xs confirmationBtn">
                                                            <i class="la la-eye-slash"></i> @lang('Disable')
                                                        </button>
                                                    @else
                                                        <button data-question="@lang('Are you sure to enable this information?')"
                                                            data-action="{{ route('user.organization.information.status', $information->id) }}"
                                                            class="btn btn-outline--success btn--xs confirmationBtn">
                                                            <i class="la la-eye"></i> @lang('Enabled')
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center border-0" colspan="100%">
                                                @include('Template::partials.empty', [
                                                    'title' => 'No Data Found',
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
    </div>

    <div class="modal custom--modal fade" id="informationModal" tabindex="-1" aria-labelledby="informationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="informationModalLabel">
                        @include('Template::partials.icons.agent')
                        <span class="title"></span>
                    </h1>
                </div>
                <div class="modal-body">
                    <form id="informationModalForm" action="{{ route('user.agent.invitation.send') }}" method="POST">
                        @csrf
                        <div class="information-content">
                            <div class="form-group">
                                <label class="form--label">@lang('Content')</label>
                                <textarea type="text" name="content[]" class="form--control" rows="5" required></textarea>
                            </div>
                        </div>
                        <div class="add-more-btn">
                            @lang('Add More') <i class="fa-solid fa-plus"></i>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--sm btn--white" data-bs-dismiss="modal">
                        @lang('Cancel')
                    </button>
                    <button type="submit" class="btn btn--sm btn--base" form="informationModalForm">
                        @lang('Submit')
                    </button>
                </div>
            </div>
        </div>
    </div>


    <x-confirmation-modal isUser="true" />
@endsection

@push('style')
    <style>
        textarea.form--control {
            padding: 6px 12px;
            min-height: 100px;
        }

        .remove-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: hsl(var(--danger));
            font-size: 1rem;
            font-weight: 500;
        }

        .remove-btn svg {
            width: 1.125em;
            height: 1.125em;
            flex-shrink: 0;
        }

        .remove-btn:hover,
        .remove-btn:focus {
            color: hsl(var(--danger-d-200));
            outline: none;
            box-shadow: none;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            'use strict';

            const informationModal = $('#informationModal');
            $('.information-btn').on('click', function() {
                openModal($(this))
            });

            function openModal(button) {
                let data = button.data('info');
                let title = button.data('title');
                let route = button.data('route');

                const firstRow = informationModal.find('.information-content .form-group').first();
                informationModal.find('.information-content').html(firstRow);
                if (data) {
                    firstRow.find('textarea').val(data.content);
                    $('.add-more-btn').addClass('d-none');
                } else {
                    $('.add-more-btn').removeClass('d-none');
                    firstRow.find('textarea').val('');
                }

                informationModal.find('form').attr('action', route);
                informationModal.find('.title').text(title);
                informationModal.modal('show');
            }

            let infoCount = 1;

            // Add more info rows
            $('.add-more-btn').on('click', function() {
                infoCount++;

                const newRow = `
                    <div class="form-group" id="infoRow${infoCount}">
                        <label class="form--label" for="content${infoCount}">@lang('Content')</label>
                        <textarea id="content${infoCount}" name="content[]" rows="5" class="form--control" required></textarea>
                        <div class="text-end mt-2">
                            <button class="remove-btn" type="button">
                                @include('Template::partials.icons.trash')
                                <span>@lang('Remove')</span>
                            </button>
                        </div>
                    </div>
                `;

                $('.information-content').append(newRow);

                // Focus the new category input
                $(`#category${infoCount}`).focus();
            });

            // Remove a row
            $(document).on('click', '.remove-btn', function() {
                $(this).closest('.form-group').remove();
            });

        })(jQuery);
    </script>
@endpush
