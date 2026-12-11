<?php

namespace App\Services;

use App\Services\Sitemap\PublicUrlCollector;
use App\Services\Sitemap\SitemapService;
use Illuminate\Support\Facades\File;

class CrawlerFilesService
{
    public function __construct(
        protected SitemapService $sitemapService,
        protected PublicUrlCollector $publicUrls,
    ) {}

    /**
     * Resolve sitemap.xml content. Custom overrides dynamic.
     */
    public function sitemap(): ?string
    {
        return $this->sitemapService->indexXml();
    }

    /**
     * Resolve segment sitemap XML.
     */
    public function sitemapSegment(string $type): ?string
    {
        return $this->sitemapService->segmentXml($type);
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
        $caseStudies = [];
        $caseStudiesIndexUrl = null;

        foreach ($this->publicUrls->allPublicUrlEntries() as $entry) {
            $link = [
                'title' => $entry['title'],
                'loc' => $entry['loc'],
                'description' => $entry['description'],
            ];

            if (($entry['slug'] ?? null) === 'blogs') {
                $blogIndexUrl = $entry['loc'];

                continue;
            }

            if (($entry['slug'] ?? null) === 'case-studies') {
                $caseStudiesIndexUrl = $entry['loc'];

                continue;
            }

            match ($entry['group']) {
                'primary' => $primaryPages[] = $link,
                'page' => $publishedPages[] = $link,
                'article' => $blogPosts[] = $link,
                'case_study' => $caseStudies[] = $link,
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
            'caseStudies' => $caseStudies,
            'caseStudiesIndexUrl' => $caseStudiesIndexUrl,
            'sitemapUrl' => url('/sitemap.xml'),
            'robotsUrl' => url('/robots.txt'),
        ])->render();
    }

    /**
     * Build dynamic robots.txt from environment and site settings.
     */
    protected function generateRobots(): string
    {
        $lines = [];

        if ($this->shouldDisallowAll()) {
            $lines = [
                'User-agent: *',
                'Disallow: /',
            ];
        } else {
            $lines = [
                'User-agent: *',
                'Allow: /',
                'Disallow: /lg-admin/',
                'Disallow: /livewire/',
                'Disallow: /sign-in/plans/',
            ];
        }

        if ($this->sitemapService->shouldIncludeRobotsSitemapDirective()) {
            $lines[] = '';
            $lines[] = 'Sitemap: '.url('/sitemap.xml');
        }

        return implode("\n", $lines);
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
}