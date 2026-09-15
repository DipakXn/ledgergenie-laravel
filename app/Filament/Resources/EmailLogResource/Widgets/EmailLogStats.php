<?php

namespace App\Filament\Resources\EmailLogResource\Widgets;

use App\Enums\EmailLogStatus;
use App\Models\EmailLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class EmailLogStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;

    #[On('email-logs-refreshed')]
    public function refreshStats(): void
    {
        $this->cachedStats = null;
    }

    protected function getStats(): array
    {
        $total = EmailLog::query()->count();
        $sent = EmailLog::query()->where('status', EmailLogStatus::Sent)->count();
        $failed = EmailLog::query()->where('status', EmailLogStatus::Failed)->count();

        return [
            Stat::make('Total Emails', number_format($total))
                ->description('All recorded sends')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('primary'),
            Stat::make('Sent', number_format($sent))
                ->description('Successfully delivered')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Failed', number_format($failed))
                ->description('Delivery errors')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
