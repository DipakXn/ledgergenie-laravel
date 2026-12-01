<?php

namespace App\Filament\Resources\ArticleResource\Widgets;

use App\Filament\Support\ListHeaderStatsWidget;
use App\Modules\Blog\Models\Article;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ArticleStats extends ListHeaderStatsWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $total = Article::query()->count();
        $published = Article::published()->count();
        $draft = Article::query()->where('status', 'draft')->count();
        $scheduled = Article::query()->where('status', 'scheduled')->count();

        return [
            Stat::make('Total posts', number_format($total))
                ->icon('heroicon-o-newspaper')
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
