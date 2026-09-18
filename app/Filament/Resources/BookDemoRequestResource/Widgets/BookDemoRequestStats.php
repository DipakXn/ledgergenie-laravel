<?php

namespace App\Filament\Resources\BookDemoRequestResource\Widgets;

use App\Filament\Support\ListHeaderStatsWidget;
use App\Models\BookDemoRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookDemoRequestStats extends ListHeaderStatsWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        return $this->crmStats(BookDemoRequest::class);
    }
}
