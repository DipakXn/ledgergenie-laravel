<?php

namespace App\Filament\Pages;

use App\Models\WebsiteHealthCheck;
use App\Support\Admin\AdminCapabilities;
use App\Support\Admin\FilamentAdminPanel;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Livewire\WithPagination;

class WebsiteHealth extends Page
{
    use WithPagination;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Website health';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 26;

    protected static ?string $title = 'Website health';

    protected ?string $subheading = 'Read-only status for the public site, database, storage, scheduler, queue, and certificate. Nothing here changes the server.';

    protected string $view = 'filament.pages.website-health';

    public ?WebsiteHealthCheck $latest = null;

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.website_health');
    }

    public function mount(): void
    {
        $this->loadLatest();
    }

    public function loadLatest(): void
    {
        $this->latest = WebsiteHealthCheck::latestSnapshot();
    }

    public function linkForPage(?string $pageClass): ?string
    {
        if (! is_string($pageClass) || $pageClass === '' || ! class_exists($pageClass)) {
            return null;
        }

        if (method_exists($pageClass, 'canAccess') && ! $pageClass::canAccess()) {
            return null;
        }

        return FilamentAdminPanel::url(fn () => $pageClass::getUrl());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('runCheck')
                ->label('Run check')
                ->icon('heroicon-o-arrow-path')
                ->action(function (): void {
                    $user = auth()->user();

                    if ($user === null) {
                        return;
                    }

                    $throttleSeconds = (int) config('website-health.manual_run_throttle_seconds', 60);
                    $throttleKey = 'website_health.manual_throttle:'.$user->id;

                    if (Cache::has($throttleKey)) {
                        Notification::make()
                            ->title('Please wait before running another check')
                            ->body("You can run a manual check again in about {$throttleSeconds} seconds.")
                            ->warning()
                            ->send();

                        return;
                    }

                    Artisan::call('website-health:run', ['--trigger' => 'manual']);
                    Cache::put($throttleKey, true, $throttleSeconds);

                    $this->loadLatest();
                    $this->resetPage();

                    Notification::make()
                        ->title('Health check completed')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getHistoryProperty()
    {
        return WebsiteHealthCheck::query()
            ->orderByDesc('checked_at')
            ->paginate(15);
    }
}