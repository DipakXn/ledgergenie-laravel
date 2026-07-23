<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use App\Models\Page;
use App\Models\PageVisit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AnalyticsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Cache stats for 5 minutes for efficient database performance
        return Cache::remember('filament_dashboard_stats', now()->addMinutes(5), function () {
            $totalLeads = ContactLead::count();
            $leadsToday = ContactLead::whereDate('created_at', Carbon::today())->count();
            $leadsThisMonth = ContactLead::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();

            $publishedPages = Page::published()->count();
            $draftPages = Page::where('status', 'draft')->count();

            $totalVisitors = PageVisit::count();
            $visitorsToday = PageVisit::whereDate('created_at', Carbon::today())->count();

            return [
                Stat::make('Total Contact Leads', number_format($totalLeads))
                    ->description('All time form inquiries')
                    ->descriptionIcon('heroicon-m-envelope')
                    ->color('primary')
                    ->chart([3, 7, 5, 8, 12, 10, $totalLeads ?: 1]),

                Stat::make('Leads Today', number_format($leadsToday))
                    ->description($leadsToday > 0 ? "+{$leadsToday} new today" : 'No new leads today')
                    ->descriptionIcon('heroicon-m-sparkles')
                    ->color('success'),

                Stat::make('Leads This Month', number_format($leadsThisMonth))
                    ->description('Current calendar month')
                    ->descriptionIcon('heroicon-m-calendar-days')
                    ->color('secondary'),

                Stat::make('Published Pages', number_format($publishedPages))
                    ->description('Live on website')
                    ->descriptionIcon('heroicon-m-document-check')
                    ->color('success'),

                Stat::make('Draft Pages', number_format($draftPages))
                    ->description('In progress / unlisted')
                    ->descriptionIcon('heroicon-m-document-text')
                    ->color('warning'),

                Stat::make('Total Visitors', number_format($totalVisitors))
                    ->description('Unique tracked page views')
                    ->descriptionIcon('heroicon-m-chart-bar')
                    ->color('primary'),

                Stat::make('Visitors Today', number_format($visitorsToday))
                    ->description($visitorsToday > 0 ? "+{$visitorsToday} today" : 'Awaiting visitors')
                    ->descriptionIcon('heroicon-m-user-group')
                    ->color('secondary'),
            ];
        });
    }
}
