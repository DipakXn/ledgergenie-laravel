<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Services\Admin\DashboardRecentActivityService;
use App\Support\Admin\AdminCapabilities;
use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget
{
    protected static ?int $sort = -10;

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.recent-activity';

    public function getColumnSpan(): int | string | array
    {
        $user = auth()->user();

        if ($user instanceof User && QuickActionsWidget::canView()) {
            return 1;
        }

        return 'full';
    }

    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.view');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'items' => app(DashboardRecentActivityService::class)->items(auth()->user()),
        ];
    }
}