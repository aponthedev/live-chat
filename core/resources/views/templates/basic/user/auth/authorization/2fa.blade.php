@extends('Template::layouts.auth')

@section('content')
    @php
        $sectionName = '2fa';
        $content = getContent($sectionName . '.content', true)->data_values ?? null;
    @endphp
    <form action="{{ route('user.2fa.verify') }}" method="POST" class="submit-form account-form__form">
        @csrf

        <div class="row">
            <div class="col-12 form-group">
                @include('Template::partials.verification_code')
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn--base w-100">
                    @lang('Submit')
                </button>
            </div>
        </div>
    </form>
@endsection