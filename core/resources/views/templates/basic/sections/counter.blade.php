@php
    $counterContent = getContent('counter.content', true)?->data_values ?? null;
    $counterElements = getContent('counter.element')->pluck('data_values') ?? [];
@endphp


<section class="counter-section">
    <div class="container">
        <div class="counter__wrapper">

            <div class="row g-4 justify-content-center text-center">
                @foreach ($counterElements as $element)
                    @php
                        $counterType = explode('_', $element->counter_type ?? '');
                    @endphp
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="stat-card">

                            <h3 class="stat-card__value">
                                @if (isset($counterType[1]))
                                    {{ $counterType[0] }}
                                @endif
                                <span class="odometer" data-odometer-final="{{ $element->counter_digit ?? 0 }}">0</span>
                                {{ $counterType[1] ?? ($counterType[0] ?? '') }}
                            </h3>
                            <p class="stat-card__label">{{ __($element->title ?? '') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
