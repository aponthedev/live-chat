@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'organization';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">
            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-widget">
                    <div class="setting-widget__body">
                        <form id="settingForm" method="post" action="{{ route('user.organization.update') }}">
                            @csrf
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="upload-box" for="widget-image">
                                            <img src="{{ $organization->logo ? getImage(getFilePath('organization') . '/' . $organization->logo, getFileSize('organization')) : '' }}"
                                                class="image-holder {{ $organization->logo ? '' : 'd-none' }}">
                                            <span class="upload-btn {{ $organization->logo ? 'd-none' : '' }}">
                                                <small>+</small>
                                                <p>@lang('Upload Logo')</p>
                                            </span>
                                        </label>
                                        <input type="file" class="form-control" name="logo" id="widget-image"
                                            hidden="" accept=".png,.jpg,.jpeg">
                                        <small class="add-file-text"> @lang('Supported Files:')
                                            <b>@lang('JPEG, JPG, PNG')</b>
                                            @lang('Image will be resized into') <b>{{ getFileSize('organization') }}</b>@lang('px')
                                        </small>
                                    </div>
                                    <hr>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form--label">@lang('Your Website Address')</label>
                                        <input type="url" name="website_address"
                                            value="{{ old('website_address', $organization->domain ?? '' ? 'https://' . $organization->domain : '') }}"
                                            class="form--control" placeholder="@lang('https://yourdomain.com')" required>
                                    </div>
                                </div>
                                <div class=" col-lg-6">
                                    <div class="form-group">
                                        <label class="form--label">@lang('Your Organization Name')</label>
                                        <input type="text" class="form--control" placeholder="@lang('Your organization name')"
                                            name="organization_name"
                                            value="{{ old('organization_name', $organization->name ?? '') }}" required>
                                    </div>
                                </div>
                                <div class=" col-lg-6">
                                    <div class="form-group">
                                        <label class="form--label">@lang('Your Organization Address')</label>
                                        <input type="text" class="form--control" placeholder="@lang('Your organization Address')"
                                            name="organization_address"
                                            value="{{ old('organization_address', $organization->address ?? '') }}"
                                            maxlength="255">
                                    </div>
                                </div>
                                <div class=" col-lg-6">
                                    <div class="form-group">
                                        <label class="form--label">
                                            @lang('Plan Auto Subscribe')
                                            <span>
                                                <i class="las la-info-circle" title="@lang('If you enable auto-subscribe, the system will automatically renew your current plan one day before it expires, using your deposit balance if sufficient funds are available.')"></i>
                                            </span>
                                        </label>
                                        <select class="form-select form--select select2" name="auto_subscribe"
                                            id="auto_subscribe" data-minimum-results-for-search="-1" required>
                                            <option value="{{ Status::ENABLE }}" @checked($organization->auto_subscribe == Status::ENABLE)>
                                                @lang('Enable')</option>
                                            <option value="{{ Status::DISABLE }}" @checked($organization->auto_subscribe == Status::DISABLE)>
                                                @lang('Disable')</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="setting-widget__footer">
                        <button type="submit" class="btn btn--md btn--base" form="settingForm">
                            @lang('Submit')
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            let imageHolder = $('.image-holder');
            let uploadBtn = $('.upload-btn');
            let oldImage = imageHolder.attr('src');

            $('#widget-image').on('change', function(e) {
                oldImage = imageHolder.attr('src');
                const file = e.target.files[0];
                if (!file) return;
                const allowed = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowed.includes(file.type)) {
                    notify('error', "Only JPG, JPEG, PNG images are allowed.");
                    $(this).val('');

                    if (oldImage && oldImage.length > 0) {
                        imageHolder.attr('src', oldImage);
                        imageHolder.removeClass('d-none');
                        uploadBtn.addClass('d-none');
                    } else {
                        imageHolder.addClass('d-none');
                        uploadBtn.removeClass('d-none');
                    }
                    return;
                }

                imageHolder.attr('src', URL.createObjectURL(file));
                imageHolder.removeClass('d-none');
                uploadBtn.addClass('d-none');

            });

        })(jQuery);
    </script>
@endpush
