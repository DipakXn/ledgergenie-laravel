<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MonthlyLeadsChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'monthlyLeadsChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Monthly Leads';

    /**
     * Sort Order
     */
    protected static ?int $sort = 4;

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

        $monthlyData = ContactLead::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw("{$dateFormatSql} as `year_month`"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('year_month')
            ->pluck('total', 'year_month')
            ->toArray();

        $categories = [];
        $data = [];

        for ($date = clone $startDate; $date->lte($endDate); $date->addMonth()) {
            $key = $date->format('Y-m');
            $categories[] = $date->format('M Y');
            $data[] = (int) ($monthlyData[$key] ?? 0);
        }

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 300,
                'toolbar' => [
                    'show' => false,
                ],
            ],
            'series' => [
                [
                    'name' => 'Monthly Leads',
                    'data' => $data,
                ],
            ],
            'colors' => ['#2e2e80'],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 4,
                    'columnWidth' => '45%',
                ],
            ],
            'xaxis' => [
                'categories' => $categories,
            ],
            'yaxis' => [
                'min' => 0,
            ],
            'tooltip' => [
                'theme' => 'dark',
            ],
        ];
    }
}
