{{-- Centralized SEO Metadata Component — one tag per property, no duplicates --}}
<meta charset="{{ $seoData->charset }}">
<meta name="viewport" content="{{ $seoData->viewport }}">
@if(!empty($seoData->xfnProfile))
<link rel="profile" href="{{ $seoData->xfnProfile }}">
@endif
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="format-detection" content="telephone=no">
<meta name="language" content="{{ $seoData->language }}">

{{-- Primary Meta Tags --}}
<title>{{ $seoData->title }}</title>
<meta name="description" content="{{ $seoData->description }}">
<meta name="robots" content="{{ $seoData->robots }}">
<link rel="canonical" href="{{ $seoData->canonical }}">

@if(!empty($seoData->author))
<meta name="author" content="{{ $seoData->author }}">
@endif
@if(!empty($seoData->publisher))
<meta name="publisher" content="{{ $seoData->publisher }}">
@endif
@if(!empty($seoData->themeColor))
<meta name="theme-color" content="{{ $seoData->themeColor }}">
@endif
@if(!empty($seoData->appleMobileWebAppTitle))
<meta name="apple-mobile-web-app-title" content="{{ $seoData->appleMobileWebAppTitle }}">
@endif

{{-- Open Graph Meta Tags --}}
<meta property="og:locale" content="{{ $seoData->ogLocale }}">
<meta property="og:type" content="{{ $seoData->ogType }}">
<meta property="og:title" content="{{ $seoData->ogTitle }}">
<meta property="og:description" content="{{ $seoData->ogDescription }}">
<meta property="og:url" content="{{ $seoData->ogUrl }}">
<meta property="og:site_name" content="{{ $seoData->ogSiteName }}">
@if(!empty($seoData->ogUpdatedTime))
<meta property="og:updated_time" content="{{ $seoData->ogUpdatedTime }}">
@endif

@if(!empty($seoData->ogImage))
<meta property="og:image" content="{{ $seoData->ogImage }}">
@if(!empty($seoData->ogImageSecureUrl))
<meta property="og:image:secure_url" content="{{ $seoData->ogImageSecureUrl }}">
@endif
<meta property="og:image:width" content="{{ $seoData->ogImageWidth }}">
<meta property="og:image:height" content="{{ $seoData->ogImageHeight }}">
@if(!empty($seoData->ogImageAlt))
<meta property="og:image:alt" content="{{ $seoData->ogImageAlt }}">
@endif
<meta property="og:image:type" content="{{ $seoData->ogImageType }}">
@endif

{{-- Article Metadata (when applicable) --}}
@if(!empty($seoData->articlePublishedTime))
<meta property="article:published_time" content="{{ $seoData->articlePublishedTime }}">
@endif
@if(!empty($seoData->articleModifiedTime))
<meta property="article:modified_time" content="{{ $seoData->articleModifiedTime }}">
@endif

{{-- Twitter Card Meta Tags --}}
<meta name="twitter:card" content="{{ $seoData->twitterCard }}">
<meta name="twitter:title" content="{{ $seoData->twitterTitle }}">
<meta name="twitter:description" content="{{ $seoData->twitterDescription }}">
@if(!empty($seoData->twitterImage))
<meta name="twitter:image" content="{{ $seoData->twitterImage }}">
@if(!empty($seoData->twitterImageAlt))
<meta name="twitter:image:alt" content="{{ $seoData->twitterImageAlt }}">
@endif
@endif
@if(!empty($seoData->twitterSite))
<meta name="twitter:site" content="{{ $seoData->twitterSite }}">
@endif
@if(!empty($seoData->twitterCreator))
<meta name="twitter:creator" content="{{ $seoData->twitterCreator }}">
@endif
@if(!empty($seoData->twitterLabel1) && !empty($seoData->twitterData1))
<meta name="twitter:label1" content="{{ $seoData->twitterLabel1 }}">
<meta name="twitter:data1" content="{{ $seoData->twitterData1 }}">
@endif
@if(!empty($seoData->twitterLabel2) && !empty($seoData->twitterData2))
<meta name="twitter:label2" content="{{ $seoData->twitterLabel2 }}">
<meta name="twitter:data2" content="{{ $seoData->twitterData2 }}">
@endif

{{-- Favicon, Apple touch icon, and web app manifest. Artwork is the LedgerGenie mark. --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" sizes="any">
<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">

{{-- Global Organization JSON-LD Schema --}}
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Organization",
    "@@id": "{{ config('app.url') }}/#organization",
    "name": "{{ $seoData->ogSiteName }}",
    "alternateName": "LedgerGenie",
    "url": "{{ config('app.url') }}",
    "logo": {
        "@@type": "ImageObject",
        "url": "{{ setting('logo_url', asset('images/logo.svg')) }}"
    },
    "description": "LedgerGenie is an AI-powered bookkeeping and accounting automation platform built for CPA firms and SMBs. Delivers intelligent transaction categorization, real-time ERP integration, automated reconciliation, and multi-client management.",
    "contactPoint": {
        "@@type": "ContactPoint",
        "contactType": "Sales",
        "url": "{{ route('contact') }}",
        "availableLanguage": "English"
    },
    "sameAs": [
        "{{ setting('social_linkedin', '') }}",
        "{{ setting('social_facebook', '') }}",
        "{{ setting('social_instagram', '') }}",
        "{{ setting('social_twitter', '') }}",
        "{{ setting('social_youtube', '') }}"
    ]
}
</script>

{{-- Dynamic Model JSON-LD Schema Markup --}}
@if(!empty($seoData->schemaMarkup))
{!! $seoData->schemaMarkup !!}
@endif
