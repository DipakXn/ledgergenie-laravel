<?php

namespace App\Filament\Resources\ContactLeadResource\Pages;

use App\Filament\Resources\ContactLeadResource;
use App\Filament\Resources\ContactLeadResource\Widgets\ContactLeadStats;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListContactLeads extends ListRecords
{
    protected static string $resource = ContactLeadResource::class;

    public function getSubheading(): string | Htmlable | null
    {
        return 'Inbound messages from the website contact form.';
    }

    /**
     * @return int | array<string, int | null>
     */
    public function getHeaderWidgetsColumns(): int | array
    {
        return 4;
    }

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            ContactLeadStats::class,
        ];
    }
}
