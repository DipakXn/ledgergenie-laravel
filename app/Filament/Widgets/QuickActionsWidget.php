<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Services\Admin\DashboardPublishingService;
use App\Support\Admin\AdminCapabilities;
use App\Support\Admin\AdminQuickActions;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static ?int $sort = -10;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 1;

    protected string $view = 'filament.widgets.quick-actions';

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user instanceof User || ! AdminCapabilities::allows($user, 'dashboard.view')) {
            return false;
        }

        return AdminQuickActions::createActionsFor($user) !== [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User $user */
        $user = auth()->user();

        $coverage = app(DashboardPublishingService::class)->publishingCoverage($user);

        return [
            'actions' => AdminQuickActions::createActionsFor($user),
            'coverage' => $coverage,
        ];
    }
}