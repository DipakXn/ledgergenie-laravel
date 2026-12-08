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
        return $this->crmStats(Subscriber::class);
    }
}
