<?php

namespace App\Services\Sitemap;

use App\Models\Page;
use App\Modules\Blog\Models\Article;

class PublicUrlCollector
{
    /**
     * Collect indexable public URLs for llms.txt and sitemap generation.
     *
     * @return list<array{group: string, title: string, loc: string, description: string, lastmod: string, changefreq: string, priority: string, slug?: string}>
     */
    public function allPublicUrlEntries(): array
    {
        return array_merge(
            $this->primaryAndPageEntries(),
            $this->articleEntries(),
        );
    }

    /**
     * Core marketing URLs, blog index, and published CMS pages.
     *
     * @return list<array{group: string, title: string, loc: string, description: string, lastmod: string, changefreq: string, priority: string, slug?: string}>
     */
    public function primaryAndPageEntries(): array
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

        return array_merge($static, $dynamicPages);
    }

    /**
     * @return list<array{group: string, title: string, loc: string, description: string, lastmod: string, changefreq: string, priority: string}>
     */
    public function articleEntries(): array
    {
        return Article::published()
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
    }

    /**
     * @return list<string>
     */
    public function coreSlugs(): array
    {
        $slugs = ['/', 'home'];

        foreach (config('page-templates', []) as $template) {
            foreach ($template['slugs'] ?? [] as $slug) {
                $slugs[] = ltrim($slug, '/');
            }
        }

        return array_values(array_unique($slugs));
    }

    public function isNoIndex(?string $robotsMeta): bool
    {
        if ($robotsMeta === null || trim($robotsMeta) === '') {
            return false;
        }

        return str_contains(strtolower($robotsMeta), 'noindex');
    }
}