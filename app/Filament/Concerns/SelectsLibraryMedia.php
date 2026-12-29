<?php

namespace App\Filament\Concerns;

use App\Filament\Support\LibraryFieldState;
use App\Modules\Media\Models\MediaAsset;
use App\Modules\Media\Services\MediaCatalog;
use App\Support\Content\ContentBlocks;
use Filament\Notifications\Notification;
use Filament\Schemas\Contracts\HasSchemas;
use Livewire\Attributes\On;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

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

        $asset = MediaAsset::query()->findOrFail($assetId);
        $record = $this->getRecord();

        if ($record && $record->exists) {
            $catalog = app(MediaCatalog::class);
            $media = $catalog->copyOnto($record, $collection, $assetId);
            $catalog->syncAttachedMediaUsages($record);

            if (property_exists($this, 'record') && $this->record !== null) {
                $this->record->refresh();
                $this->record->load('media');
            } else {
                $record->refresh();
                $record->load('media');
            }

            $this->syncSpatieCollectionField($collection, $media);
            $this->closeLibraryModal();
            Notification::make()->title('Image added from the library.')->success()->send();

            return;
        }

        $this->stageLibraryFileForNewRecord($collection, $asset);
        $this->closeLibraryModal();
        Notification::make()->title('Image selected from the library.')->success()->send();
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

        $relativePath = substr($statePath, 5);
        $this->syncFileUploadField($relativePath, [$path]);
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

        foreach (['featured_image', 'og_image'] as $collection) {
            foreach ($this->libraryFieldState($collection) as $value) {
                $assetId = LibraryFieldState::assetId($value);

                if ($assetId === null) {
                    continue;
                }

                app(MediaCatalog::class)->copyOnto($record, $collection, $assetId);
            }
        }

        $this->pendingLibrary = [];
    }

    protected function stageLibraryFileForNewRecord(string $collection, MediaAsset $asset): void
    {
        $assetId = (int) $asset->getKey();
        $this->pendingLibrary[$collection] = $assetId;
        $this->syncFileUploadField($collection, LibraryFieldState::state($assetId));
    }

    /**
     * @return array<int|string, mixed>
     */
    protected function libraryFieldState(string $collection): array
    {
        $state = $this->uploadFieldComponent($collection)?->getRawState();

        if (! is_array($state)) {
            $state = data_get($this->data ?? [], $collection, []);
        }

        return is_array($state) ? $state : [];
    }

    protected function syncSpatieCollectionField(string $collection, Media $media): void
    {
        $state = [$media->uuid => $media->uuid];
        $this->syncFileUploadField($collection, $state);

        $component = $this->uploadFieldComponent($collection);

        if ($component !== null) {
            $component->loadStateFromRelationships(shouldHydrate: true);
        }
    }

    /**
     * @param  array<int|string, mixed>  $state
     */
    protected function syncFileUploadField(string $relativeStatePath, array $state): void
    {
        data_set($this->data, $relativeStatePath, $state);

        if (! $this instanceof HasSchemas || ! isset($this->form)) {
            return;
        }

        $component = $this->uploadFieldComponent($relativeStatePath);

        if ($component === null) {
            return;
        }

        $component->rawState($state);
        $component->callAfterStateHydrated();
        $component->callAfterStateUpdated(shouldBubbleToParents: false);
    }

    protected function uploadFieldComponent(string $relativeStatePath): ?\Filament\Schemas\Components\Component
    {
        if (! $this instanceof HasSchemas || ! isset($this->form)) {
            return null;
        }

        return $this->form->getComponentByStatePath($relativeStatePath, withHidden: true);
    }

    private function closeLibraryModal(): void
    {
        if ($this->mountedActions !== []) {
            $this->unmountAction();
        }
    }
}