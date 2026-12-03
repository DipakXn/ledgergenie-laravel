<?php

namespace App\Services\Sitemap;

use Illuminate\Support\Str;

class SitemapSettings
{
    public function isEnabled(): bool
    {
        return $this->boolSetting('sitemap_enabled', config('sitemap.defaults.enabled', true));
    }

    public function robotsDirective(): bool
    {
        return $this->boolSetting('sitemap_robots_directive', config('sitemap.defaults.robots_directive', true));
    }

    public function includeLastmod(): bool
    {
        return $this->boolSetting('sitemap_include_lastmod', config('sitemap.defaults.include_lastmod', true));
    }

    public function includeChangefreq(): bool
    {
        return $this->boolSetting('sitemap_include_changefreq', config('sitemap.defaults.include_changefreq', true));
    }

    public function includePriority(): bool
    {
        return $this->boolSetting('sitemap_include_priority', config('sitemap.defaults.include_priority', true));
    }

    public function cacheTtl(): int
    {
        $value = setting('sitemap_cache_ttl');

        if ($value === null || $value === '') {
            return (int) config('sitemap.defaults.cache_ttl', 3600);
        }

        return max(0, (int) $value);
    }

    /**
     * @return array<string, array{label: string, filename: string, enabled: bool, changefreq: string, priority: string}>
     */
    public function contentTypes(): array
    {
        $registry = config('sitemap.content_types', []);
        $stored = $this->decodeJsonSetting('sitemap_content_types');
        $resolved = [];

        foreach ($registry as $key => $meta) {
            $row = is_array($stored[$key] ?? null) ? $stored[$key] : [];

            $resolved[$key] = [
                'label' => $meta['label'] ?? $key,
                'filename' => $meta['filename'] ?? "{$key}-sitemap.xml",
                'enabled' => array_key_exists('enabled', $row)
                    ? self::resolveToggleValue($row['enabled'], true)
                    : (bool) ($meta['default_enabled'] ?? true),
                'changefreq' => $this->normalizeChangefreq(
                    (string) ($row['changefreq'] ?? $meta['default_changefreq'] ?? 'weekly')
                ),
                'priority' => $this->normalizePriority(
                    (string) ($row['priority'] ?? $meta['default_priority'] ?? '0.5')
                ),
            ];
        }

        return $resolved;
    }

    public function isTypeEnabled(string $typeKey): bool
    {
        $types = $this->contentTypes();

        return ($types[$typeKey]['enabled'] ?? false) === true;
    }

    /**
     * @return list<array{url: string, enabled: bool, lastmod: ?string, changefreq: ?string, priority: ?string}>
     */
    public function customUrls(): array
    {
        $stored = $this->decodeJsonSetting('sitemap_custom_urls');

        if (! is_array($stored)) {
            return [];
        }

        $urls = [];

        foreach ($stored as $row) {
            if (! is_array($row)) {
                continue;
            }

            $rawUrl = trim((string) ($row['url'] ?? ''));
            if ($rawUrl === '') {
                continue;
            }

            $urls[] = [
                'url' => $rawUrl,
                'enabled' => self::resolveToggleValue($row['enabled'] ?? true, true),
                'lastmod' => $this->normalizeLastmod($row['lastmod'] ?? null),
                'changefreq' => isset($row['changefreq']) && $row['changefreq'] !== ''
                    ? $this->normalizeChangefreq((string) $row['changefreq'])
                    : null,
                'priority' => isset($row['priority']) && $row['priority'] !== ''
                    ? $this->normalizePriority((string) $row['priority'])
                    : null,
            ];
        }

        return $urls;
    }

    public function normalizePublicUrl(string $rawUrl): string
    {
        $rawUrl = trim($rawUrl);

        if (Str::startsWith($rawUrl, ['http://', 'https://'])) {
            return $rawUrl;
        }

        if (! Str::startsWith($rawUrl, '/')) {
            $rawUrl = '/'.$rawUrl;
        }

        $path = $rawUrl;
        $query = '';

        if (str_contains($rawUrl, '?')) {
            [$path, $query] = explode('?', $rawUrl, 2);
            $query = '?'.$query;
        }

        if (! str_contains($path, '.') && ! str_ends_with($path, '/')) {
            $path .= '/';
        }

        return rtrim(url('/'), '/').$path.$query;
    }

    /**
     * @return list<string>
     */
    public static function changefreqOptions(): array
    {
        return config('sitemap.changefreq_options', [
            'always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never',
        ]);
    }

    public static function resolveToggleValue(mixed $value, bool $defaultWhenMissing = false): bool
    {
        if ($value === null) {
            return $defaultWhenMissing;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return (int) $value !== 0;
        }

        if (is_string($value)) {
            $normalized = strtolower(trim($value));

            if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
                return true;
            }

            if (in_array($normalized, ['0', 'false', 'no', 'off', ''], true)) {
                return false;
            }
        }

        return $defaultWhenMissing;
    }

    /**
     * Default form payload for Filament mount.
     *
     * @return array<string, mixed>
     */
    public function toFormDefaults(): array
    {
        $contentTypes = [];
        foreach ($this->contentTypes() as $key => $type) {
            $contentTypes[] = [
                'key' => $key,
                'label' => $type['label'],
                'enabled' => $type['enabled'],
                'changefreq' => $type['changefreq'],
                'priority' => $type['priority'],
            ];
        }

        $custom = [];
        foreach ($this->customUrls() as $row) {
            $custom[] = [
                'url' => $row['url'],
                'enabled' => $row['enabled'],
                'lastmod' => $row['lastmod'],
                'changefreq' => $row['changefreq'],
                'priority' => $row['priority'],
            ];
        }

        return [
            'sitemap_enabled' => $this->isEnabled(),
            'sitemap_robots_directive' => $this->robotsDirective(),
            'sitemap_include_lastmod' => $this->includeLastmod(),
            'sitemap_include_changefreq' => $this->includeChangefreq(),
            'sitemap_include_priority' => $this->includePriority(),
            'sitemap_cache_ttl' => $this->cacheTtl(),
            'sitemap_content_types' => $contentTypes,
            'sitemap_custom_urls' => $custom,
        ];
    }

    protected function boolSetting(string $key, bool $default): bool
    {
        $value = setting($key);

        if ($value === null || $value === '') {
            return $default;
        }

        if (is_bool($value)) {
            return $value;
        }

        return filter_var($value, FILTER_VALIDATE_BOOL);
    }

    /**
     * @return array<string, mixed>|list<mixed>
     */
    protected function decodeJsonSetting(string $key): array
    {
        $raw = setting($key, '');

        if (is_array($raw)) {
            return $raw;
        }

        $raw = trim((string) $raw);
        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    protected function normalizeChangefreq(string $value): string
    {
        $value = strtolower(trim($value));

        return in_array($value, self::changefreqOptions(), true) ? $value : 'weekly';
    }

    protected function normalizePriority(string $value): string
    {
        $float = (float) $value;
        $float = max(0.0, min(1.0, $float));

        return rtrim(rtrim(number_format($float, 1, '.', ''), '0'), '.') ?: '0';
    }

    protected function normalizeLastmod(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($value)->toAtomString();
        } catch (\Throwable) {
            return null;
        }
    }
}