<?php

namespace App\Filament\Pages;

use App\Services\LogParserService;
use App\Support\Admin\AdminCapabilities;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

class LogViewer extends Page
{
    use WithPagination;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'System Logs';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 30;

    protected ?string $subheading = 'Inspect application log entries without leaving the admin panel.';

    protected string $view = 'filament.pages.log-viewer';

    public ?string $search = '';

    public ?string $level = '';

    public ?string $date = '';

    public int $perPage = 25;

    // Reset pagination when filter properties change
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedLevel(): void
    {
        $this->resetPage();
    }

    public function updatedDate(): void
    {
        $this->resetPage();
    }

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.system_logs');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download')
                ->label('Download Logs')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => $this->downloadLogs()),

            Action::make('clear')
                ->label('Clear Logs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Clear System Logs?')
                ->modalDescription('Are you sure you want to permanently clear all log entries from the laravel.log file? This action cannot be undone.')
                ->modalSubmitActionLabel('Yes, clear logs')
                ->action(fn () => $this->clearLogs()),
        ];
    }

    public function downloadLogs()
    {
        $filePath = storage_path('logs/laravel.log');
        if (!file_exists($filePath) || filesize($filePath) === 0) {
            Notification::make()
                ->title('Log file is empty or does not exist.')
                ->warning()
                ->send();
            return;
        }

        return response()->download($filePath, 'laravel-' . now()->format('Y-m-d') . '.log');
    }

    public function clearLogs(): void
    {
        $filePath = storage_path('logs/laravel.log');
        if (file_exists($filePath)) {
            file_put_contents($filePath, '');
            $this->resetPage();
            Notification::make()
                ->title('Logs cleared successfully.')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Log file does not exist.')
                ->danger()
                ->send();
        }
    }

    public function getLogs(): LengthAwarePaginator
    {
        $filePath = storage_path('logs/laravel.log');
        $parser = app(LogParserService::class);
        $allLogs = $parser->getLogs($filePath);

        // Apply filters
        $filtered = array_filter($allLogs, function ($log) {
            if ($this->level && $log['level'] !== $this->level) {
                return false;
            }

            if ($this->date) {
                $logDate = substr($log['datetime'], 0, 10);
                if ($logDate !== $this->date) {
                    return false;
                }
            }

            if ($this->search) {
                $searchQuery = strtolower($this->search);
                $inMessage = str_contains(strtolower($log['message']), $searchQuery);
                $inContext = str_contains(strtolower($log['context']), $searchQuery);
                $inDatetime = str_contains(strtolower($log['datetime']), $searchQuery);

                if (!$inMessage && !$inContext && !$inDatetime) {
                    return false;
                }
            }

            return true;
        });

        $total = count($filtered);
        $currentPage = $this->getPage();
        $offset = ($currentPage - 1) * $this->perPage;
        
        $paginatedItems = array_slice($filtered, $offset, $this->perPage);

        return new LengthAwarePaginator(
            $paginatedItems,
            $total,
            $this->perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );
    }

    protected function getViewData(): array
    {
        return [
            'logs' => $this->getLogs(),
        ];
    }
}
