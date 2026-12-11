<?php

namespace App\Services\Sitemap;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class SitemapService
{
    public function __construct(
        protected SitemapSettings $settings,
        protected PublicUrlCollector $urls,
    ) {}

    public function hasCustomOverride(): bool
    {
        return $this->customSitemapContent() !== null;
    }

    public function customSitemapContent(): ?string
    {
        $fromSetting = trim((string) setting('sitemap_xml', ''));

        if ($fromSetting !== '') {
            return $fromSetting;
        }

        $path = public_path('sitemap.xml');

        if (File::isFile($path)) {
            $content = trim((string) File::get($path));

            if ($content !== '') {
                return $content;
            }
        }

        return null;
    }

    /**
     * Root sitemap index XML, or null when disabled.
     */
    public function indexXml(): ?string
    {
        if ($custom = $this->customSitemapContent()) {
            return $custom;
        }

        if (! $this->settings->isEnabled()) {
            return null;
        }

        return $this->remember('index', fn () => $this->renderIndex());
    }

    /**
     * Sub-sitemap urlset XML, or null when unavailable.
     */
    public function segmentXml(string $typeKey): ?string
    {
        if ($this->hasCustomOverride()) {
            return null;
        }

        if (! $this->settings->isEnabled() || ! $this->settings->isTypeEnabled($typeKey)) {
            return null;
        }

        if (! array_key_exists($typeKey, config('sitemap.content_types', []))) {
            return null;
        }

        return $this->remember($typeKey, fn () => $this->renderUrlset($typeKey));
    }

    public function flushCache(): void
    {
        foreach (['index', 'page', 'post', 'case_study', 'custom'] as $segment) {
            Cache::forget($this->cacheKey($segment));
        }
    }

    public function shouldIncludeRobotsSitemapDirective(): bool
    {
        if ($this->hasCustomOverride()) {
            return true;
        }

        if (! $this->settings->isEnabled()) {
            return false;
        }

        return $this->settings->robotsDirective();
    }

    protected function remember(string $segment, callable $callback): string
    {
        $ttl = $this->settings->cacheTtl();

        if ($ttl <= 0) {
            return $callback();
        }

        return Cache::remember($this->cacheKey($segment), $ttl, $callback);
    }

    protected function cacheKey(string $segment): string
    {
        return "sitemap:{$segment}";
    }

    protected function renderIndex(): string
    {
        $sitemaps = [];

        foreach ($this->settings->contentTypes() as $key => $type) {
            if (! $type['enabled']) {
                continue;
            }

            $lastmod = $this->maxLastmodForType($key) ?? now()->toAtomString();

            $sitemaps[] = [
                'loc' => url('/'.$type['filename']),
                'lastmod' => $lastmod,
            ];
        }

        return view('sitemap-index', ['sitemaps' => $sitemaps])->render();
    }

    protected function renderUrlset(string $typeKey): string
    {
        $type = $this->settings->contentTypes()[$typeKey];
        $urls = match ($typeKey) {
            'page' => $this->mapEntriesForUrlset($this->urls->primaryAndPageEntries(), $type),
            'post' => $this->mapEntriesForUrlset($this->urls->articleEntries(), $type),
            'case_study' => $this->mapEntriesForUrlset($this->urls->caseStudyEntries(), $type),
            'custom' => $this->customUrlEntries($type),
            default => [],
        };

        return view('sitemap-urlset', [
            'urls' => $urls,
            'includeLastmod' => $this->settings->includeLastmod(),
            'includeChangefreq' => $this->settings->includeChangefreq(),
            'includePriority' => $this->settings->includePriority(),
        ])->render();
    }

    /**
     * @param  list<array{loc: string, lastmod: string, changefreq: string, priority: string}>  $entries
     * @param  array{changefreq: string, priority: string}  $typeDefaults
     * @return list<array{loc: string, lastmod: string, changefreq: string, priority: string}>
     */
    protected function mapEntriesForUrlset(array $entries, array $typeDefaults): array
    {
        return array_map(function (array $entry) use ($typeDefaults) {
            return [
                'loc' => $entry['loc'],
                'lastmod' => $entry['lastmod'],
                'changefreq' => $typeDefaults['changefreq'],
                'priority' => $typeDefaults['priority'],
            ];
        }, $entries);
    }

    /**
     * @param  array{changefreq: string, priority: string}  $typeDefaults
     * @return list<array{loc: string, lastmod: string, changefreq: string, priority: string}>
     */
    protected function customUrlEntries(array $typeDefaults): array
    {
        $entries = [];

        foreach ($this->settings->customUrls() as $row) {
            if (! $row['enabled']) {
                continue;
            }

            $entries[] = [
                'loc' => $this->settings->normalizePublicUrl($row['url']),
                'lastmod' => $row['lastmod'] ?? now()->toAtomString(),
                'changefreq' => $row['changefreq'] ?? $typeDefaults['changefreq'],
                'priority' => $row['priority'] ?? $typeDefaults['priority'],
            ];
        }

        return $entries;
    }

    protected function maxLastmodForType(string $typeKey): ?string
    {
        $type = $this->settings->contentTypes()[$typeKey] ?? null;
        if ($type === null) {
            return null;
        }

        $urls = match ($typeKey) {
            'page' => $this->mapEntriesForUrlset($this->urls->primaryAndPageEntries(), $type),
            'post' => $this->mapEntriesForUrlset($this->urls->articleEntries(), $type),
            'case_study' => $this->mapEntriesForUrlset($this->urls->caseStudyEntries(), $type),
            'custom' => $this->customUrlEntries($type),
            default => [],
        };

        if ($urls === []) {
            return now()->toAtomString();
        }

        $latest = null;

        foreach ($urls as $url) {
            try {
                $ts = \Carbon\Carbon::parse($url['lastmod'])->timestamp;
                if ($latest === null || $ts > $latest) {
                    $latest = $ts;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return $latest !== null ? \Carbon\Carbon::createFromTimestamp($latest)->toAtomString() : now()->toAtomString();
    }
}