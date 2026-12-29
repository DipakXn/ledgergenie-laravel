<?php

namespace App\Modules\Media\Observers;

use App\Modules\Media\Services\MediaCatalog;
use Illuminate\Support\Facades\Schema;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SyncMediaAssetObserver
{
    public function created(Media $media): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        app(MediaCatalog::class)->syncFromMedia($media);
    }

    public function deleting(Media $media): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        app(MediaCatalog::class)->retainCatalogAssetFile($media);
    }

    public function deleted(Media $media): void
    {
        if (! Schema::hasTable('media_assets')) {
            return;
        }

        app(MediaCatalog::class)->forgetMedia($media);
    }
}
