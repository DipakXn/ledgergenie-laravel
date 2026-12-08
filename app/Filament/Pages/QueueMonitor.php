<?php

namespace App\Filament\Pages;

use App\Services\Queue\DatabaseQueueMaintenanceService;
use App\Services\Queue\DatabaseQueueMonitorService;
use App\Support\Admin\AdminCapabilities;
use App\Support\Queue\QueueMonitorConfig;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Throwable;

class QueueMonitor extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Queue monitor';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 27;

    protected static ?string $title = 'Queue monitor';

    protected ?string $subheading = 'Track database queue backlog, failed jobs, and the active monitoring threshold.';

    protected string $view = 'filament.pages.queue-monitor';

    /** @var array<string, mixed> */
    public array $snapshot = [];

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.queue_monitor');
    }

    public function mount(DatabaseQueueMonitorService $monitor): void
    {
        $this->refreshSnapshot($monitor);
    }

    public function refreshSnapshot(?DatabaseQueueMonitorService $monitor = null): void
    {
        $monitor ??= app(DatabaseQueueMonitorService::class);
        $this->snapshot = $monitor->snapshot();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('refresh')
                ->label('Refresh')
                ->icon('heroicon-o-arrow-path')
                ->action(function (): void {
                    $this->refreshSnapshot();
                    Notification::make()
                        ->title('Queue snapshot updated')
                        ->success()
                        ->send();
                }),
            Action::make('restartWorkers')
                ->label('Restart workers')
                ->icon('heroicon-o-arrow-path-rounded-square')
                ->color('warning')
                ->visible(fn (): bool => $this->maintenanceEnabled())
                ->requiresConfirmation()
                ->modalHeading('Restart queue workers?')
                ->modalDescription('Signals workers to exit gracefully after the current job and pick up a fresh process on the next poll.')
                ->action(fn () => $this->runMaintenance('restartWorkers', 'Queue workers will restart after their current job.')),
            Action::make('retryAllFailed')
                ->label('Retry all failed')
                ->icon('heroicon-o-arrow-uturn-left')
                ->visible(fn (): bool => $this->maintenanceEnabled())
                ->requiresConfirmation()
                ->modalHeading('Retry all failed jobs?')
                ->action(fn () => $this->runMaintenance('retryAllFailed', 'All failed jobs were queued for retry.')),
            Action::make('flushFailed')
                ->label('Flush failed jobs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->visible(fn (): bool => $this->maintenanceEnabled())
                ->form([
                    TextInput::make('confirm')
                        ->label('Type FLUSH to confirm')
                        ->required()
                        ->rule('in:FLUSH'),
                ])
                ->modalHeading('Flush all failed jobs?')
                ->modalDescription('This permanently removes every row from failed_jobs.')
                ->action(fn () => $this->runMaintenance('flushFailed', 'All failed jobs were removed.')),
            Action::make('clearPending')
                ->label('Clear pending jobs')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn (): bool => $this->maintenanceEnabled())
                ->form([
                    Select::make('queue')
                        ->label('Queue')
                        ->options($this->clearableQueueOptions())
                        ->required(),
                    TextInput::make('confirm')
                        ->label('Type CLEAR to confirm')
                        ->required()
                        ->rule('in:CLEAR'),
                ])
                ->modalHeading('Clear pending jobs on a queue?')
                ->modalDescription('Removes waiting jobs from the jobs table for the selected queue. This does not touch sessions or cache.')
                ->action(function (array $data): void {
                    $this->runMaintenance(
                        'clearPending',
                        'Pending jobs were cleared for queue: '.$data['queue'],
                        $data['queue'],
                    );
                }),
        ];
    }

    public function retryFailedJob(string $uuid): void
    {
        $this->runMaintenance('retryFailed', 'Failed job queued for retry.', $uuid);
    }

    public function forgetFailedJob(string $uuid): void
    {
        $this->runMaintenance('forgetFailed', 'Failed job removed.', $uuid);
    }

    protected function maintenanceEnabled(): bool
    {
        return (bool) ($this->snapshot['driver_supported'] ?? false);
    }

    /**
     * @return array<string, string>
     */
    protected function clearableQueueOptions(): array
    {
        return collect(QueueMonitorConfig::displayQueues())
            ->mapWithKeys(fn (array $row) => [$row['name'] => $row['name'].' ('.$row['label'].')'])
            ->all();
    }

    protected function runMaintenance(string $method, string $successMessage, ?string $argument = null): void
    {
        $user = auth()->user();

        if ($user === null) {
            return;
        }

        try {
            $maintenance = app(DatabaseQueueMaintenanceService::class);

            match ($method) {
                'retryFailed' => $maintenance->retryFailed((string) $argument, $user),
                'forgetFailed' => $maintenance->forgetFailed((string) $argument, $user),
                'retryAllFailed' => $maintenance->retryAllFailed($user),
                'flushFailed' => $maintenance->flushFailed($user),
                'clearPending' => $maintenance->clearPending((string) $argument, $user),
                'restartWorkers' => $maintenance->restartWorkers($user),
                default => throw new \InvalidArgumentException('Unknown queue maintenance action.'),
            };

            $this->refreshSnapshot();

            Notification::make()
                ->title($successMessage)
                ->success()
                ->send();
        } catch (Throwable $e) {
            report($e);

            Notification::make()
                ->title('Queue action failed')
                ->body('Please try again or check the application logs.')
                ->danger()
                ->send();
        }
    }
}