<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    {{-- Centralized Hierarchical SEO Metadata --}}
    <x-seo-head :seoable="$page ?? null" />

    {{-- Preload Local Inter Fonts --}}
    <link rel="preload" href="{{ asset('fonts/inter/inter-v18-latin-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter/inter-v18-latin-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter/inter-v18-latin-700.woff2') }}" as="font" type="font/woff2" crossorigin>

    {{-- Preload Hero Image / Site Logo for LCP optimization --}}
    @php $heroLogo = setting('logo_url', asset('images/logo.svg')); @endphp
    @if($heroLogo)
        <link rel="preload" as="image" href="{{ $heroLogo }}" fetchpriority="high">
    @endif

    {{-- Google reCAPTCHA API (Deferred) --}}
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

    <script defer src="https://live.chatmaven.ai/chat-bot-embed.js" data-bot-id="gKOcig956gHkofZkcbugr7HNYdmIL0Q7ZojAk575SxQ" data-api-url="https://liveapi.chatmaven.ai"></script>

</body>
</html>
