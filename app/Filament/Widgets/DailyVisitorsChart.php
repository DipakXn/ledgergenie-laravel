<?php

namespace App\Filament\Widgets;

use App\Support\Admin\AdminCapabilities;
use App\Filament\Support\ChartTheme;
use App\Models\Page;
use App\Models\PageVisit;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class DailyVisitorsChart extends ApexChartWidget
{
    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.crm_widgets');
    }

    /**
     * Chart ID
     */
    protected static ?string $chartId = 'dailyVisitorsChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Visitor Analytics';

    /**
     * Sort Order
     */
    protected static ?int $sort = 3;

    /**
     * Default Filter Value
     */
    public ?string $filter = 'all';

    protected function getHeading(): null|string|Htmlable
    {
        return 'Visitor Analytics';
    }

    protected function getSubheading(): null|string|Htmlable
    {
        $totals = Cache::get('filament_dashboard_visitor_totals');
        $all = $totals['all'] ?? PageVisit::count();

        return number_format($all).' unique tracked page views';
    }

    /**
     * Dynamically populate page options from Page Management
     */
    protected function getFilters(): ?array
    {
        $pages = Page::query()
            ->orderBy('title')
            ->get()
            ->mapWithKeys(function (Page $page) {
                $slugKey = $page->slug === '/' ? '/' : trim($page->slug, '/');
                return [$slugKey => $page->title . " ({$page->slug})"];
            })
            ->toArray();

        return array_merge([
            'all' => 'All Pages',
        ], $pages);
    }

    /**
     * Chart options (ApexCharts JSON structure)
     */
    protected function getOptions(): array
    {
        $selectedPage = $this->filter ?? 'all';

        // Query daily visitor counts for the last 30 days
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $query = PageVisit::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($selectedPage !== 'all') {
            $query->where(function ($q) use ($selectedPage) {
                $q->where('visited_page', $selectedPage)
                  ->orWhere('visited_page', '/' . ltrim($selectedPage, '/'));
            });
        }

        $driver = DB::connection()->getDriverName();
        $dateFormatSql = match ($driver) {
            'sqlite' => "date(created_at)",
            'pgsql'  => "to_char(created_at, 'YYYY-MM-DD')",
            default  => "DATE(created_at)",
        };

        $visitCounts = $query->select(
                DB::raw("{$dateFormatSql} as date_key"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('date_key')
            ->pluck('total', 'date_key')
            ->toArray();

        // Build continuous 30-day timeline series (filling 0 for days with no visits)
        $categories = [];
        $data = [];

        for ($date = clone $startDate; $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $displayDate = $date->format('M d');

            $categories[] = $displayDate;
            $data[] = (int) ($visitCounts[$formattedDate] ?? 0);
        }

        return ChartTheme::base([
            'chart' => [
                'type' => 'bar',
                'height' => 300,
            ],
            'plotOptions' => [
                'bar' => [
                    'columnWidth' => '42%',
                    'borderRadius' => 6,
                    'borderRadiusApplication' => 'end',
                ],
            ],
            'series' => [
                [
                    'name' => 'Visitors',
                    'data' => $data,
                ],
            ],
            'colors' => ['#4caf50'],
            'fill' => [
                'type' => 'gradient',
                'gradient' => [
                    'shadeIntensity' => 1,
                    'opacityFrom' => 0.95,
                    'opacityTo' => 0.65,
                    'stops' => [0, 100],
                ],
            ],
            'stroke' => [
                'show' => false,
            ],
            'xaxis' => [
                'categories' => $categories,
            ],
            'legend' => [
                'show' => false,
            ],
            'noData' => [
                'text' => 'No visitor data recorded for the selected page.',
            ],
        ]);
    }
}
