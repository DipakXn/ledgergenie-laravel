<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Support\Facades\DB;

class PageStatusChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'pageStatusChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Page Status';

    /**
     * Sort Order
     */
    protected static ?int $sort = 6;

    /**
     * Chart options configuration
     */
    protected function getOptions(): array
    {
        $publishedCount = Page::published()->count();
        $draftCount = Page::where('status', 'draft')->count();
        $scheduledCount = Page::where('status', 'scheduled')
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '>', now());
            })
            ->count();

        $labels = ['Published', 'Draft', 'Scheduled'];
        $series = [$publishedCount, $draftCount, $scheduledCount];

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $series,
            'labels' => $labels,
            'colors' => ['#4caf50', '#ff9800', '#2e2e80'],
            'legend' => [
                'position' => 'bottom',
                'fontFamily' => 'inherit',
            ],
            'tooltip' => [
                'theme' => 'dark',
            ],
        ];
    }
}
