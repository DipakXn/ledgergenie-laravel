<?php

namespace App\Filament\Widgets;

use App\Support\Admin\AdminCapabilities;
use App\Filament\Resources\BookDemoRequestResource;
use App\Filament\Resources\ContactLeadResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\SignInRequestResource;
use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\Page;
use App\Models\PageVisit;
use App\Models\SignInRequest;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class AnalyticsOverviewWidget extends BaseWidget
{
    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.crm_widgets');
    }

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int | array | null $columns = 4;

    protected function getStats(): array
    {
        return Cache::remember('filament_dashboard_stats_v3', now()->addMinutes(5), function () {
            $today = Carbon::today();
            $now = Carbon::now();

            $contactLeadsTotal = ContactLead::count();
            $contactLeadsToday = ContactLead::whereDate('created_at', $today)->count();
            $contactLeadsThisMonth = ContactLead::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count();

            $signInTotal = SignInRequest::count();
            $signInToday = SignInRequest::whereDate('created_at', $today)->count();
            $signInThisMonth = SignInRequest::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count();

            $bookDemoTotal = BookDemoRequest::count();
            $bookDemoToday = BookDemoRequest::whereDate('created_at', $today)->count();
            $bookDemoThisMonth = BookDemoRequest::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count();

            $publishedPages = Page::published()->count();
            $draftPages = Page::where('status', 'draft')->count();

            $totalVisitors = PageVisit::count();
            $visitorsToday = PageVisit::whereDate('created_at', $today)->count();

            Cache::put('filament_dashboard_visitor_totals', [
                'all' => $totalVisitors,
                'today' => $visitorsToday,
                'draft_pages' => $draftPages,
            ], now()->addMinutes(5));

            return [
                Stat::make('Contact Leads', number_format($contactLeadsTotal))
                    ->icon('heroicon-o-envelope')
                    ->description($this->trendDescription($contactLeadsToday, $contactLeadsThisMonth))
                    ->descriptionIcon($contactLeadsThisMonth > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-minus')
                    ->color('primary')
                    ->url(ContactLeadResource::getUrl('index')),

                Stat::make('Sign In Requests', number_format($signInTotal))
                    ->icon('heroicon-o-user-plus')
                    ->description($this->trendDescription($signInToday, $signInThisMonth))
                    ->descriptionIcon($signInThisMonth > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-minus')
                    ->color('info')
                    ->url(SignInRequestResource::getUrl('index')),

                Stat::make('Book Demo Requests', number_format($bookDemoTotal))
                    ->icon('heroicon-o-calendar-days')
                    ->description($this->trendDescription($bookDemoToday, $bookDemoThisMonth))
                    ->descriptionIcon($bookDemoThisMonth > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-minus')
                    ->color('warning')
                    ->url(BookDemoRequestResource::getUrl('index')),

                Stat::make('Published Pages', number_format($publishedPages))
                    ->icon('heroicon-o-document-check')
                    ->description($draftPages > 0 ? "{$draftPages} draft".($draftPages === 1 ? '' : 's').' in progress' : 'Live & indexed')
                    ->descriptionIcon('heroicon-m-globe-alt')
                    ->color('success')
                    ->url(PageResource::getUrl('index')),
            ];
        });
    }

    protected function trendDescription(int $today, int $thisMonth): string
    {
        if ($today > 0) {
            return "+{$today} today";
        }

        if ($thisMonth > 0) {
            return "+{$thisMonth} this month";
        }

        return 'No change';
    }
}
