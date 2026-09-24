<!DOCTYPE html>
<html lang="{{ setting('seo_default_language', str_replace('_', '-', app()->getLocale())) }}" prefix="og: https://ogp.me/ns#" class="scroll-smooth">
<head>
    {{-- Centralized Hierarchical SEO Metadata --}}
    <x-seo-head :seoable="$page ?? null" />

    {{-- Analytics, verification, GTM/GA, and custom <head> scripts --}}
    <x-layout.analytics-scripts position="head" />

    {{-- Preload only the critical Inter variable font used by above-the-fold text --}}
    <link rel="preload" href="{{ asset('fonts/inter/InterVariable-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

    @if(app(\App\Services\Calendly\CalendlySettings::class)->meetingUrl())
        {{-- Warm the Book a Demo scheduler before the popup opens --}}
        <link rel="preconnect" href="https://assets.calendly.com" crossorigin>
        <link rel="preconnect" href="https://calendly.com" crossorigin>
        <link rel="preload" href="https://assets.calendly.com/assets/external/widget.css" as="style">
        <link rel="preload" href="https://assets.calendly.com/assets/external/widget.js" as="script">
    @endif

    {{-- Preload the homepage LCP image only on viewports that actually render it --}}
    @if(request()->routeIs('home'))
        <link rel="preload" as="image" href="{{ asset('uploads/images/lg-laptop-dashboard-screen-1280.webp') }}" type="image/webp" media="(min-width: 640px)" fetchpriority="high">
    @endif

    {{-- Page-specific head content --}}
    @stack('head')

    {{-- Vite Assets: global CSS/JS plus optional page-specific CSS --}}
    @php
        $viteAssets = ['resources/css/app.css', 'resources/js/app.js'];
        $cssKeys = [];

        if (isset($page) && is_object($page) && is_string($page->template ?? null) && preg_match('/^[a-z0-9_-]+$/i', $page->template)) {
            $cssKeys[] = $page->template;
        }

        $routeName = request()->route()?->getName();
        if (is_string($routeName) && preg_match('/^[a-z0-9_-]+$/i', $routeName)) {
            $cssKeys[] = $routeName;
        }

        foreach (array_unique($cssKeys) as $cssKey) {
            $pageCss = "resources/css/pages/{$cssKey}.css";
            if (is_file(base_path($pageCss))) {
                $viteAssets[] = $pageCss;
            }
        }
    @endphp
    @vite($viteAssets)

    <x-layout.analytics-scripts position="head-end" />
</head>
<body class="antialiased min-h-screen flex flex-col" x-data="productSectionNav()" x-init="init()" @keydown.escape.window="$store.productMenu.open && $store.productMenu.close()">
    <x-layout.analytics-scripts position="body-start" />

    {{-- Skip to main content (accessibility) --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-brand-blue focus:text-white focus:rounded-lg focus:text-sm focus:font-medium">
        Skip to main content
    </a>

    {{-- Global Header --}}
    <x-layout.header />

    {{-- Mobile Menu --}}
    <x-layout.mobile-menu />

    {{-- Paid Signup Modal --}}
    <x-layout.sign-in-modal />

    {{-- Free Trial Modal --}}
    <x-layout.free-trial-modal />

    {{-- Enterprise Sales Modal --}}
    <x-layout.enterprise-sales-modal />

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

    <x-layout.analytics-scripts position="body-end" />
</body>
</html>
