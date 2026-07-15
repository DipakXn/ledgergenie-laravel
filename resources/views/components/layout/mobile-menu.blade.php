{{-- ============================================================
     Mobile Menu Overlay Component
     ============================================================ --}}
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
                @php
                    $mobileLinks = [
                        ['label' => 'Home',          'route' => 'home',     'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['label' => 'Why Us',        'route' => 'why-us',   'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['label' => 'Pricing',       'route' => 'pricing',  'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['label' => 'Contact Us',    'route' => 'contact',  'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                        ['label' => 'Privacy Policy','route' => 'privacy',  'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ];
                @endphp

                @foreach($mobileLinks as $link)
                    <li>
                        <a
                            href="{{ route($link['route']) }}"
                            @click="$store.nav.close()"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-colors {{ Request::routeIs($link['route']) ? 'bg-brand-blue/5 text-brand-blue' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}"
                            @if(Request::routeIs($link['route'])) aria-current="page" @endif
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
        <div class="px-6 py-6 border-t border-gray-100 space-y-3">
            <x-ui.button
                href="{{ route('contact') }}"
                variant="primary"
                size="md"
                class="w-full justify-center"
                @click="$store.nav.close()"
            >
                Book Free Demo
            </x-ui.button>

            <x-ui.button
                href="{{ route('contact') }}"
                variant="outline"
                size="md"
                class="w-full justify-center"
                @click="$store.nav.close()"
            >
                Sign In
            </x-ui.button>
        </div>

    </div>
</div>
