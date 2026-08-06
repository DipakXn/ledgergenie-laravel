{{-- ============================================================
     Hero Section Component (World-Class Enterprise SaaS Design)
     Reference: Section 1 of Homepage
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-slate-50/50 to-white text-slate-900 pt-12 sm:pt-16 lg:pt-20 pb-12 sm:pb-16 lg:pb-20 border-b border-slate-200/60">

    {{-- 1. Subtle & Smooth Ambient Brand Color Light Orbs (No Harsh Blobs) --}}
    {{-- Left Side: Soft Deep Blue Ambient Light --}}
    <div class="absolute top-0 -left-20 w-[550px] h-[550px] bg-gradient-to-tr from-[#2e2e80]/10 via-indigo-100/40 to-transparent rounded-full blur-[130px] pointer-events-none" aria-hidden="true"></div>

    {{-- Right Side: Soft Emerald Green Ambient Light --}}
    <div class="absolute top-0 -right-20 w-[550px] h-[550px] bg-gradient-to-tl from-[#4caf50]/12 via-emerald-100/40 to-transparent rounded-full blur-[130px] pointer-events-none" aria-hidden="true"></div>

    {{-- Center Top Soft Glow --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-gradient-to-b from-indigo-100/30 to-transparent rounded-full blur-[110px] pointer-events-none" aria-hidden="true"></div>

    {{-- 2. Refined Flowing Oval / Arch Contour Lines --}}
    <div class="absolute inset-0 pointer-events-none flex items-center justify-center overflow-hidden" aria-hidden="true">
        <svg class="w-full max-w-6xl h-[600px] opacity-30" viewBox="0 0 1200 600" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="600" cy="300" rx="560" ry="270" stroke="url(#hero-contour-gradient-1)" stroke-width="1.2" stroke-dasharray="6 6" />
            <ellipse cx="600" cy="300" rx="520" ry="240" stroke="url(#hero-contour-gradient-2)" stroke-width="1" />
            <defs>
                <linearGradient id="hero-contour-gradient-1" x1="0" y1="0" x2="1200" y2="600" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#2e2e80" stop-opacity="0.25" />
                    <stop offset="50%" stop-color="#4747b2" stop-opacity="0.1" />
                    <stop offset="100%" stop-color="#4caf50" stop-opacity="0.25" />
                </linearGradient>
                <linearGradient id="hero-contour-gradient-2" x1="0" y1="600" x2="1200" y2="0" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#2e2e80" stop-opacity="0.15" />
                    <stop offset="100%" stop-color="#4caf50" stop-opacity="0.15" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    {{-- 3. Subtle Dot Matrix Clusters --}}
    {{-- Bottom-Left Dots --}}
    <div class="hidden lg:grid absolute bottom-40 left-10 lg:left-16 grid-cols-4 gap-2.5 opacity-20 pointer-events-none" aria-hidden="true">
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#2e2e80]"></div>
    </div>

    {{-- Top-Right Dots --}}
    <div class="hidden lg:grid absolute top-16 right-10 lg:right-16 grid-cols-4 gap-2.5 opacity-20 pointer-events-none" aria-hidden="true">
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#4caf50]"></div>
    </div>

    {{-- 4. Clean Glassmorphic Floating Icon Cards --}}
    {{-- Left Chart Card --}}
    <div class="hidden xl:block absolute top-36 left-10 lg:left-14 z-20 pointer-events-none animate-float">
        <div class="w-16 h-16 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg shadow-indigo-950/5 border border-slate-200/70 flex items-center justify-center -rotate-6 transform hover:rotate-0 transition-transform">
            <svg class="w-8 h-8 text-[#2e2e80]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </div>
    </div>

    {{-- Right Gear Card --}}
    <div class="hidden xl:block absolute top-48 right-10 lg:right-14 z-20 pointer-events-none animate-float delay-300">
        <div class="w-16 h-16 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg shadow-indigo-950/5 border border-slate-200/70 flex items-center justify-center rotate-6 transform hover:rotate-0 transition-transform">
            <svg class="w-8 h-8 text-[#2e2e80]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
    </div>

    <x-ui.container size="xl" class="relative z-10">
        
        {{-- Centered Single-Column Content Wrapper --}}
        <div class="max-w-4xl mx-auto text-center flex flex-col items-center">

            {{-- 1. Trust Eyebrow Badge --}}
            <div class="inline-flex items-center gap-2.5 px-4.5 py-2.5 rounded-full bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-sm shadow-indigo-100/40 text-xs sm:text-sm font-semibold text-[#2e2e80] mb-8 hover:border-brand-blue/30 transition-all duration-300">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-500 text-white font-bold text-xs shrink-0">✓</span>
                <span class="text-slate-700">Trusted by accounting professionals worldwide</span>
                <span class="text-slate-300">|</span>
                <span class="text-[#2e2e80] font-bold flex items-center gap-1.5">
                    AI-Powered Accounting
                    <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </span>
            </div>

            {{-- 2. Main Heading --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold tracking-tight text-slate-900 leading-[1.10] mb-6">
                Ledger <span class="text-[#4caf50] font-black">Genie</span>
                <span class="block text-gradient-blue mt-2">AI-Powered Bookkeeping Automation</span>
            </h1>

            {{-- 3. Short Description --}}
            <p class="text-base sm:text-lg lg:text-xl text-slate-600 leading-relaxed max-w-2xl mx-auto mb-10 font-normal">
                Transforms your accounting workflow with AI-powered automation, intelligent categorization, and seamless integrations. Perfect for accountants, CPA firms, and businesses alike.
            </p>

            {{-- 4. CTA Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full sm:w-auto mb-12">
                <x-ui.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    @click="$dispatch('open-book-demo-modal')"
                    class="w-full sm:w-auto bg-[#4caf50] hover:bg-emerald-600 text-white shadow-lg shadow-emerald-500/25 hover:shadow-xl hover:shadow-emerald-500/35 hover:-translate-y-0.5 transition-all text-base py-4 px-9 font-bold border-0"
                >
                    Book Free Demo →
                </x-ui.button>

                <x-ui.button
                    type="button"
                    variant="outline"
                    size="lg"
                    @click="$dispatch('open-sign-in-modal')"
                    class="w-full sm:w-auto !border-2 !border-[#2e2e80] text-[#2e2e80] bg-white hover:bg-[#2e2e80] hover:text-white hover:!border-[#2e2e80] hover:-translate-y-0.5 transition-all text-base py-4 px-9 font-bold shadow-sm"
                    style="border: 2px solid #2e2e80;"
                >
                    Start Your Project →
                </x-ui.button>
            </div>

            {{-- 5. Trust Indicators / Integrations Bar --}}
            <div class="pt-6 pb-4 flex flex-col items-center gap-3.5 w-full border-t border-slate-200/60">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Seamless Two-Way Integration With Financial Ecosystems
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-slate-700 font-semibold text-xs sm:text-sm">
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z"/></svg>
                        <span>QuickBooks Online</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        <span>Xero Accounting</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
                        <span>Bank Direct Feeds</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                        <span>Excel & CSV Rule Sync</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- 6. Large Centered Product / Dashboard Mockup --}}
        <div class="hidden sm:block max-w-5xl lg:max-w-6xl mx-auto relative mt-10 -mb-28 sm:-mb-36 lg:-mb-44 z-20">
            
            {{-- Floating UI Badges for Premium SaaS Aesthetic --}}
            <div class="hidden lg:flex absolute -top-6 -left-8 z-30 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-2xl p-4 items-center gap-3.5 animate-float pointer-events-none">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#4caf50] flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">99.8% Accuracy</p>
                    <p class="text-[11px] text-slate-500 font-medium">AI-Powered Automation</p>
                </div>
            </div>

            <div class="hidden lg:flex absolute top-12 -right-8 z-30 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-2xl p-4 items-center gap-3.5 animate-float delay-300 pointer-events-none">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#2e2e80] flex items-center justify-center shrink-0 border border-indigo-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">2-Way Live Sync</p>
                    <p class="text-[11px] text-emerald-600 font-semibold">QuickBooks Connected</p>
                </div>
            </div>

            {{-- Dedicated Spotlight Glow behind the Dashboard --}}
            <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-[850px] h-[450px] bg-gradient-to-tr from-[#2e2e80]/20 via-indigo-300/30 to-[#4caf50]/20 rounded-full blur-[100px] pointer-events-none"></div>

            {{-- Multi-layered Backdrop Frame Glow & Shadow Platform for High-Contrast Visibility --}}
            <div class="absolute -inset-4 bg-gradient-to-r from-[#2e2e80]/25 via-emerald-400/25 to-indigo-500/25 rounded-[3rem] blur-2xl opacity-75 pointer-events-none"></div>
            <div class="absolute inset-x-12 bottom-2 h-16 bg-slate-900/20 rounded-full blur-xl pointer-events-none"></div>

            {{-- Laptop Frame & Dashboard Screenshot Container --}}
            <div class="relative z-10 flex justify-center items-center">
                <picture>
                    <source srcset="{{ asset('uploads/images/lg-laptop-dashboard-screen.webp') }}" type="image/webp">
                    <img
                        src="{{ asset('uploads/images/lg-laptop-dashboard-screen.webp') }}"
                        alt="Ledger Genie Partner Dashboard on Laptop"
                        width="2082"
                        height="1446"
                        class="w-full h-auto max-w-full drop-shadow-[0_25px_35px_rgba(15,23,42,0.25)] object-contain filter"
                        loading="eager"
                        decoding="async"
                    >
                </picture>
            </div>

        </div>

    </x-ui.container>

</section>
