<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="format-detection" content="telephone=no">

    {{-- SEO Meta --}}
    <title>@yield('title', isset($page) && ($page->meta_title || $page->title) ? ($page->meta_title ?: $page->title) . ' | ' . setting('site_name', 'LedgerGenie') : setting('site_name', 'LedgerGenie') . ' | Intelligent Bookkeeping Automation')</title>
    <meta name="description" content="@yield('description', isset($page) && $page->meta_description ? $page->meta_description : 'LedgerGenie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Built for CPA firms and SMBs.')">
    <meta name="robots" content="@yield('robots', isset($page) && $page->robots_meta ? $page->robots_meta : 'index, follow')">
    <link rel="canonical" href="@yield('canonical', isset($page) && $page->canonical_url ? $page->canonical_url : url()->current())">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ setting('site_name', 'LedgerGenie') }}">
    <meta property="og:title" content="@yield('og_title', isset($page) && ($page->meta_title || $page->title) ? ($page->meta_title ?: $page->title) : setting('site_name', 'LedgerGenie') . ' | Intelligent Bookkeeping Automation')">
    <meta property="og:description" content="@yield('og_description', isset($page) && $page->meta_description ? $page->meta_description : 'AI-powered bookkeeping automation for CPA firms and SMBs.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', isset($page) && $page->getOgImageUrl() ? $page->getOgImageUrl() : asset('images/og-default.webp'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', isset($page) && ($page->meta_title || $page->title) ? ($page->meta_title ?: $page->title) : setting('site_name', 'LedgerGenie') . ' | Intelligent Bookkeeping Automation')">
    <meta name="twitter:description" content="@yield('og_description', isset($page) && $page->meta_description ? $page->meta_description : 'AI-powered bookkeeping automation for CPA firms and SMBs.')">
    <meta name="twitter:image" content="@yield('og_image', isset($page) && $page->getOgImageUrl() ? $page->getOgImageUrl() : asset('images/og-default.webp'))">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ setting('favicon_url', setting('favicon', asset('favicon.ico'))) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap">

    {{-- Google reCAPTCHA API --}}
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    {{-- Page-specific head content --}}
    @stack('head')

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Schema.org Organization JSON-LD --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Organization",
        "@id": "{{ config('app.url') }}/#organization",
        "name": "{{ setting('site_name', 'LedgerGenie') }}",
        "alternateName": "LedgerGenie",
        "url": "{{ config('app.url') }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ setting('logo_url', asset('images/logo.svg')) }}"
        },
        "description": "LedgerGenie is an AI-powered bookkeeping and accounting automation platform built for CPA firms and SMBs. Delivers intelligent transaction categorization, real-time ERP integration, automated reconciliation, and multi-client management.",
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Sales",
            "url": "{{ route('contact') }}",
            "availableLanguage": "English"
        },
        "sameAs": [
            "{{ setting('social_linkedin', '') }}",
            "{{ setting('social_twitter', '') }}",
            "{{ setting('social_youtube', '') }}"
        ]
    }
    </script>

    {{-- Dynamic custom JSON-LD Schema markup --}}
    @if(isset($page) && $page->schema_markup)
        {!! $page->schema_markup !!}
    @endif
</head>
<body class="antialiased min-h-screen flex flex-col" x-data>

    {{-- Skip to main content (accessibility) --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-brand-blue focus:text-white focus:rounded-lg focus:text-sm focus:font-medium">
        Skip to main content
    </a>

    {{-- Global Header --}}
    <x-layout.header />

    {{-- Mobile Menu --}}
    <x-layout.mobile-menu />

    {{-- Sign In / Onboarding Modal --}}
    <x-layout.sign-in-modal />

    {{-- Book a Demo Modal --}}
    <x-layout.book-demo-modal />

    {{-- Main Content --}}
    <main id="main-content" class="flex-grow flex flex-col">
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-layout.footer />

    {{-- Page-specific scripts --}}
    @stack('scripts')

</body>
</html>
