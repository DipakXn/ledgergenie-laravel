<?php

namespace App\Filament\Components;

use App\Filament\Support\SeoSpatieMediaUpload;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class MediaUpload
{
    /**
     * Create a standardized image upload field for Spatie Media Library.
     */
    public static function make(string $name, string $collection, ?string $label = null): SpatieMediaLibraryFileUpload
    {
        return SeoSpatieMediaUpload::apply(
            SpatieMediaLibraryFileUpload::make($name)
                ->collection($collection)
                ->label($label ?? (string) str($name)->headline())
                ->image()
                ->acceptedFileTypes([
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                    'image/gif',
                    'image/svg+xml',
                    'image/x-icon',
                    'image/vnd.microsoft.icon',
                ])
                ->maxSize(10240) // 10MB
                ->imageEditor()
                ->downloadable()
                ->openable(),
        );
    }
}
