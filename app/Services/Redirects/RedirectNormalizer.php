<?php

namespace App\Services\Redirects;

use App\Enums\RedirectMatchType;

class RedirectNormalizer
{
    /**
     * Public page path with a leading slash and a trailing slash.
     */
    public function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));
        $parsed = parse_url($path, PHP_URL_PATH);
        $path = is_string($parsed) && $parsed !== '' ? $parsed : $path;
        $path = '/'.trim($path, '/');
        $path = preg_replace('#/+#', '/', $path) ?? $path;

        if ($path === '/') {
            return '/';
        }

        return rtrim($path, '/').'/';
    }

    /**
     * Pattern key for contains, starts-with, and ends-with rules.
     */
    public function normalizePattern(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));
        $parsed = parse_url($path, PHP_URL_PATH);
        $path = is_string($parsed) && $parsed !== '' ? $parsed : $path;

        if (! str_starts_with($path, '/')) {
            $path = '/'.$path;
        }

        $path = preg_replace('#/+#', '/', $path) ?? $path;

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path === '' ? '/' : $path;
    }

    public function comparisonKey(string $source, string $matchType, bool $ignoreCase): string
    {
        if ($matchType === RedirectMatchType::Regex->value) {
            $pattern = trim($source);

            return $ignoreCase ? mb_strtolower($pattern) : $pattern;
        }

        $normalized = $matchType === RedirectMatchType::Exact->value
            ? $this->normalizePath($source)
            : $this->normalizePattern($source);

        return $ignoreCase ? mb_strtolower($normalized) : $normalized;
    }

    /**
     * @param  array{match_type: string, pattern: string, ignore_case: bool}  $rule
     */
    public function matches(array $rule, string $requestPath): bool
    {
        $matchType = (string) ($rule['match_type'] ?? '');
        $pattern = (string) ($rule['pattern'] ?? '');
        $ignoreCase = (bool) ($rule['ignore_case'] ?? false);
        $path = $this->normalizePath($requestPath);

        if ($matchType === RedirectMatchType::Regex->value) {
            return $this->regexMatches($pattern, $path, $ignoreCase);
        }

        $haystack = $ignoreCase ? mb_strtolower($path) : $path;
        $needle = $ignoreCase ? mb_strtolower($pattern) : $pattern;

        return match ($matchType) {
            RedirectMatchType::Exact->value => $haystack === $needle,
            RedirectMatchType::StartsWith->value => $needle !== '' && $needle !== '/'
                && (str_starts_with($haystack, $needle) || str_starts_with($haystack, $needle.'/')),
            RedirectMatchType::EndsWith->value => $needle !== '' && $needle !== '/'
                && str_ends_with(rtrim($haystack, '/'), rtrim($needle, '/')),
            RedirectMatchType::Contains->value => $this->contains($haystack, $needle),
            default => false,
        };
    }

    public function isReservedSource(string $source, string $matchType): bool
    {
        if ($matchType === RedirectMatchType::Regex->value) {
            return $this->isReservedPath(trim($source));
        }

        $normalized = $matchType === RedirectMatchType::Exact->value
            ? $this->normalizePath($source)
            : $this->normalizePattern($source);

        return $this->isReservedPath($normalized);
    }

    public function isReservedPath(string $path): bool
    {
        $trimmed = mb_strtolower(rtrim($this->normalizePattern($path), '/'));

        if ($trimmed === '') {
            $trimmed = '/';
        }

        $prefixes = [
            '/lg-admin',
            '/livewire',
            '/storage',
            '/media',
            '/build',
            '/assets',
            '/admin',
            '/sign-in',
            '/book-demo',
            '/up',
        ];

        foreach ($prefixes as $prefix) {
            if ($trimmed === $prefix || str_starts_with($trimmed, $prefix.'/')) {
                return true;
            }
        }

        if (in_array($trimmed, ['/robots.txt', '/sitemap.xml', '/llms.txt', '/favicon.ico'], true)) {
            return true;
        }

        return (bool) preg_match('#^/(?:page|post|custom)-sitemap\.xml$#', $trimmed);
    }

    private function contains(string $haystack, string $needle): bool
    {
        $needle = trim($needle);

        if ($needle === '' || $needle === '/') {
            return false;
        }

        return str_contains($haystack, $needle);
    }

    private function regexMatches(string $pattern, string $path, bool $ignoreCase): bool
    {
        $pattern = trim($pattern);

        if ($pattern === '' || str_contains($pattern, '#')) {
            return false;
        }

        $flags = $ignoreCase ? 'iu' : 'u';
        $result = @preg_match('#'.$pattern.'#'.$flags, $path);

        return $result === 1;
    }
}
