<?php

namespace App\Filament\Resources\EmailLogResource\Pages;

use App\Filament\Resources\EmailLogResource;
use App\Filament\Resources\EmailLogResource\Widgets\EmailLogStats;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListEmailLogs extends ListRecords
{
    protected static string $resource = EmailLogResource::class;

    public function getHeading(): string | Htmlable | null
    {
        return 'SMTP Settings';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Each actual email send creates exactly one log entry.';
    }

    public function getPageClasses(): array
    {
        return [
            'fi-resource-list-records-page',
            'fi-resource-' . str_replace('/', '-', $this->getResource()::getSlug(Filament::getCurrentOrDefaultPanel())),
            'lg-smtp-page',
        ];
    }

    /**
     * @return int | array<string, int | null>
     */
    public function getHeaderWidgetsColumns(): int | array
    {
        return 3;
    }

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            EmailLogStats::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('refresh')
                ->label('Refresh')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    $this->resetTable();
                    $this->dispatch('email-logs-refreshed');
                }),
        ];
    }
}
