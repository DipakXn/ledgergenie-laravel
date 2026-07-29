{{-- ============================================================
     Header Component
     Props: none (reads global state from Alpine store)
     ============================================================ --}}
<header
    x-data="stickyHeader"
    :class="scrolled ? 'bg-white/90 backdrop-blur-md shadow-sm border-gray-200/80' : 'bg-white/80 backdrop-blur-sm border-gray-100/60'"
    class="fixed top-0 left-0 right-0 z-40 border-b transition-all duration-300 ease-in-out"
    role="banner"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <div class="flex-shrink-0 w-44 sm:w-52 lg:w-60 flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center min-w-[150px] sm:min-w-[180px] lg:min-w-[200px] h-10 sm:h-12 lg:h-14" aria-label="LedgerGenie Home">
                    @php 
                        $logoUrl = setting('logo_url', '');
                        $avifUrl = preg_replace('/\.(png|jpg|jpeg)$/i', '.avif', $logoUrl);
                        $webpUrl = preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $logoUrl);
                    @endphp
                    @if($logoUrl)
                        <picture>
                            <source srcset="{{ $avifUrl }}" type="image/avif">
                            <source srcset="{{ $webpUrl }}" type="image/webp">
                            <img src="{{ $logoUrl }}" alt="{{ setting('site_name', 'LedgerGenie') }}" class="h-10 sm:h-12 lg:h-14 w-auto object-contain" width="200" height="56" fetchpriority="high" decoding="async">
                        </picture>
                    @else
                        {{-- Inline SVG wordmark fallback --}}
                        <div class="flex items-center gap-1 font-display font-bold text-xl tracking-tight select-none">
                            <span class="text-brand-blue">Ledger</span><span class="text-brand-green">Genie</span>
                        </div>
                    @endif
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex lg:items-center lg:justify-center flex-1">
                <x-layout.navigation />
            </div>

            {{-- Desktop CTAs --}}
            <div class="hidden lg:flex items-center justify-end w-44 sm:w-52 lg:w-60">
                <x-ui.button
                    type="button"
                    variant="primary"
                    size="sm"
                    @click="$dispatch('open-sign-in-modal')"
                >
                    Start Now
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M5 15L15 5M6.875 5H15V13.125" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </x-ui.button>
            </div>

            {{-- Mobile Hamburger --}}
            <button
                type="button"
                @click="$store.nav.toggle()"
                class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors"
                :aria-expanded="$store.nav.mobileOpen"
                aria-controls="mobile-menu"
                aria-label="Toggle navigation menu"
            >
                <span class="sr-only">Toggle menu</span>
                <svg x-show="!$store.nav.mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="$store.nav.mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>
    </div>
</header>

{{-- Spacer for fixed header --}}
<div class="h-16 lg:h-20" aria-hidden="true"></div>
