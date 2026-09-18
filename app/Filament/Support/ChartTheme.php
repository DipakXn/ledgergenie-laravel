<?php

namespace App\Filament\Support;

class ChartTheme
{
    /**
     * @return array<int, string>
     */
    public static function seriesColors(): array
    {
        return ['#2e2e80', '#0ea5e9', '#f59e0b', '#4caf50'];
    }

    /**
     * Shared ApexCharts chrome. Merge onto widget-specific options.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public static function base(array $overrides = []): array
    {
        return array_replace_recursive([
            'chart' => [
                'toolbar' => [
                    'show' => false,
                ],
                'zoom' => [
                    'enabled' => false,
                ],
                'fontFamily' => 'Inter, ui-sans-serif, system-ui, sans-serif',
                'foreColor' => '#64748b',
                'parentHeightOffset' => 0,
            ],
            'grid' => [
                'borderColor' => 'rgba(15, 23, 42, 0.06)',
                'strokeDashArray' => 4,
                'padding' => [
                    'left' => 8,
                    'right' => 8,
                ],
            ],
            'legend' => [
                'position' => 'top',
                'horizontalAlign' => 'right',
                'fontFamily' => 'inherit',
                'fontSize' => '12px',
                'markers' => [
                    'size' => 4,
                ],
            ],
            'tooltip' => [
                'theme' => 'light',
                'shared' => true,
                'intersect' => false,
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
            'xaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                        'colors' => '#64748b',
                    ],
                ],
                'axisBorder' => [
                    'show' => false,
                ],
                'axisTicks' => [
                    'show' => false,
                ],
            ],
            'yaxis' => [
                'min' => 0,
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                        'colors' => '#64748b',
                    ],
                ],
            ],
            'noData' => [
                'align' => 'center',
                'verticalAlign' => 'middle',
                'style' => [
                    'color' => '#64748b',
                    'fontSize' => '14px',
                ],
            ],
        ], $overrides);
    }
}
