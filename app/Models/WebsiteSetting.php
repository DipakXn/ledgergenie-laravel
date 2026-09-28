<?php

namespace App\Models;

use App\Traits\HasStandardMediaConversions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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
        $all = static::allCached();

        if (array_key_exists($key, $all)) {
            return $all[$key] ?? $default;
        }

        $legacy = Cache::get("setting:{$key}");
        if ($legacy !== null) {
            return $legacy;
        }

        return $default;
    }

    /**
     * Load every website setting (including media URLs) in a single cached map.
     *
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        return Cache::remember('settings:all', 3600, function () {
            if (! Schema::hasTable((new static)->getTable())) {
                return [];
            }

            $mediaCollections = ['logo', 'favicon', 'og_image', 'twitter_image', 'apple_touch_icon'];
            $rows = static::query()->with('media')->get();
            $map = [];

            foreach ($rows as $row) {
                if ($row->key === 'calendly_api_token') {
                    continue;
                }

                $map[$row->key] = $row->value;
            }

            foreach ($rows as $row) {
                $baseKey = str_replace('_url', '', (string) $row->key);

                if (! in_array($baseKey, $mediaCollections, true)) {
                    continue;
                }

                if (! $row->hasMedia($baseKey)) {
                    continue;
                }

                $url = $row->getFirstMediaUrl($baseKey);
                if ($url === '') {
                    continue;
                }

                $map[$baseKey] = $url;
                $map[$baseKey.'_url'] = $url;
            }

            return $map;
        });
    }

    /**
     * Forget batched and per-key setting caches.
     */
    public static function flushSettingsCache(?string $key = null): void
    {
        Cache::forget('settings:all');

        if ($key === null) {
            return;
        }

        Cache::forget("setting:{$key}");
        Cache::forget('setting:'.str_replace('_url', '', $key));
        Cache::forget("setting:{$key}_url");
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

        static::flushSettingsCache($key);
    }
}
