{{-- ============================================================
     Header Component
     Props: none (reads global state from Alpine store)
     ============================================================ --}}
<header
    x-data="stickyHeader"
    :class="scrolled ? 'glassmorphism shadow-md' : 'bg-transparent'"
    class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 ease-in-out"
    role="banner"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="LedgerGenie Home">
                    @php $logoUrl = setting('logo_url', ''); @endphp
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ setting('site_name', 'LedgerGenie') }}" class="h-8 w-auto">
                    @else
                        {{-- Inline SVG wordmark fallback --}}
                        <div class="flex items-center gap-1 font-display font-bold text-xl tracking-tight select-none">
                            <span class="text-brand-blue">Ledger</span><span class="text-brand-green">Genie</span>
                        </div>
                    @endif
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex lg:items-center lg:gap-1">
                <x-layout.navigation />
            </div>

            {{-- Desktop CTAs --}}
            <div class="hidden lg:flex items-center gap-3">
                <x-ui.button
                    href="{{ route('contact') }}"
                    variant="ghost"
                    size="sm"
                >
                    Sign In
                </x-ui.button>

                <x-ui.button
                    href="{{ route('contact') }}"
                    variant="primary"
                    size="sm"
                >
                    Book Free Demo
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
