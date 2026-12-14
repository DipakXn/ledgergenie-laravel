{{-- ============================================================
     Mobile Menu Overlay Component
     ============================================================ --}}
@php
    $productItems = config('product-menu.items', []);
    $resourcesItems = \App\Support\Frontend\ResourcesMenu::items();
    $homeUrl = route('home');
    $homeLink = ['label' => 'Home', 'route' => 'home', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'];
    $mobileLinksBefore = [
        ['label' => 'Why Us',  'route' => 'why-us',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Pricing', 'route' => 'pricing', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    $mobileLinksAfter = [
        ['label' => 'Contact Us',    'route' => 'contact', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['label' => 'Privacy Policy','route' => 'privacy', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
    ];
@endphp

<div
    id="mobile-menu"
    x-show="$store.nav.mobileOpen"
    x-cloak
    x-trap.noscroll="$store.nav.mobileOpen"
    @keydown.escape.window="$store.nav.close()"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-x-full"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-full"
    class="fixed inset-0 z-50 lg:hidden"
    role="dialog"
    aria-modal="true"
    aria-label="Mobile navigation menu"
>
    {{-- Backdrop --}}
    <div
        class="absolute inset-0 bg-dark/60 backdrop-blur-sm"
        @click="$store.nav.close()"
        aria-hidden="true"
    ></div>

    {{-- Panel --}}
    <div class="absolute top-0 right-0 h-full w-80 max-w-full bg-white shadow-2xl flex flex-col">

        {{-- Panel Header --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
            <a href="{{ route('home') }}" @click="$store.nav.close()" class="flex items-center">
                <div class="flex items-center gap-1 font-display font-bold text-xl tracking-tight">
                    <span class="text-brand-blue">Ledger</span><span class="text-brand-green">Genie</span>
                </div>
            </a>

            <button
                type="button"
                @click="$store.nav.close()"
                class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-colors"
                aria-label="Close menu"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Nav Links --}}
        <nav class="flex-1 px-6 py-6 overflow-y-auto" aria-label="Mobile navigation">
            <ul class="space-y-1" role="list">
                {{-- Home --}}
                <li>
                    <a
                        href="{{ route($homeLink['route']) }}"
                        @click="$store.nav.close()"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-colors {{ Request::routeIs($homeLink['route']) ? 'bg-brand-blue/5 text-brand-blue' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}"
                        @if(Request::routeIs($homeLink['route'])) aria-current="page" @endif
                    >
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $homeLink['icon'] }}"/>
                        </svg>
                        {{ $homeLink['label'] }}
                    </a>
                </li>

                {{-- Product (collapsible) --}}
                <li x-data="{ productOpen: false }">
                    <button
                        type="button"
                        @click="productOpen = !productOpen"
                        :aria-expanded="productOpen"
                        aria-controls="mobile-product-menu"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors"
                    >
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            Product
                        </span>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': productOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <ul
                        id="mobile-product-menu"
                        x-show="productOpen"
                        x-collapse
                        class="mt-1 space-y-1 pl-4"
                        role="list"
                    >
                        @foreach($productItems as $item)
                            <li>
                                <a
                                    href="{{ $homeUrl }}"
                                    data-section="{{ $item['id'] }}"
                                    @click="$store.productSections.go($event)"
                                    class="flex items-start gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-brand-blue/5 hover:text-brand-blue transition-colors"
                                >
                                    <span @class([
                                        'product-mega-menu__icon flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center mt-0.5',
                                        'product-mega-menu__icon--blue' => ($item['tone'] ?? 'blue') === 'blue',
                                        'product-mega-menu__icon--green' => ($item['tone'] ?? 'blue') === 'green',
                                        'product-mega-menu__icon--purple' => ($item['tone'] ?? 'blue') === 'purple',
                                    ])>
                                        @include('components.layout.partials.product-menu-icon', ['icon' => $item['icon'], 'size' => 'sm'])
                                    </span>
                                    <span>
                                        <span class="block font-semibold text-gray-800">{{ $item['title'] }}</span>
                                        <span class="block text-xs text-gray-500 mt-0.5 leading-snug">{{ $item['description'] }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                @foreach($mobileLinksBefore as $link)
                    @php
                        $isActive = Request::routeIs(...($link['active'] ?? [$link['route']]));
                    @endphp
                    <li>
                        <a
                            href="{{ route($link['route']) }}"
                            @click="$store.nav.close()"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-colors {{ $isActive ? 'bg-brand-blue/5 text-brand-blue' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}"
                            @if($isActive) aria-current="page" @endif
                        >
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $link['icon'] }}"/>
                            </svg>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach

                {{-- Resources (collapsible) --}}
                <li x-data="{ resourcesOpen: false }">
                    <button
                        type="button"
                        @click="resourcesOpen = !resourcesOpen"
                        :aria-expanded="resourcesOpen"
                        aria-controls="mobile-resources-menu"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors"
                    >
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            Resources
                        </span>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': resourcesOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <ul
                        id="mobile-resources-menu"
                        x-show="resourcesOpen"
                        x-collapse
                        class="mt-1 space-y-1 pl-4"
                        role="list"
                    >
                        @foreach($resourcesItems as $item)
                            @php
                                $itemActive = Request::routeIs(...($item['active'] ?? [$item['route']]));
                            @endphp
                            <li>
                                <a
                                    href="{{ route($item['route']) }}"
                                    @click="$store.nav.close()"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $itemActive ? 'bg-brand-blue/5 text-brand-blue' : 'text-gray-600 hover:bg-brand-blue/5 hover:text-brand-blue' }}"
                                    @if($itemActive) aria-current="page" @endif
                                >
                                    <span @class([
                                        'product-mega-menu__icon flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center',
                                        'product-mega-menu__icon--blue' => ($item['tone'] ?? 'blue') === 'blue',
                                        'product-mega-menu__icon--green' => ($item['tone'] ?? 'blue') === 'green',
                                        'product-mega-menu__icon--purple' => ($item['tone'] ?? 'blue') === 'purple',
                                    ])>
                                        @include('components.layout.partials.product-menu-icon', ['icon' => $item['icon'], 'size' => 'sm'])
                                    </span>
                                    {{ $item['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                @foreach($mobileLinksAfter as $link)
                    @php
                        $isActive = Request::routeIs(...($link['active'] ?? [$link['route']]));
                    @endphp
                    <li>
                        <a
                            href="{{ route($link['route']) }}"
                            @click="$store.nav.close()"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-colors {{ $isActive ? 'bg-brand-blue/5 text-brand-blue' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}"
                            @if($isActive) aria-current="page" @endif
                        >
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $link['icon'] }}"/>
                            </svg>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Mobile CTAs --}}
        <div class="px-6 py-6 border-t border-gray-100">
            <x-ui.button
                type="button"
                variant="primary"
                size="md"
                class="w-full justify-center"
                @click="$store.nav.close(); $dispatch('open-sign-in-modal')"
            >
                Start Now
            </x-ui.button>
        </div>

    </div>
</div>
