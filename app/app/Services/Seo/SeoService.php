<?php

namespace App\Services\Seo;

use App\Models\WebsiteSetting;
use App\Services\Seo\Contracts\SeoableInterface;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * Generate complete SeoData using hierarchical fallback logic:
     * Priority 1: Page-level overrides ($seoable / $customOverrides)
     * Priority 2: Website Settings (Global Defaults)
     * Priority 3: Framework Defaults
     */
    public function generate(?SeoableInterface $seoable = null, array $customOverrides = []): SeoData
    {
        $siteName = $this->resolveSetting('site_name', config('app.name', 'LedgerGenie'));
        $currentUrl = url()->current();

        // ----------------------------------------------------
        // 1. GENERAL METADATA RESOLUTION
        // ----------------------------------------------------
        $charset = $this->firstNonEmpty([
            $customOverrides['charset'] ?? null,
            $this->resolveSetting('seo_default_charset'),
            'UTF-8',
        ]);

        $viewport = $this->firstNonEmpty([
            $customOverrides['viewport'] ?? null,
            $this->resolveSetting('seo_default_viewport'),
            'width=device-width, initial-scale=1',
        ]);

        $rawTitle = $this->firstNonEmpty([
            $customOverrides['title'] ?? null,
            $seoable?->getSeoTitle(),
            $this->resolveSetting('seo_default_title'),
            "{$siteName} | Intelligent Bookkeeping Automation",
        ]);

        // Format Title: Ensure site name appended nicely if missing
        $title = $this->formatTitle($rawTitle, $siteName);

        $description = $this->firstNonEmpty([
            $customOverrides['description'] ?? null,
            $seoable?->getSeoDescription(),
            $this->resolveSetting('seo_default_description'),
            'LedgerGenie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Built for CPA firms and SMBs.',
        ]);

        $robots = $this->resolveRobots($seoable, $customOverrides);

        $canonical = $this->firstNonEmpty([
            $customOverrides['canonical'] ?? null,
            $seoable?->getSeoCanonicalUrl(),
            $currentUrl,
        ]);

        $author = $this->firstNonEmpty([
            $customOverrides['author'] ?? null,
            $this->resolveSetting('seo_default_author'),
            null,
        ]);

        $publisher = $this->firstNonEmpty([
            $customOverrides['publisher'] ?? null,
            $this->resolveSetting('seo_default_publisher'),
            null,
        ]);

        $language = $this->firstNonEmpty([
            $customOverrides['language'] ?? null,
            $this->resolveSetting('seo_default_language'),
            'en-US',
        ]);

        $themeColor = $this->firstNonEmpty([
            $customOverrides['theme_color'] ?? null,
            $this->resolveSetting('seo_theme_color'),
            '#2e2e80',
        ]);

        // ----------------------------------------------------
        // 2. OPEN GRAPH RESOLUTION
        // ----------------------------------------------------
        $ogSiteName = $this->firstNonEmpty([
            $customOverrides['og_site_name'] ?? null,
            $this->resolveSetting('og_site_name'),
            $siteName,
        ]);

        $ogLocale = $this->firstNonEmpty([
            $customOverrides['og_locale'] ?? null,
            $this->resolveSetting('og_locale'),
            'en_US',
        ]);

        $ogType = $this->firstNonEmpty([
            $customOverrides['og_type'] ?? null,
            $this->resolveSetting('og_type'),
            'website',
        ]);

        $ogTitle = $this->firstNonEmpty([
            $customOverrides['og_title'] ?? null,
            $seoable?->getSeoTitle(),
            $this->resolveSetting('seo_default_title'),
            $rawTitle,
        ]);

        $ogDescription = $this->firstNonEmpty([
            $customOverrides['og_description'] ?? null,
            $seoable?->getSeoDescription(),
            $this->resolveSetting('seo_default_description'),
            $description,
        ]);

        $ogImage = $this->resolveOgImage($seoable, $customOverrides);

        $ogImageSecureUrl = str_starts_with($ogImage, 'https://') ? $ogImage : null;

        $ogImageAlt = $this->firstNonEmpty([
            $customOverrides['og_image_alt'] ?? null,
            $seoable?->getSeoOgImageAlt(),
            $this->resolveSetting('og_default_image_alt'),
            "{$siteName} - Intelligent Bookkeeping Automation",
        ]);

        $ogUpdatedTime = $seoable?->getSeoModifiedTime() ?? date('c');

        // Infer image mime type from extension
        $ogImageType = $this->inferImageType($ogImage);

        // ----------------------------------------------------
        // 3. TWITTER CARD RESOLUTION
        // ----------------------------------------------------
        $twitterCard = $this->firstNonEmpty([
            $customOverrides['twitter_card'] ?? null,
            $this->resolveSetting('twitter_card_type'),
            'summary_large_image',
        ]);

        $twitterTitle = $this->firstNonEmpty([
            $customOverrides['twitter_title'] ?? null,
            $ogTitle,
        ]);

        $twitterDescription = $this->firstNonEmpty([
            $customOverrides['twitter_description'] ?? null,
            $ogDescription,
        ]);

        $twitterImage = $this->firstNonEmpty([
            $customOverrides['twitter_image'] ?? null,
            $this->resolveSetting('twitter_default_image_url'),
            $this->resolveMediaUrl('twitter_image'),
            $ogImage,
        ]);

        $twitterSite = $this->firstNonEmpty([
            $customOverrides['twitter_site'] ?? null,
            $this->resolveSetting('twitter_site'),
            null,
        ]);

        $twitterCreator = $this->firstNonEmpty([
            $customOverrides['twitter_creator'] ?? null,
            $this->resolveSetting('twitter_creator'),
            $twitterSite,
        ]);

        // ----------------------------------------------------
        // 4. ARTICLE TIMESTAMPS
        // ----------------------------------------------------
        $articlePublishedTime = $seoable?->getSeoPublishedTime();
        $articleModifiedTime = $seoable?->getSeoModifiedTime();

        // ----------------------------------------------------
        // 5. FAVICON & APPLE TOUCH ICON
        // ----------------------------------------------------
        $faviconUrl = $this->firstNonEmpty([
            $customOverrides['favicon'] ?? null,
            $this->resolveMediaUrl('favicon'),
            $this->resolveSetting('favicon_url'),
            asset('favicon.ico'),
        ]);

        $appleTouchIconUrl = $this->firstNonEmpty([
            $customOverrides['apple_touch_icon'] ?? null,
            $this->resolveMediaUrl('apple_touch_icon'),
            $this->resolveSetting('apple_touch_icon_url'),
            asset('images/apple-touch-icon.png'),
        ]);

        // ----------------------------------------------------
        // 6. STRUCTURED DATA
        // ----------------------------------------------------
        $schemaMarkup = $seoable?->getSeoSchemaMarkup();

        return new SeoData(
            charset: $charset,
            viewport: $viewport,
            title: $title,
            description: $description,
            robots: $robots,
            canonical: $canonical,
            author: $author,
            publisher: $publisher,
            language: $language,
            themeColor: $themeColor,
            ogTitle: $ogTitle,
            ogDescription: $ogDescription,
            ogType: $ogType,
            ogUrl: $canonical,
            ogSiteName: $ogSiteName,
            ogLocale: $ogLocale,
            ogImage: $ogImage,
            ogImageSecureUrl: $ogImageSecureUrl,
            ogImageWidth: 1200,
            ogImageHeight: 630,
            ogImageType: $ogImageType,
            ogImageAlt: $ogImageAlt,
            ogUpdatedTime: $ogUpdatedTime,
            twitterCard: $twitterCard,
            twitterTitle: $twitterTitle,
            twitterDescription: $twitterDescription,
            twitterImage: $twitterImage,
            twitterSite: $twitterSite,
            twitterCreator: $twitterCreator,
            articlePublishedTime: $articlePublishedTime,
            articleModifiedTime: $articleModifiedTime,
            faviconUrl: $faviconUrl,
            appleTouchIconUrl: $appleTouchIconUrl,
            schemaMarkup: $schemaMarkup,
        );
    }

    /**
     * Resolve robots directive with global website setting fallback.
     */
    protected function resolveRobots(?SeoableInterface $seoable, array $customOverrides): string
    {
        if (!empty($customOverrides['robots'])) {
            return $customOverrides['robots'];
        }

        if ($seoable && !empty($seoable->getSeoRobots())) {
            return $seoable->getSeoRobots();
        }

        $index = $this->resolveSetting('robots_default_index', 'index');
        $follow = $this->resolveSetting('robots_default_follow', 'follow');
        $maxSnippet = $this->resolveSetting('robots_max_snippet', '-1');
        $maxVideo = $this->resolveSetting('robots_max_video_preview', '-1');
        $maxImage = $this->resolveSetting('robots_max_image_preview', 'large');

        $parts = ["{$index}, {$follow}"];
        if ($maxSnippet !== null && $maxSnippet !== '') {
            $parts[] = "max-snippet:{$maxSnippet}";
        }
        if ($maxImage !== null && $maxImage !== '') {
            $parts[] = "max-image-preview:{$maxImage}";
        }
        if ($maxVideo !== null && $maxVideo !== '') {
            $parts[] = "max-video-preview:{$maxVideo}";
        }

        return implode(', ', $parts);
    }

    /**
     * Resolve Open Graph Image from model, setting media, or default fallback asset.
     */
    protected function resolveOgImage(?SeoableInterface $seoable, array $customOverrides): string
    {
        $candidate = $this->firstNonEmpty([
            $customOverrides['og_image'] ?? null,
            $seoable?->getSeoOgImageUrl(),
            $this->resolveMediaUrl('og_image'),
            $this->resolveSetting('og_default_image_url'),
        ]);

        if (!empty($candidate)) {
            return $candidate;
        }

        return asset('images/og-default.webp');
    }

    /**
     * Get setting value by key with optional default fallback.
     */
    protected function resolveSetting(string $key, mixed $default = null): mixed
    {
        if (function_exists('setting')) {
            $val = setting($key, $default);
            if ($val !== null && $val !== '') {
                return $val;
            }
        }
        return $default;
    }

    /**
     * Resolve Spatie Media Library collection URL directly from WebsiteSetting model.
     */
    protected function resolveMediaUrl(string $collection): ?string
    {
        try {
            $settingModel = WebsiteSetting::where('key', $collection)->first();
            if ($settingModel && $settingModel->hasMedia($collection)) {
                return $settingModel->getFirstMediaUrl($collection);
            }
        } catch (\Throwable $e) {
            // Fallback silently if table or model not yet migrated
        }

        return null;
    }

    /**
     * Return first non-null and non-empty string item from candidates array.
     */
    protected function firstNonEmpty(array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if ($candidate !== null && is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }
        return null;
    }

    /**
     * Format page title to ensure brand consistency without title duplication.
     */
    protected function formatTitle(string $title, string $siteName): string
    {
        if (Str::contains($title, $siteName)) {
            return $title;
        }

        return "{$title} | {$siteName}";
    }

    /**
     * Infer image MIME type from image URL.
     */
    protected function inferImageType(string $url): string
    {
        $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));

        return match ($extension) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'gif' => 'image/gif',
            default => 'image/jpeg',
        };
    }
}
