<?php

namespace App\Services\Seo;

class SeoData
{
    public function __construct(
        // General Metadata
        public string $charset = 'UTF-8',
        public string $viewport = 'width=device-width, initial-scale=1',
        public string $title = '',
        public string $description = '',
        public string $robots = 'index, follow',
        public string $canonical = '',
        public ?string $author = null,
        public ?string $publisher = null,
        public string $language = 'en-US',
        public ?string $themeColor = null,
        public ?string $xfnProfile = 'https://gmpg.org/xfn/11',
        public ?string $appleMobileWebAppTitle = null,

        // Open Graph Metadata
        public string $ogTitle = '',
        public string $ogDescription = '',
        public string $ogType = 'website',
        public string $ogUrl = '',
        public string $ogSiteName = '',
        public string $ogLocale = 'en_US',
        public string $ogImage = '',
        public ?string $ogImageSecureUrl = null,
        public int $ogImageWidth = 1200,
        public int $ogImageHeight = 630,
        public string $ogImageType = 'image/jpeg',
        public ?string $ogImageAlt = null,
        public ?string $ogUpdatedTime = null,

        // Twitter Metadata
        public string $twitterCard = 'summary_large_image',
        public string $twitterTitle = '',
        public string $twitterDescription = '',
        public string $twitterImage = '',
        public ?string $twitterSite = null,
        public ?string $twitterCreator = null,
        public ?string $twitterImageAlt = null,
        public ?string $twitterLabel1 = null,
        public ?string $twitterData1 = null,
        public ?string $twitterLabel2 = null,
        public ?string $twitterData2 = null,

        // Article Timestamps
        public ?string $articlePublishedTime = null,
        public ?string $articleModifiedTime = null,

        // Favicon & Touch Icons
        public ?string $faviconUrl = null,
        public ?string $appleTouchIconUrl = null,

        // Structured Data
        public ?string $schemaMarkup = null,
    ) {}
}
