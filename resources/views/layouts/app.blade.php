@php
    // Some HTTP errors are raised before the web middleware shares $errors.
    // Modals in this layout use @error, which expects that bag to exist.
    if (! view()->shared('errors') instanceof \Illuminate\Support\ViewErrorBag) {
        view()->share('errors', new \Illuminate\Support\ViewErrorBag);
    }

    // Local subdirectory requests can match the catch-all page route while path() is still "/".
    $isHome = request()->routeIs('home') || in_array(request()->path(), ['/', ''], true);
@endphp
<!DOCTYPE html>
<html lang="{{ setting('seo_default_language', str_replace('_', '-', app()->getLocale())) }}" prefix="og: https://ogp.me/ns#" class="scroll-smooth">
<head>
    {{-- Desktop LCP image. The media query keeps phones from downloading it. --}}
    @if($isHome)
        <link rel="preload" as="image" href="{{ asset('uploads/images/lg-laptop-dashboard-screen-1280.webp') }}" type="image/webp" media="(min-width: 1024px)" fetchpriority="high">
    @endif

    {{-- Centralized Hierarchical SEO Metadata. Error views may pass $errorSeoOverrides. --}}
    @php
        $seoable = $seoable ?? ($page ?? null);
        $seoOverrides = $seoOverrides ?? ($errorSeoOverrides ?? []);
    @endphp
    <x-seo-head :seoable="$seoable" :overrides="$seoOverrides" />

    @foreach($headLinks ?? [] as $headLink)
        <link rel="{{ $headLink['rel'] }}" href="{{ $headLink['href'] }}">
    @endforeach

    {{-- Analytics, verification, GTM/GA, and custom <head> scripts --}}
    <x-layout.analytics-scripts position="head" />

    {{-- Preload only the critical Inter variable font used by above-the-fold text --}}
    <link rel="preload" href="{{ asset('fonts/inter/InterVariable-latin.woff2') }}" as="font" type="font/woff2" crossorigin fetchpriority="high">

    {{-- Page-specific head content --}}
    @stack('head')

    {{-- Vite Assets: global CSS/JS plus optional page-specific CSS.
         The full stylesheet loads before first paint on every page, including home,
         so sections are styled on the first frame instead of shifting in later. --}}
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

        $pageAssets = app(\App\Services\Cms\Scaffold\PageAssetScaffolder::class);

        foreach (array_unique($cssKeys) as $cssKey) {
            $pageCss = $pageAssets->viteInputForKey($cssKey);
            if (is_string($pageCss)) {
                $viteAssets[] = $pageCss;
            }
        }
    @endphp
    @vite($viteAssets)

    <x-layout.analytics-scripts position="head-end" />
</head>
<body @class([
    'antialiased min-h-screen flex flex-col',
    'lg-with-frontend-admin-toolbar' => $showFrontendAdminToolbar ?? false,
]) x-data="productSectionNav()" x-init="init()" @keydown.escape.window="$store.productMenu.close(); $store.resourcesMenu.close()">
    <x-layout.analytics-scripts position="body-start" />

    @if($showFrontendAdminToolbar ?? false)
        <x-layout.frontend-admin-toolbar :toolbar="$frontendAdminToolbar" />
    @endif

    {{-- Skip to main content (accessibility) --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-brand-blue focus:text-white focus:rounded-lg focus:text-sm focus:font-medium">
        Skip to main content
    </a>

    {{-- Global Header --}}
    <x-layout.header :show-frontend-admin-toolbar="$showFrontendAdminToolbar ?? false" />

    {{-- Mobile Menu --}}
    <x-layout.mobile-menu />

    {{-- Main Content. Page H1 must be the first heading in document order. --}}
    <main id="main-content" class="flex-grow flex flex-col">
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-layout.footer />

    {{-- Dialogs render after page content so their titles cannot precede the page H1. --}}
    <x-layout.sign-in-modal />
    <x-layout.free-trial-modal />
    <x-layout.book-demo-modal />

    {{-- Page-specific scripts --}}
    @stack('scripts')

    <x-layout.analytics-scripts position="body-end" />
</body>
</html>
