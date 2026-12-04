<?php

namespace App\Filament\Widgets;

use App\Services\Admin\DashboardPublishingService;
use App\Support\Admin\AdminCapabilities;
use Filament\Widgets\Widget;

class PublishingPerformanceWidget extends Widget
{
    protected static ?int $sort = -20;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.publishing-performance';

    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.view');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $service = app(DashboardPublishingService::class);

        return [
            'metrics' => $service->metrics(auth()->user()),
        ];
    }
}