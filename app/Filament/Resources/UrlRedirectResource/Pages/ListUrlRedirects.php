<?php

namespace App\Filament\Resources\UrlRedirectResource\Pages;

use App\Filament\Resources\UrlRedirectResource;
use App\Models\UrlRedirect;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListUrlRedirects extends ListRecords
{
    protected static string $resource = UrlRedirectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')
                ->badge(UrlRedirect::query()->count()),
            'active' => Tab::make('Active')
                ->badge(UrlRedirect::query()->where('is_active', true)->count())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', true)),
            'inactive' => Tab::make('Inactive')
                ->badge(UrlRedirect::query()->where('is_active', false)->count())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', false)),
            'trash' => Tab::make('Trash')
                ->badge(UrlRedirect::onlyTrashed()->count())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->onlyTrashed()),
        ];
    }
}
