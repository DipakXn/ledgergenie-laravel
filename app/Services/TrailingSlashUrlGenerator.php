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

        // Append trailing slash if path is not root, does not contain a file extension, and is not an excluded system/livewire/admin route
        $cleanPath = ltrim($path, '/');
        if (
            $path !== '/' &&
            ! pathinfo($path, PATHINFO_EXTENSION) &&
            ! Str::endsWith($url, '/') &&
            ! Str::is(['admin*', 'lg-admin*', 'livewire*', 'up', 'sitemap.xml'], $cleanPath)
        ) {
            $url .= '/';
        }

        return $url;
    }
}
