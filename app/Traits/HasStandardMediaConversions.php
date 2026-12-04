<?php

namespace App\Traits;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Image\Enums\Fit;

trait HasStandardMediaConversions
{
    public static function mediaConversionsEnabled(): bool
    {
        return function_exists('imagecreatefromstring')
            || (extension_loaded('imagick') && class_exists('\Imagick'));
    }

    /**
     * Register standard image conversions (thumbnail, medium, large) with WebP support.
     * Automatically skips favicon collection, vector (SVG), and icon (ICO) files that GD cannot convert.
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        if (! static::mediaConversionsEnabled()) {
            return;
        }

        if ($media) {
            $extension = strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION));
            $mimeType = strtolower($media->mime_type ?? '');

            if ($mimeType !== '' && ! str_starts_with($mimeType, 'image/')) {
                return;
            }

            if (
                $media->collection_name === 'favicon' ||
                in_array($extension, ['ico', 'svg']) ||
                in_array($mimeType, ['image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml'])
            ) {
                return;
            }
        }

        $this->addMediaConversion('thumbnail')
            ->fit(Fit::Crop, 150, 150)
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('medium')
            ->fit(Fit::Max, 800, 600)
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('large')
            ->fit(Fit::Max, 1200, 800)
            ->format('webp')
            ->nonQueued();
    }
}
