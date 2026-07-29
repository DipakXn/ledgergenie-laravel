<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use App\Models\PageVisit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class DailyVisitorsChart extends ApexChartWidget
{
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

        return [
            'chart' => [
                'type' => 'area',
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
            'colors' => ['#10b981'],
            'fill' => [
                'type' => 'gradient',
                'gradient' => [
                    'shadeIntensity' => 1,
                    'opacityFrom' => 0.45,
                    'opacityTo' => 0.05,
                    'stops' => [0, 90, 100],
                ],
            ],
            'stroke' => [
                'curve' => 'smooth',
                'width' => 2.5,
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
                'size' => 3,
                'colors' => ['#10b981'],
                'strokeColors' => '#ffffff',
                'strokeWidth' => 2,
            ],
            'tooltip' => [
                'theme' => 'dark',
            ],
            'noData' => [
                'text' => 'No visitor data recorded for the selected page.',
                'align' => 'center',
                'verticalAlign' => 'middle',
                'style' => [
                    'color' => '#64748b',
                    'fontSize' => '14px',
                ],
            ],
        ];
    }
}
