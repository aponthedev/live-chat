@props(['heading' => '', 'subheading' => ''])

<div class="col-12">
    <div class="empty-card">
        <h3 class="empty-card__heading">{{ __($heading) }}</h3>

        @if ($subheading)
            <p class="empty-card__description">{{ __($subheading) }}</p>
        @endif
    </div>
</div>