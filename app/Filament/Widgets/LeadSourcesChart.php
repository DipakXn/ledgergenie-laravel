<?php

namespace App\Filament\Widgets;

use App\Models\ContactLead;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\DB;

class LeadSourcesChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'leadSourcesChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Lead Sources';

    /**
     * Sort Order
     */
    protected static ?int $sort = 5;

    /**
     * Chart options configuration
     */
    protected function getOptions(): array
    {
        $sources = ContactLead::query()
            ->select('source_page', DB::raw('COUNT(*) as total'))
            ->groupBy('source_page')
            ->pluck('total', 'source_page')
            ->toArray();

        $labels = [];
        $series = [];

        foreach ($sources as $source => $total) {
            $formattedSource = ucfirst(str_replace(['-', '_'], ' ', $source ?: 'Direct / Unknown'));
            $labels[] = $formattedSource;
            $series[] = (int) $total;
        }

        if (empty($series)) {
            $labels = ['No Data'];
            $series = [0];
        }

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $series,
            'labels' => $labels,
            'colors' => ['#2e2e80', '#4caf50', '#ff9800', '#00bcd4', '#9c27b0'],
            'legend' => [
                'position' => 'bottom',
                'fontFamily' => 'inherit',
            ],
            'tooltip' => [
                'theme' => 'dark',
            ],
            'noData' => [
                'text' => 'No lead source data recorded yet.',
                'align' => 'center',
                'verticalAlign' => 'middle',
            ],
        ];
    }
}
