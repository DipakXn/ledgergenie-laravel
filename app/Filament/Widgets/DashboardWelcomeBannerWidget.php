<?php

namespace App\Filament\Widgets;

use App\Support\Admin\AdminCapabilities;
use Filament\Widgets\Widget;
use Illuminate\Support\Str;

class DashboardWelcomeBannerWidget extends Widget
{
    protected static ?int $sort = -30;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.dashboard-welcome-banner';

    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.view');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };

        $name = auth()->user()?->name ?? 'there';
        $firstName = Str::before(trim($name), ' ');

        return [
            'greeting' => $greeting,
            'name' => $firstName !== '' ? $firstName : $name,
            'dateLabel' => now()->format('l, F j, Y'),
        ];
    }
}