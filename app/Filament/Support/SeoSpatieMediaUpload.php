<?php

namespace App\Filament\Support;

use App\Support\Media\SeoMediaFileName;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\MediaLibrary\HasMedia;

final class SeoSpatieMediaUpload
{
    public static function apply(SpatieMediaLibraryFileUpload $field): SpatieMediaLibraryFileUpload
    {
        return $field->getUploadedFileNameForStorageUsing(
            function (TemporaryUploadedFile $file, SpatieMediaLibraryFileUpload $component): string {
                $record = $component->getRecord();

                if (! $record instanceof HasMedia) {
                    return SeoMediaFileName::fromClientOriginalName($file->getClientOriginalName());
                }

                return SeoMediaFileName::forModel($file->getClientOriginalName(), $record);
            },
        );
    }
}
