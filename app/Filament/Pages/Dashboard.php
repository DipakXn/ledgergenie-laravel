<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AnalyticsOverviewWidget;
use App\Filament\Widgets\DailyVisitorsChart;
use App\Filament\Widgets\DashboardWelcomeBannerWidget;
use App\Filament\Widgets\LeadSourcesChart;
use App\Filament\Widgets\LeadsOverviewChart;
use App\Filament\Widgets\MonthlyConversionsChart;
use App\Filament\Widgets\PublishingPerformanceWidget;
use App\Filament\Widgets\QuickActionsWidget;
use App\Filament\Widgets\RecentActivityWidget;
use App\Filament\Widgets\RecentSignInRequestsWidget;
use App\Support\Admin\AdminCapabilities;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.view');
    }

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard';

    public function getHeading(): string | Htmlable | null
    {
        return null;
    }

    public function getSubheading(): string | Htmlable | null
    {
        return null;
    }

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        $crmWidgets = [
            AnalyticsOverviewWidget::class,
            LeadsOverviewChart::class,
            DailyVisitorsChart::class,
            RecentSignInRequestsWidget::class,
            LeadSourcesChart::class,
            MonthlyConversionsChart::class,
        ];

        $cmsWidgets = [
            PublishingPerformanceWidget::class,
            QuickActionsWidget::class,
            RecentActivityWidget::class,
        ];

        $user = auth()->user();

        if (AdminCapabilities::allows($user, 'dashboard.crm_widgets')) {
            return [
                DashboardWelcomeBannerWidget::class,
                ...$crmWidgets,
                ...$cmsWidgets,
            ];
        }

        return [
            DashboardWelcomeBannerWidget::class,
            PublishingPerformanceWidget::class,
            QuickActionsWidget::class,
            RecentActivityWidget::class,
        ];
    }

    /**
     * @return int | array<string, ?int>
     */
    public function getColumns(): int | array
    {
        return [
            'md' => 2,
            'xl' => 2,
        ];
    }
}