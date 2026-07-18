@extends('layouts.app')

@section('title', 'Page Not Found | LedgerGenie')
@section('description', 'Oops! The page you requested could not be found. Return to LedgerGenie homepage or contact our support team.')

@section('content')
    <section class="flex-grow flex items-center justify-center py-16 lg:py-24 bg-grid-pattern relative overflow-hidden">
        {{-- Ambient decorative glows matching LedgerGenie design --}}
        <div class="absolute top-1/4 left-1/10 w-72 h-72 bg-brand-blue/10 rounded-full blur-3xl pointer-events-none animate-pulse-slow"></div>
        <div class="absolute bottom-1/4 right-1/10 w-80 h-80 bg-brand-green/10 rounded-full blur-3xl pointer-events-none animate-pulse-slow delay-300"></div>

        <x-ui.container size="md" class="relative z-10 text-center px-4">
            {{-- Big 404 text with modern floating animation and gradient --}}
            <div class="inline-block animate-float mb-6">
                <span class="text-8xl md:text-9xl font-black tracking-tight text-gradient-blue select-none">
                    404
                </span>
            </div>

            {{-- Heading --}}
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight mb-4 animate-fade-in-up">
                Page Not Found
            </h1>

            {{-- Description --}}
            <p class="text-lg text-gray-600 max-w-lg mx-auto mb-10 leading-relaxed animate-fade-in-up delay-100">
                Oops! The page you are looking for doesn't exist, has been removed, or was typed incorrectly. Let's get you back to automating your bookkeeping!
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
@endsection
