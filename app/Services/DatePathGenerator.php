<?php

namespace App\Services;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class DatePathGenerator implements PathGenerator
{
    /**
     * Get the path for the given media, relative to the root storage path.
     * Generates a date-based directory structure (e.g. DD-MM-YYYY/filename.png).
     */
    public function getPath(Media $media): string
    {
        return $this->getBasePath($media) . '/';
    }

    /**
     * Get the path for conversions of the given media.
     */
    public function getPathForConversions(Media $media): string
    {
        return $this->getBasePath($media) . '/conversions/';
    }

    /**
     * Get the path for responsive images of the given media.
     */
    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getBasePath($media) . '/responsive-images/';
    }

    /**
     * Get the base directory path for media based on upload date in DD-MM-YYYY format.
     */
    protected function getBasePath(Media $media): string
    {
        $prefix = config('media-library.prefix', '');
        $dateFolder = $media->created_at ? $media->created_at->format('d-m-Y') : date('d-m-Y');

        if (! empty($prefix)) {
            return rtrim($prefix, '/') . '/' . $dateFolder;
        }

        return $dateFolder;
    }
}
