{{-- ============================================================
     Pricing Hero Component
     Renders top section with title, subtitle, and main plan toggle
     ============================================================ --}}
<section class="relative pt-12 pb-16 lg:pt-20 lg:pb-24 bg-gradient-to-b from-surface via-surface-2/40 to-white overflow-hidden border-b border-gray-100">

    {{-- Decorative Background Elements --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-40 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[800px] h-[350px] bg-gradient-to-tr from-brand-blue/10 via-brand-green/10 to-transparent blur-3xl rounded-full pointer-events-none" aria-hidden="true"></div>

    <x-ui.container class="relative z-10 text-center">

        {{-- Eyebrow --}}
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/80 border border-brand-blue/15 shadow-sm backdrop-blur-md mb-6 animate-fade-in">
            <span class="w-2 h-2 rounded-full bg-brand-green animate-pulse"></span>
            <span class="text-xs sm:text-sm font-semibold tracking-wide text-brand-blue uppercase">
                Transparent Pricing
            </span>
        </div>

        {{-- Heading --}}
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight max-w-4xl mx-auto animate-fade-in-up">
            Plans that scale with your business
        </h1>

        {{-- Description --}}
        <p class="mt-4 sm:mt-6 text-base sm:text-lg md:text-xl text-gray-600 max-w-2xl mx-auto font-normal leading-relaxed animate-fade-in-up delay-100">
            Flexible pricing for CPA firms and end clients. Start automating your bookkeeping today.
        </p>

        {{-- Segmented Tab Switcher (For CPA Firms vs For Businesses) --}}
        <div class="mt-8 sm:mt-10 inline-flex items-center p-1.5 rounded-2xl bg-gray-100/90 border border-gray-200/80 shadow-inner backdrop-blur-sm animate-fade-in-up delay-200"
             role="tablist"
             aria-label="Pricing category toggle">

            <button
                type="button"
                role="tab"
                :aria-selected="mainTab === 'cpa'"
                @click="mainTab = 'cpa'"
                :class="mainTab === 'cpa'
                    ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/25 font-semibold'
                    : 'text-gray-700 hover:text-gray-900 font-medium hover:bg-gray-200/60'"
                class="flex items-center gap-2.5 px-6 sm:px-8 py-3 rounded-xl text-sm sm:text-base transition-all duration-200 ease-out focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue"
            >
                <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m3 0h1m-4-8a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2a1 1 0 01-1-1v-4z"/>
                </svg>
                <span>For CPA Firms</span>
            </button>

            <button
                type="button"
                role="tab"
                :aria-selected="mainTab === 'business'"
                @click="mainTab = 'business'"
                :class="mainTab === 'business'
                    ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/25 font-semibold'
                    : 'text-gray-700 hover:text-gray-900 font-medium hover:bg-gray-200/60'"
                class="flex items-center gap-2.5 px-6 sm:px-8 py-3 rounded-xl text-sm sm:text-base transition-all duration-200 ease-out focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-blue"
            >
                <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>For Businesses</span>
            </button>

        </div>

    </x-ui.container>
</section>
