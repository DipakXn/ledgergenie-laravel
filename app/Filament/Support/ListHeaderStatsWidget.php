<?php

namespace App\Filament\Support;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

abstract class ListHeaderStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | array | null $columns = 4;

    /**
     * @param  class-string<Model>  $modelClass
     * @return array<Stat>
     */
    protected function crmStats(string $modelClass): array
    {
        $now = now();
        $total = $modelClass::query()->count();
        $unread = $modelClass::query()->where('is_read', false)->count();
        $read = $modelClass::query()->where('is_read', true)->count();
        $thisMonth = $modelClass::query()
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        return [
            Stat::make('Total', number_format($total))
                ->icon('heroicon-o-inbox-stack')
                ->description('All time')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),
            Stat::make('Unread', number_format($unread))
                ->icon('heroicon-o-clock')
                ->description($unread > 0 ? 'Needs review' : 'All caught up')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
            Stat::make('Read', number_format($read))
                ->icon('heroicon-o-check-circle')
                ->description('Reviewed')
                ->descriptionIcon('heroicon-m-check')
                ->color('success'),
            Stat::make('This month', number_format($thisMonth))
                ->icon('heroicon-o-calendar-days')
                ->description($now->format('F Y'))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),
        ];
    }
}
