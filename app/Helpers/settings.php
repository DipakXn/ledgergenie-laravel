<?php

use App\Models\WebsiteSetting;

if (! function_exists('setting')) {
    /**
     * Get a website setting value by key with an optional default.
     * Integrates with Spatie Media Library for media collections (logo, favicon, etc.).
     * Values are cached as a single map for request and application performance.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return WebsiteSetting::get($key, $default);
    }
}
