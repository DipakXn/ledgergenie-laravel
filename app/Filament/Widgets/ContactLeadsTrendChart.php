<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ContactLeadsTrendChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'contactLeadsTrendChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Contact Leads Trend (30 Days)';

    /**
     * Sort Order
     */
    protected static ?int $sort = 3;

    /**
     * Chart options configuration
     */
    protected function getOptions(): array
    {
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $driver = DB::connection()->getDriverName();
        $dateFormatSql = match ($driver) {
            'sqlite' => "date(created_at)",
            'pgsql'  => "to_char(created_at, 'YYYY-MM-DD')",
            default  => "DATE(created_at)",
        };

        $leadCounts = ContactLead::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw("{$dateFormatSql} as date"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $categories = [];
        $data = [];

        for ($date = clone $startDate; $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $categories[] = $date->format('M d');
            $data[] = (int) ($leadCounts[$formattedDate] ?? 0);
        }

        return [
            'chart' => [
                'type' => 'area',
                'height' => 300,
                'toolbar' => [
                    'show' => false,
                ],
            ],
            'series' => [
                [
                    'name' => 'Contact Leads',
                    'data' => $data,
                ],
            ],
            'colors' => ['#4caf50'],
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
                'width' => 3,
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
