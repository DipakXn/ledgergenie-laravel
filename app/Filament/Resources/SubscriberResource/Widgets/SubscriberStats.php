<?php

namespace App\Filament\Resources\SubscriberResource\Widgets;

use App\Filament\Support\ListHeaderStatsWidget;
use App\Modules\Newsletter\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SubscriberStats extends ListHeaderStatsWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $now = now();
        $total = Subscriber::query()->count();
        $active = Subscriber::query()->where('is_active', true)->count();
        $inactive = Subscriber::query()->where('is_active', false)->count();
        $thisMonth = Subscriber::query()
            ->whereMonth('subscribed_at', $now->month)
            ->whereYear('subscribed_at', $now->year)
            ->count();

        return [
            Stat::make('Total', number_format($total))
                ->icon('heroicon-o-inbox-stack')
                ->description('All submissions')
                ->descriptionIcon('heroicon-m-queue-list')
                ->color('primary'),
            Stat::make('Active', number_format($active))
                ->icon('heroicon-o-check-circle')
                ->description('Currently subscribed')
                ->descriptionIcon('heroicon-m-check')
                ->color('success'),
            Stat::make('Inactive', number_format($inactive))
                ->icon('heroicon-o-pause-circle')
                ->description('No longer active')
                ->descriptionIcon('heroicon-m-minus-circle')
                ->color('gray'),
            Stat::make('This month', number_format($thisMonth))
                ->icon('heroicon-o-calendar')
                ->description($now->format('F Y'))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
        ];
    }
}
