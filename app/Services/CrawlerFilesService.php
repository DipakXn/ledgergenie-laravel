<?php

namespace App\Services;

use App\Models\Page;
use App\Modules\Blog\Models\Article;
use Illuminate\Support\Facades\File;

class CrawlerFilesService
{
    /**
     * Resolve sitemap.xml content. Custom overrides dynamic.
     */
    public function sitemap(): string
    {
        if ($custom = $this->customContent('sitemap_xml', 'sitemap.xml')) {
            return $custom;
        }

        return $this->generateSitemap();
    }

    /**
     * Resolve robots.txt content. Custom overrides dynamic.
     */
    public function robots(): string
    {
        if ($custom = $this->customContent('robots_txt', 'robots.txt')) {
            return $custom;
        }

        return $this->generateRobots();
    }

    /**
     * Return custom content from admin settings or a static public file.
     */
    protected function customContent(string $settingKey, string $publicFilename): ?string
    {
        $fromSetting = trim((string) setting($settingKey, ''));

        if ($fromSetting !== '') {
            return $fromSetting;
        }

        $path = public_path($publicFilename);

        if (File::isFile($path)) {
            $content = trim((string) File::get($path));

            if ($content !== '') {
                return $content;
            }
        }

        return null;
    }

    /**
     * Build dynamic sitemap XML from core routes and published CMS pages.
     */
    protected function generateSitemap(): string
    {
        $staticUrls = [
            [
                'loc' => url('/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => url('/pricing/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => url('/why-us/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => url('/contact-us/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => url('/privacy-policy/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'loc' => url('/terms-and-conditions/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'loc' => url('/blogs/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
        ];

        $coreSlugs = $this->coreSlugs();

        $dynamicPages = Page::published()
            ->whereNotIn('slug', $coreSlugs)
            ->get()
            ->reject(fn (Page $page) => $this->isNoIndex($page->robots_meta))
            ->map(function (Page $page) {
                return [
                    'loc' => url('/'.ltrim($page->slug, '/').'/'),
                    'lastmod' => ($page->updated_at ?? $page->published_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            })
            ->values()
            ->all();

        $articles = Article::published()
            ->get(['id', 'slug', 'status', 'published_at', 'updated_at', 'robots_meta'])
            ->reject(fn (Article $article) => $this->isNoIndex($article->robots_meta))
            ->map(function (Article $article) {
                return [
                    'loc' => route('blog.show', ['slug' => $article->slug]),
                    'lastmod' => ($article->updated_at ?? $article->published_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.6',
                ];
            })
            ->values()
            ->all();

        $urls = array_merge($staticUrls, $dynamicPages, $articles);

        return view('sitemap', compact('urls'))->render();
    }

    /**
     * Build dynamic robots.txt from environment and site settings.
     */
    protected function generateRobots(): string
    {
        $sitemapUrl = url('/sitemap.xml');

        if ($this->shouldDisallowAll()) {
            return implode("\n", [
                'User-agent: *',
                'Disallow: /',
                '',
                "Sitemap: {$sitemapUrl}",
            ]);
        }

        return implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /lg-admin/',
            'Disallow: /livewire/',
            'Disallow: /sign-in/plans/',
            '',
            "Sitemap: {$sitemapUrl}",
        ]);
    }

    /**
     * Determine whether crawlers should be fully blocked.
     */
    protected function shouldDisallowAll(): bool
    {
        $configured = config('crawler.disallow_all');

        if ($configured !== null) {
            return filter_var($configured, FILTER_VALIDATE_BOOL);
        }

        return ! app()->environment('production');
    }

    /**
     * Slugs reserved for core templates (not duplicated in dynamic sitemap entries).
     *
     * @return list<string>
     */
    protected function coreSlugs(): array
    {
        $slugs = ['/', 'home'];

        foreach (config('page-templates', []) as $template) {
            foreach ($template['slugs'] ?? [] as $slug) {
                $slugs[] = ltrim($slug, '/');
            }
        }

        return array_values(array_unique($slugs));
    }

    protected function isNoIndex(?string $robotsMeta): bool
    {
        if ($robotsMeta === null || trim($robotsMeta) === '') {
            return false;
        }

        return str_contains(strtolower($robotsMeta), 'noindex');
    }
}
