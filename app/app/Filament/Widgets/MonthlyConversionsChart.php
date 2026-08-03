<?php

namespace App\Filament\Widgets;

use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\SignInRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class MonthlyConversionsChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'monthlyConversionsChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Monthly Conversions Comparison';

    /**
     * Sort Order
     */
    protected static ?int $sort = 5;

    /**
     * Chart options configuration
     */
    protected function getOptions(): array
    {
        $startDate = Carbon::now()->subMonths(11)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $driver = DB::connection()->getDriverName();
        $dateFormatSql = match ($driver) {
            'sqlite' => "strftime('%Y-%m', created_at)",
            'pgsql'  => "to_char(created_at, 'YYYY-MM')",
            default  => "DATE_FORMAT(created_at, '%Y-%m')",
        };

        $contactLeadsData = ContactLead::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw("{$dateFormatSql} as month_key"), DB::raw('COUNT(*) as total'))
            ->groupBy('month_key')
            ->pluck('total', 'month_key')
            ->toArray();

        $signInData = SignInRequest::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw("{$dateFormatSql} as month_key"), DB::raw('COUNT(*) as total'))
            ->groupBy('month_key')
            ->pluck('total', 'month_key')
            ->toArray();

        $bookDemoData = BookDemoRequest::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw("{$dateFormatSql} as month_key"), DB::raw('COUNT(*) as total'))
            ->groupBy('month_key')
            ->pluck('total', 'month_key')
            ->toArray();

        $categories = [];
        $contactLeadsSeries = [];
        $signInSeries = [];
        $bookDemoSeries = [];

        for ($date = clone $startDate; $date->lte($endDate); $date->addMonth()) {
            $key = $date->format('Y-m');
            $categories[] = $date->format('M Y');

            $contactLeadsSeries[] = (int) ($contactLeadsData[$key] ?? 0);
            $signInSeries[] = (int) ($signInData[$key] ?? 0);
            $bookDemoSeries[] = (int) ($bookDemoData[$key] ?? 0);
        }

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 320,
                'toolbar' => [
                    'show' => false,
                ],
            ],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => false,
                    'columnWidth' => '55%',
                    'borderRadius' => 4,
                    'dataLabels' => [
                        'position' => 'top',
                    ],
                ],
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
            'colors' => ['#2e2e80', '#0ea5e9', '#f59e0b'],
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
            'legend' => [
                'position' => 'top',
                'horizontalAlign' => 'right',
                'fontFamily' => 'inherit',
            ],
            'tooltip' => [
                'theme' => 'dark',
                'shared' => true,
                'intersect' => false,
            ],
            'noData' => [
                'text' => 'No monthly conversion data available.',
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
