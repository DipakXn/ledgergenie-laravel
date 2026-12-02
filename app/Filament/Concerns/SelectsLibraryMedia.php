<?php

namespace App\Filament\Concerns;

use App\Modules\Media\Services\MediaCatalog;
use App\Support\Content\ContentBlocks;
use Filament\Notifications\Notification;
use Livewire\Attributes\On;

trait SelectsLibraryMedia
{
    /** @var array<string, int> */
    public array $pendingLibrary = [];

    #[On('library-file-chosen')]
    public function chooseLibraryFile(int $assetId, string $collection): void
    {
        if (! in_array($collection, ['featured_image', 'og_image'], true) || ! method_exists($this, 'getRecord')) {
            return;
        }

        $record = $this->getRecord();

        if ($record && $record->exists) {
            $media = app(MediaCatalog::class)->copyOnto($record, $collection, $assetId);
            $record->unsetRelation('media');
            $record->load('media');
            $this->data[$collection] = [$media->uuid => $media->uuid];
            $this->closeLibraryModal();
            Notification::make()->title('Image added from the library.')->success()->send();

            return;
        }

        $this->pendingLibrary[$collection] = $assetId;
        $this->closeLibraryModal();
        Notification::make()->title('The image will be attached when you save.')->success()->send();
    }

    #[On('library-path-chosen')]
    public function applyLibraryPath(string $statePath, string $path): void
    {
        if (! str_starts_with($statePath, 'data.') || str_contains($statePath, '..')) {
            return;
        }

        if (! ContentBlocks::isManagedPath($path)) {
            return;
        }

        data_set($this->data, substr($statePath, 5), [$path]);
        $this->closeLibraryModal();
        Notification::make()->title('File selected from the library.')->success()->send();
    }

    protected function attachPendingLibraryMedia(): void
    {
        if (! method_exists($this, 'getRecord')) {
            return;
        }

        $record = $this->getRecord();

        if (! $record) {
            return;
        }

        foreach ($this->pendingLibrary as $collection => $assetId) {
            app(MediaCatalog::class)->copyOnto($record, (string) $collection, (int) $assetId);
        }

        $this->pendingLibrary = [];
    }

    private function closeLibraryModal(): void
    {
        if ($this->mountedActions !== []) {
            $this->unmountAction();
        }
    }
}
