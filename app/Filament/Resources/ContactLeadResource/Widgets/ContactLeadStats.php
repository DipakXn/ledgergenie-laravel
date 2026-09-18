<?php

namespace App\Filament\Resources\ContactLeadResource\Widgets;

use App\Filament\Support\ListHeaderStatsWidget;
use App\Models\ContactLead;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContactLeadStats extends ListHeaderStatsWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        return $this->crmStats(ContactLead::class);
    }
}
