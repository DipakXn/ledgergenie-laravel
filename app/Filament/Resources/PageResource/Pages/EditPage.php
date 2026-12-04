<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\PageResource;
use App\Models\Page;
use App\Support\PageAssetStatus;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewOnSite')
                ->label('View on site')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->visible(fn (): bool => $this->pageRecord()->isPublished())
                ->disabled(fn (): bool => ! PageAssetStatus::for($this->pageRecord())->bladeAvailable)
                ->tooltip(function (): ?string {
                    if (PageAssetStatus::for($this->pageRecord())->bladeAvailable) {
                        return null;
                    }

                    return 'The Blade file is missing, so this page cannot be viewed.';
                })
                ->url(function (): ?string {
                    $page = $this->pageRecord();

                    if (! PageAssetStatus::for($page)->bladeAvailable) {
                        return null;
                    }

                    return $page->publicUrl();
                }, shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }

    protected function pageRecord(): Page
    {
        /** @var Page $page */
        $page = $this->getRecord();

        return $page;
    }
}
