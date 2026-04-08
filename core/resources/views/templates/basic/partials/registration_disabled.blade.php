<div class="register-disable-image">
    <img class="fit-image" src="{{ frontendImage('register_disable', $content->image ?? '', '280x280') }}" alt="">
</div>

<div class="text-center">
    <h5 class="register-disable-title">{{ __($content->heading) }}</h5>
    <p class="register-disable-desc">
        {{ __($content->subheading ?? '') }}
    </p>
    <a href="{{ $content->button_url ?? '' }}"
        class="register-disable-footer-link btn btn--base">{{ __($content->button_name ?? '') }}</a>
</div>
</div>
