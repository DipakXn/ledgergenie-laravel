<?php

namespace App\Filament\Widgets;

use App\Support\Admin\AdminCapabilities;
use App\Filament\Support\ChartTheme;
use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\SignInRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class LeadsOverviewChart extends ApexChartWidget
{
    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.crm_widgets');
    }

    /**
     * Chart ID
     */
    protected static ?string $chartId = 'leadsOverviewChart';

    /**
     * Widget Heading
     */
    protected static ?string $heading = 'Leads & Conversions Overview';

    /**
     * Sort Order
     */
    protected static ?int $sort = 2;

    /**
     * Default Filter Value
     */
    public ?string $filter = '30';

    /**
     * Widget filter options
     */
    protected function getFilters(): ?array
    {
        return [
            '7' => 'Last 7 Days',
            '30' => 'Last 30 Days',
            '90' => 'Last 90 Days',
            'this_year' => 'This Year',
        ];
    }

    /**
     * Chart configuration options
     */
    protected function getOptions(): array
    {
        $filter = $this->filter ?? '30';
        $isMonthly = ($filter === 'this_year');

        if ($filter === '7') {
            $startDate = Carbon::now()->subDays(6)->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        } elseif ($filter === '90') {
            $startDate = Carbon::now()->subDays(89)->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        } elseif ($filter === 'this_year') {
            $startDate = Carbon::now()->startOfYear()->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        } else {
            // Default: 30 days
            $startDate = Carbon::now()->subDays(29)->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        }

        $driver = DB::connection()->getDriverName();

        if ($isMonthly) {
            $dateFormatSql = match ($driver) {
                'sqlite' => "strftime('%Y-%m', created_at)",
                'pgsql'  => "to_char(created_at, 'YYYY-MM')",
                default  => "DATE_FORMAT(created_at, '%Y-%m')",
            };
        } else {
            $dateFormatSql = match ($driver) {
                'sqlite' => "date(created_at)",
                'pgsql'  => "to_char(created_at, 'YYYY-MM-DD')",
                default  => "DATE(created_at)",
            };
        }

        $contactLeadsData = ContactLead::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw("{$dateFormatSql} as date_key"), DB::raw('COUNT(*) as total'))
            ->groupBy('date_key')
            ->pluck('total', 'date_key')
            ->toArray();

        $signInData = SignInRequest::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw("{$dateFormatSql} as date_key"), DB::raw('COUNT(*) as total'))
            ->groupBy('date_key')
            ->pluck('total', 'date_key')
            ->toArray();

        $bookDemoData = BookDemoRequest::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw("{$dateFormatSql} as date_key"), DB::raw('COUNT(*) as total'))
            ->groupBy('date_key')
            ->pluck('total', 'date_key')
            ->toArray();

        $categories = [];
        $contactLeadsSeries = [];
        $signInSeries = [];
        $bookDemoSeries = [];

        if ($isMonthly) {
            for ($date = clone $startDate; $date->lte($endDate); $date->addMonth()) {
                $key = $date->format('Y-m');
                $categories[] = $date->format('M Y');
                $contactLeadsSeries[] = (int) ($contactLeadsData[$key] ?? 0);
                $signInSeries[] = (int) ($signInData[$key] ?? 0);
                $bookDemoSeries[] = (int) ($bookDemoData[$key] ?? 0);
            }
        } else {
            for ($date = clone $startDate; $date->lte($endDate); $date->addDay()) {
                $key = $date->format('Y-m-d');
                $categories[] = $date->format('M d');
                $contactLeadsSeries[] = (int) ($contactLeadsData[$key] ?? 0);
                $signInSeries[] = (int) ($signInData[$key] ?? 0);
                $bookDemoSeries[] = (int) ($bookDemoData[$key] ?? 0);
            }
        }

        return ChartTheme::base([
            'chart' => [
                'type' => 'area',
                'height' => 320,
            ],
            'series' => [
                [
                    'name' => 'Contact Leads',
                    'data' => $contactLeadsSeries,
                ],
                [
                    'name' => 'Sign In Requests',
                    'data' => $signInSeries,
                ],
                [
                    'name' => 'Book Demo Requests',
                    'data' => $bookDemoSeries,
                ],
            ],
            'colors' => ChartTheme::seriesColors(),
            'fill' => [
                'type' => 'gradient',
                'gradient' => [
                    'shadeIntensity' => 1,
                    'opacityFrom' => 0.28,
                    'opacityTo' => 0.04,
                    'stops' => [0, 90, 100],
                ],
            ],
            'stroke' => [
                'curve' => 'smooth',
                'width' => 2.5,
            ],
            'xaxis' => [
                'categories' => $categories,
            ],
            'noData' => [
                'text' => 'No conversion data recorded for the selected timeframe.',
            ],
        ]);
    }
}
