<?php

namespace App\Filament\Pages;

use App\Support\Admin\AdminCapabilities;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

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
        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };

        $name = e(auth()->user()?->name ?? 'Admin');

        return new HtmlString(
            '<span class="lg-dash-kicker">'.$greeting.'</span>Welcome back, '.$name
        );
    }

    public function getSubheading(): string | Htmlable | null
    {
        return "Here's what's happening with your website today.";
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
