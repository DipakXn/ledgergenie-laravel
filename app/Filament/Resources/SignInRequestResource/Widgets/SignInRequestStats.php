<?php

namespace App\Filament\Resources\SignInRequestResource\Widgets;

use App\Filament\Support\ListHeaderStatsWidget;
use App\Models\SignInRequest;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SignInRequestStats extends ListHeaderStatsWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        return $this->crmStats(SignInRequest::class);
    }
}
