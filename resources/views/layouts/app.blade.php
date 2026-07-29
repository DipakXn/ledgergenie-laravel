<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    {{-- Centralized Hierarchical SEO Metadata --}}
    <x-seo-head :seoable="$page ?? null" />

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
