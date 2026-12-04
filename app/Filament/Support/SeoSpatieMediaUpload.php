<?php

namespace App\Filament\Support;

use App\Modules\Media\Models\MediaAsset;
use App\Support\Media\SeoMediaFileName;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Illuminate\Support\Collection;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

final class SeoSpatieMediaUpload
{
    public static function apply(SpatieMediaLibraryFileUpload $field): SpatieMediaLibraryFileUpload
    {
        return $field
            ->getUploadedFileNameForStorageUsing(
                function (TemporaryUploadedFile $file, SpatieMediaLibraryFileUpload $component): string {
                    $record = $component->getRecord();

                    if (! $record instanceof HasMedia) {
                        return SeoMediaFileName::fromClientOriginalName($file->getClientOriginalName());
                    }

                    return SeoMediaFileName::forModel($file->getClientOriginalName(), $record);
                },
            )
            ->getUploadedFileUsing(
                fn (SpatieMediaLibraryFileUpload $component, string $file): ?array => self::preview($component, $file),
            );
    }

    /**
     * @return array{name: string, size: int, type: string, url: string}|null
     */
    private static function preview(SpatieMediaLibraryFileUpload $component, string $file): ?array
    {
        $assetId = LibraryFieldState::assetId($file);

        if ($assetId !== null) {
            return self::libraryPreview($assetId);
        }

        $media = self::mediaForPreview($component, $file);

        if (! $media) {
            return null;
        }

        $url = null;

        if ($component->getVisibility() === 'private') {
            $conversion = $component->getConversion();

            try {
                $url = $media->getTemporaryUrl(
                    now()->addMinutes(30)->endOfHour(),
                    (filled($conversion) && $media->hasGeneratedConversion($conversion)) ? $conversion : '',
                );
            } catch (Throwable) {
                // This driver does not support creating temporary URLs.
            }
        }

        if ($component->getConversion() && $media->hasGeneratedConversion($component->getConversion())) {
            $url ??= $media->getUrl($component->getConversion());
        }

        $url ??= $media->getUrl();

        return [
            'name' => (string) ($media->getAttributeValue('name') ?? $media->getAttributeValue('file_name')),
            'size' => (int) $media->getAttributeValue('size'),
            'type' => (string) $media->getAttributeValue('mime_type'),
            'url' => (string) $url,
        ];
    }

    /**
     * @return array{name: string, size: int, type: string, url: string}|null
     */
    private static function libraryPreview(int $assetId): ?array
    {
        $asset = MediaAsset::query()->find($assetId);

        if (! $asset instanceof MediaAsset || ! $asset->isImage()) {
            return null;
        }

        return [
            'name' => (string) $asset->original_name,
            'size' => (int) $asset->size,
            'type' => (string) $asset->mime_type,
            'url' => (string) ($asset->previewUrl() ?: $asset->publicUrl()),
        ];
    }

    private static function mediaForPreview(SpatieMediaLibraryFileUpload $component, string $file): ?Media
    {
        $record = $component->getRecord();

        if (! $record) {
            return null;
        }

        $related = $record->getRelationValue('media');

        if ($related instanceof Collection) {
            $match = $related->firstWhere('uuid', $file);

            if ($match instanceof Media) {
                return $match;
            }
        }

        if (! method_exists($record, 'media')) {
            return null;
        }

        $match = $record->media()->where('uuid', $file)->first();

        return $match instanceof Media ? $match : null;
    }
}
