<?php

namespace App\Filament\Widgets;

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
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Cache stats for 5 minutes for maximum database performance
        return Cache::remember('filament_dashboard_stats_v2', now()->addMinutes(5), function () {
            $today = Carbon::today();
            $now = Carbon::now();

            // Contact Leads
            $contactLeadsTotal = ContactLead::count();
            $contactLeadsToday = ContactLead::whereDate('created_at', $today)->count();
            $contactLeadsThisMonth = ContactLead::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count();

            // Sign In Requests
            $signInTotal = SignInRequest::count();
            $signInToday = SignInRequest::whereDate('created_at', $today)->count();
            $signInThisMonth = SignInRequest::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count();

            // Book Demo Requests
            $bookDemoTotal = BookDemoRequest::count();
            $bookDemoToday = BookDemoRequest::whereDate('created_at', $today)->count();
            $bookDemoThisMonth = BookDemoRequest::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count();

            // Combined Leads
            $combinedTotal = $contactLeadsTotal + $signInTotal + $bookDemoTotal;
            $combinedToday = $contactLeadsToday + $signInToday + $bookDemoToday;
            $combinedThisMonth = $contactLeadsThisMonth + $signInThisMonth + $bookDemoThisMonth;

            // Website Pages
            $publishedPages = Page::published()->count();
            $draftPages = Page::where('status', 'draft')->count();

            // Visitors
            $totalVisitors = PageVisit::count();
            $visitorsToday = PageVisit::whereDate('created_at', $today)->count();

            return [
                Stat::make('Total Contact Leads', number_format($contactLeadsTotal))
                    ->description($contactLeadsToday > 0 ? "+{$contactLeadsToday} new today" : "{$contactLeadsThisMonth} this month")
                    ->descriptionIcon($contactLeadsToday > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-envelope')
                    ->color('primary')
                    ->url(ContactLeadResource::getUrl('index')),

                Stat::make('Total Sign In Requests', number_format($signInTotal))
                    ->description($signInToday > 0 ? "+{$signInToday} new today" : "{$signInThisMonth} this month")
                    ->descriptionIcon($signInToday > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-user-plus')
                    ->color('info')
                    ->url(SignInRequestResource::getUrl('index')),

                Stat::make('Total Book Demo Requests', number_format($bookDemoTotal))
                    ->description($bookDemoToday > 0 ? "+{$bookDemoToday} new today" : "{$bookDemoThisMonth} this month")
                    ->descriptionIcon($bookDemoToday > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-calendar-days')
                    ->color('warning')
                    ->url(BookDemoRequestResource::getUrl('index')),

                Stat::make('Total Leads (Combined)', number_format($combinedTotal))
                    ->description($combinedToday > 0 ? "+{$combinedToday} new today ({$combinedThisMonth} this month)" : "{$combinedThisMonth} conversions this month")
                    ->descriptionIcon('heroicon-m-sparkles')
                    ->color('success')
                    ->url(ContactLeadResource::getUrl('index')),

                Stat::make('Total Visitors', number_format($totalVisitors))
                    ->description('All time unique tracked page views')
                    ->descriptionIcon('heroicon-m-eye')
                    ->color('primary'),

                Stat::make('Visitors Today', number_format($visitorsToday))
                    ->description($visitorsToday > 0 ? "+{$visitorsToday} page views today" : 'Awaiting traffic today')
                    ->descriptionIcon('heroicon-m-user-group')
                    ->color('secondary'),

                Stat::make('Published Pages', number_format($publishedPages))
                    ->description('Live & indexable on website')
                    ->descriptionIcon('heroicon-m-document-check')
                    ->color('success')
                    ->url(PageResource::getUrl('index')),

                Stat::make('Draft Pages', number_format($draftPages))
                    ->description('In progress / draft status')
                    ->descriptionIcon('heroicon-m-pencil-square')
                    ->color('warning')
                    ->url(PageResource::getUrl('index')),
            ];
        });
    }
}
