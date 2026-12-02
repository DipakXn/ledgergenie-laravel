<?php

namespace App\Filament\Concerns;

use App\Modules\Media\Models\MediaAsset;
use App\Modules\Media\Services\MediaCatalog;
use App\Support\Content\ContentBlocks;
use Filament\Notifications\Notification;
use Filament\Schemas\Contracts\HasSchemas;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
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
            $media = app(MediaCatalog::class)->copyOnto($record, $collection, $assetId);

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
        unset($this->pendingLibrary[$collection]);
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

        foreach ($this->pendingLibrary as $collection => $assetId) {
            app(MediaCatalog::class)->copyOnto($record, (string) $collection, (int) $assetId);
        }

        $this->pendingLibrary = [];
    }

    protected function stageLibraryFileForNewRecord(string $collection, MediaAsset $asset): void
    {
        $upload = $this->temporaryUploadFromAsset($asset);
        $this->syncFileUploadField($collection, [$upload->getFilename() => $upload]);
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

    protected function temporaryUploadFromAsset(MediaAsset $asset): TemporaryUploadedFile
    {
        $source = Storage::disk($asset->disk);
        $contents = $source->get($asset->path);

        $livewireDisk = FileUploadConfiguration::disk();
        $directory = trim(FileUploadConfiguration::directory(), '/');
        $extension = pathinfo($asset->file_name, PATHINFO_EXTENSION);
        $basename = Str::uuid()->toString();

        if ($extension !== '') {
            $basename .= '.'.$extension;
        }

        $relativePath = $directory === '' ? $basename : $directory.'/'.$basename;

        Storage::disk($livewireDisk)->put($relativePath, $contents);

        return TemporaryUploadedFile::createFromLivewire($relativePath);
    }

    private function closeLibraryModal(): void
    {
        if ($this->mountedActions !== []) {
            $this->unmountAction();
        }
    }
}