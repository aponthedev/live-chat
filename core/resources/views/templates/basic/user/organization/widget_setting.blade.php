@extends('Template::layouts.master')
@section('content')
    <div class="dash-inbox">
        @php
            $iconName = 'widget';
        @endphp

        @include('Template::partials.setting_header')

        <div class="dash-inbox-main">
            @include('Template::partials.setting_menu')

            <div class="dash-inbox__right">
                <div class="setting-widget">
                    <div class="setting-widget__body">
                        <form id="settingForm" method="post" action="{{ route('user.widget.update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row setting-widget__row gy-4">
                                <div class="col-xxl-6">
                                    @php
                                        $widgetStyle = $organization->widget_style ?? (object) [];
                                        $barHorizontal = 'bar_horizontal';
                                        $barVertical = 'bar_vertical';
                                        $rawWidgetType = old('widget_icon', $widgetStyle->type ?? Status::CIRCLE);
                                        $widgetType = $rawWidgetType === Status::BAR ? $barHorizontal : $rawWidgetType;
                                        $widgetPosition = old(
                                            'widget_position',
                                            $widgetStyle->position ?? Status::BOTTOM_RIGHT,
                                        );
                                        $backgroundColor = old(
                                            'background_color',
                                            $widgetStyle->background_color ?? '#6ec1f2',
                                        );
                                        $textColor = old('text_color', $widgetStyle->text_color ?? '#181609');
                                    @endphp
                                    <div class="row gy-4 widget-setting-form">
                                        <div class="col-12">
                                            <div class="widget-section">
                                                <h6 class="widget-section__title">@lang('Appearance')</h6>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label">@lang('Background Color')</label>
                                            <div class="color-picker color-picker-bg">
                                                <span
                                                    class="color yellow {{ $backgroundColor == '#f7d046' ? 'active' : '' }}"
                                                    data-color="#f7d046"></span>
                                                <span
                                                    class="color orange {{ $backgroundColor == '#f59e5b' ? 'active' : '' }}"
                                                    data-color="#f59e5b"></span>
                                                <span class="color blue {{ $backgroundColor == '#6ec1f2' ? 'active' : '' }}"
                                                    data-color="#6ec1f2"></span>
                                                <span
                                                    class="color black {{ $backgroundColor == '#000000' ? 'active' : '' }}"
                                                    data-color="#000000"></span>
                                                <label for="widget-bg-color" class="form-label chart-card-color">
                                                    <input type="color" name="background_color"
                                                        class="form-control form-control-color" id="widget-bg-color"
                                                        value="{{ $backgroundColor }}" title="@lang('Choose your color')">
                                                    <span class="color-code">{{ $backgroundColor }}</span>
                                                    <i class="fa-solid fa-angle-down"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label">@lang('Text Color')</label>
                                            <div class="color-picker color-picker-text">
                                                <span class="color yellow {{ $textColor == '#f7d046' ? 'active' : '' }}"
                                                    data-color="#f7d046"></span>
                                                <span class="color orange {{ $textColor == '#f59e5b' ? 'active' : '' }}"
                                                    data-color="#f59e5b"></span>
                                                <span class="color blue {{ $textColor == '#6ec1f2' ? 'active' : '' }}"
                                                    data-color="#6ec1f2"></span>
                                                <span class="color black {{ $textColor == '#000000' ? 'active' : '' }}"
                                                    data-color="#000000"></span>
                                                <label for="widget-text-color" class="form-label chart-card-color">
                                                    <input type="color" name="text_color"
                                                        class="form-control form-control-color" id="widget-text-color"
                                                        value="{{ $textColor }}" title="@lang('Choose your color')">
                                                    <span class="color-code">{{ $textColor }}</span>
                                                    <i class="fa-solid fa-angle-down"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label required">
                                                @lang('Status')
                                                <i class="las la-info-circle" title="@lang('Toggle the chat widget on your website. Enable to allow visitors to start conversations.')"></i>
                                            </label>
                                            <div class="d-flex align-items-center gap-2 flex-wrap widget-toggle-group">
                                                <label class="form-check-label custom-radio" for="widgetStatusEnable"
                                                    @if (!$organization->pricing_plan_id) title="@lang('Please subscribe to a plan to enable this widget')" @endif>
                                                    @lang('Enabled')
                                                    <input type="radio" name="widget_status" value="{{ Status::YES }}"
                                                        id="widgetStatusEnable" class="form-check-input" required
                                                        @checked(old('widget_status', $organization->widget_status ?? Status::NO) == Status::YES) @disabled(!$organization->pricing_plan_id)>
                                                </label>

                                                <label class="form-check-label custom-radio" for="widgetStatusDisabled">
                                                    @lang('Disabled')
                                                    <input type="radio" name="widget_status" value="{{ Status::NO }}"
                                                        id="widgetStatusDisabled" class="form-check-input"
                                                        @checked(old('widget_status', $organization->widget_status ?? Status::NO) == Status::NO)>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label required">@lang('Show Type')</label>
                                            <div class="d-flex justify-content-between">
                                                <div class="d-flex gap-3 role-section flex-wrap widget-toggle-group">
                                                    <label for="all_time" class="form-check-label custom-radio">
                                                        @lang('All Time')
                                                        <input type="radio" name="widget_show_type"
                                                            value="{{ Status::ALL_TIME }}" id="all_time"
                                                            class="form-check-input" required @checked(old('widget_show_type', $organization->widget_show_type ?? Status::ALL_TIME) == Status::ALL_TIME)>
                                                    </label>
                                                    <label for="online" class="form-check-label custom-radio">
                                                        @lang('Only for Agent Online')
                                                        <input type="radio" name="widget_show_type"
                                                            value="{{ Status::ONLINE }}" id="online"
                                                            class="form-check-input" required @checked(old('widget_show_type', $organization->widget_show_type ?? Status::ALL_TIME) == Status::ONLINE)>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label required">
                                                @lang('Icon')
                                            </label>

                                            <div class="d-flex align-items-center gap-2 flex-wrap widget-toggle-group">
                                                <label class="form-check-label custom-radio"
                                                    for="widget_icon_{{ Status::CIRCLE }}">
                                                    @lang('Circle')
                                                    <input type="radio" name="widget_icon" value="{{ Status::CIRCLE }}"
                                                        id="widget_icon_{{ Status::CIRCLE }}" class="form-check-input"
                                                        required @checked($widgetType == Status::CIRCLE)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_icon_{{ $barHorizontal }}">
                                                    @lang('Horizontal Bar')
                                                    <input type="radio" name="widget_icon"
                                                        value="{{ $barHorizontal }}"
                                                        id="widget_icon_{{ $barHorizontal }}" class="form-check-input"
                                                        required @checked($widgetType == $barHorizontal)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_icon_{{ $barVertical }}">
                                                    @lang('Vertical Bar')
                                                    <input type="radio" name="widget_icon" value="{{ $barVertical }}"
                                                        id="widget_icon_{{ $barVertical }}" class="form-check-input"
                                                        required @checked($widgetType == $barVertical)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_icon_{{ Status::IMAGE }}">
                                                    @lang('Image')
                                                    <input type="radio" name="widget_icon" value="{{ Status::IMAGE }}"
                                                        id="widget_icon_{{ Status::IMAGE }}" class="form-check-input"
                                                        required @checked($widgetType == Status::IMAGE)>
                                                </label>
                                            </div>
                                            <div class="setting-widget-suboption ">
                                                <div
                                                    class="setting-widget-suboption__item bar-section {{ in_array($widgetType, [$barHorizontal, $barVertical], true) ? '' : 'd-none' }}">
                                                    <div class="row gy-2">
                                                        <div class="col-12">
                                                            <label class="form--label required">
                                                                @lang('Icon Text')
                                                            </label>
                                                            <input type="text" name="bar_icon_text"
                                                                value="{{ old('bar_icon_text', $widgetStyle->bar_text ?? '') }}"
                                                                class="form-control form--control form--control-sm">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="setting-widget-suboption__item image-section {{ $widgetType == Status::IMAGE ? '' : 'd-none' }}">
                                                    <div class="row gy-2">
                                                        <div class="col-sm-12">
                                                            <label class="upload-box" for="widget-icon-image">
                                                                <img src="{{ $widgetStyle->image ?? '' ? getImage(getFilePath('widgetImage') . '/' . ($widgetStyle->image ?? ''), getFileSize('widgetImage')) : '' }}"
                                                                    class="image-holder widget-icon-holder {{ $widgetStyle->image ?? '' ? '' : 'd-none' }}">
                                                                <span
                                                                    class="upload-btn {{ $widgetStyle->image ?? '' ? 'd-none' : '' }}">
                                                                    <small>+</small>
                                                                    <p>@lang('Upload Image')</p>
                                                                </span>
                                                            </label>
                                                            <input type="file" class="form-control"
                                                                name="widget_image" id="widget-icon-image" hidden=""
                                                                accept=".png,.jpg,.jpeg">
                                                            <small class="add-file-text"> @lang('Supported Files:')
                                                                <b>@lang('JPEG, JPG, PNG')</b>
                                                                @lang('Image will be resized into')
                                                                <b>{{ getFileSize('widgetImage') }}</b>@lang('px')
                                                            </small>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label class="form--label required"
                                                                for="">@lang('Heading')</label>
                                                            <input type="text" name="image_heading"
                                                                value="{{ old('image_heading', $widgetStyle->heading ?? '') }}"
                                                                class="form-control form--control form--control-sm">

                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label class="form--label required" for="">
                                                                @lang('Sub Heading')
                                                            </label>
                                                            <input type="text" name="image_subheading"
                                                                value="{{ old('image_subheading', $widgetStyle->subheading ?? '') }}"
                                                                class="form-control form--control form--control-sm">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label required">
                                                @lang('Icon Position')
                                            </label>

                                            <div class="d-flex align-items-center gap-2 flex-wrap widget-toggle-group">
                                                <label class="form-check-label custom-radio"
                                                    for="widget_position_{{ Status::BOTTOM_LEFT }}">
                                                    @lang('Bottom Left')
                                                    <input type="radio" name="widget_position"
                                                        value="{{ Status::BOTTOM_LEFT }}"
                                                        id="widget_position_{{ Status::BOTTOM_LEFT }}"
                                                        class="form-check-input" required @checked($widgetPosition == Status::BOTTOM_LEFT)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_position_{{ Status::BOTTOM_RIGHT }}">
                                                    @lang('Bottom Right')
                                                    <input type="radio" name="widget_position"
                                                        value="{{ Status::BOTTOM_RIGHT }}"
                                                        id="widget_position_{{ Status::BOTTOM_RIGHT }}"
                                                        class="form-check-input" required @checked($widgetPosition == Status::BOTTOM_RIGHT)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_position_{{ Status::BOTTOM_CENTER }}">
                                                    @lang('Bottom Center')
                                                    <input type="radio" name="widget_position"
                                                        value="{{ Status::BOTTOM_CENTER }}"
                                                        id="widget_position_{{ Status::BOTTOM_CENTER }}"
                                                        class="form-check-input" required @checked($widgetPosition == Status::BOTTOM_CENTER)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_position_{{ Status::CENTER_LEFT }}">
                                                    @lang('Center Left')
                                                    <input type="radio" name="widget_position"
                                                        value="{{ Status::CENTER_LEFT }}"
                                                        id="widget_position_{{ Status::CENTER_LEFT }}"
                                                        class="form-check-input" required @checked($widgetPosition == Status::CENTER_LEFT)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_position_{{ Status::CENTER_RIGHT }}">
                                                    @lang('Center Right')
                                                    <input type="radio" name="widget_position"
                                                        value="{{ Status::CENTER_RIGHT }}"
                                                        id="widget_position_{{ Status::CENTER_RIGHT }}"
                                                        class="form-check-input" required @checked($widgetPosition == Status::CENTER_RIGHT)>
                                                </label>
                                                <label class="form-check-label custom-radio"
                                                    for="widget_position_{{ Status::CENTER }}">
                                                    @lang('Center')
                                                    <input type="radio" name="widget_position"
                                                        value="{{ Status::CENTER }}"
                                                        id="widget_position_{{ Status::CENTER }}"
                                                        class="form-check-input" required @checked($widgetPosition == Status::CENTER)>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="widget-section widget-section--divider">
                                                <h6 class="widget-section__title">@lang('Home Screen')</h6>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label">@lang('User Image')</label>
                                            <div class="setting-widget-suboption">
                                                <label class="upload-box" for="home-user-image">
                                                    <img src="{{ $widgetStyle->home_user_image ?? '' ? getImage(getFilePath('widgetImage') . '/' . ($widgetStyle->home_user_image ?? ''), getFileSize('widgetImage')) : asset('assets/images/avatar.png') }}"
                                                        class="image-holder home-user-holder">
                                                    <span class="upload-btn d-none">
                                                        <small>+</small>
                                                        <p>@lang('Upload Image')</p>
                                                    </span>
                                                </label>
                                                <input type="file" class="form-control" name="home_user_image"
                                                    id="home-user-image" hidden="" accept=".png,.jpg,.jpeg">
                                                <small class="add-file-text"> @lang('Supported Files:')
                                                    <b>@lang('JPEG, JPG, PNG')</b>
                                                    @lang('Image will be resized into')
                                                    <b>{{ getFileSize('widgetImage') }}</b>@lang('px')
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label">@lang('Heading')</label>
                                            <input type="text" name="home_heading"
                                                value="{{ old('home_heading', $widgetStyle->home_heading ?? 'Hello!, We\'re here to help') }}"
                                                class="form-control form--control form--control-sm"
                                                placeholder="@lang('Hi! Chat With Us')">
                                        </div>

                                        <div class="col-12">
                                            <label class="form--label">@lang('Message')</label>
                                            <textarea class="form--control form--control-sm" name="home_message" rows="3"
                                                placeholder="@lang('Write your message here...')">{{ old('home_message', $widgetStyle->home_message ?? 'We\'re online and ready to assist you. Send us a message to start the conversation.') }}</textarea>
                                        </div>

                                        <div class="col-12">
                                            <div class="widget-section widget-section--divider">
                                                <h6 class="widget-section__title">@lang('Message')</h6>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label" for="welcome-message">@lang('Welcome Message')</label>
                                            <textarea class="form--control setting_welcome__massage" rows="3" name="welcome_message" id="welcome-message"
                                                placeholder="@lang('write your message here...')">{{ old('welcome_message', $organization->welcome_message ?? '') }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label required">
                                                @lang('Welcome Message Status')
                                                <i class="las la-info-circle" title="@lang('Automatically send a welcome message when a visitor comes to your website.')">
                                                </i>
                                            </label>
                                            <div class="d-flex justify-content-between">
                                                <div class="d-flex gap-3 role-section flex-wrap widget-toggle-group">
                                                    <label for="messageEnable" class="form-check-label custom-radio"
                                                        @if (!$organization->pricing_plan_id) title="@lang('Please subscribe to a plan to enable this widget')" @endif>
                                                        @lang('Enabled')
                                                        <input type="radio" name="welcome_message_status"
                                                            value="{{ Status::YES }}" id="messageEnable"
                                                            class="form-check-input" required @checked(old('welcome_message_status', $organization->welcome_message_status ?? Status::NO) == Status::YES &&
                                                                    $organization->pricing_plan_id)
                                                            @disabled(!$organization->pricing_plan_id)>
                                                    </label>
                                                    <label for="messageDisabled" class="form-check-label custom-radio">
                                                        @lang('Disabled')
                                                        <input type="radio" name="welcome_message_status"
                                                            value="{{ Status::NO }}" id="messageDisabled"
                                                            class="form-check-input" required
                                                            @checked(old('welcome_message_status', $organization->welcome_message_status ?? Status::NO) == Status::NO ||
                                                                    !$organization->pricing_plan_id)>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form--label required">
                                                @lang('AI Auto Reply')
                                                <i class="las la-info-circle" title="@lang('No agents are currently active. AI will automatically reply to visitor messages based on your organization information and configured knowledge.')">
                                                </i>
                                            </label>
                                            <div class="d-flex justify-content-between">
                                                <div class="d-flex gap-3 role-section flex-wrap widget-toggle-group">
                                                    <label for="aiAutoReplyEnable" class="form-check-label custom-radio"
                                                        @if (!$organization->pricing_plan_id || ($organization->pricingPlan?->ai_auto_replay ?? Status::NO) != Status::YES) title="@lang('AI auto reply is not available in your current plan')" @endif>
                                                        @lang('Enabled')
                                                        <input type="radio" name="ai_auto_replay"
                                                            value="{{ Status::YES }}" id="aiAutoReplyEnable"
                                                            class="form-check-input" required @checked(old('ai_auto_replay', $organization->ai_auto_replay ?? Status::NO) == Status::YES &&
                                                                    $organization->pricing_plan_id &&
                                                                    ($organization->pricingPlan?->ai_auto_replay ?? Status::NO) == Status::YES)
                                                            @disabled(!$organization->pricing_plan_id || ($organization->pricingPlan?->ai_auto_replay ?? Status::NO) != Status::YES)>
                                                    </label>
                                                    <label for="aiAutoReplyDisabled"
                                                        class="form-check-label custom-radio">
                                                        @lang('Disabled')
                                                        <input type="radio" name="ai_auto_replay"
                                                            value="{{ Status::NO }}" id="aiAutoReplyDisabled"
                                                            class="form-check-input" required
                                                            @checked(old('ai_auto_replay', $organization->ai_auto_replay ?? Status::NO) == Status::NO ||
                                                                    !$organization->pricing_plan_id ||
                                                                    ($organization->pricingPlan?->ai_auto_replay ?? Status::NO) != Status::YES)>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="widget-code" class="form--label d-flex justify-content-between">
                                                <div>
                                                    @include('Template::partials.icons.bracket')
                                                    <span>@lang('Here is your widget code')</span>
                                                </div>

                                                <button class="copy__btn" type="button" id="copyWidgetCode">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        width="24" height="24" color="currentColor"
                                                        fill="none" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path
                                                            d="M9 15C9 12.1716 9 10.7574 9.87868 9.87868C10.7574 9 12.1716 9 15 9L16 9C18.8284 9 20.2426 9 21.1213 9.87868C22 10.7574 22 12.1716 22 15V16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H15C12.1716 22 10.7574 22 9.87868 21.1213C9 20.2426 9 18.8284 9 16L9 15Z" />
                                                        <path
                                                            d="M16.9999 9C16.9975 6.04291 16.9528 4.51121 16.092 3.46243C15.9258 3.25989 15.7401 3.07418 15.5376 2.90796C14.4312 2 12.7875 2 9.5 2C6.21252 2 4.56878 2 3.46243 2.90796C3.25989 3.07417 3.07418 3.25989 2.90796 3.46243C2 4.56878 2 6.21252 2 9.5C2 12.7875 2 14.4312 2.90796 15.5376C3.07417 15.7401 3.25989 15.9258 3.46243 16.092C4.51121 16.9528 6.04291 16.9975 9 16.9999" />
                                                    </svg>
                                                </button>
                                            </label>
                                            <textarea class="form-control form--control widget-code" id="widget-code" rows="6" readonly>@include('Template::partials.widget_code')</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6">
                                    @include('Template::partials.widget_preview')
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
            'use strict';

            $('#copyWidgetCode').on('click', function() {
                var copyText = document.getElementsByClassName("widget-code");
                copyText = copyText[0];
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                document.execCommand("copy");
                copyText.blur();
                this.classList.add('copied');
                setTimeout(() => this.classList.remove('copied'), 1500);
            });

            function toggleWidgetIconOptions() {
                const BAR_HORIZONTAL = "{{ $barHorizontal }}";
                const BAR_VERTICAL = "{{ $barVertical }}";
                const selected = $('input[name="widget_icon"]:checked').val();
                const barSection = $('.bar-section');
                const imageSection = $('.image-section');
                const isBar = [BAR_HORIZONTAL, BAR_VERTICAL].includes(selected);

                barSection.toggleClass('d-none', !isBar);
                imageSection.toggleClass('d-none', selected !== "{{ Status::IMAGE }}");

                $('input[name="bar_icon_text"]').prop('required', isBar);
                $('input[name="image_heading"], input[name="image_subheading"]').prop('required', selected ===
                    "{{ Status::IMAGE }}");
            }

            const previewHeading = $('.widget-preview .widget-header-title');
            const previewMessage = $('.widget-preview .profile-message-text');
            const previewIconStage = $('.widget-preview-icon-stage');
            const previewIconButton = $('.widget-preview').closest('.setting-widget__body').find('.chate-icon');
            const defaultHeadingHtml = previewHeading.html();
            const defaultMessageHtml = previewMessage.html();

            function updatePreviewHeading() {
                const value = $('input[name="home_heading"]').val() || '';
                if (value.trim()) {
                    previewHeading.text(value);
                } else {
                    previewHeading.html(defaultHeadingHtml);
                }
            }

            function updatePreviewMessage() {
                const value = $('textarea[name="home_message"]').val() || '';
                if (value.trim()) {
                    const safe = $('<div>').text(value).html().replace(/\r?\n/g, '<br>');
                    previewMessage.html(safe);
                } else {
                    previewMessage.html(defaultMessageHtml);
                }
            }

            function getSelectedBackgroundColor() {
                const inputColor = $('input[name="background_color"]').val();
                return (inputColor || '#6ec1f2').trim();
            }

            function getSelectedTextColor() {
                const inputColor = $('input[name="text_color"]').val();
                return (inputColor || '#181609').trim();
            }

            function setIconCircle() {
                const iconColor = getSelectedTextColor();
                previewIconButton.attr('style', '');
                previewIconButton.css({
                    'background-color': getSelectedBackgroundColor(),
                    'border-radius': '50%',
                    'width': '60px',
                    'height': '60px',
                    'display': 'flex',
                    'align-items': 'center',
                    'justify-content': 'center',
                });
                previewIconButton.html(`
                    <svg width="20" height="20" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.59326 11.1187C8.96659 10.9994 10.7035 10.9993 13.0371 10.9993H16.2963C20.8597 10.9993 23.1415 10.9993 24.8844 11.8921C26.4176 12.6773 27.6641 13.9303 28.4453 15.4714C29.3334 17.2234 29.3334 19.517 29.3334 24.104V28.5249C29.3334 28.9831 29.3334 29.2121 29.3242 29.4057C29.1818 32.4308 27.415 35.0223 24.8791 36.3201L27.3928 38.1131C29.0336 39.2835 31.1898 37.5933 30.4409 35.7237C29.9103 34.3993 30.8871 32.9588 32.3155 32.9588H33.4186C37.2376 32.9588 40.3334 29.8673 40.3334 26.0536V18.3124C40.3334 13.1857 40.3334 10.6223 39.3342 8.66418C38.4555 6.94174 37.0532 5.54137 35.3284 4.66373C33.3674 3.66602 30.8006 3.66602 25.6667 3.66602H22C16.8662 3.66602 14.2993 3.66602 12.3385 4.66373C10.6136 5.54137 9.21131 6.94174 8.33248 8.66418C7.97115 9.37234 7.7405 10.1596 7.59326 11.1187Z" fill="${iconColor}"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M26.7228 16.7799C27.4999 18.3258 27.4999 20.3496 27.4999 24.397V28.2978C27.4999 28.7019 27.4999 28.9041 27.4918 29.0748C27.3181 32.7973 24.38 35.7756 20.7074 35.9518C20.5389 35.9598 20.3166 35.9598 19.8718 35.9598L19.7576 35.96C18.3028 35.9694 16.8857 36.4297 15.6965 37.2791L15.6208 37.3337L11.8981 40.0291C10.6219 40.9531 8.94495 39.6186 9.5274 38.1428C9.93999 37.0972 9.18035 35.9598 8.06941 35.9598H7.21135C4.24112 35.9598 1.83325 33.5191 1.83325 30.5084V24.397C1.83325 20.3496 1.83325 18.3258 2.61033 16.7799C3.29387 15.4201 4.38457 14.3145 5.7261 13.6217C7.25121 12.834 9.24769 12.834 13.2407 12.834H16.0925C20.0856 12.834 22.0821 12.834 23.607 13.6217C24.9487 14.3145 26.0393 15.4201 26.7228 16.7799ZM9.16658 27.5007C10.1791 27.5007 10.9999 26.6799 10.9999 25.6673C10.9999 24.6548 10.1791 23.834 9.16658 23.834C8.15407 23.834 7.33325 24.6548 7.33325 25.6673C7.33325 26.6799 8.15407 27.5007 9.16658 27.5007ZM16.4999 25.6673C16.4999 26.6799 15.6791 27.5007 14.6666 27.5007C13.6541 27.5007 12.8333 26.6799 12.8333 25.6673C12.8333 24.6548 13.6541 23.834 14.6666 23.834C15.6791 23.834 16.4999 24.6548 16.4999 25.6673ZM20.1666 27.5007C21.1791 27.5007 21.9999 26.6799 21.9999 25.6673C21.9999 24.6548 21.1791 23.834 20.1666 23.834C19.154 23.834 18.3333 24.6548 18.3333 25.6673C18.3333 26.6799 19.154 27.5007 20.1666 27.5007Z" fill="${iconColor}"></path>
                    </svg>
                `);
            }

            const defaultBarText = 'Support Chat';

            function setIconBar(type) {
                const BAR_VERTICAL = '{{ $barVertical }}';
                const isVertical = type === BAR_VERTICAL;
                const iconColor = getSelectedTextColor();
                const text = $('input[name="bar_icon_text"]').val() || defaultBarText;
                const displayText = isVertical ? text.replace(/\s+/g, '\u00A0') : text;
                previewIconButton.attr('style', '');
                previewIconButton.css({
                    'background-color': getSelectedBackgroundColor(),
                    'border-radius': isVertical ? '5px 0 0 5px' : '5px 5px 0 0',
                    'width': isVertical ? '35px' : '200px',
                    'height': isVertical ? '140px' : '35px',
                    'display': 'flex',
                    'align-items': isVertical ? 'center' : 'center',
                    'justify-content': isVertical ? 'center' : 'flex-start',
                    'flex-direction': isVertical ? 'column' : 'row',
                    'gap': isVertical ? '8px' : '10px',
                    'padding': isVertical ? '8px 6px' : '0 10px',
                });
                previewIconButton.html(`
                    <svg width="20" height="20" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.59326 11.1187C8.96659 10.9994 10.7035 10.9993 13.0371 10.9993H16.2963C20.8597 10.9993 23.1415 10.9993 24.8844 11.8921C26.4176 12.6773 27.6641 13.9303 28.4453 15.4714C29.3334 17.2234 29.3334 19.517 29.3334 24.104V28.5249C29.3334 28.9831 29.3334 29.2121 29.3242 29.4057C29.1818 32.4308 27.415 35.0223 24.8791 36.3201L27.3928 38.1131C29.0336 39.2835 31.1898 37.5933 30.4409 35.7237C29.9103 34.3993 30.8871 32.9588 32.3155 32.9588H33.4186C37.2376 32.9588 40.3334 29.8673 40.3334 26.0536V18.3124C40.3334 13.1857 40.3334 10.6223 39.3342 8.66418C38.4555 6.94174 37.0532 5.54137 35.3284 4.66373C33.3674 3.66602 30.8006 3.66602 25.6667 3.66602H22C16.8662 3.66602 14.2993 3.66602 12.3385 4.66373C10.6136 5.54137 9.21131 6.94174 8.33248 8.66418C7.97115 9.37234 7.7405 10.1596 7.59326 11.1187Z" fill="${iconColor}"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M26.7228 16.7799C27.4999 18.3258 27.4999 20.3496 27.4999 24.397V28.2978C27.4999 28.7019 27.4999 28.9041 27.4918 29.0748C27.3181 32.7973 24.38 35.7756 20.7074 35.9518C20.5389 35.9598 20.3166 35.9598 19.8718 35.9598L19.7576 35.96C18.3028 35.9694 16.8857 36.4297 15.6965 37.2791L15.6208 37.3337L11.8981 40.0291C10.6219 40.9531 8.94495 39.6186 9.5274 38.1428C9.93999 37.0972 9.18035 35.9598 8.06941 35.9598H7.21135C4.24112 35.9598 1.83325 33.5191 1.83325 30.5084V24.397C1.83325 20.3496 1.83325 18.3258 2.61033 16.7799C3.29387 15.4201 4.38457 14.3145 5.7261 13.6217C7.25121 12.834 9.24769 12.834 13.2407 12.834H16.0925C20.0856 12.834 22.0821 12.834 23.607 13.6217C24.9487 14.3145 26.0393 15.4201 26.7228 16.7799ZM9.16658 27.5007C10.1791 27.5007 10.9999 26.6799 10.9999 25.6673C10.9999 24.6548 10.1791 23.834 9.16658 23.834C8.15407 23.834 7.33325 24.6548 7.33325 25.6673C7.33325 26.6799 8.15407 27.5007 9.16658 27.5007ZM16.4999 25.6673C16.4999 26.6799 15.6791 27.5007 14.6666 27.5007C13.6541 27.5007 12.8333 26.6799 12.8333 25.6673C12.8333 24.6548 13.6541 23.834 14.6666 23.834C15.6791 23.834 16.4999 24.6548 16.4999 25.6673ZM20.1666 27.5007C21.1791 27.5007 21.9999 26.6799 21.9999 25.6673C21.9999 24.6548 21.1791 23.834 20.1666 23.834C19.154 23.834 18.3333 24.6548 18.3333 25.6673C18.3333 26.6799 19.154 27.5007 20.1666 27.5007Z" fill="${iconColor}"></path>
                    </svg>
                    <span style="color:${getSelectedTextColor()}; ${isVertical ? 'writing-mode: vertical-rl; transform: rotate(180deg); font-size:12px; white-space:nowrap; line-height:1;' : ''}">${displayText}</span>
                `);
            }

            function setIconImage(imgSrc) {
                previewIconButton.attr('style', '');
                previewIconButton.css({
                    'background-color': 'transparent',
                    'border-radius': '0',
                    'width': '60px',
                    'height': '60px',
                    'display': 'flex',
                    'align-items': 'center',
                    'justify-content': 'center',
                });
                const src = imgSrc || $('.widget-icon-holder').attr('src') || '';
                if (!src) {
                    setIconCircle();
                    return;
                }
                previewIconButton.html(`
                    <span style="position:relative; width:60px; height:60px; border-radius:50%; overflow:hidden; display:inline-block;">
                        <img src="${src}" alt="image" style="width:100%; height:100%; object-fit:cover;">
                        <span style="width:10px; height:10px; background-color:#119f34; border-radius:50%; position:absolute; top:4px; right:2px;"></span>
                    </span>
                `);
            }

            function updateIconPositionPreview() {
                const position = $('input[name="widget_position"]:checked').val() || 'bottom_right';
                if (previewIconStage.length) {
                    previewIconStage.attr('data-icon-position', position);
                }
            }

            function updateIconPreview() {
                const BAR_HORIZONTAL = '{{ $barHorizontal }}';
                const BAR_VERTICAL = '{{ $barVertical }}';
                const type = $('input[name="widget_icon"]:checked').val();
                if ([BAR_HORIZONTAL, BAR_VERTICAL].includes(type)) {
                    setIconBar(type);
                } else if (type === "{{ Status::IMAGE }}") {
                    setIconImage();
                } else {
                    setIconCircle();
                }
            }

            function handleIconImagePreviewInput(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(ev) {
                    $('.widget-icon-holder')
                        .attr('src', ev.target.result)
                        .removeClass('d-none');
                    $('.image-section .upload-btn').addClass('d-none');
                    setIconImage(ev.target.result);
                };
                reader.readAsDataURL(file);
            }

            function handleHomeImagePreviewInput(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function(ev) {
                    $('.home-user-holder').attr('src', ev.target.result);
                    $('.widget-preview .avatar-profile img').attr('src', ev.target.result);
                };
                reader.readAsDataURL(file);
            }

            function updateWidgetColorPreview() {
                const bgColor = getSelectedBackgroundColor();
                const textColor = getSelectedTextColor();
                $('.widget-preview').css('--widget-color', bgColor);
                $('.widget-preview').css('--widget-text-color', textColor);
                $('.widget-preview').find('.widget-header-title, .chat-btn').css('color', textColor);
                updateIconPreview();
            }

            function syncPickerState(pickerSelector, inputSelector) {
                const picker = $(pickerSelector);
                const input = $(inputSelector);
                if (!picker.length || !input.length) return;

                const value = (input.val() || '').toLowerCase();
                picker.find('.color-code').text(value);

                let matched = false;
                picker.find('.color').each(function() {
                    const preset = (($(this).data('color') || '') + '').toLowerCase();
                    const isMatch = preset === value;
                    $(this).toggleClass('active', isMatch);
                    if (isMatch) matched = true;
                });

                if (!matched) {
                    picker.find('.color').removeClass('active');
                }
            }

            $(document).on('change', 'input[name="widget_icon"]', function() {
                toggleWidgetIconOptions();
                updateIconPreview();
            });
            $(document).on('keyup change', 'input[name="home_heading"]', updatePreviewHeading);
            $(document).on('keyup change', 'textarea[name="home_message"]', updatePreviewMessage);
            $(document).on('keyup change', 'input[name="bar_icon_text"]', updateIconPreview);
            $(document).on('change', 'input[name="widget_position"]', updateIconPositionPreview);
            $(document).on('change', '#widget-icon-image', handleIconImagePreviewInput);
            $(document).on('change', '#home-user-image', handleHomeImagePreviewInput);
            $(document).on('change input', 'input[name="background_color"], input[name="text_color"]',
                updateWidgetColorPreview);
            $(document).on('click', '.color-picker-bg .color', function() {
                const c = $(this).data('color');
                if (c) {
                    $('input[name="background_color"]').val(c).trigger('input');
                }
                syncPickerState('.color-picker-bg', 'input[name="background_color"]');
                updateWidgetColorPreview();
            });
            $(document).on('click', '.color-picker-text .color', function() {
                const c = $(this).data('color');
                if (c) {
                    $('input[name="text_color"]').val(c).trigger('input');
                }
                syncPickerState('.color-picker-text', 'input[name="text_color"]');
                updateWidgetColorPreview();
            });
            $(document).on('input change', 'input[name="background_color"]', function() {
                syncPickerState('.color-picker-bg', 'input[name="background_color"]');
            });
            $(document).on('input change', 'input[name="text_color"]', function() {
                syncPickerState('.color-picker-text', 'input[name="text_color"]');
            });

            toggleWidgetIconOptions();
            updatePreviewHeading();
            updatePreviewMessage();
            updateIconPreview();
            updateIconPositionPreview();
            syncPickerState('.color-picker-bg', 'input[name="background_color"]');
            syncPickerState('.color-picker-text', 'input[name="text_color"]');
            updateWidgetColorPreview();
        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .widget-section {
            padding-bottom: 6px;
        }

        .widget-section--divider {
            margin-top: 6px;
            padding-top: 12px;
            border-top: 1px dashed hsl(var(--black) / 0.08);
        }

        .widget-section__title {
            font-size: 14px;
            font-weight: 600;
            color: hsl(var(--black) / 0.7);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin: 0;
        }

        .color-picker {
            gap: 12px;
            flex-wrap: wrap;
        }

        .color {
            --color-wh: 42px;
            border-radius: 10px;
        }

        .color.black {
            background: #000000;
        }

        .widget-preview-icon-stage {
            width: 100%;
            max-width: 380px;
            height: 230px;
            border-radius: 20px;
            background: #fff;
            position: relative;
            margin-left: auto;
            margin-top: 14px;
            box-shadow: 0px 7px 29px rgba(100, 100, 111, 0.2);
            overflow: hidden;

        }

        .widget-preview-icon-stage .chate-icon {
            margin: 0;
            position: absolute;
        }

        .widget-preview-icon-stage[data-icon-position="bottom_left"] .chate-icon {
            left: 14px;
            bottom: 14px;
        }

        .widget-preview-icon-stage[data-icon-position="bottom_right"] .chate-icon {
            right: 14px;
            bottom: 14px;
        }

        .widget-preview-icon-stage[data-icon-position="bottom_center"] .chate-icon {
            left: 50%;
            bottom: 14px;
            transform: translateX(-50%);
        }

        .widget-preview-icon-stage[data-icon-position="center_left"] .chate-icon {
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
        }

        .widget-preview-icon-stage[data-icon-position="center_right"] .chate-icon {
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
        }

        .widget-preview-icon-stage[data-icon-position="center"] .chate-icon {
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
@endpush
