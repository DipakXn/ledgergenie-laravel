<?php

namespace App\Http\Controllers;

use App\Filament\Pages\ManageCacheManagement;
use App\Http\Requests\FrontendAdminClearCacheRequest;
use App\Models\MaintenanceActionLog;
use App\Models\User;
use App\Services\ApplicationCacheService;
use App\Services\Maintenance\CompiledViewsService;
use App\Services\Maintenance\MaintenanceAuditLogger;
use App\Services\Sitemap\SitemapService;
use App\Support\Admin\AdminCapabilities;
use Illuminate\Http\RedirectResponse;

class FrontendAdminToolbarController extends Controller
{
    public function clearCache(FrontendAdminClearCacheRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isActive() || ! AdminCapabilities::allows($user, 'admin.website_settings_maintenance')) {
            abort(403);
        }

        $audit = app(MaintenanceAuditLogger::class);

        try {
            app(SitemapService::class)->flushCache();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('frontend_admin_toolbar_error', 'Failed to clear sitemap cache.');
        }

        $audit->log(MaintenanceActionLog::ACTION_SITEMAP_CACHE, $user);

        try {
            app(ApplicationCacheService::class)->clearApplicationCache();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('frontend_admin_toolbar_error', 'Failed to clear application cache.');
        }

        $audit->log(MaintenanceActionLog::ACTION_APPLICATION_CACHE, $user);

        if (ManageCacheManagement::canClearCompiledViews()) {
            try {
                app(CompiledViewsService::class)->clearCompiledViews();
            } catch (\Throwable $e) {
                report($e);

                return back()->with('frontend_admin_toolbar_error', 'Failed to clear compiled views.');
            }

            $audit->log(MaintenanceActionLog::ACTION_COMPILED_VIEWS, $user);
        }

        return back()->with('frontend_admin_toolbar_cache_cleared', true);
    }
}