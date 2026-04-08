@extends('admin.layouts.app')

@section('panel')
    <div class="row mb-none-30">
        <div class="col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Site Title')</label>
                                    <input class="form-control" type="text" name="site_name" required
                                        value="{{ gs('site_name') }}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Currency')</label>
                                    <input class="form-control" type="text" name="cur_text" required
                                        value="{{ gs('cur_text') }}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Currency Symbol')</label>
                                    <input class="form-control" type="text" name="cur_sym" required
                                        value="{{ gs('cur_sym') }}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Timezone')</label>
                                    <select class="select2 form-control" name="timezone">
                                        @foreach ($timezones as $key => $timezone)
                                            <option value="{{ $key }}" @selected($key == $currentTimezone)>
                                                {{ __($timezone) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Site Base Color')</label>
                                    <div class="input-group">
                                        <span class="input-group-text p-0 border-0">
                                            <input type="text" class="form-control colorPicker"
                                                value="{{ gs('base_color') }}">
                                        </span>
                                        <input type="text" class="form-control colorCode" name="base_color"
                                            value="{{ gs('base_color') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Site Secondary Color')</label>
                                    <div class="input-group">
                                        <span class="input-group-text p-0 border-0">
                                            <input type="text" class="form-control colorPicker"
                                                value="{{ gs('secondary_color') }}">
                                        </span>
                                        <input type="text" class="form-control colorCode" name="secondary_color"
                                            value="{{ gs('secondary_color') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Record to Display Per page')</label>
                                    <select class="select2 form-control" name="paginate_number"
                                        data-minimum-results-for-search="-1">
                                        <option value="20" @selected(gs('paginate_number') == 20)>@lang('20 items per page')</option>
                                        <option value="50" @selected(gs('paginate_number') == 50)>@lang('50 items per page')</option>
                                        <option value="100" @selected(gs('paginate_number') == 100)>@lang('100 items per page')</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Currency Showing Format')</label>
                                    <select class="select2 form-control" name="currency_format"
                                        data-minimum-results-for-search="-1">
                                        <option value="1" @selected(gs('currency_format') == Status::CUR_BOTH)>
                                            @lang('Show Currency Text and Symbol Both')
                                        </option>
                                        <option value="2" @selected(gs('currency_format') == Status::CUR_TEXT)>
                                            @lang('Show Currency Text Only')
                                        </option>
                                        <option value="3" @selected(gs('currency_format') == Status::CUR_SYM)>
                                            @lang('Show Currency Symbol Only')
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>
                                        @lang('Show Typing Text')
                                        <i class="las la-info-circle" title="@lang('If enabled, agents will see the visitor typing text in real time. If disabled, only a typing indicator will be shown.')">
                                        </i>
                                    </label>
                                    <select class="select2 form-control" name="show_typing_text"
                                        data-minimum-results-for-search="-1">
                                        <option value="1" @selected(gs('show_typing_text') == Status::YES)>@lang('Enable')</option>
                                        <option value="2" @selected(gs('show_typing_text') == Status::NO)>@lang('Disable')</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('Notification Sound')</label>
                                    <input type="file" class="form-control" name="notification_sound"
                                        accept="audio/mp3,audio/wav" @required(!gs('notification_sound'))>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6">
                                <div class="form-group">
                                    <label>@lang('AI Provider')</label>
                                    <select class="select2 form-control" name="ai_provider" data-minimum-results-for-search="-1"
                                        id="ai-provider-select" required>
                                        <option value="gemini" @selected(!gs('ai_provider') || gs('ai_provider') == 'gemini')>@lang('Gemini')</option>
                                        <option value="openai" @selected(gs('ai_provider') == 'openai')>@lang('OpenAI')</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6 openai-field">
                                <div class="form-group">
                                    <label>@lang('OpenAI Model')</label>
                                    <select class="select2 form-control" name="openai_model" data-minimum-results-for-search="-1">
                                        <option value="gpt-4.1-mini" @selected(gs('openai_model') == 'gpt-4.1-mini')>gpt-4.1-mini</option>
                                        <option value="gpt-4.1" @selected(gs('openai_model') == 'gpt-4.1')>gpt-4.1</option>
                                        <option value="gpt-4o-mini" @selected(gs('openai_model') == 'gpt-4o-mini')>gpt-4o-mini</option>
                                        <option value="gpt-4o" @selected(gs('openai_model') == 'gpt-4o')>gpt-4o</option>
                                        <option value="o4-mini" @selected(gs('openai_model') == 'o4-mini')>o4-mini</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6 gemini-field">
                                <div class="form-group">
                                    <label>@lang('Gemini Api Key')</label>
                                    <input type="text" class="form-control" name="gemini_api_key"
                                        value="{{ gs('gemini_api_key') }}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-sm-6 openai-field">
                                <div class="form-group">
                                    <label>@lang('OpenAI Api Key')</label>
                                    <input type="text" class="form-control" name="openai_api_key"
                                        value="{{ gs('openai_api_key') }}">
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn--primary w-100 h-45">
                                @lang('Submit')
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script-lib')
    <script src="{{ asset('assets/admin/js/spectrum.js') }}"></script>
@endpush


@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/spectrum.css') }}">
@endpush


@push('script')
    <script>
        (function($) {
            "use strict";

            $('.colorPicker').spectrum({
                color: $(this).data('color'),
                change: function(color) {
                    $(this).parent().siblings('.colorCode')
                        .val(color.toHexString().replace(/^#?/, ''));
                }
            });

            $('.colorCode').on('input', function() {
                var clr = $(this).val();
                $(this).parents('.input-group')
                    .find('.colorPicker')
                    .spectrum({
                        color: clr,
                    });
            });

            function toggleAiProviderFields() {
                const provider = $('#ai-provider-select').val();
                $('.openai-field').toggle(provider === 'openai');
                $('.gemini-field').toggle(provider === 'gemini');
            }

            $('#ai-provider-select').on('change', toggleAiProviderFields);
            toggleAiProviderFields();

        })(jQuery);
    </script>
@endpush
