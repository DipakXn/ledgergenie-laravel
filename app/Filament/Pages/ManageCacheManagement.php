<?php

namespace App\Filament\Pages;

use App\Models\MaintenanceActionLog;
use App\Services\ApplicationCacheService;
use App\Services\Maintenance\ApplicationCacheClearAllService;
use App\Services\Maintenance\CacheStatusService;
use App\Services\Maintenance\CompiledViewsService;
use App\Services\Maintenance\ConfigCacheService;
use App\Services\Maintenance\MaintenanceAuditLogger;
use App\Services\Maintenance\MaintenancePathGuard;
use App\Services\Maintenance\RouteCacheService;
use App\Services\Sitemap\SitemapService;
use App\Support\Admin\AdminCapabilities;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageCacheManagement extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationLabel = 'Cache Management';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 22;

    protected static ?string $title = 'Cache Management';

    protected ?string $subheading = 'Monitor and manage application, framework, and sitemap caches.';

    protected string $view = 'filament.pages.manage-cache-management';

    /** @var array{cache_store: string, configuration_cached: bool, route_cached: bool} */
    public array $cacheStatus = [];

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.website_settings_maintenance');
    }

    public static function canClearCompiledViews(): bool
    {
        return static::canAccess()
            && app(MaintenancePathGuard::class)->canRunCompiledViewClear();
    }

    public static function canClearFrameworkCaches(): bool
    {
        return static::canAccess()
            && app(MaintenancePathGuard::class)->canRunFrameworkCacheClear();
    }

    public static function canClearAllApplicationCaches(): bool
    {
        return static::canClearCompiledViews() && static::canClearFrameworkCaches();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function mount(): void
    {
        $this->refreshCacheStatus();
    }

    protected function refreshCacheStatus(): void
    {
        $this->cacheStatus = app(CacheStatusService::class)->toArray();
    }

    public function clearSitemapCacheAction(): Action
    {
        return Action::make('clearSitemapCache')
            ->requiresConfirmation()
            ->modalHeading('Clear sitemap cache?')
            ->modalDescription('Removes cached XML sitemaps so they are regenerated on the next request.')
            ->modalSubmitActionLabel('Yes, clear sitemap cache')
            ->action(fn () => $this->runClearSitemapCache());
    }

    public function clearApplicationCacheAction(): Action
    {
        return Action::make('clearApplicationCache')
            ->requiresConfirmation()
            ->modalHeading('Clear application cache?')
            ->modalDescription('This removes every entry in the configured cache store. Sessions, jobs, and database content stay in place.')
            ->modalSubmitActionLabel('Yes, clear application cache')
            ->action(fn () => $this->runClearApplicationCache());
    }

    public function clearViewCacheAction(): Action
    {
        return Action::make('clearViewCache')
            ->visible(fn (): bool => static::canClearCompiledViews())
            ->requiresConfirmation()
            ->modalHeading('Clear view cache?')
            ->modalDescription('Deletes compiled Blade templates so Laravel compiles them again on the next request.')
            ->modalSubmitActionLabel('Yes, clear view cache')
            ->action(fn () => $this->runClearViewCache());
    }

    public function clearRouteCacheAction(): Action
    {
        return Action::make('clearRouteCache')
            ->visible(fn (): bool => static::canClearFrameworkCaches())
            ->requiresConfirmation()
            ->modalHeading('Clear route cache?')
            ->modalDescription('Deletes the cached route file so the next request loads routes from the route files.')
            ->modalSubmitActionLabel('Yes, clear route cache')
            ->action(fn () => $this->runClearRouteCache());
    }

    public function clearConfigCacheAction(): Action
    {
        return Action::make('clearConfigCache')
            ->visible(fn (): bool => static::canClearFrameworkCaches())
            ->requiresConfirmation()
            ->modalHeading('Clear configuration cache?')
            ->modalDescription('Deletes the cached configuration file so the next request reads config files and the environment.')
            ->modalSubmitActionLabel('Yes, clear configuration cache')
            ->action(fn () => $this->runClearConfigCache());
    }

    public function clearAllApplicationCacheAction(): Action
    {
        return Action::make('clearAllApplicationCache')
            ->visible(fn (): bool => static::canClearAllApplicationCaches())
            ->requiresConfirmation()
            ->modalHeading('Clear all application cache?')
            ->modalDescription('Clears the configuration cache, route cache, compiled views, and application cache, in that order. Deploy scripts may rebuild route and config caches afterward.')
            ->modalSubmitActionLabel('Yes, clear all')
            ->action(fn () => $this->runClearAllApplicationCache());
    }

    public function runClearSitemapCache(): void
    {
        if (! static::canAccess()) {
            $this->notifyUnauthorized();

            return;
        }

        try {
            app(SitemapService::class)->flushCache();
        } catch (\Throwable $e) {
            report($e);
            $this->notifyFailure('Failed to clear sitemap cache');

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_SITEMAP_CACHE,
            auth()->user(),
        );

        $this->refreshCacheStatus();

        Notification::make()
            ->title('Sitemap cache cleared successfully')
            ->success()
            ->send();
    }

    public function runClearApplicationCache(): void
    {
        if (! static::canAccess()) {
            $this->notifyUnauthorized();

            return;
        }

        try {
            app(ApplicationCacheService::class)->clearApplicationCache();
        } catch (\Throwable $e) {
            report($e);
            $this->notifyFailure('Failed to clear cache');

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_APPLICATION_CACHE,
            auth()->user(),
        );

        $this->refreshCacheStatus();

        Notification::make()
            ->title('Application cache cleared successfully')
            ->success()
            ->send();
    }

    public function runClearViewCache(): void
    {
        if (! static::canClearCompiledViews()) {
            Notification::make()
                ->title('You are not authorized to clear compiled views, or the server cannot write to the required directories.')
                ->danger()
                ->send();

            return;
        }

        try {
            app(CompiledViewsService::class)->clearCompiledViews();
        } catch (\Throwable $e) {
            report($e);
            $this->notifyFailure('Failed to clear compiled views');

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_COMPILED_VIEWS,
            auth()->user(),
        );

        $this->refreshCacheStatus();

        Notification::make()
            ->title('View cache cleared successfully')
            ->success()
            ->send();
    }

    public function runClearRouteCache(): void
    {
        if (! static::canClearFrameworkCaches()) {
            $this->notifyFrameworkCacheUnauthorized();

            return;
        }

        try {
            app(RouteCacheService::class)->clearRouteCache();
        } catch (\Throwable $e) {
            report($e);
            $this->notifyFailure('Failed to clear route cache');

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_ROUTE_CACHE,
            auth()->user(),
        );

        $this->refreshCacheStatus();

        Notification::make()
            ->title('Route cache cleared successfully')
            ->success()
            ->send();
    }

    public function runClearConfigCache(): void
    {
        if (! static::canClearFrameworkCaches()) {
            $this->notifyFrameworkCacheUnauthorized();

            return;
        }

        try {
            app(ConfigCacheService::class)->clearConfigCache();
        } catch (\Throwable $e) {
            report($e);
            $this->notifyFailure('Failed to clear configuration cache');

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_CONFIG_CACHE,
            auth()->user(),
        );

        $this->refreshCacheStatus();

        Notification::make()
            ->title('Configuration cache cleared successfully')
            ->success()
            ->send();
    }

    public function runClearAllApplicationCache(): void
    {
        if (! static::canClearAllApplicationCaches()) {
            Notification::make()
                ->title('You are not authorized to clear all caches, or the server cannot write to the required directories.')
                ->danger()
                ->send();

            return;
        }

        try {
            app(ApplicationCacheClearAllService::class)->clearAll();
        } catch (\Throwable $e) {
            report($e);
            $this->notifyFailure('Failed to clear all application cache');

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_CLEAR_ALL_APPLICATION_CACHE,
            auth()->user(),
        );

        $this->refreshCacheStatus();

        Notification::make()
            ->title('All application cache cleared successfully')
            ->success()
            ->send();
    }

    protected function notifyUnauthorized(): void
    {
        Notification::make()
            ->title('You are not authorized to perform this action.')
            ->danger()
            ->send();
    }

    protected function notifyFrameworkCacheUnauthorized(): void
    {
        Notification::make()
            ->title('You are not authorized to clear framework caches, or the server cannot write to bootstrap/cache.')
            ->danger()
            ->send();
    }

    protected function notifyFailure(string $title): void
    {
        Notification::make()
            ->title($title)
            ->body('Please try again or check the application logs.')
            ->danger()
            ->send();
    }
}
