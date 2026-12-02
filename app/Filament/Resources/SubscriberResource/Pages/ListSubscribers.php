<?php

namespace App\Filament\Resources\SubscriberResource\Pages;

use App\Filament\Resources\SubscriberResource;
use App\Filament\Resources\SubscriberResource\Widgets\SubscriberStats;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListSubscribers extends ListRecords
{
    protected static string $resource = SubscriberResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Addresses submitted from the blog newsletter form.';
    }

    /**
     * @return int | array<string, int | null>
     */
    public function getHeaderWidgetsColumns(): int|array
    {
        return 4;
    }

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            SubscriberStats::class,
        ];
    }
}
