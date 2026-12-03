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
     * Resolve llms.txt content. Custom overrides dynamic.
     */
    public function llms(): string
    {
        if ($custom = $this->customContent('llms_txt', 'llms.txt')) {
            return $custom;
        }

        return $this->generateLlms();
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
        $urls = array_map(
            fn (array $entry) => [
                'loc' => $entry['loc'],
                'lastmod' => $entry['lastmod'],
                'changefreq' => $entry['changefreq'],
                'priority' => $entry['priority'],
            ],
            $this->publicUrlEntries()
        );

        return view('sitemap', compact('urls'))->render();
    }

    /**
     * Build dynamic llms.txt markdown for LLM agents.
     */
    protected function generateLlms(): string
    {
        $siteName = (string) (setting('site_name') ?: config('app.name', 'LedgerGenie'));
        $summary = trim((string) setting('seo_default_description', ''));
        $baseUrl = rtrim(url('/'), '/').'/';
        $contactEmail = trim((string) setting('contact_email', ''));
        $contactUrl = url('/contact-us/');

        $primaryPages = [];
        $publishedPages = [];
        $blogPosts = [];
        $blogIndexUrl = null;

        foreach ($this->publicUrlEntries() as $entry) {
            $link = [
                'title' => $entry['title'],
                'loc' => $entry['loc'],
                'description' => $entry['description'],
            ];

            if (($entry['slug'] ?? null) === 'blogs') {
                $blogIndexUrl = $entry['loc'];

                continue;
            }

            match ($entry['group']) {
                'primary' => $primaryPages[] = $link,
                'page' => $publishedPages[] = $link,
                'article' => $blogPosts[] = $link,
                default => null,
            };
        }

        return view('llms', [
            'siteName' => $siteName,
            'summary' => $summary,
            'baseUrl' => $baseUrl,
            'contactEmail' => $contactEmail,
            'contactUrl' => $contactUrl,
            'primaryPages' => $primaryPages,
            'publishedPages' => $publishedPages,
            'blogPosts' => $blogPosts,
            'blogIndexUrl' => $blogIndexUrl,
            'sitemapUrl' => url('/sitemap.xml'),
            'robotsUrl' => url('/robots.txt'),
        ])->render();
    }

    /**
     * Collect indexable public URLs for sitemap and llms.txt generation.
     *
     * @return list<array{group: string, title: string, loc: string, description: string, lastmod: string, changefreq: string, priority: string, slug?: string}>
     */
    protected function publicUrlEntries(): array
    {
        $now = now()->toAtomString();

        $static = [
            [
                'group' => 'primary',
                'title' => 'Home',
                'slug' => 'home',
                'loc' => url('/'),
                'description' => 'Marketing home page',
                'lastmod' => $now,
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'group' => 'primary',
                'title' => 'Pricing',
                'slug' => 'pricing',
                'loc' => url('/pricing/'),
                'description' => 'Plans and pricing',
                'lastmod' => $now,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'group' => 'primary',
                'title' => 'Why Us',
                'slug' => 'why-us',
                'loc' => url('/why-us/'),
                'description' => 'Product differentiators',
                'lastmod' => $now,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'group' => 'primary',
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'loc' => url('/contact-us/'),
                'description' => 'Contact and demo requests',
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'group' => 'primary',
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'loc' => url('/privacy-policy/'),
                'description' => 'Privacy policy',
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'group' => 'primary',
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
                'loc' => url('/terms-and-conditions/'),
                'description' => 'Terms of use',
                'lastmod' => $now,
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'group' => 'primary',
                'title' => 'Blog',
                'slug' => 'blogs',
                'loc' => url('/blogs/'),
                'description' => 'Articles and updates',
                'lastmod' => $now,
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
                    'group' => 'page',
                    'title' => $page->title,
                    'loc' => url('/'.ltrim($page->slug, '/').'/'),
                    'description' => 'Published CMS page',
                    'lastmod' => ($page->updated_at ?? $page->published_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            })
            ->values()
            ->all();

        $articles = Article::published()
            ->get(['id', 'title', 'slug', 'status', 'published_at', 'updated_at', 'robots_meta'])
            ->reject(fn (Article $article) => $this->isNoIndex($article->robots_meta))
            ->map(function (Article $article) {
                return [
                    'group' => 'article',
                    'title' => $article->title,
                    'loc' => route('blog.show', ['slug' => $article->slug]),
                    'description' => 'Blog article',
                    'lastmod' => ($article->updated_at ?? $article->published_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.6',
                ];
            })
            ->values()
            ->all();

        return array_merge($static, $dynamicPages, $articles);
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