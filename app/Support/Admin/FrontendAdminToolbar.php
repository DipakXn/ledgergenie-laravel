<?php

namespace App\Support\Admin;

use App\Filament\Clusters\SmtpSettings\SmtpSettingsCluster;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\LogViewer;
use App\Filament\Pages\ManageCacheManagement;
use App\Filament\Pages\ManageMaintenanceMode;
use App\Filament\Pages\ManageWebsiteSettings;
use App\Filament\Pages\QueueMonitor;
use App\Filament\Resources\UrlRedirectResource;
use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Services\Admin\CrmUnreadCountsService;
use Illuminate\Support\Facades\Gate;

class FrontendAdminToolbar
{
    public function __construct(
        private FrontendAdminToolbarContext $context,
        private CrmUnreadCountsService $crmUnreadCounts,
    ) {}

    /**
     * @param  array<string, mixed>  $viewData
     * @return array<string, mixed>
     */
    public function buildFor(User $user, array $viewData): array
    {
        $dashboardUrl = AdminCapabilities::allows($user, 'dashboard.view')
            ? FilamentAdminPanel::url(fn () => Dashboard::getUrl())
            : null;

        $newItems = AdminQuickActions::toolbarNewItemsFor($user);
        $contextEdit = $this->context->resolveContextEdit($user, $viewData);
        $controlItems = $this->controlItemsFor($user);
        $submissionItems = $this->crmUnreadCounts->itemsFor($user);
        $submissionsBadge = array_sum(array_column($submissionItems, 'count'));

        $canClearCache = AdminCapabilities::allows($user, 'admin.website_settings_maintenance');

        $editAccountUrl = null;

        if (Gate::allows('update', $user)) {
            $editAccountUrl = FilamentAdminPanel::url(fn () => UserResource::getUrl('edit', ['record' => $user]));
        }

        return [
            'userName' => $user->name,
            'homeUrl' => route('home'),
            'dashboardUrl' => $dashboardUrl,
            'newItems' => $newItems,
            'contextEdit' => $contextEdit,
            'controlItems' => $controlItems,
            'canClearCache' => $canClearCache,
            'clearCacheUrl' => $canClearCache ? route('frontend-admin-toolbar.clear-cache') : null,
            'submissionsBadge' => $submissionsBadge,
            'submissionItems' => $submissionItems,
            'editAccountUrl' => $editAccountUrl,
            'logoutUrl' => route('filament.admin.auth.logout'),
        ];
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    private function controlItemsFor(User $user): array
    {
        $items = [];

        if (AdminCapabilities::allows($user, 'admin.website_settings')) {
            $items[] = [
                'label' => 'Website settings',
                'url' => FilamentAdminPanel::url(fn () => ManageWebsiteSettings::getUrl()),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.redirects')) {
            $items[] = [
                'label' => 'URL redirects',
                'url' => FilamentAdminPanel::url(fn () => UrlRedirectResource::getUrl()),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.website_settings_maintenance')) {
            $items[] = [
                'label' => 'Cache management',
                'url' => FilamentAdminPanel::url(fn () => ManageCacheManagement::getUrl()),
            ];
            $items[] = [
                'label' => 'Maintenance mode',
                'url' => FilamentAdminPanel::url(fn () => ManageMaintenanceMode::getUrl()),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.queue_monitor')) {
            $items[] = [
                'label' => 'Queue monitor',
                'url' => FilamentAdminPanel::url(fn () => QueueMonitor::getUrl()),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.smtp')) {
            $items[] = [
                'label' => 'SMTP settings',
                'url' => FilamentAdminPanel::url(fn () => SmtpSettingsCluster::getUrl()),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.users')) {
            $items[] = [
                'label' => 'Users',
                'url' => FilamentAdminPanel::url(fn () => UserResource::getUrl()),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.system_logs')) {
            $items[] = [
                'label' => 'System logs',
                'url' => FilamentAdminPanel::url(fn () => LogViewer::getUrl()),
            ];
        }

        return $items;
    }
}