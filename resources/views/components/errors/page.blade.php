{{-- Shared error page, matching the 404 layout. Pass code, heading, message, and an optional icon. --}}
@props([
    'code',
    'heading',
    'message',
    'icon' => null,
])

@php
    $iconPaths = [
        'bad-request' => [
            'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        ],
        'unauthorized' => [
            'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
        ],
        'forbidden' => [
            'M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            'M12 9v2m0 4h.01',
        ],
        'method-not-allowed' => [
            'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636',
        ],
        'expired' => [
            'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'too-many' => [
            'M13 10V3L4 14h7v7l9-11h-7z',
        ],
        'server' => [
            'M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01',
        ],
        'unavailable' => [
            'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
            'M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        ],
    ];
@endphp

<section class="flex-grow flex items-center justify-center py-16 lg:py-24 bg-grid-pattern relative overflow-hidden">
    {{-- Ambient decorative glows matching LedgerGenie design --}}
    <div class="absolute top-1/4 left-1/10 w-72 h-72 bg-brand-blue/10 rounded-full blur-3xl pointer-events-none animate-pulse-slow"></div>
    <div class="absolute bottom-1/4 right-1/10 w-80 h-80 bg-brand-green/10 rounded-full blur-3xl pointer-events-none animate-pulse-slow delay-300"></div>

    <x-ui.container size="md" class="relative z-10 text-center px-4">
        @if($icon)
            <div class="error-status-icon mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-blue/10 text-brand-blue" aria-hidden="true">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    @foreach($iconPaths[$icon] ?? $iconPaths['bad-request'] as $path)
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"/>
                    @endforeach
                </svg>
            </div>
        @endif

        {{-- Big status code with modern floating animation and gradient --}}
        <div class="inline-block animate-float mb-6">
            <span class="text-8xl md:text-9xl font-black tracking-tight text-gradient-blue select-none">
                {{ $code }}
            </span>
        </div>

        {{-- Heading --}}
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight mb-4 animate-fade-in-up">
            {{ $heading }}
        </h1>

        {{-- Description --}}
        <p class="text-lg text-gray-600 max-w-lg mx-auto mb-10 leading-relaxed animate-fade-in-up delay-100">
            {{ $message }}
        </p>

        {{-- CTA Actions --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up delay-200">
            <x-ui.button
                href="{{ route('home') }}"
                variant="primary"
                size="lg"
                class="w-full sm:w-auto"
            >
                <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Back to Home
            </x-ui.button>

            <x-ui.button
                href="{{ route('contact') }}"
                variant="outline"
                size="lg"
                class="w-full sm:w-auto"
            >
                Contact Support
            </x-ui.button>
        </div>

        {{-- Extra helpful links for better UX/SEO --}}
        <div class="mt-16 pt-8 border-t border-gray-100 animate-fade-in-up delay-300">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-4">Or explore popular pages</p>
            <div class="flex flex-wrap items-center justify-center gap-y-2 gap-x-6">
                <a href="{{ route('why-us') }}" class="text-gray-600 hover:text-brand-blue font-medium transition-colors text-sm">Why LedgerGenie</a>
                <a href="{{ route('pricing') }}" class="text-gray-600 hover:text-brand-blue font-medium transition-colors text-sm">Pricing Plans</a>
                <a href="{{ route('contact') }}" class="text-gray-600 hover:text-brand-blue font-medium transition-colors text-sm">Book a Demo</a>
            </div>
        </div>
    </x-ui.container>
</section>
