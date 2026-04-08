@extends('Template::layouts.step')

@section('content')
    @php
        $sectionName = 'organization_step_one';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp

    <div class="process-one mt-80">
        <div class="row gy-2">
            <div class="col-sm-6 form-group ">
                <label class="form--label">@lang('Your Website Address')</label>
                <input type="url" name="website_address"
                    value="{{ old('website_address', $organization->domain ?? '' ? 'https://' . $organization->domain : '') }}"
                    class="form--control" placeholder="@lang('https://yourdomain.com')" required>
            </div>
            <div class="col-sm-6 form-group ">
                <label class="form--label">@lang('Your Organization Name')</label>
                <input type="text" class="form--control" placeholder="@lang('Your organization name')" name="organization_name"
                    value="{{ old('organization_name', $organization->name ?? '') }}" required>
            </div>
            <div class="col-sm-6 form-group ">
                <label class="form--label">@lang('Your Organization Address')</label>
                <input type="text" class="form--control" placeholder="@lang('Your organization Address')" name="organization_address"
                    value="{{ old('organization_address', $organization->address ?? '') }}" maxlength="255">
            </div>
            <div class="col-sm-6 form-group ">
                <label class="form--label">
                    @lang('Plan Auto Subscribe')
                    <span>
                        <i class="las la-info-circle" title="@lang('If you enable auto-subscribe, the system will automatically renew your current plan one day before it expires, using your deposit balance if sufficient funds are available.')"></i>
                    </span>
                </label>
                <select class="form-select form--select select2" name="auto_subscribe" id="auto_subscribe"
                    data-minimum-results-for-search="-1" required>
                    <option value="{{ Status::ENABLE }}" @checked(($organization->auto_subscribe ?? false) == Status::ENABLE)>@lang('Active')</option>
                    <option value="{{ Status::DISABLE }}" @checked(($organization->auto_subscribe ?? false) == Status::DISABLE)>@lang('Inactive')</option>
                </select>
            </div>
        </div>
    </div>
@endsection
