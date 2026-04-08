@props(['value' => '', 'label' => '', 'id' => null, 'disable_options' => [], 'limit_days' => null])
@php
    if (!isset($__df_id)) {
        $__df_id = $id ?? ('df-' . \Illuminate\Support\Str::uuid());
    }
    $value = $value ?? '';
    $label = $label ?? '';
    $disable_options = $disable_options ?? [];
    $limit_days = $limit_days ?? null;
@endphp
@php
    $limitDays = $limit_days;
    if ($limitDays === null && auth()->check()) {
        $limitDays = myOrganization()->pricingPlan?->chat_history ?? null;
    }
    $limitDays = is_numeric($limitDays) ? (int) $limitDays : null;
@endphp

<div id="{{ $__df_id }}" class="datepicker-wrapper" data-date-filter>
    <div class="datepicker-inner">
        <label for="date_label" class="datepicker-content">
            @include('Template::partials.icons.calendar')
            <input name="date_label" type="search" class="form--control date-range" placeholder="@lang('Select Range')"
                autocomplete="off" value="{{ $label }}" readonly>
        </label>
        <input type="hidden" name="date" class="date-range-value" value="{{ $value }}">
    </div>
</div>


@push('script')
    <script>
        (function($) {
            "use strict"

            const $root = $('#{{ $__df_id }}');
            const $input = $root.find('.date-range');
            const $hidden = $root.find('.date-range-value');

            var allowOptions = {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 15 Days': [moment().subtract(14, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month')
                    .endOf('month')
                ],
                'Last 6 Months': [moment().subtract(6, 'months').startOf('month'), moment().endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
            };

            const disAllowOptions = JSON.parse(`<?php echo json_encode($disable_options); ?>`);

            const limitDays = Number(JSON.parse(`<?php echo json_encode($limitDays); ?>`));
            const hasLimit = Number.isFinite(limitDays) && limitDays > 0 && limitDays !== -1;
            const minDate = hasLimit ? moment().subtract(limitDays - 1, 'days') : null;

            var filteredOptions = {};
            Object.keys(allowOptions).forEach(function(key) {
                if (disAllowOptions.includes(key)) {
                    return;
                }
                if (!hasLimit) {
                    filteredOptions[key] = allowOptions[key];
                    return;
                }

                const range = allowOptions[key];
                const days = range[1].diff(range[0], 'days') + 1;
                if (days <= limitDays) {
                    filteredOptions[key] = range;
                }
            });


            const datePicker = $input.daterangepicker({
                autoUpdateInput: false,
                applyButtonClasses: "btn btn--base btn--sm",
                cancelClass: "btn btn--secondary btn--sm",
                locale: {
                    cancelLabel: 'Clear'
                },
                showDropdowns: true,
                ranges: filteredOptions,
                maxDate: moment(),
                minDate: hasLimit ? minDate : false,
                maxSpan: hasLimit ? {
                    days: limitDays - 1
                } : false
            });
            const rangeMap = {
                'Today': [moment().startOf('day'), moment().endOf('day')],
                'Yesterday': [moment().subtract(1, 'days').startOf('day'), moment().subtract(1, 'days').endOf(
                    'day')],
                'Last 7 Days': [moment().subtract(6, 'days').startOf('day'), moment().endOf('day')],
                'Last 15 Days': [moment().subtract(14, 'days').startOf('day'), moment().endOf('day')],
                'Last 30 Days': [moment().subtract(29, 'days').startOf('day'), moment().endOf('day')],
                'This Month': [moment().startOf('month').startOf('day'), moment().endOf('month').endOf('day')],
                'Last Month': [moment().subtract(1, 'month').startOf('month').startOf('day'), moment().subtract(1,
                    'month').endOf('month').endOf('day')],
                'Last 6 Months': [moment().subtract(6, 'months').startOf('month').startOf('day'), moment().endOf(
                    'month').endOf('day')],
                'This Year': [moment().startOf('year').startOf('day'), moment().endOf('year').endOf('day')],
            };

            const formatRange = (start, end) => start.format('MMMM DD, YYYY') + ' - ' + end.format('MMMM DD, YYYY');

            const findLabelFor = (start, end) => {
                for (const [label, [rs, re]] of Object.entries(rangeMap)) {
                    if (start.isSame(rs) && end.isSame(re)) return label;
                }
                return null;
            };

            $input.on('apply.daterangepicker', (event, picker) => {
                const start = picker.startDate.clone().startOf('day');
                const end = picker.endDate.clone().endOf('day');
                const label = picker.chosenLabel && picker.chosenLabel !== 'Custom Range' ? picker.chosenLabel :
                    null;
                const display = label ?? formatRange(start, end);
                $input.val(display);
                $hidden.val(formatRange(start, end));
                $root.trigger('date-filter:change', [{
                    id: '{{ $__df_id }}',
                    value: $hidden.val(),
                    label: display
                }]);
            });

            $input.on('cancel.daterangepicker', function(event, picker) {
                $input.val('');
                $hidden.val('');
                $root.trigger('date-filter:change', [{
                    id: '{{ $__df_id }}',
                    value: '',
                    label: ''
                }]);
            });


            const initVal = $hidden.val();
            if (initVal) {
                let dateRange = initVal.split(' - ');
                const start = moment(new Date(dateRange[0])).startOf('day');
                const end = moment(new Date(dateRange[1])).endOf('day');
                $input.data('daterangepicker').setStartDate(start.toDate());
                $input.data('daterangepicker').setEndDate(end.toDate());
                const label = findLabelFor(start, end);
                $input.val(label ?? formatRange(start, end));
            }

        })(jQuery)
    </script>
@endpush
