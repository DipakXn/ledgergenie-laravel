<?php

namespace App\Filament\Widgets;

use App\Support\Admin\AdminCapabilities;
use App\Filament\Support\ChartTheme;
use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\SignInRequest;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class LeadSourcesChart extends ApexChartWidget
{
    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.crm_widgets');
    }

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
    protected static ?int $sort = 5;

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

        return ChartTheme::base([
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $hasData ? $series : [0, 0, 0],
            'labels' => $labels,
            'colors' => ChartTheme::seriesColors(),
            'legend' => [
                'position' => 'bottom',
                'horizontalAlign' => 'center',
            ],
            'dataLabels' => [
                'enabled' => true,
                'dropShadow' => [
                    'enabled' => false,
                ],
            ],
            'stroke' => [
                'width' => 2,
                'colors' => ['#ffffff'],
            ],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'size' => '68%',
                    ],
                ],
            ],
            'noData' => [
                'text' => 'No inbound lead data available.',
            ],
        ]);
    }
}
