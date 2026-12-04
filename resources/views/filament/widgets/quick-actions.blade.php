<x-filament-widgets::widget class="fi-wi lg-dash-widget">
    <div class="lg-dash-card lg-dash-card--fill">
        <header class="lg-dash-card__header">
            <p class="lg-dash-card__eyebrow">Quick actions</p>
            <h3 class="lg-dash-card__title">Move key tasks forward</h3>
        </header>

        <div class="lg-dash-quick-actions">
            @foreach ($actions as $action)
                <a href="{{ $action['url'] }}" class="lg-dash-quick-action">
                    <span class="lg-dash-quick-action__icon">
                        <x-filament::icon :icon="$action['icon']" class="h-5 w-5" />
                    </span>
                    <span class="lg-dash-quick-action__text">
                        <span class="lg-dash-quick-action__label">{{ $action['label'] }}</span>
                        <span class="lg-dash-quick-action__desc">{{ $action['description'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>

        <div class="lg-dash-coverage">
            <span class="lg-dash-coverage__percent">{{ $coverage['percent'] }}%</span>
            <span class="lg-dash-coverage__label">{{ $coverage['label'] }}</span>
        </div>
    </div>
</x-filament-widgets::widget>