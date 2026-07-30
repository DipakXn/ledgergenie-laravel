<?php

namespace App\Services;

use Illuminate\Routing\UrlGenerator as BaseUrlGenerator;
use Illuminate\Support\Str;

class TrailingSlashUrlGenerator extends BaseUrlGenerator
{
    /**
     * Format the given URL segments into a single URL.
     * Preserves trailing slashes for non-file web URLs.
     *
     * @param  string  $root
     * @param  string  $path
     * @param  \Illuminate\Routing\Route|null  $route
     * @return string
     */
    public function format($root, $path, $route = null)
    {
        $path = '/'.trim($path, '/');

        if ($this->formatHostUsing) {
            $root = call_user_func($this->formatHostUsing, $root, $route);
        }

        if ($this->formatPathUsing) {
            $path = call_user_func($this->formatPathUsing, $path, $route);
        }

        $url = rtrim($root, '/') . $path;

        $cleanPath = ltrim($path, '/');
        $pathOnly = parse_url($cleanPath, PHP_URL_PATH) ?? $cleanPath;
        $extension = pathinfo($pathOnly, PATHINFO_EXTENSION);

        // Check if path is a media asset, storage item, static asset, or system route
        $isAssetOrSystemRoute = ! empty($extension) || Str::is([
            'storage*',
            'media*',
            'build*',
            'assets*',
            'admin*',
            'lg-admin*',
            'livewire*',
            'up',
            'sitemap.xml',
            'robots.txt',
            'favicon.ico',
        ], $cleanPath);

        if ($isAssetOrSystemRoute) {
            // Media file URLs and system routes must NEVER end with a trailing slash
            return rtrim($url, '/');
        }

        // Web page URLs must end with a trailing slash
        if ($path !== '/' && ! Str::endsWith($url, '/')) {
            $url .= '/';
        }

        return $url;
    }
}
