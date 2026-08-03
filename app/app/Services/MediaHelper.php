<?php

namespace App\Services;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaHelper
{
    /**
     * Generate a unique file name preserving the original name.
     * If a file with the same name already exists in the media library,
     * appends a numeric suffix (e.g. logo.png -> logo-1.png -> logo-2.png).
     */
    public static function getUniqueFileName(string $originalPath, ?string $collectionName = null): string
    {
        $originalName = basename($originalPath);
        $info = pathinfo($originalName);
        
        $extension = isset($info['extension']) ? '.' . $info['extension'] : '';
        $baseName = $info['filename'] ?? 'file';

        $fileName = $baseName . $extension;
        $counter = 1;

        while (static::mediaExists($fileName, $collectionName)) {
            $fileName = "{$baseName}-{$counter}{$extension}";
            $counter++;
        }

        return $fileName;
    }

    protected static function mediaExists(string $fileName, ?string $collectionName = null): bool
    {
        $query = Media::query()->where('file_name', $fileName);

        if ($collectionName) {
            $query->where('collection_name', $collectionName);
        }

        return $query->exists();
    }
}
