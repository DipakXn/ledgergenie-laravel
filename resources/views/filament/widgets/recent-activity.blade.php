<x-filament-widgets::widget class="fi-wi lg-dash-widget">
    <div class="lg-dash-card lg-dash-card--fill">
        <header class="lg-dash-card__header">
            <p class="lg-dash-card__eyebrow">Recent activity</p>
            <h3 class="lg-dash-card__title">Latest publishing updates</h3>
        </header>

        @if ($items === [])
            <p class="lg-dash-empty">No recent CMS updates yet.</p>
        @else
            <ul class="lg-dash-activity">
                @foreach ($items as $item)
                    <li class="lg-dash-activity__item">
                        <a href="{{ $item['url'] }}" class="lg-dash-activity__link">
                            <span class="lg-dash-activity__type">{{ strtoupper($item['type_label']) }}</span>
                            <span class="lg-dash-activity__title">{{ $item['title'] }}</span>
                            <span class="lg-dash-activity__meta">
                                <x-filament::badge
                                    :color="match ($item['status']) {
                                        'published' => 'success',
                                        'scheduled' => 'warning',
                                        default => 'gray',
                                    }"
                                >
                                    {{ $item['status_label'] }}
                                </x-filament::badge>
                                <span class="lg-dash-activity__time">{{ $item['updated_human'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-filament-widgets::widget>