<?php

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    /**
     * Get a website setting value by key with an optional default.
     * Values are cached for 1 hour for performance.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", 3600, function () use ($key, $default) {
            return WebsiteSetting::where('key', $key)->value('value') ?? $default;
        });
    }
}
