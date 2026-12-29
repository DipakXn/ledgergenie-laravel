<?php

namespace App\Services;

use Illuminate\Routing\Route;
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
     * @param  Route|null  $route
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

        $url = rtrim($root, '/').$path;

        $cleanPath = ltrim($path, '/');
        $relative = preg_replace('#^public/#i', '', $cleanPath);

        // System & Admin routes: return standard URL without modifying trailing slashes
        if (
            Str::is([
                'admin*',
                'lg-admin*',
                'livewire*',
                '*admin*',
                '*lg-admin*',
                '*livewire*',
                'up',
                'sitemap.xml',
                '*-sitemap.xml',
                'robots.txt',
                'llms.txt',
                'favicon.ico',
            ], $cleanPath) ||
            Str::is([
                'admin*',
                'lg-admin*',
                'livewire*',
                'up',
                'sitemap.xml',
                '*-sitemap.xml',
                'robots.txt',
                'llms.txt',
                'favicon.ico',
            ], $relative)
        ) {
            return $url;
        }

        $pathOnly = parse_url($relative, PHP_URL_PATH) ?? $relative;
        $extension = pathinfo($pathOnly, PATHINFO_EXTENSION);

        // Media & Storage assets: ensure clean slash-free URL
        $isMediaOrAsset = ! empty($extension) || Str::is([
            'storage*',
            'uploads*',
            'media*',
            'build*',
            'assets*',
            '*storage*',
            '*uploads*',
            '*media*',
            '*build*',
            '*assets*',
        ], $cleanPath) || Str::is([
            'storage*',
            'uploads*',
            'media*',
            'build*',
            'assets*',
        ], $relative);

        if ($isMediaOrAsset) {
            return rtrim($url, '/');
        }

        // Signed preview URLs must stay slash-free. Laravel validates signatures
        // against Request::url(), which trims a trailing slash.
        if (preg_match('#^(blog|case-study)/[^/]+/preview$#', trim($path, '/')) === 1) {
            return rtrim($url, '/');
        }

        // Web page URLs must end with a trailing slash
        if ($path !== '/' && ! Str::endsWith($url, '/')) {
            $url .= '/';
        }

        return $url;
    }
}
