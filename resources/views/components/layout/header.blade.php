{{-- ============================================================
     Header Component
     Props: none (reads global state from Alpine store)
     ============================================================ --}}
@props(['showFrontendAdminToolbar' => false])

@php
    $startsOverHero = request()->routeIs('home') || in_array(request()->path(), ['/', ''], true);
@endphp
<header
    x-data="stickyHeader"
    @class([
        'site-header fixed left-0 right-0 z-40 border-b transition-[background-color,border-color,box-shadow,color] duration-300 ease-in-out',
        'site-header--with-admin-toolbar' => $showFrontendAdminToolbar,
        'top-0' => ! $showFrontendAdminToolbar,
        'lg-navy-gradient border-transparent' => $startsOverHero,
        'site-header--solid bg-white border-gray-200/80' => ! $startsOverHero,
    ])
    :class="{
        'site-header--over-hero lg-navy-gradient border-transparent': isOverHero && ! $store.productMenu.open && ! $store.resourcesMenu.open,
        'site-header--product-open lg-navy-gradient border-transparent': $store.productMenu.open,
        'site-header--resources-open lg-navy-gradient border-transparent': $store.resourcesMenu.open,
        'site-header--solid bg-white shadow-sm border-gray-200/80': ! isOverHero && ! $store.productMenu.open && ! $store.resourcesMenu.open
    }"
    role="banner"
    :class="{ 'overflow-visible': $store.productMenu.open || $store.resourcesMenu.open }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 overflow-visible">
        <div class="flex items-center justify-between h-16 lg:h-20 overflow-visible">

            {{-- Logo: white on transparent over the hero; branded colors on the white header --}}
            <div class="flex-shrink-0 w-44 sm:w-52 xl:w-60 flex items-center">
                <a href="{{ route('home') }}" @click="$store.productMenu.close(); $store.resourcesMenu.close()" class="inline-flex items-center min-w-[150px] sm:min-w-[180px] lg:min-w-[200px] h-10 sm:h-12 lg:h-14 bg-transparent" aria-label="LedgerGenie Home">
                    @php
                        $logoUrl = setting('logo_url', '');
                    @endphp
                    @if($logoUrl)
                        <img
                            src="{{ $logoUrl }}"
                            alt="{{ setting('site_name', 'LedgerGenie') }}"
                            class="site-logo h-10 sm:h-12 lg:h-14 w-auto object-contain bg-transparent"
                            width="200"
                            height="56"
                            decoding="async"
                        >
                    @else
                        <div class="flex items-center gap-1 font-display font-bold text-xl tracking-tight select-none bg-transparent">
                            <span class="transition-colors duration-300 {{ $startsOverHero ? 'text-white' : 'text-brand-blue' }}" :class="(isOverHero || $store.productMenu.open || $store.resourcesMenu.open) ? 'text-white' : '!text-brand-blue'">Ledger</span><span class="text-brand-green">Genie</span>
                        </div>
                    @endif
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex lg:items-center lg:justify-center flex-1 min-w-0">
                <x-layout.navigation />
            </div>

            {{-- Desktop CTAs --}}
            <div class="hidden lg:flex items-center justify-end flex-shrink-0 xl:w-60">
                <x-ui.button
                    type="button"
                    variant="primary"
                    size="sm"
                    @click="$store.productMenu.close(); $store.resourcesMenu.close(); $dispatch('open-sign-in-modal')"
                    ::class="(isOverHero || $store.productMenu.open || $store.resourcesMenu.open)
                        ? '!bg-white/10 !text-white !border-white/35 hover:!bg-white/20 hover:!border-white/50 shadow-none'
                        : '!bg-brand-blue !text-white !border-transparent hover:!bg-brand-blue-dark'"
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
                class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg transition-colors {{ $startsOverHero ? 'text-white hover:bg-white/10' : 'text-gray-700 hover:bg-gray-100' }}"
                :class="isOverHero ? 'text-white hover:bg-white/10' : '!text-gray-700 hover:!bg-gray-100'"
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

    {{-- Product Mega Menu (Desktop) --}}
    <x-layout.product-mega-menu />

    {{-- Resources Nav Menu (Desktop) --}}
    <x-layout.resources-nav-menu />
</header>

{{-- Spacer for fixed header --}}
<div @class([
    'site-header-spacer h-16 lg:h-20',
    'site-header-spacer--with-admin-toolbar' => $showFrontendAdminToolbar,
]) aria-hidden="true"></div>