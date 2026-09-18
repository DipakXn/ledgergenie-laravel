<?php

namespace App\Services\Seo;

use App\Models\WebsiteSetting;
use App\Services\Seo\Contracts\SeoableInterface;
use Illuminate\Support\Facades\Cache;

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
            'Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs',
        ]);

        // Format Title: Ensure site name appended nicely if missing
        $title = $this->formatTitle($rawTitle, $siteName);

        $description = $this->firstNonEmpty([
            $customOverrides['description'] ?? null,
            $seoable?->getSeoDescription(),
            $this->resolveSetting('seo_default_description'),
            'Built for CPA firms and growing SMBs - Ledger Genie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Manage multiple clients effortlessly.',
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

        $xfnProfile = $this->firstNonEmpty([
            $customOverrides['xfn_profile'] ?? null,
            $this->resolveSetting('seo_xfn_profile'),
            'https://gmpg.org/xfn/11',
        ]);

        $appleMobileWebAppTitle = $this->firstNonEmpty([
            $customOverrides['apple_mobile_web_app_title'] ?? null,
            $this->resolveSetting('seo_apple_mobile_web_app_title'),
            'Ledger Genie',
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
            $title,
        ]);

        $ogDescription = $this->firstNonEmpty([
            $customOverrides['og_description'] ?? null,
            $seoable?->getSeoDescription(),
            $this->resolveSetting('seo_default_description'),
            $description,
        ]);

        $ogImage = $this->toAbsoluteUrl($this->resolveOgImage($seoable, $customOverrides)) ?? '';

        [$ogImageWidth, $ogImageHeight] = $this->resolveOgImageDimensions($seoable, $customOverrides);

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

        $twitterImage = $this->toAbsoluteUrl($this->firstNonEmpty([
            $customOverrides['twitter_image'] ?? null,
            $this->resolveSetting('twitter_default_image_url'),
            $this->resolveMediaUrl('twitter_image'),
            $ogImage,
        ])) ?? '';

        $twitterImageAlt = $this->firstNonEmpty([
            $customOverrides['twitter_image_alt'] ?? null,
            $this->resolveSetting('twitter_default_image_alt'),
            $ogImageAlt,
        ]);

        $twitterLabel1 = $this->firstNonEmpty([
            $customOverrides['twitter_label1'] ?? null,
            $this->resolveSetting('twitter_label1'),
            'Written by',
        ]);

        $twitterData1 = $this->firstNonEmpty([
            $customOverrides['twitter_data1'] ?? null,
            $this->resolveSetting('twitter_data1'),
            'ledgergenie_admin',
        ]);

        $twitterLabel2 = $this->firstNonEmpty([
            $customOverrides['twitter_label2'] ?? null,
            $this->resolveSetting('twitter_label2'),
            'Time to read',
        ]);

        $twitterData2 = $this->firstNonEmpty([
            $customOverrides['twitter_data2'] ?? null,
            $this->resolveSetting('twitter_data2'),
            '9 minutes',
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
        $faviconUrl = $this->toAbsoluteUrl($this->firstNonEmpty([
            $customOverrides['favicon'] ?? null,
            $this->resolveMediaUrl('favicon'),
            $this->resolveSetting('favicon_url'),
            asset('favicon.ico'),
        ]));

        $appleTouchIconUrl = $this->toAbsoluteUrl($this->firstNonEmpty([
            $customOverrides['apple_touch_icon'] ?? null,
            $this->resolveMediaUrl('apple_touch_icon'),
            $this->resolveSetting('apple_touch_icon_url'),
            asset('images/apple-touch-icon.png'),
        ]));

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
            xfnProfile: $xfnProfile,
            appleMobileWebAppTitle: $appleMobileWebAppTitle,
            ogTitle: $ogTitle,
            ogDescription: $ogDescription,
            ogType: $ogType,
            ogUrl: $canonical,
            ogSiteName: $ogSiteName,
            ogLocale: $ogLocale,
            ogImage: $ogImage,
            ogImageSecureUrl: $ogImageSecureUrl,
            ogImageWidth: $ogImageWidth,
            ogImageHeight: $ogImageHeight,
            ogImageType: $ogImageType,
            ogImageAlt: $ogImageAlt,
            ogUpdatedTime: $ogUpdatedTime,
            twitterCard: $twitterCard,
            twitterTitle: $twitterTitle,
            twitterDescription: $twitterDescription,
            twitterImage: $twitterImage,
            twitterSite: $twitterSite,
            twitterCreator: $twitterCreator,
            twitterImageAlt: $twitterImageAlt,
            twitterLabel1: $twitterLabel1,
            twitterData1: $twitterData1,
            twitterLabel2: $twitterLabel2,
            twitterData2: $twitterData2,
            articlePublishedTime: $articlePublishedTime,
            articleModifiedTime: $articleModifiedTime,
            faviconUrl: $faviconUrl,
            appleTouchIconUrl: $appleTouchIconUrl,
            schemaMarkup: $schemaMarkup,
        );
    }

    /**
     * Resolve robots directive with global website setting fallback.
     * Page-level index/follow overrides are merged with global max-* directives
     * so crawler preview settings are never dropped.
     */
    protected function resolveRobots(?SeoableInterface $seoable, array $customOverrides): string
    {
        if (!empty($customOverrides['robots'])) {
            $base = $customOverrides['robots'];
        } elseif ($seoable && !empty($seoable->getSeoRobots())) {
            $base = $seoable->getSeoRobots();
        } else {
            $index = $this->resolveSetting('robots_default_index', 'index');
            $follow = $this->resolveSetting('robots_default_follow', 'follow');
            $base = "{$index}, {$follow}";
        }

        $maxSnippet = $this->resolveSetting('robots_max_snippet', '-1');
        $maxVideo = $this->resolveSetting('robots_max_video_preview', '-1');
        $maxImage = $this->resolveSetting('robots_max_image_preview', 'large');

        $normalized = strtolower($base);
        $parts = array_map('trim', explode(',', $base));

        if ($maxSnippet !== null && $maxSnippet !== '' && !str_contains($normalized, 'max-snippet')) {
            $parts[] = "max-snippet:{$maxSnippet}";
        }
        if ($maxVideo !== null && $maxVideo !== '' && !str_contains($normalized, 'max-video-preview')) {
            $parts[] = "max-video-preview:{$maxVideo}";
        }
        if ($maxImage !== null && $maxImage !== '' && !str_contains($normalized, 'max-image-preview')) {
            $parts[] = "max-image-preview:{$maxImage}";
        }

        return implode(', ', array_filter($parts));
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
     * Resolve Open Graph image width/height from overrides, the local media file, or settings.
     *
     * @return array{0: int, 1: int}
     */
    protected function resolveOgImageDimensions(?SeoableInterface $seoable, array $customOverrides): array
    {
        $overrideWidth = $customOverrides['og_image_width'] ?? null;
        $overrideHeight = $customOverrides['og_image_height'] ?? null;
        if (is_numeric($overrideWidth) && is_numeric($overrideHeight) && (int) $overrideWidth > 0 && (int) $overrideHeight > 0) {
            return [(int) $overrideWidth, (int) $overrideHeight];
        }

        $pageKey = 'global';
        if ($seoable && isset($seoable->id)) {
            $updatedAt = $seoable->updated_at ?? '';
            $pageKey = $seoable->id.':'.(is_object($updatedAt) ? $updatedAt->timestamp : (string) $updatedAt);
        }

        return Cache::remember("seo:og-image-dimensions:{$pageKey}", 3600, function () use ($seoable) {
            $localPath = $this->resolveOgImageLocalPath($seoable);
            if ($localPath && is_file($localPath)) {
                $size = @getimagesize($localPath);
                if (is_array($size) && ($size[0] ?? 0) > 0 && ($size[1] ?? 0) > 0) {
                    return [(int) $size[0], (int) $size[1]];
                }
            }

            $settingWidth = $this->resolveSetting('og_image_width');
            $settingHeight = $this->resolveSetting('og_image_height');
            if (is_numeric($settingWidth) && is_numeric($settingHeight) && (int) $settingWidth > 0 && (int) $settingHeight > 0) {
                return [(int) $settingWidth, (int) $settingHeight];
            }

            return [1200, 630];
        });
    }

    /**
     * Resolve a local filesystem path for the active Open Graph image when available.
     */
    protected function resolveOgImageLocalPath(?SeoableInterface $seoable): ?string
    {
        try {
            if ($seoable && method_exists($seoable, 'hasMedia') && $seoable->hasMedia('og_image')) {
                $path = $seoable->getFirstMedia('og_image')?->getPath();
                if (!empty($path) && is_file($path)) {
                    return $path;
                }
            }

            $settingModel = WebsiteSetting::with('media')->where('key', 'og_image')->first();
            if ($settingModel && $settingModel->hasMedia('og_image')) {
                $path = $settingModel->getFirstMedia('og_image')?->getPath();
                if (!empty($path) && is_file($path)) {
                    return $path;
                }
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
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
        $url = $this->resolveSetting($collection.'_url') ?: $this->resolveSetting($collection);

        return is_string($url) && $url !== '' ? $url : null;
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
        $normalizedTitle = strtolower((string) preg_replace('/[\s\-_\.]+/', '', $title));
        $normalizedSite = strtolower((string) preg_replace('/[\s\-_\.]+/', '', $siteName));

        if ($normalizedSite !== '' && str_contains($normalizedTitle, $normalizedSite)) {
            return $title;
        }

        return "{$title} | {$siteName}";
    }

    /**
     * Convert a media or asset path into an absolute URL for crawlers.
     */
    protected function toAbsoluteUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        if (str_starts_with($url, '//')) {
            return (request()->getScheme() ?: 'https') . ':' . $url;
        }

        if (preg_match('#^https?://#i', $url) === 1) {
            return $url;
        }

        return url($url);
    }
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
