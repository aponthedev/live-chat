<div class="dash-inbox-header">
    <div class="dash-inbox-header__left">
        <div>
            @include('Template::partials.icons.conversations')
            <span>@lang('Inbox')</span>
        </div>
        <button class="inbox-sidebar-toggle">
            <i class="fa-solid fa-angles-right"></i>
        </button>
    </div>
    <div class="dash-inbox-header__right">
        <form class="dash-inbox-header__search">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="input-group input--group">
                <input type="search" class="form-control form--control form--control-sm" name="search"
                    value="{{ request('search') }}" placeholder="@lang('Search by UID, name, ip')">
                <button class="input-group-text" type="submit">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.2845 11.3604L13.5999 13.6004M12.8532 7.62706C12.8532 10.5137 10.5132 12.8537 7.62657 12.8537C4.73996 12.8537 2.3999 10.5137 2.3999 7.62706C2.3999 4.74045 4.73996 2.40039 7.62657 2.40039C10.5132 2.40039 12.8532 4.74045 12.8532 7.62706Z"
                            stroke="#181609" stroke-width="1.5" stroke-linecap="round" />
                    </svg>

                </button>
            </div>
        </form>
        <div class=" dash-inbox-header__action">
            <a class="filter-dropdown__btn" href="#offcanvasRight" data-bs-toggle="offcanvas" role="button">
                @include('Template::partials.icons.filter')
                <span>@lang('Filters')</span>
            </a>
            @if ($chats->hasPages())
                <div class="pagination__wrapper">
                    <span class="text--black fs-14">
                        @lang('Page') {{ $chats->currentPage() }} @lang('of')
                        {{ $chats->lastPage() }}
                    </span>
                    {{ paginateLinks($chats) }}
                </div>
            @endif
        </div>
    </div>
</div>
