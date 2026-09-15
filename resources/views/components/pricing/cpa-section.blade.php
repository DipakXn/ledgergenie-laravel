{{-- ============================================================
     CPA Partner Section Component
     Renders CPA Starter Plan trial box, Monthly/Annual billing switcher,
     CPA Partner pricing card, and Volume Discounts banner.
     ============================================================ --}}
@php
    $cpaStarter = config('pricing.cpa_starter');
    $cpaPartnerMonthly = config('pricing.cpa_partner.monthly');
    $cpaPartnerAnnual = config('pricing.cpa_partner.annual');
    $volumeDiscount = config('pricing.volume_discount');
@endphp

<section
    x-show="mainTab === 'cpa'"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="py-16 sm:py-20 lg:py-24 bg-gradient-to-b from-white via-surface/60 to-surface/30"
>
    <x-ui.container>

        {{-- Section Eyebrow & Title --}}
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-14">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-blue/10 text-brand-blue text-xs sm:text-sm font-semibold mb-3.5 border border-brand-blue/15 shadow-2xs">
                <svg class="w-4 h-4 text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m3 0h1m-4-8a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2a1 1 0 01-1-1v-4z"/>
                </svg>
                <span>{{ $cpaStarter['badge'] }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                {{ $cpaStarter['title'] }}
            </h2>
        </div>

        {{-- Top CPA Starter Trial Banner Box --}}
        <div class="max-w-4xl mx-auto mb-14 sm:mb-16 bg-white/90 backdrop-blur-md rounded-3xl border border-brand-green/30 p-6 sm:p-8 lg:p-10 shadow-[0_10px_40px_rgba(76,175,80,0.12)] relative overflow-hidden group hover:border-brand-green/80 transition-all duration-300">
            <div class="absolute -right-20 -top-20 w-56 h-56 bg-gradient-to-br from-brand-green/15 to-transparent rounded-full blur-2xl pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center relative z-10">

                {{-- Left: Desktop / Monitor Illustration & Title --}}
                <div class="lg:col-span-5 flex items-start sm:items-center gap-4.5">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-brand-green/20 via-brand-green/10 to-brand-green/5 border border-brand-green/30 flex items-center justify-center flex-shrink-0 text-brand-green shadow-inner group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900 leading-snug">
                            {{ $cpaStarter['card_title'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1 font-normal">
                            {{ $cpaStarter['card_subtitle'] }}
                        </p>
                    </div>
                </div>

                {{-- Middle / Right: Checkpoints & CTA --}}
                <div class="lg:col-span-7 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-6 pt-4 lg:pt-0 border-t lg:border-t-0 border-gray-100">
                    <ul class="space-y-2.5 flex-1" role="list">
                        @foreach($cpaStarter['features'] as $feature)
                            <li class="flex items-center gap-2.5 text-xs sm:text-sm text-gray-700 font-medium">
                                <span class="w-5 h-5 rounded-full bg-brand-green/15 text-brand-green flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="flex-shrink-0 sm:self-center">
                        <x-ui.button
                            type="button"
                            variant="secondary"
                            size="md"
                            @click="$dispatch('open-sign-in-modal', { startTrial: true, userType: 'CPA', planCode: 'cpa_monthly' })"
                            class="w-full sm:w-auto shadow-md shadow-brand-green/20 hover:scale-[1.03] transition-transform duration-200"
                        >
                            <span>{{ $cpaStarter['cta_label'] }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </x-ui.button>
                    </div>
                </div>

            </div>
        </div>

        {{-- Billing Switcher (Monthly vs Annual) --}}
        <div class="flex flex-col items-center mb-10 sm:mb-12">
            <div class="inline-flex items-center p-1.5 rounded-2xl bg-white border border-gray-200/90 shadow-sm" role="tablist" aria-label="CPA billing frequency">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="cpaBilling === 'monthly'"
                    @click="cpaBilling = 'monthly'"
                    :class="cpaBilling === 'monthly'
                        ? 'bg-brand-blue text-white shadow-md shadow-brand-blue/20 font-semibold'
                        : 'text-gray-600 hover:text-gray-900 font-medium'"
                    class="px-6 py-2.5 rounded-xl text-sm transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue"
                >
                    Monthly
                </button>

                <button
                    type="button"
                    role="tab"
                    :aria-selected="cpaBilling === 'annual'"
                    @click="cpaBilling = 'annual'"
                    :class="cpaBilling === 'annual'
                        ? 'bg-brand-blue text-white shadow-md shadow-brand-blue/20 font-semibold'
                        : 'text-gray-600 hover:text-gray-900 font-medium'"
                    class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue"
                >
                    <span>Annual</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-brand-green text-white text-[11px] font-bold tracking-wide shadow-2xs">
                        {{ $cpaPartnerAnnual['savings_badge'] }}
                    </span>
                </button>
            </div>
        </div>

        {{-- CPA Pricing Cards Container --}}
        <div class="max-w-xl mx-auto">

            {{-- Monthly Card State --}}
            <div
                x-show="cpaBilling === 'monthly'"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="bg-white rounded-3xl border-2 border-brand-blue/20 shadow-card hover:shadow-card-hover p-8 sm:p-10 relative group hover:border-brand-blue transition-all duration-300"
            >
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-extrabold text-brand-blue">
                        {{ $cpaPartnerMonthly['name'] }}
                    </h3>
                    <p class="mt-1 text-sm font-medium text-gray-500">
                        {{ $cpaPartnerMonthly['tagline'] }}
                    </p>
                </div>

                {{-- Price Display --}}
                <div class="text-center mb-5">
                    <div class="flex items-baseline justify-center gap-1">
                        <span class="text-2xl font-bold text-gray-900">$</span>
                        <span class="text-5xl sm:text-6xl font-black text-gray-900 tracking-tight">{{ $cpaPartnerMonthly['price'] }}</span>
                        <span class="text-sm font-medium text-gray-500">{{ $cpaPartnerMonthly['period'] }}</span>
                    </div>
                    <div class="mt-3.5 inline-block px-4 py-1.5 rounded-full bg-brand-green/10 text-brand-green-dark text-xs sm:text-sm font-semibold border border-brand-green/20">
                        {{ $cpaPartnerMonthly['transaction_fee'] }}
                    </div>
                </div>

                {{-- Features List --}}
                <ul class="my-8 space-y-3.5 border-t border-b border-gray-100 py-6" role="list">
                    @foreach($cpaPartnerMonthly['features'] as $feature)
                        <li class="flex items-start gap-3 text-sm text-gray-700 font-medium">
                            <span class="w-5 h-5 rounded-full bg-brand-green/15 text-brand-green flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                {{-- CTA Button --}}
                <x-ui.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    @click="$dispatch('open-sign-in-modal', { startTrial: false, userType: 'CPA', planCode: 'cpa_monthly' })"
                    class="w-full justify-center shadow-lg shadow-brand-green/20 hover:scale-[1.02] transition-transform duration-200"
                >
                    {{ $cpaPartnerMonthly['cta_label'] }}
                </x-ui.button>
            </div>

            {{-- Annual Card State --}}
            <div
                x-show="cpaBilling === 'annual'"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="bg-white rounded-3xl border-2 border-brand-green shadow-2xl shadow-brand-green/15 p-8 sm:p-10 relative group hover:shadow-brand-green/25 transition-all duration-300"
            >
                {{-- Recommended Badge --}}
                <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-brand-green text-white text-xs font-bold shadow-md tracking-wider uppercase">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        BEST VALUE (Save 16.7%)
                    </span>
                </div>

                <div class="text-center mb-6 pt-2">
                    <h3 class="text-2xl font-extrabold text-brand-blue">
                        {{ $cpaPartnerAnnual['name'] }}
                    </h3>
                    <p class="mt-1 text-sm font-semibold text-brand-green-dark">
                        {{ $cpaPartnerAnnual['effective'] }}
                    </p>
                </div>

                {{-- Price Display --}}
                <div class="text-center mb-5">
                    <div class="flex items-baseline justify-center gap-1">
                        <span class="text-2xl font-bold text-gray-900">$</span>
                        <span class="text-5xl sm:text-6xl font-black text-gray-900 tracking-tight">{{ $cpaPartnerAnnual['price'] }}</span>
                        <span class="text-sm font-medium text-gray-500">{{ $cpaPartnerAnnual['period'] }}</span>
                    </div>
                    <div class="mt-3.5 inline-block px-4 py-1.5 rounded-full bg-brand-green/10 text-brand-green-dark text-xs sm:text-sm font-semibold border border-brand-green/20">
                        {{ $cpaPartnerAnnual['transaction_fee'] }}
                    </div>
                </div>

                {{-- Features List --}}
                <ul class="my-8 space-y-3.5 border-t border-b border-gray-100 py-6" role="list">
                    @foreach($cpaPartnerAnnual['features'] as $feature)
                        <li class="flex items-start gap-3 text-sm text-gray-700 font-medium">
                            <span class="w-5 h-5 rounded-full bg-brand-green/15 text-brand-green flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                {{-- CTA Button --}}
                <x-ui.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    @click="$dispatch('open-sign-in-modal', { startTrial: false, userType: 'CPA', planCode: 'cpa_yearly' })"
                    class="w-full justify-center shadow-lg shadow-brand-green/25 hover:scale-[1.02] transition-transform duration-200"
                >
                    {{ $cpaPartnerAnnual['cta_label'] }}
                </x-ui.button>
            </div>

        </div>

        {{-- Volume Discounts Card --}}
        <div class="max-w-4xl mx-auto mt-14 sm:mt-18 bg-gradient-to-r from-brand-blue/5 via-indigo-50/60 to-brand-green/10 rounded-3xl border border-brand-blue/20 p-6 sm:p-8 lg:p-10 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-sm hover:border-brand-blue/40 transition-colors duration-300">
            <div class="flex items-center gap-4.5 text-center sm:text-left">
                <div class="w-13 h-13 rounded-2xl bg-brand-blue text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-brand-blue/20">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900">
                        {{ $volumeDiscount['title'] }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 mt-1">
                        {{ $volumeDiscount['description'] }}
                    </p>
                </div>
            </div>

            <x-ui.button
                href="{{ route($volumeDiscount['cta_route']) }}"
                variant="primary"
                size="md"
                class="flex-shrink-0 w-full sm:w-auto shadow-md shadow-brand-blue/20 hover:scale-[1.03] transition-transform duration-200"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>{{ $volumeDiscount['cta_label'] }}</span>
            </x-ui.button>
        </div>

    </x-ui.container>
</section>
