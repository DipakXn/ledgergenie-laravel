<?php

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    /**
     * Get a website setting value by key with an optional default.
     * Integrates with Spatie Media Library for media collections (logo, favicon).
     * Values are cached for performance.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", 3600, function () use ($key, $default) {
            $baseKey = str_replace('_url', '', $key);

            // Check if there is a media collection for logo or favicon
            if (in_array($baseKey, ['logo', 'favicon'])) {
                $mediaSetting = WebsiteSetting::where('key', $baseKey)->first();
                if ($mediaSetting && $mediaSetting->hasMedia($baseKey)) {
                    return $mediaSetting->getFirstMediaUrl($baseKey);
                }
            }

            $settingModel = WebsiteSetting::where('key', $key)->first();
            if (! $settingModel && str_contains($key, '_url')) {
                $settingModel = WebsiteSetting::where('key', $baseKey)->first();
            }

            if (! $settingModel) {
                return $default;
            }

            $collection = str_replace('_url', '', $key);
            if ($settingModel->hasMedia($collection)) {
                return $settingModel->getFirstMediaUrl($collection);
            }

            return $settingModel->value ?? $default;
        });
    }
}
