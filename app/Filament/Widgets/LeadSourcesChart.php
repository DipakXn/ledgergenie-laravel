<?php

namespace App\Filament\Widgets;

use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\SignInRequest;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class LeadSourcesChart extends ApexChartWidget
{
    /**
     * Chart ID
     */
    protected static ?string $chartId = 'leadSourcesChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Lead Sources Distribution';

    /**
     * Sort Order
     */
    protected static ?int $sort = 4;

    /**
     * Chart options configuration
     */
    protected function getOptions(): array
    {
        $contactLeads = ContactLead::count();
        $signInRequests = SignInRequest::count();
        $bookDemoRequests = BookDemoRequest::count();

        $labels = ['Contact Form', 'Sign In Requests', 'Book Demo Requests'];
        $series = [$contactLeads, $signInRequests, $bookDemoRequests];

        $hasData = array_sum($series) > 0;

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $hasData ? $series : [0, 0, 0],
            'labels' => $labels,
            'colors' => ['#2e2e80', '#0ea5e9', '#f59e0b'],
            'legend' => [
                'position' => 'bottom',
                'fontFamily' => 'inherit',
            ],
            'dataLabels' => [
                'enabled' => true,
                'dropShadow' => [
                    'enabled' => false,
                ],
            ],
            'tooltip' => [
                'theme' => 'dark',
                'y' => [
                    'formatter' => null,
                ],
            ],
            'noData' => [
                'text' => 'No inbound lead data available.',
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
