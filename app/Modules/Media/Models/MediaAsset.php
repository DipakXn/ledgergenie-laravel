<?php

namespace App\Modules\Media\Models;

use App\Models\User;
use App\Traits\HasStandardMediaConversions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaAsset extends Model implements HasMedia
{
    use HasStandardMediaConversions, InteractsWithMedia {
        HasStandardMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = [
        'disk',
        'path',
        'file_name',
        'original_name',
        'mime_type',
        'size',
        'width',
        'height',
        'folder_id',
        'uploaded_by',
        'spatie_media_id',
    ];

    protected $casts = [
        'size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('file')
            ->singleFile()
            ->useDisk(config('media-library.disk_name', 'media'));
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'folder_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function spatieMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'spatie_media_id');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(MediaUsage::class);
    }

    public function isImage(): bool
    {
        return str_starts_with(strtolower((string) $this->mime_type), 'image/');
    }

    public function isPdf(): bool
    {
        return strtolower((string) $this->mime_type) === 'application/pdf';
    }

    public function extensionLabel(): string
    {
        $extension = pathinfo($this->file_name, PATHINFO_EXTENSION);

        return $extension === '' ? 'FILE' : strtoupper($extension);
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->size;

        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return round($bytes / 1024).' KB';
        }

        return number_format($bytes / 1048576, 1).' MB';
    }

    public function previewUrl(): ?string
    {
        if (! $this->isImage()) {
            return null;
        }

        $media = $this->spatieMedia;

        if ($media && $media->hasGeneratedConversion('thumbnail')) {
            return $media->getUrl('thumbnail');
        }

        return Storage::disk($this->disk)->url($this->path);
    }

    public function publicUrl(): string
    {
        $media = $this->spatieMedia;

        if ($media) {
            return $media->getUrl();
        }

        return Storage::disk($this->disk)->url($this->path);
    }
}
