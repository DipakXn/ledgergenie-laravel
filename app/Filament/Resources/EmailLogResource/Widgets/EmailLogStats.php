<?php

namespace App\Filament\Resources\EmailLogResource\Widgets;

use App\Enums\EmailLogStatus;
use App\Models\EmailLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class EmailLogStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | array | null $columns = 3;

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
                ->icon('heroicon-o-envelope')
                ->description('All recorded sends')
                ->descriptionIcon('heroicon-m-inbox')
                ->color('primary'),
            Stat::make('Sent', number_format($sent))
                ->icon('heroicon-o-check-circle')
                ->description('Successfully delivered')
                ->descriptionIcon('heroicon-m-check')
                ->color('success'),
            Stat::make('Failed', number_format($failed))
                ->icon('heroicon-o-exclamation-triangle')
                ->description('Delivery errors')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
        ];
    }
}
