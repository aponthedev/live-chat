<div class="modal custom--modal fade" id="inviteMember" tabindex="-1" aria-labelledby="inviteMemberLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="inviteMemberLabel">
                    @include('Template::partials.icons.agent')
                    @lang('Invite Members')
                </h1>
            </div>
            <div class="modal-body">
                <form id="inviteMemberForm" action="{{ route('user.agent.invitation.send') }}" method="POST">
                    @csrf
                    <div class="row invite-members">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="email" class="form--label">
                                    @include('Template::partials.icons.at_sign')
                                    @lang('Email Address')
                                </label>
                                <input type="email" id="email" name="email[1]"
                                    class="form-control form--control checkUser" data-classname="registerEmail"
                                    required>
                                <small class="text--danger registerEmail"></small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form--label required">@lang('Agent Role')</label>
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex gap-3 role-section">
                                        <label for="role1" class="form-check-label agetn-role">
                                            @lang('Manager')
                                            <input type="radio" name="role[1]" value="{{ Status::MANAGER }}"
                                                id="role1" class="form-check-input" required>
                                        </label>
                                        <label for="role2" class="form-check-label agetn-role">
                                            @lang('Agent')
                                            <input type="radio" name="role[1]" value="{{ Status::AGENT }}"
                                                id="role2" class="form-check-input" required checked>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="add-more-btn mt-3" type="button">
                        @lang('Add More') <i class="fa-solid fa-plus"></i>
                    </button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn--sm btn--white" data-bs-dismiss="modal">@lang('Cancel')</button>
                <button type="submit" class="btn btn--sm btn--base" form="inviteMemberForm">@lang('Send invitation')</button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function($) {
            "use strict";
            let count = 1;
            $('.add-more-btn').on('click', function() {
                count++;
                let serial = count;

                let managerId = `role_manager_${serial}`;
                let agentId = `role_agent_${serial}`;
                let emailId = `email_${serial}`;

                let roleSection = `
            <div class="row invite-members">
                <div class="col-12">
                    <div class="form-group">

                    <label for="${emailId}" class="form--label">
                        @include('Template::partials.icons.at_sign')
                        @lang('Email Address')
                    </label>
                    <input type="email" id="${emailId}" name="email[${serial}]"
                        class="form-control form--control checkUser" data-classname="registerEmail${serial}" required>
                    <small class="text--danger registerEmail${serial}"></small>
                    </div>
                </div>

                <div class="col-12">
                      <div class="form-group">

                    <label class="form--label required">@lang('Agent Role')</label>

                    <div class="d-flex justify-content-between">
                        <div class="d-flex gap-3 role-section">

                            <label for="${managerId}" class="form-check-label agetn-role">
                                @lang('Manager')
                                <input type="radio"
                                    name="role[${serial}]"
                                    value="{{ Status::MANAGER }}"
                                    id="${managerId}"
                                    class="form-check-input"
                                    required>
                            </label>

                            <label for="${agentId}" class="form-check-label agetn-role">
                                @lang('Agent')
                                <input type="radio"
                                    name="role[${serial}]"
                                    value="{{ Status::AGENT }}"
                                    id="${agentId}"
                                    class="form-check-input"
                                    checked>
                            </label>

                        </div>

                        <button type="button" class="remove-btn">
                            <span>@lang('Remove')</span>
                            @include('Template::partials.icons.trash')
                        </button>
                    </div>
                    </div>
                </div>
            </div>
        `;

                $('.invite-members').last().after(roleSection);
            });

            $(document).on('click', '.remove-btn', function() {
                $(this).closest('.invite-members').remove();
            });

            $(document).on('focusout', '.checkUser', function(e) {
                var email = $(this).val();
                var className = $(this).data('classname');
                checkExist(email, className)
            });

            function checkExist(email, className) {
                var data = {
                    email,
                    _token: '{{ csrf_token() }}'
                }
                var url = "{{ route('user.agent.check') }}";
                $.post(url, data, function(response) {
                    if (response.data != false) {
                        $(`.${className}`).text(`${response.field} already exist`);
                    } else {
                        $(`.${className}`).text('');
                    }
                });
            }

        })(jQuery);
    </script>
@endpush
