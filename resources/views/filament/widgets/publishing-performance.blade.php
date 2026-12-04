<x-filament-widgets::widget class="fi-wi lg-dash-widget">
    <div class="lg-dash-card">
        <header class="lg-dash-card__header">
            <h3 class="lg-dash-card__title">Publishing performance</h3>
            <p class="lg-dash-card__subtitle">
                Monitor the core modules that drive content, publishing, and admin operations you can access.
            </p>
        </header>

        @if ($metrics === [])
            <p class="lg-dash-empty">No publishing modules are available for your role.</p>
        @else
            <div class="lg-dash-metrics">
                @foreach ($metrics as $metric)
                    <a
                        href="{{ $metric['url'] ?? '#' }}"
                        @class([
                            'lg-dash-metric',
                            'lg-dash-metric--link' => filled($metric['url'] ?? null),
                        ])
                    >
                        <div class="lg-dash-metric__icon">
                            <x-filament::icon :icon="$metric['icon']" class="h-6 w-6" />
                        </div>
                        <div class="lg-dash-metric__body">
                            <span class="lg-dash-metric__label">{{ $metric['label'] }}</span>
                            <span class="lg-dash-metric__count">{{ number_format($metric['count']) }}</span>
                            <span @class([
                                'lg-dash-metric__sublabel',
                                'lg-dash-metric__sublabel--'.$metric['sublabel_tone'],
                            ])>
                                {{ $metric['sublabel'] }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-widgets::widget>