@extends('Template::layouts.step')

@section('content')
    @php
        $sectionName = 'organization_step_two';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
        $widgetStyle = $organization->widget_style ?? (object) [];
        $backgroundColor = old('background_color', $widgetStyle->background_color ?? '#6ec1f2');
        $textColor = old('text_color', $widgetStyle->text_color ?? '#000000');
    @endphp

    <div class="process-two mt-80">
        <div class="row align-items-start justify-content-between">
            <!-- Left side -->
            <div class="col-xl-4 col-lg-6">
                <div class="widget-form">
                    <div class="form-group">
                        <label class="upload-box" for="widget-image">
                            <img src="{{ $organization->logo ? getImage(getFilePath('organization') . '/' . $organization->logo, getFileSize('organization')) : '' }}"
                                class="image-holder {{ $organization->logo ? '' : 'd-none' }}">
                            <span class="upload-btn {{ $organization->logo ? 'd-none' : '' }}">
                                <small>+</small>
                                <p>@lang('Upload Logo')</p>
                            </span>
                        </label>
                        <input type="file" class="form-control" name="logo" id="widget-image" hidden=""
                            accept=".png,.jpg,.jpeg">
                        <small class="add-file-text"> @lang('Supported Files:')
                            <b>@lang('JPEG, JPG, PNG.')</b>
                            @lang('Image will be resized into') <b>{{ getFileSize('organization') }}</b>@lang('px')
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form--label">@lang('Background Color')</label>
                        <div class="color-picker">
                            <span
                                class="color yellow {{ $backgroundColor == '#f7d046' ? 'active' : '' }}"
                                data-color="#f7d046"></span>
                            <span
                                class="color orange {{ $backgroundColor == '#f59e5b' ? 'active' : '' }}"
                                data-color="#f59e5b"></span>
                            <span
                                class="color blue {{ $backgroundColor == '#6ec1f2' ? 'active' : '' }}"
                                data-color="#6ec1f2"></span>
                            <span
                                class="color black {{ $backgroundColor == '#000000' ? 'active' : '' }}"
                                data-color="#000000"></span>
                            <label for="step-bg-color" class="form-label chart-card-color">
                                <input type="color" name="background_color" class="form-control form-control-color"
                                    id="step-bg-color" value="{{ $backgroundColor }}"
                                    title="@lang('Choose your color')">
                                <span class="color-code">{{ $backgroundColor }}</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form--label">@lang('Text Color')</label>
                        <div class="color-picker">
                            <span class="color yellow {{ $textColor == '#f7d046' ? 'active' : '' }}" data-color="#f7d046"></span>
                            <span class="color orange {{ $textColor == '#f59e5b' ? 'active' : '' }}" data-color="#f59e5b"></span>
                            <span class="color blue {{ $textColor == '#181609' ? 'active' : '' }}" data-color="#181609"></span>
                            <span class="color black {{ ($textColor == '#000000') ? 'active' : '' }}" data-color="#000000"></span>
                            <label for="step-text-color" class="form-label chart-card-color">
                                <input type="color" name="text_color" class="form-control form-control-color"
                                    id="step-text-color" value="{{ $textColor }}" title="@lang('Choose your color')">
                                <span class="color-code">{{ $textColor }}</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form--label">@lang('Welcome Message')</label>
                        <textarea class="form--control" name="welcome_message" placeholder="@lang('write your message here...')">{{ old('welcome_message', $organization->welcome_message ?? '') }}</textarea>
                    </div>
                </div>

            </div>

            <!-- Right side preview -->
            <div class="col-lg-6">
                @include('Template::partials.widget_preview')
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

            // Step-two specific background-color preview handler
            const bgInput = document.querySelector('input[name="background_color"]');
            const textInput = document.querySelector('input[name="text_color"]');
            const previewTargets = document.querySelectorAll('.widget-preview, .chate-icon');
            const bgPicker = bgInput ? bgInput.closest('.color-picker') : null;
            const textPicker = textInput ? textInput.closest('.color-picker') : null;
            const bgCode = bgPicker ? bgPicker.querySelector('.color-code') : null;
            const textCode = textPicker ? textPicker.querySelector('.color-code') : null;
            const bgPresets = bgPicker ? bgPicker.querySelectorAll('.color') : [];
            const textPresets = textPicker ? textPicker.querySelectorAll('.color') : [];

            const applyBgColor = (color) => {
                previewTargets.forEach(el => el.style.setProperty('--widget-color', color));
                if (bgCode) bgCode.textContent = color;
            };

            const applyTextColor = (color) => {
                const textTargets = document.querySelectorAll('.widget-preview .widget-header-title, .widget-preview .chat-btn');
                textTargets.forEach(el => {
                    el.style.color = color;
                });
                if (textCode) textCode.textContent = color;
            };

            const syncPresetState = (input, presets, codeEl) => {
                if (!input) return;
                const value = (input.value || '').toLowerCase();
                if (codeEl) codeEl.textContent = value;

                let matched = false;
                presets.forEach(item => {
                    const preset = ((item.dataset.color || '') + '').toLowerCase();
                    const isMatch = preset === value;
                    item.classList.toggle('active', isMatch);
                    if (isMatch) matched = true;
                });
                if (!matched) {
                    presets.forEach(item => item.classList.remove('active'));
                }
            };

            if (bgInput) {
                applyBgColor(bgInput.value || '#6ec1f2');
                syncPresetState(bgInput, bgPresets, bgCode);

                bgPresets.forEach(item => {
                    item.addEventListener('click', () => {
                        const color = item.dataset.color;
                        if (!color) return;
                        bgInput.value = color;
                        syncPresetState(bgInput, bgPresets, bgCode);
                        applyBgColor(color);
                    });
                });

                bgInput.addEventListener('input', () => {
                    syncPresetState(bgInput, bgPresets, bgCode);
                    applyBgColor(bgInput.value || '#6ec1f2');
                });
            }

            if (textInput) {
                applyTextColor(textInput.value || '#181609');
                syncPresetState(textInput, textPresets, textCode);

                textPresets.forEach(item => {
                    item.addEventListener('click', () => {
                        const color = item.dataset.color;
                        if (!color) return;
                        textInput.value = color;
                        syncPresetState(textInput, textPresets, textCode);
                        applyTextColor(color);
                    });
                });

                textInput.addEventListener('input', () => {
                    syncPresetState(textInput, textPresets, textCode);
                    applyTextColor(textInput.value || '#181609');
                });
            }

        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .color.black {
            background: #000000;
        }
    </style>
@endpush
