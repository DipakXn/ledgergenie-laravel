{{-- ============================================================
     Billing Terms Section Component
     Renders the 5 core billing policy items with custom icons
     ============================================================ --}}
@php
    $billingTerms = config('pricing.billing_terms');
    $items = $billingTerms['items'];
@endphp

<section class="py-16 sm:py-20 lg:py-24 bg-white border-t border-gray-100 relative">
    <x-ui.container>

        {{-- Section Heading --}}
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                {{ $billingTerms['title'] }}
            </h2>
            <p class="mt-3 text-base sm:text-lg text-gray-600">
                {{ $billingTerms['subtitle'] }}
            </p>
        </div>

        {{-- Terms Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">

            @foreach($items as $index => $item)
                <div class="bg-surface rounded-2xl border border-gray-100 p-6 sm:p-8 hover:shadow-card hover:border-brand-blue/20 transition-all duration-300 flex items-start gap-5 group {{ $loop->last && count($items) % 3 !== 0 ? 'md:col-span-2 lg:col-span-1' : '' }}">

                    {{-- Custom SVG Icon Badge --}}
                    <div class="w-12 h-12 rounded-xl bg-brand-blue/10 text-brand-blue flex items-center justify-center flex-shrink-0 group-hover:bg-brand-blue group-hover:text-white transition-colors duration-300 shadow-sm">
                        @if($item['icon'] === 'card')
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        @elseif($item['icon'] === 'credit-card')
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        @elseif($item['icon'] === 'refresh')
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        @elseif($item['icon'] === 'document')
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        @else
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                    </div>

                    {{-- Item Text Content --}}
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 leading-snug">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $item['description'] }}
                        </p>
                    </div>

                </div>
            @endforeach

        </div>

    </x-ui.container>
</section>
