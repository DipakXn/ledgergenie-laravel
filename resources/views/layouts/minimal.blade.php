@php
    if (! view()->shared('errors') instanceof \Illuminate\Support\ViewErrorBag) {
        view()->share('errors', new \Illuminate\Support\ViewErrorBag);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ setting('seo_default_language', str_replace('_', '-', app()->getLocale())) }}" class="scroll-smooth">
<head>
    @php
        $seoable = $seoable ?? ($page ?? null);
        $seoOverrides = $seoOverrides ?? ($errorSeoOverrides ?? []);
    @endphp
    <x-seo-head :seoable="$seoable" :overrides="$seoOverrides" />

    <link rel="preload" href="{{ asset('fonts/inter/InterVariable-latin.woff2') }}" as="font" type="font/woff2" crossorigin fetchpriority="high">

    @stack('head')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-screen">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-brand-blue focus:text-white focus:rounded-lg focus:text-sm focus:font-medium">
        Skip to main content
    </a>

    <main id="main-content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>