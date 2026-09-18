<?php

namespace App\Filament\Resources\PageResource\Widgets;

use App\Filament\Support\ListHeaderStatsWidget;
use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PageStats extends ListHeaderStatsWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $total = Page::query()->count();
        $published = Page::published()->count();
        $draft = Page::query()->where('status', 'draft')->count();
        $scheduled = Page::query()->where('status', 'scheduled')->count();

        return [
            Stat::make('Total pages', number_format($total))
                ->icon('heroicon-o-document-text')
                ->description('All records')
                ->descriptionIcon('heroicon-m-queue-list')
                ->color('primary'),
            Stat::make('Published', number_format($published))
                ->icon('heroicon-o-globe-alt')
                ->description('Live & indexed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Draft', number_format($draft))
                ->icon('heroicon-o-pencil-square')
                ->description('In progress')
                ->descriptionIcon('heroicon-m-pencil')
                ->color('warning'),
            Stat::make('Scheduled', number_format($scheduled))
                ->icon('heroicon-o-clock')
                ->description('Waiting to go live')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
        ];
    }
}
