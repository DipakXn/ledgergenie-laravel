<?php

namespace App\Filament\Resources\SignInRequestResource\Pages;

use App\Filament\Resources\SignInRequestResource;
use App\Filament\Resources\SignInRequestResource\Widgets\SignInRequestStats;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListSignInRequests extends ListRecords
{
    protected static string $resource = SignInRequestResource::class;

    public function getSubheading(): string | Htmlable | null
    {
        return 'Manage and review all user sign-in requests.';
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
            SignInRequestStats::class,
        ];
    }
}
