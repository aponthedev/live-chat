@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'user_circle';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">
            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-widget">
                    <div class="setting-widget__body">
                        <form id="settingForm" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="upload-box" for="widget-image">
                                            <img src="{{ $user->image ? getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile')) : '' }}"
                                                class="image-holder {{ $user->image ? '' : 'd-none' }}">

                                            <span class="upload-btn {{ $user->image ? 'd-none' : '' }}">
                                                <small>+</small>
                                                <p>@lang('Add Image')</p>
                                            </span>
                                        </label>
                                        <input type="file" name="image" class="form-control" id="widget-image" hidden>
                                        <small class="add-file-text"> @lang('Supported Files:')
                                            <b>@lang('JPEG, JPG, PNG')</b>
                                            @lang('Image will be resized into')
                                            <b>{{ getFileSize('userProfile') }}</b>@lang('px')
                                        </small>
                                    </div>
                                    <hr>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="firstname" class="form--label">
                                                    @include('Template::partials.icons.user_circle', [
                                                        'size' => 20,
                                                    ])
                                                    @lang('First Name')
                                                </label>
                                                <input type="text" class="form-control form--control" name="firstname"
                                                    value="{{ $user->firstname }}" required>

                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="lastname" class="form--label">
                                                    @include('Template::partials.icons.user_circle', [
                                                        'size' => 20,
                                                    ])
                                                    @lang('Last Name')
                                                </label>
                                                <input type="text" class="form-control form--control" name="lastname"
                                                    value="{{ $user->lastname }}" required>

                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="address" class="form--label">
                                                    @include('Template::partials.icons.address')
                                                    @lang('Address')
                                                </label>
                                                <input class="form-control form--control" name="address"
                                                    value="{{ $user->address }}">

                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="state" class="form--label">
                                                    @include('Template::partials.icons.state')
                                                    @lang('State')
                                                </label>
                                                <input class="form-control form--control" name="state"
                                                    value="{{ $user->state }}">

                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="zip" class="form--label">
                                                    @include('Template::partials.icons.zip_code')
                                                    @lang('Zip Code')
                                                </label>
                                                <input class="form-control form--control" name="zip"
                                                    value="{{ $user->zip }}">

                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="city" class="form--label">
                                                    @include('Template::partials.icons.city')
                                                    @lang('City')
                                                </label>
                                                <input class="form-control form--control" name="city"
                                                    value="{{ $user->city }}">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="role" class="form--label">
                                                    @include('Template::partials.icons.role')
                                                    @lang('Role')
                                                </label>
                                                <input class="form-control form--control" name="role"
                                                    value="{{ $user->roleText }}" readonly>

                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="email" class="form--label">
                                                    @include('Template::partials.icons.at_sign')
                                                    @lang('Email Address')
                                                </label>
                                                <input class="form-control form--control" name="email"
                                                    value="{{ $user->email }}" readonly>

                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="mobile" class="form--label">
                                                    @include('Template::partials.icons.mobile')
                                                    @lang('Mobile Number')
                                                </label>
                                                <input class="form-control form--control" name="mobile"
                                                    value="{{ $user->mobile }}" readonly>

                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="country" class="form--label">
                                                    @include('Template::partials.icons.country_solid')
                                                    @lang('Country')
                                                </label>
                                                <input class="form-control form--control" name="country"
                                                    value="{{ $user->country }}" disabled>

                                            </div>
                                        </div>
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
