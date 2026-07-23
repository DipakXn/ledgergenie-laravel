<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use App\Models\PageVisit;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DailyVisitorsChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'dailyVisitorsChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Daily Visitors';

    /**
     * Sort Order
     */
    protected static ?int $sort = 2;

    /**
     * Default Filter Value
     */
    public ?string $filter = 'all';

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
            $query->where('visited_page', $selectedPage);
        }

        $driver = DB::connection()->getDriverName();
        $dateFormatSql = match ($driver) {
            'sqlite' => "date(created_at)",
            'pgsql'  => "to_char(created_at, 'YYYY-MM-DD')",
            default  => "DATE(created_at)",
        };

        $visitCounts = $query->select(
                DB::raw("{$dateFormatSql} as date"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('date')
            ->pluck('total', 'date')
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

        return [
            'chart' => [
                'type' => 'line',
                'height' => 300,
                'toolbar' => [
                    'show' => false,
                ],
                'zoom' => [
                    'enabled' => false,
                ],
            ],
            'series' => [
                [
                    'name' => 'Visitors',
                    'data' => $data,
                ],
            ],
            'colors' => ['#2e2e80'],
            'stroke' => [
                'curve' => 'smooth',
                'width' => 3,
            ],
            'xaxis' => [
                'categories' => $categories,
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'yaxis' => [
                'min' => 0,
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'markers' => [
                'size' => 4,
                'colors' => ['#2e2e80'],
                'strokeColors' => '#ffffff',
                'strokeWidth' => 2,
            ],
            'tooltip' => [
                'theme' => 'dark',
            ],
            'noData' => [
                'text' => 'No visitor data recorded yet for the selected page.',
                'align' => 'center',
                'verticalAlign' => 'middle',
                'style' => [
                    'color' => '#2e2e80',
                    'fontSize' => '14px',
                ],
            ],
        ];
    }
}
