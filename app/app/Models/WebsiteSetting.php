<?php

namespace App\Models;

use App\Traits\HasStandardMediaConversions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class WebsiteSetting extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia, HasStandardMediaConversions {
        HasStandardMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Register media collections for settings.
     */
    public function registerMediaCollections(): void
    {
        $mediaDisk = config('media-library.disk_name', 'media');

        $this->addMediaCollection('logo')
            ->singleFile()
            ->useDisk($mediaDisk);

        $this->addMediaCollection('favicon')
            ->singleFile()
            ->useDisk($mediaDisk);

        $this->addMediaCollection('og_image')
            ->singleFile()
            ->useDisk($mediaDisk);

        $this->addMediaCollection('twitter_image')
            ->singleFile()
            ->useDisk($mediaDisk);

        $this->addMediaCollection('apple_touch_icon')
            ->singleFile()
            ->useDisk($mediaDisk);
    }

    /**
     * Get a setting value by key with optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", 3600, function () use ($key, $default) {
            $settingModel = static::where('key', $key)->first();
            if (!$settingModel) {
                return $default;
            }

            $collection = str_replace('_url', '', $key);
            if ($settingModel->hasMedia($collection)) {
                return $settingModel->getFirstMediaUrl($collection);
            }

            return $settingModel->value ?? $default;
        });
    }

    /**
     * Set a setting value by key (clears cache).
     */
    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        Cache::forget("setting:{$key}");
        Cache::forget("setting:" . str_replace('_url', '', $key));
    }
}
