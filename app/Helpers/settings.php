<?php

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    /**
     * Get a website setting value by key with an optional default.
     * Integrates with Spatie Media Library for media collections (logo, favicon, etc.).
     * Values are cached for performance.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", 3600, function () use ($key, $default) {
            // All keys that map to Spatie media collections
            $mediaCollections = ['logo', 'favicon', 'og_image', 'twitter_image', 'apple_touch_icon'];

            // Strip _url suffix to get the base collection name
            $baseKey = str_replace('_url', '', $key);

            // Check if this key corresponds to a media collection
            if (in_array($baseKey, $mediaCollections)) {
                $mediaSetting = WebsiteSetting::where('key', $baseKey)->first();
                if ($mediaSetting && $mediaSetting->hasMedia($baseKey)) {
                    return $mediaSetting->getFirstMediaUrl($baseKey);
                }

                // Also try looking up the record by the full key (e.g. 'logo_url')
                if ($baseKey !== $key) {
                    $mediaSetting = WebsiteSetting::where('key', $key)->first();
                    if ($mediaSetting && $mediaSetting->hasMedia($baseKey)) {
                        return $mediaSetting->getFirstMediaUrl($baseKey);
                    }
                }

                // Fall back to stored URL value if no media is attached
                $settingModel = WebsiteSetting::where('key', $key)->first()
                    ?? WebsiteSetting::where('key', $baseKey)->first();

                return $settingModel?->value ?? $default;
            }

            // Non-media settings: look up by exact key
            $settingModel = WebsiteSetting::where('key', $key)->first();

            if (! $settingModel) {
                return $default;
            }

            return $settingModel->value ?? $default;
        });
    }
}
