<?php

namespace App\Livewire;

use App\Models\Page;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use App\Modules\Media\Models\MediaAsset;
use App\Modules\Media\Models\MediaFolder;
use App\Modules\Media\Services\MediaCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class MediaLibraryBrowser extends Component
{
    use WithFileUploads;

    public bool $picker = false;

    public bool $imagesOnly = false;

    public ?string $collection = null;

    public ?string $statePath = null;

    public string $search = '';

    public string $type = '';

    public string $group = '';

    public string $usage = '';

    public ?int $folderId = null;

    public int $perPage = 10;

    public int $page = 1;

    public ?int $selectedId = null;

    public ?int $assignFolderId = null;

    public string $newFolderName = '';

    public mixed $replacement = null;

    public function mount(MediaCatalog $catalog): void
    {
        $catalog->assertCanManage();
    }

    #[On('media-library-refresh')]
    public function refreshLibrary(): void
    {
        $this->selectedId = null;
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedType(): void
    {
        $this->page = 1;
    }

    public function updatedGroup(): void
    {
        $this->page = 1;
    }

    public function updatedUsage(): void
    {
        $this->page = 1;
    }

    public function updatedFolderId(): void
    {
        $this->page = 1;
    }

    public function updatedPerPage(mixed $value): void
    {
        $perPage = (int) $value;
        $this->perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
        $this->page = 1;
    }

    public function select(int $id): void
    {
        $asset = MediaAsset::query()->find($id);
        $this->selectedId = $asset?->id;
        $this->assignFolderId = $asset?->folder_id;
        $this->replacement = null;
    }

    public function previousPage(): void
    {
        $this->page = max(1, $this->page - 1);
    }

    public function nextPage(): void
    {
        $this->page++;
    }

    public function goToPage(int $page): void
    {
        $this->page = max(1, $page);
    }

    public function createFolder(MediaCatalog $catalog): void
    {
        try {
            $catalog->createFolder($this->newFolderName);
        } catch (ValidationException $exception) {
            $this->addError('newFolderName', $exception->validator->errors()->first('folder') ?: 'Enter a folder name.');

            return;
        }

        $this->newFolderName = '';
        $this->resetErrorBag('newFolderName');
    }

    public function assignFolder(MediaCatalog $catalog): void
    {
        $asset = $this->selectedAsset();

        if (! $asset) {
            return;
        }

        try {
            $catalog->moveToFolder($asset, $this->assignFolderId ?: null);
        } catch (ValidationException $exception) {
            $this->addError('assignFolderId', $exception->validator->errors()->first('folder') ?: 'That folder does not exist.');

            return;
        }

        $this->select($asset->id);
    }

    public function replaceSelected(MediaCatalog $catalog): void
    {
        $asset = $this->selectedAsset();

        if (! $asset || ! $this->replacement instanceof TemporaryUploadedFile) {
            $this->addError('replacement', 'Choose a replacement file.');

            return;
        }

        try {
            $catalog->replace($asset, $this->replacement);
        } catch (ValidationException $exception) {
            $this->addError('replacement', $exception->validator->errors()->first('file') ?: 'The file could not be replaced.');

            return;
        }

        $this->replacement = null;
        $this->resetErrorBag('replacement');
        $this->select($asset->id);
    }

    public function deleteSelected(MediaCatalog $catalog): void
    {
        $asset = $this->selectedAsset();

        if (! $asset) {
            return;
        }

        try {
            $catalog->delete($asset);
        } catch (ValidationException $exception) {
            $this->addError('delete', $exception->validator->errors()->first('file') ?: 'This file cannot be deleted.');

            return;
        }

        $this->selectedId = null;
        $this->resetErrorBag('delete');
    }

    public function useSelected(): void
    {
        $asset = $this->selectedAsset();

        if (! $this->picker || ! $asset) {
            return;
        }

        if ($this->imagesOnly && ! $asset->isImage()) {
            $this->addError('selectedId', 'Choose an image.');

            return;
        }

        if (filled($this->statePath)) {
            $this->dispatch('library-path-chosen', statePath: $this->statePath, path: $asset->path);

            return;
        }

        if (filled($this->collection)) {
            $this->dispatch('library-file-chosen', assetId: $asset->id, collection: $this->collection);
        }
    }

    public function render(): View
    {
        $assets = $this->assets();

        if ($this->page > $assets->lastPage()) {
            $this->page = max(1, $assets->lastPage());
            $assets = $this->assets();
        }

        $selected = $this->selectedAsset();
        $catalog = app(MediaCatalog::class);

        return view('filament.media.browser', [
            'assets' => $assets,
            'selected' => $selected,
            'folders' => MediaFolder::query()->orderBy('name')->get(),
            'usageLinks' => $selected ? $catalog->usageLinks($selected) : [],
            'blockReason' => $selected ? $catalog->deletionBlockReason($selected) : null,
            'orphanPaths' => $this->usage === 'orphaned' ? array_slice($catalog->orphanDiskPaths(), 0, 20) : [],
        ]);
    }

    private function assets(): LengthAwarePaginator
    {
        $perPage = in_array((int) $this->perPage, [10, 25, 50], true) ? (int) $this->perPage : 10;

        return $this->assetQuery()
            ->latest('id')
            ->paginate($perPage, ['*'], 'page', $this->page);
    }

    private function assetQuery(): Builder
    {
        $query = MediaAsset::query()->with(['folder', 'uploader', 'spatieMedia', 'usages.usable']);

        $search = trim($this->search);

        if ($search !== '') {
            $term = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function (Builder $inner) use ($term): void {
                $inner->where('file_name', 'like', $term)
                    ->orWhere('original_name', 'like', $term);
            });
        }

        if ($this->imagesOnly || $this->type === 'image') {
            $query->where('mime_type', 'like', 'image/%');
        } elseif ($this->type === 'pdf') {
            $query->where('mime_type', 'application/pdf');
        }

        if ($this->folderId) {
            $query->where('folder_id', $this->folderId);
        }

        if ($this->group === 'pages') {
            $query->whereHas('usages', fn (Builder $usage) => $usage->where('usable_type', Page::class));
        } elseif ($this->group === 'blogs') {
            $query->whereHas('usages', fn (Builder $usage) => $usage->where('usable_type', Article::class)->where('context', 'not like', 'content.%'));
        } elseif ($this->group === 'website') {
            $query->whereHas('usages', fn (Builder $usage) => $usage->where('usable_type', WebsiteSetting::class));
        } elseif ($this->group === 'content') {
            $query->whereHas('usages', fn (Builder $usage) => $usage->where('context', 'like', 'content.%'));
        } elseif ($this->group === 'library') {
            $query->where('path', 'like', 'media-library/%');
        }

        if ($this->usage === 'used') {
            $query->whereHas('usages');
        } elseif ($this->usage === 'unused') {
            $query->whereDoesntHave('usages');
        } elseif ($this->usage === 'orphaned') {
            $ids = app(MediaCatalog::class)->orphanAssetIds();
            $query->whereIn('id', $ids === [] ? [0] : $ids);
        }

        return $query;
    }

    private function selectedAsset(): ?MediaAsset
    {
        if (! $this->selectedId) {
            return null;
        }

        return MediaAsset::query()
            ->with(['folder', 'uploader', 'spatieMedia', 'usages.usable'])
            ->find($this->selectedId);
    }
}
