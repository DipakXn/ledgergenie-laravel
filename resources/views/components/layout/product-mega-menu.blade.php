{{-- ============================================================
     Product Mega Menu (Desktop)
     ============================================================ --}}
@php
    $productItems = config('product-menu.items', []);
    $homeUrl = route('home');
@endphp

<div
    id="product-mega-menu"
    x-show="$store.productMenu.open"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    class="product-mega-menu hidden lg:block fixed left-0 right-0 top-16 lg:top-20 z-30"
    role="region"
    aria-label="Product menu"
>
    {{-- Backdrop --}}
    <div
        class="fixed inset-0 top-16 lg:top-20 bg-[#0A0F1E]/40 backdrop-blur-[3px]"
        @click="$store.productMenu.close()"
        aria-hidden="true"
    ></div>

    {{-- Panel --}}
    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 -mt-1">
        <div class="product-mega-menu__panel overflow-hidden rounded-2xl border border-white/20 bg-white shadow-[0_24px_60px_-12px_rgba(10,15,30,0.35)]">
            <div class="grid grid-cols-1 lg:grid-cols-[1.7fr_1fr] min-h-[340px]">
                {{-- Menu Items Grid --}}
                <div class="product-mega-menu__grid bg-white py-1">
                    @foreach($productItems as $item)
                        <a
                            href="{{ $homeUrl }}"
                            data-section="{{ $item['id'] }}"
                            @click="$store.productSections.go($event)"
                            class="product-mega-menu__cell group flex items-center gap-4 py-5 transition-colors hover:bg-slate-50/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand-blue/30"
                        >
                            <span @class([
                                'product-mega-menu__icon flex-shrink-0 flex items-center justify-center w-11 h-11 rounded-xl',
                                'product-mega-menu__icon--blue' => ($item['tone'] ?? 'blue') === 'blue',
                                'product-mega-menu__icon--green' => ($item['tone'] ?? 'blue') === 'green',
                                'product-mega-menu__icon--purple' => ($item['tone'] ?? 'blue') === 'purple',
                            ])>
                                @include('components.layout.partials.product-menu-icon', ['icon' => $item['icon']])
                            </span>

                            <span class="min-w-0 flex-1 pr-2">
                                <span class="block text-[15px] font-semibold text-brand-blue leading-snug group-hover:text-brand-blue-dark transition-colors">
                                    {{ $item['title'] }}
                                </span>
                                <span class="block mt-1 text-sm text-gray-500 leading-snug">
                                    {{ $item['description'] }}
                                </span>
                            </span>

                            <span class="product-mega-menu__arrow flex-shrink-0 text-brand-blue/50 transition-colors group-hover:text-brand-blue" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>

                {{-- Promotional Panel --}}
                <div class="product-mega-menu__promo relative flex flex-col justify-between overflow-hidden p-7 lg:p-8">
                    <div class="relative z-10 flex flex-1 flex-col">
                        <span class="mb-4 inline-flex w-fit items-center rounded-full bg-brand-green px-3 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-white">
                            See it in action
                        </span>

                        <p class="text-xl font-bold leading-tight text-white lg:text-[1.35rem]">
                            See LedgerGenie in action
                        </p>

                        <p class="mt-2 max-w-[240px] text-sm leading-relaxed text-blue-100/90">
                            Book a 15-minute walkthrough with our team and get your questions answered live.
                        </p>

                        <button
                            type="button"
                            @click="$store.productMenu.close(); $dispatch('open-book-demo-modal')"
                            class="mt-6 inline-flex w-fit cursor-pointer items-center gap-2 rounded-xl bg-brand-green px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-green/30 transition-colors hover:bg-brand-green-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50"
                        >
                            Book a demo
                            <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Illustration --}}
                    <div class="pointer-events-none absolute bottom-4 right-4 z-10 hidden w-[150px] lg:block xl:w-[170px]" aria-hidden="true">
                        <p class="product-mega-menu__annotation mb-3 max-w-[130px] text-right text-[11px] leading-tight text-brand-green-light">
                            Smarter Bookkeeping Starts Here
                        </p>

                        <div class="relative ml-auto h-[130px] w-[130px]">
                            <div class="absolute inset-x-1 bottom-0 top-5 rounded-xl border border-white/20 bg-white/10 backdrop-blur-sm">
                                <div class="absolute bottom-6 left-3 right-3 flex items-end justify-between gap-1">
                                    <div class="h-5 w-2.5 rounded-sm bg-white/30"></div>
                                    <div class="h-9 w-2.5 rounded-sm bg-white/40"></div>
                                    <div class="h-4 w-2.5 rounded-sm bg-white/30"></div>
                                    <div class="h-11 w-2.5 rounded-sm bg-brand-green"></div>
                                    <div class="h-7 w-2.5 rounded-sm bg-white/35"></div>
                                </div>
                                <svg class="absolute bottom-12 left-2 right-2 h-7" viewBox="0 0 100 30" fill="none" preserveAspectRatio="none">
                                    <path d="M0 24 L25 18 L50 22 L75 8 L100 4" stroke="#66bb6a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <!-- <div class="absolute left-1/2 top-[55%] flex h-10 w-10 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-white shadow-md">
                                <svg class="ml-0.5 h-4 w-4 text-brand-blue" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7L8 5z"/>
                                </svg>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
