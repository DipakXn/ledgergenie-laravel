<?php

namespace App\Modules\Media\Services;

use App\Filament\Pages\ManageWebsiteSettings;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CaseStudyResource;
use App\Filament\Resources\PageResource;
use App\Models\Page;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Media\Models\MediaAsset;
use App\Modules\Media\Models\MediaFolder;
use App\Modules\Media\Models\MediaUsage;
use App\Modules\Media\Support\MediaUploadValidator;
use App\Support\Content\ContentBlocks;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\Conversions\FileManipulator;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MediaCatalog
{
    public const CATALOG_ASSET_PROPERTY = 'catalog_asset_id';

    /**
     * @var list<string>
     */
    public const COPY_COLLECTIONS = [
        'featured_image',
        'og_image',
        'logo',
        'favicon',
        'apple_touch_icon',
        'twitter_image',
    ];

    public function assertCanManage(): void
    {
        if (! \App\Support\Admin\AdminCapabilities::allows(auth()->user(), 'cms.media_library')) {
            throw new HttpException(403, 'You do not have permission to manage the media library.');
        }
    }

    public function store(UploadedFile $file, ?int $folderId, ?int $userId): MediaAsset
    {
        $this->assertCanManage();
        $mime = MediaUploadValidator::mime($file);

        if ($folderId !== null && ! MediaFolder::query()->whereKey($folderId)->exists()) {
            throw ValidationException::withMessages([
                'folder' => 'That folder does not exist.',
            ]);
        }

        $diskName = (string) config('media-library.disk_name', 'media');
        $storedName = $this->storedName($file->getClientOriginalName(), $folderId);

        $asset = MediaAsset::query()->create([
            'disk' => $diskName,
            'path' => 'pending/'.Str::uuid()->toString(),
            'file_name' => $storedName,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $mime,
            'size' => (int) $file->getSize(),
            'folder_id' => $folderId,
            'uploaded_by' => $userId ?: auth()->id(),
        ]);

        $asset->addMedia($file)
            ->usingFileName($storedName)
            ->usingName(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            ->toMediaCollection('file');

        $asset->refresh();
        [$width, $height] = $this->dimensions($asset->disk, $asset->path);
        $asset->update([
            'mime_type' => $mime,
            'width' => $width,
            'height' => $height,
        ]);

        if ($media = $asset->spatieMedia) {
            $media->mime_type = $mime;
            $media->save();
        }

        return $asset->refresh();
    }

    public function replace(MediaAsset $asset, UploadedFile $file): MediaAsset
    {
        $this->assertCanManage();
        MediaUploadValidator::validate($file);

        $current = strtolower(pathinfo($asset->file_name, PATHINFO_EXTENSION));
        $incoming = MediaUploadValidator::extension($file);

        if ($current === '' || $current !== $incoming) {
            throw ValidationException::withMessages([
                'file' => 'Choose a file with the same extension, or upload it as a new file.',
            ]);
        }

        $media = $asset->spatieMedia;

        $path = ltrim(str_replace('\\', '/', $media?->getPathRelativeToRoot() ?: $asset->path), '/');

        $disk = Storage::disk($asset->disk);

        if ($path === '' || ! $disk->exists($path)) {
            throw ValidationException::withMessages([
                'file' => 'The original file is missing from storage.',
            ]);
        }

        $disk->put($path, (string) file_get_contents($file->getRealPath()));

        [$width, $height] = $this->dimensions($asset->disk, $path);
        $asset->fill([
            'mime_type' => MediaUploadValidator::mime($file),
            'size' => (int) $disk->size($path),
            'width' => $width,
            'height' => $height,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
        ])->save();

        if ($media) {
            $media->mime_type = $asset->mime_type;
            $media->size = $asset->size;
            $media->save();

            if ($asset->isImage()) {
                $this->clearDerivedFiles($media);
                app(FileManipulator::class)->createDerivedFiles($media);
            }
        }

        return $asset->refresh();
    }

    public function replaceAtPath(string $disk, string $path, UploadedFile $file): MediaAsset
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        if ($path === '') {
            throw ValidationException::withMessages([
                'file' => 'The original file is missing from storage.',
            ]);
        }

        $asset = MediaAsset::query()->where('disk', $disk)->where('path', $path)->first()
            ?? $this->assetForPath($disk, $path);

        return $this->replace($asset, $file);
    }

    public function replaceAttachedMedia(Media $media, UploadedFile $file): void
    {
        $this->assertCanManage();
        MediaUploadValidator::validate($file);

        $current = strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION));
        $incoming = MediaUploadValidator::extension($file);

        if ($current === '' || $current !== $incoming) {
            throw ValidationException::withMessages([
                'file' => 'Choose a file with the same extension, or upload it as a new file.',
            ]);
        }

        $path = ltrim(str_replace('\\', '/', $media->getPathRelativeToRoot()), '/');
        $disk = Storage::disk($media->disk);

        if ($path === '' || ! $disk->exists($path)) {
            throw ValidationException::withMessages([
                'file' => 'The original file is missing from storage.',
            ]);
        }

        $disk->put($path, (string) file_get_contents($file->getRealPath()));

        $media->mime_type = MediaUploadValidator::mime($file);
        $media->size = (int) $disk->size($path);
        $media->save();

        if (str_starts_with(strtolower((string) $media->mime_type), 'image/')) {
            $this->clearDerivedFiles($media);
            app(FileManipulator::class)->createDerivedFiles($media);
        }
    }

    public function delete(MediaAsset $asset): void
    {
        $this->assertCanManage();
        $asset->load('usages.usable', 'spatieMedia');

        $reason = $this->deletionBlockReason($asset);

        if ($reason !== null) {
            throw ValidationException::withMessages([
                'file' => $reason,
            ]);
        }

        $this->detachDraftContent($asset);

        $media = $asset->spatieMedia;

        if ($media) {
            $media->delete();

            return;
        }

        if (Storage::disk($asset->disk)->exists($asset->path)) {
            Storage::disk($asset->disk)->delete($asset->path);
        }

        $asset->usages()->delete();
        MediaAsset::query()->whereKey($asset->id)->delete();
    }

    public function deletionBlockReason(MediaAsset $asset): ?string
    {
        $asset->loadMissing('usages.usable');

        foreach ($asset->usages as $usage) {
            $model = $usage->usable;

            if ($model instanceof WebsiteSetting) {
                return 'This file is used by website settings and cannot be deleted.';
            }

            if (($model instanceof Page || $model instanceof Article || $model instanceof CaseStudy) && $model->isPublished()) {
                return 'This file is used by published content and cannot be deleted.';
            }
        }

        return null;
    }

    /**
     * @param  Model&HasMedia  $model
     */
    public function copyOnto(Model $model, string $collection, int $assetId): Media
    {
        $this->assertCanManage();

        if (! in_array($collection, self::COPY_COLLECTIONS, true)) {
            throw ValidationException::withMessages([
                'collection' => 'That field cannot use the library.',
            ]);
        }

        if (! $model instanceof HasMedia) {
            throw ValidationException::withMessages([
                'collection' => 'That record cannot store media.',
            ]);
        }

        $asset = MediaAsset::query()->findOrFail($assetId);

        if (! $asset->isImage()) {
            throw ValidationException::withMessages([
                'file' => 'Choose an image.',
            ]);
        }

        $disk = Storage::disk($asset->disk);

        if (config("filesystems.disks.{$asset->disk}.driver") !== 'local' || ! $disk->exists($asset->path)) {
            throw ValidationException::withMessages([
                'file' => 'That file is missing from storage.',
            ]);
        }

        return $model->addMedia($disk->path($asset->path))
            ->preservingOriginal()
            ->withCustomProperties([self::CATALOG_ASSET_PROPERTY => $asset->id])
            ->usingFileName($asset->file_name)
            ->usingName(pathinfo($asset->original_name, PATHINFO_FILENAME))
            ->toMediaCollection($collection);
    }

    public function createFolder(string $name): MediaFolder
    {
        $this->assertCanManage();
        $name = trim($name);

        if ($name === '' || strlen($name) > 80) {
            throw ValidationException::withMessages([
                'folder' => 'Enter a folder name up to 80 characters.',
            ]);
        }

        $base = Str::slug($name);

        if ($base === '') {
            throw ValidationException::withMessages([
                'folder' => 'Enter a folder name.',
            ]);
        }

        $slug = $base;
        $suffix = 2;

        while (MediaFolder::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return MediaFolder::query()->create([
            'name' => $name,
            'slug' => $slug,
        ]);
    }

    public function moveToFolder(MediaAsset $asset, ?int $folderId): void
    {
        $this->assertCanManage();

        if ($folderId !== null && ! MediaFolder::query()->whereKey($folderId)->exists()) {
            throw ValidationException::withMessages([
                'folder' => 'That folder does not exist.',
            ]);
        }

        $asset->update(['folder_id' => $folderId]);
    }

    public function syncFromMedia(Media $media): ?MediaAsset
    {
        if (! Schema::hasTable('media_assets')) {
            return null;
        }

        $relative = ltrim(str_replace('\\', '/', $media->getPathRelativeToRoot()), '/');

        if ($relative === '') {
            return null;
        }

        $catalogAssetId = $this->catalogAssetIdFromMedia($media);

        if ($catalogAssetId !== null && $media->model_type !== MediaAsset::class) {
            $asset = MediaAsset::query()->find($catalogAssetId);

            if ($asset) {
                $this->syncMediaUsage($asset, $media);

                return $asset;
            }
        }

        $asset = MediaAsset::query()->where('spatie_media_id', $media->id)->first();

        if (! $asset && $media->model_type === MediaAsset::class) {
            $asset = MediaAsset::query()->find($media->model_id);
        }

        if (! $asset) {
            $asset = MediaAsset::query()
                ->where('disk', $media->disk)
                ->where('path', $relative)
                ->first();
        }

        [$width, $height] = $this->dimensions($media->disk, $relative);

        $payload = [
            'disk' => $media->disk,
            'path' => $relative,
            'file_name' => $media->file_name,
            'mime_type' => $media->mime_type,
            'size' => (int) $media->size,
            'width' => $width,
            'height' => $height,
            'spatie_media_id' => $media->id,
        ];

        if ($asset) {
            if (blank($asset->original_name)) {
                $payload['original_name'] = $media->name ?: $media->file_name;
            }

            if ($this->isLibraryStoragePath($asset->path) && $media->model_type !== MediaAsset::class) {
                unset($payload['spatie_media_id']);
            }

            $asset->fill($payload)->save();
        } else {
            $asset = MediaAsset::query()->create($payload + [
                'original_name' => $media->name ?: $media->file_name,
            ]);
        }

        $this->syncMediaUsage($asset, $media);

        return $asset->refresh();
    }

    public function retainCatalogAssetFile(Media $media): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        if ($media->model_type === MediaAsset::class && MediaAsset::query()->whereKey($media->model_id)->exists()) {
            return;
        }

        if ($this->catalogAssetIdFromMedia($media) !== null) {
            return;
        }

        $relative = ltrim(str_replace('\\', '/', $media->getPathRelativeToRoot()), '/');

        if ($relative === '') {
            return;
        }

        $diskName = $media->disk;
        $asset = MediaAsset::query()->where('spatie_media_id', $media->id)->first()
            ?? MediaAsset::query()
                ->where('disk', $diskName)
                ->where('path', $relative)
                ->first();

        if (! $asset) {
            return;
        }

        $disk = Storage::disk($diskName);

        if (! $disk->exists($relative)) {
            return;
        }

        $targetPath = $this->retainedLibraryPath($asset);

        if ($targetPath === $relative) {
            $targetPath = $this->retainedLibraryPathSibling($asset, $relative);
        }

        if (! $disk->exists($targetPath)) {
            $disk->copy($relative, $targetPath);
        }

        [$width, $height] = $this->dimensions($diskName, $targetPath);

        $asset->update([
            'path' => $targetPath,
            'spatie_media_id' => null,
            'width' => $width,
            'height' => $height,
            'size' => (int) $disk->size($targetPath),
        ]);
    }

    public function forgetMedia(Media $media): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        if ($media->model !== null) {
            MediaUsage::query()
                ->where('usable_type', $media->model_type)
                ->where('usable_id', $media->model_id)
                ->where('context', $media->collection_name)
                ->delete();
        }

        $assets = MediaAsset::query()->where('spatie_media_id', $media->id)->get();

        foreach ($assets as $asset) {
            if ($media->model_type === MediaAsset::class && (int) $media->model_id === (int) $asset->id) {
                $asset->usages()->delete();
                MediaAsset::query()->whereKey($asset->id)->delete();

                continue;
            }

            $asset->update(['spatie_media_id' => null]);
            $this->relinkCanonicalSpatieMedia($asset);
        }
    }

    public function syncArticleContent(Article $article): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        $keep = [];

        foreach (ContentBlocks::referencedFiles($article->content) as $reference) {
            $path = $reference['path'];
            $disk = ContentBlocks::diskName();

            if (! Storage::disk($disk)->exists($path)) {
                continue;
            }

            $asset = $this->assetForPath($disk, $path);
            $usage = MediaUsage::query()->updateOrCreate(
                [
                    'media_asset_id' => $asset->id,
                    'usable_type' => Article::class,
                    'usable_id' => $article->id,
                    'context' => $reference['context'],
                ],
                [],
            );
            $keep[] = $usage->id;
        }

        MediaUsage::query()
            ->where('usable_type', Article::class)
            ->where('usable_id', $article->id)
            ->where('context', 'like', 'content.%')
            ->when($keep !== [], fn ($query) => $query->whereNotIn('id', $keep))
            ->delete();
    }

    public function forgetArticleContent(Article $article): void
    {
        if (! Schema::hasTable('media_usages')) {
            return;
        }

        MediaUsage::query()
            ->where('usable_type', Article::class)
            ->where('usable_id', $article->id)
            ->where('context', 'like', 'content.%')
            ->delete();
    }

    public function syncCaseStudyContent(CaseStudy $caseStudy): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        $keep = [];

        foreach (ContentBlocks::referencedFiles($caseStudy->content) as $reference) {
            $path = $reference['path'];
            $disk = ContentBlocks::diskName();

            if (! Storage::disk($disk)->exists($path)) {
                continue;
            }

            $asset = $this->assetForPath($disk, $path);
            $usage = MediaUsage::query()->updateOrCreate(
                [
                    'media_asset_id' => $asset->id,
                    'usable_type' => CaseStudy::class,
                    'usable_id' => $caseStudy->id,
                    'context' => $reference['context'],
                ],
                [],
            );
            $keep[] = $usage->id;
        }

        MediaUsage::query()
            ->where('usable_type', CaseStudy::class)
            ->where('usable_id', $caseStudy->id)
            ->where('context', 'like', 'content.%')
            ->when($keep !== [], fn ($query) => $query->whereNotIn('id', $keep))
            ->delete();
    }

    public function forgetCaseStudyContent(CaseStudy $caseStudy): void
    {
        if (! Schema::hasTable('media_usages')) {
            return;
        }

        MediaUsage::query()
            ->where('usable_type', CaseStudy::class)
            ->where('usable_id', $caseStudy->id)
            ->where('context', 'like', 'content.%')
            ->delete();
    }

    public function indexExisting(): int
    {
        Media::query()->orderBy('id')->chunkById(100, function ($mediaItems): void {
            foreach ($mediaItems as $media) {
                $this->syncFromMedia($media);
            }
        });

        Article::query()->select(['id', 'content'])->orderBy('id')->chunkById(100, function ($articles): void {
            foreach ($articles as $article) {
                $this->syncArticleContent($article);
            }
        });

        CaseStudy::query()->select(['id', 'content'])->orderBy('id')->chunkById(100, function ($caseStudies): void {
            foreach ($caseStudies as $caseStudy) {
                $this->syncCaseStudyContent($caseStudy);
            }
        });

        return MediaAsset::query()->count();
    }

    public function isOrphan(MediaAsset $asset): bool
    {
        if (! Storage::disk($asset->disk)->exists($asset->path)) {
            return true;
        }

        if ($asset->spatie_media_id) {
            $media = $asset->relationLoaded('spatieMedia') ? $asset->spatieMedia : $asset->spatieMedia()->first();

            if (! $media) {
                return true;
            }

            if ($media->model_type !== MediaAsset::class && $media->model === null) {
                return true;
            }
        }

        if (str_starts_with($asset->path, ContentBlocks::DIRECTORY.'/') && ! $asset->usages()->exists()) {
            return true;
        }

        return false;
    }

    /**
     * @return list<int>
     */
    public function orphanAssetIds(): array
    {
        $ids = [];

        MediaAsset::query()->with('spatieMedia')->orderBy('id')->chunkById(200, function ($assets) use (&$ids): void {
            foreach ($assets as $asset) {
                if ($this->isOrphan($asset)) {
                    $ids[] = $asset->id;
                }
            }
        });

        return $ids;
    }

    /**
     * Content-block files on disk that no article references.
     *
     * @return list<string>
     */
    public function orphanDiskPaths(): array
    {
        $diskName = ContentBlocks::diskName();
        $disk = Storage::disk($diskName);
        $referenced = [];

        Article::query()->select(['id', 'content'])->orderBy('id')->chunkById(100, function ($articles) use (&$referenced): void {
            foreach ($articles as $article) {
                foreach (ContentBlocks::filePaths($article->content) as $path) {
                    $referenced[$path] = true;
                }
            }
        });

        CaseStudy::query()->select(['id', 'content'])->orderBy('id')->chunkById(100, function ($caseStudies) use (&$referenced): void {
            foreach ($caseStudies as $caseStudy) {
                foreach (ContentBlocks::filePaths($caseStudy->content) as $path) {
                    $referenced[$path] = true;
                }
            }
        });

        $orphans = [];

        foreach ($disk->allFiles(ContentBlocks::DIRECTORY) as $path) {
            $path = ltrim(str_replace('\\', '/', $path), '/');

            if (! isset($referenced[$path])) {
                $orphans[] = $path;
            }
        }

        return $orphans;
    }

    public function syncAttachedMediaUsages(Model $model): void
    {
        if (! $model instanceof HasMedia || ! Schema::hasTable('media_usages')) {
            return;
        }

        foreach ($model->media()->get() as $media) {
            if (! $media instanceof Media) {
                continue;
            }

            $catalogAssetId = $this->catalogAssetIdFromMedia($media);

            if ($catalogAssetId === null) {
                continue;
            }

            $asset = MediaAsset::query()->find($catalogAssetId);

            if ($asset) {
                $this->syncMediaUsage($asset, $media);
            }
        }
    }

    public function refreshUsagesFromAttachments(MediaAsset $asset): void
    {
        if (! Schema::hasTable('media_usages')) {
            return;
        }

        foreach ($this->attachedMediaForCatalogAsset($asset) as $media) {
            $this->syncMediaUsage($asset, $media);
        }
    }

    /**
     * @return list<array{label: string, url: ?string, context: string, published: bool}>
     */
    public function usageLinks(MediaAsset $asset): array
    {
        $this->refreshUsagesFromAttachments($asset);
        $asset->loadMissing('usages.usable');

        if (Filament::getCurrentPanel() === null) {
            Filament::setCurrentPanel(Filament::getPanel('admin'));
        }

        $links = [];

        foreach ($asset->usages as $usage) {
            $model = $usage->usable;

            if ($model instanceof Article) {
                $links[] = [
                    'label' => 'Blog: '.$model->title,
                    'url' => ArticleResource::getUrl('edit', ['record' => $model]),
                    'context' => $usage->context,
                    'published' => $model->isPublished(),
                ];
            } elseif ($model instanceof CaseStudy) {
                $links[] = [
                    'label' => 'Case study: '.$model->title,
                    'url' => CaseStudyResource::getUrl('edit', ['record' => $model]),
                    'context' => $usage->context,
                    'published' => $model->isPublished(),
                ];
            } elseif ($model instanceof Page) {
                $links[] = [
                    'label' => 'Page: '.$model->title,
                    'url' => PageResource::getUrl('edit', ['record' => $model]),
                    'context' => $usage->context,
                    'published' => $model->isPublished(),
                ];
            } elseif ($model instanceof WebsiteSetting) {
                $links[] = [
                    'label' => 'Website settings: '.str_replace('_', ' ', (string) $model->key),
                    'url' => ManageWebsiteSettings::getUrl(),
                    'context' => $usage->context,
                    'published' => true,
                ];
            }
        }

        return $links;
    }

    private function catalogAssetIdFromMedia(Media $media): ?int
    {
        $id = (int) $media->getCustomProperty(self::CATALOG_ASSET_PROPERTY);

        return $id > 0 ? $id : null;
    }

    private function isLibraryStoragePath(string $path): bool
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        return str_starts_with($path, 'media-library/');
    }

    private function retainedLibraryPath(MediaAsset $asset): string
    {
        $folderSlug = trim((string) ($asset->folder?->slug ?? 'library'), '/') ?: 'library';
        $name = $asset->file_name !== '' ? $asset->file_name : basename($asset->path);
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $base = pathinfo($name, PATHINFO_FILENAME);
        $candidate = 'media-library/'.$folderSlug.'/'.$name;
        $suffix = 2;

        while (
            MediaAsset::query()
                ->where('disk', $asset->disk)
                ->where('path', $candidate)
                ->whereKeyNot($asset->id)
                ->exists()
        ) {
            $candidate = $extension !== ''
                ? "media-library/{$folderSlug}/{$base}-{$suffix}.{$extension}"
                : "media-library/{$folderSlug}/{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    private function retainedLibraryPathSibling(MediaAsset $asset, string $avoid): string
    {
        $folderSlug = trim((string) ($asset->folder?->slug ?? 'library'), '/') ?: 'library';
        $name = $asset->file_name !== '' ? $asset->file_name : basename($asset->path);
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $base = pathinfo($name, PATHINFO_FILENAME);
        $suffix = 2;

        do {
            $candidate = $extension !== ''
                ? "media-library/{$folderSlug}/{$base}-{$suffix}.{$extension}"
                : "media-library/{$folderSlug}/{$base}-{$suffix}";
            $suffix++;
        } while (
            $candidate === $avoid
            || MediaAsset::query()
                ->where('disk', $asset->disk)
                ->where('path', $candidate)
                ->whereKeyNot($asset->id)
                ->exists()
        );

        return $candidate;
    }

    private function relinkCanonicalSpatieMedia(MediaAsset $asset): void
    {
        $canonical = $asset->getFirstMedia('file');

        if (! $canonical) {
            return;
        }

        $asset->update(['spatie_media_id' => $canonical->id]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, Media>
     */
    private function attachedMediaForCatalogAsset(MediaAsset $asset)
    {
        return Media::query()
            ->where(function ($query) use ($asset): void {
                $query->where('custom_properties->catalog_asset_id', $asset->id)
                    ->orWhere('custom_properties->catalog_asset_id', (string) $asset->id);
            })
            ->get();
    }

    private function syncMediaUsage(MediaAsset $asset, Media $media): void
    {
        if ($media->model_type === MediaAsset::class || $media->model === null) {
            return;
        }

        MediaUsage::query()->updateOrCreate(
            [
                'media_asset_id' => $asset->id,
                'usable_type' => $media->model_type,
                'usable_id' => $media->model_id,
                'context' => $media->collection_name,
            ],
            [],
        );
    }

    private function assetForPath(string $disk, string $path): MediaAsset
    {
        $existing = MediaAsset::query()->where('disk', $disk)->where('path', $path)->first();

        if ($existing) {
            return $existing;
        }

        $storage = Storage::disk($disk);
        [$width, $height] = $this->dimensions($disk, $path);

        return MediaAsset::query()->create([
            'disk' => $disk,
            'path' => $path,
            'file_name' => basename($path),
            'original_name' => basename($path),
            'mime_type' => $storage->mimeType($path) ?: 'application/octet-stream',
            'size' => (int) $storage->size($path),
            'width' => $width,
            'height' => $height,
        ]);
    }

    private function detachDraftContent(MediaAsset $asset): void
    {
        foreach ($asset->usages as $usage) {
            $model = $usage->usable;

            if (! ($model instanceof Article || $model instanceof CaseStudy) || ! str_starts_with($usage->context, 'content.')) {
                continue;
            }

            if ($model->isPublished()) {
                continue;
            }

            $model->content = $this->contentWithoutPath($model->content, $asset->path);
            $model->save();
        }
    }

    /**
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    private function contentWithoutPath(mixed $content, string $path): array
    {
        $blocks = ContentBlocks::interpret($content);

        foreach ($blocks as &$block) {
            if ($block['type'] === 'image' && ($block['data']['image'] ?? null) === $path) {
                $block['data']['image'] = null;
            }

            if ($block['type'] === 'gallery') {
                foreach ($block['data']['images'] ?? [] as $index => $image) {
                    if (is_array($image) && ($image['image'] ?? null) === $path) {
                        $block['data']['images'][$index]['image'] = null;
                    }
                }
            }
        }

        return $blocks;
    }

    /**
     * @return array{0: ?int, 1: ?int}
     */
    private function dimensions(string $disk, string $path): array
    {
        try {
            $storage = Storage::disk($disk);

            if (! $storage->exists($path)) {
                return [null, null];
            }

            $info = @getimagesize($storage->path($path));
        } catch (\Throwable) {
            return [null, null];
        }

        if (! is_array($info)) {
            return [null, null];
        }

        $width = isset($info[0]) ? (int) $info[0] : 0;
        $height = isset($info[1]) ? (int) $info[1] : 0;

        return [
            $width > 0 ? $width : null,
            $height > 0 ? $height : null,
        ];
    }

    private function storedName(string $original, ?int $folderId): string
    {
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $base = Str::slug(pathinfo($original, PATHINFO_FILENAME));

        if ($base === '') {
            $base = 'file';
        }

        $candidate = $extension !== '' ? "{$base}.{$extension}" : $base;
        $suffix = 2;

        while ($this->storedNameExists($candidate, $folderId)) {
            $candidate = $extension !== '' ? "{$base}-{$suffix}.{$extension}" : "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    private function storedNameExists(string $fileName, ?int $folderId): bool
    {
        $query = MediaAsset::query()
            ->where('file_name', $fileName)
            ->where('path', 'like', 'media-library/%');

        if ($folderId !== null) {
            $query->where('folder_id', $folderId);
        } else {
            $query->whereNull('folder_id');
        }

        return $query->exists();
    }

    private function clearDerivedFiles(Media $media): void
    {
        /** @var PathGenerator $pathGenerator */
        $pathGenerator = app(config('media-library.path_generator'));
        $disk = Storage::disk($media->disk);

        foreach ([
            rtrim($pathGenerator->getPathForConversions($media), '/'),
            rtrim($pathGenerator->getPathForResponsiveImages($media), '/'),
        ] as $directory) {
            if ($directory !== '' && $disk->exists($directory)) {
                $disk->deleteDirectory($directory);
            }
        }
    }
}
