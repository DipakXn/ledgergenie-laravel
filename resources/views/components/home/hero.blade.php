{{-- ============================================================
     Hero Section Component (World-Class Enterprise SaaS Design)
     Reference: Section 1 of Homepage
     ============================================================ --}}
<section id="site-hero" class="relative overflow-hidden lg-navy-gradient text-white pt-6 sm:pt-8 lg:pt-6 pb-4 sm:pb-6 lg:pb-4">

    {{-- Shared login-panel atmosphere: dots, cubes, waves --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="home-hero-dots absolute top-6 right-8 w-40 h-28 opacity-50"></div>
        <div class="hidden xl:block absolute top-[18%] right-[12%] z-20 pointer-events-none animate-float opacity-10">
            <div class="w-14 h-14 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg shadow-indigo-950/5 border border-slate-200/70 flex items-center justify-center rotate-[22deg] transform">
                <svg class="w-7 h-7 text-[#2e2e80]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>
        <div class="hidden xl:block absolute top-[36%] right-[7%] z-20 pointer-events-none animate-float delay-300 opacity-10">
            <div class="w-9 h-9 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg shadow-indigo-950/5 border border-slate-200/70 flex items-center justify-center -rotate-[16deg] transform">
                <svg class="w-4 h-4 text-[#2e2e80]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="home-hero-cube w-7 h-7 bottom-[30%] right-[20%] rotate-[28deg] opacity-55"></div>
        <svg class="absolute left-0 right-0 bottom-0 w-full h-44" viewBox="0 0 640 220" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M-20 150C80 110 160 200 280 160C400 120 480 70 660 120" stroke="url(#home-hero-wave-1)" stroke-width="1.4" opacity="0.45"/>
            <path d="M-20 180C90 140 190 210 310 170C430 130 520 90 660 150" stroke="url(#home-hero-wave-2)" stroke-width="1.2" opacity="0.3"/>
            <defs>
                <linearGradient id="home-hero-wave-1" x1="0" y1="0" x2="640" y2="0" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#7dd3fc" stop-opacity="0"/>
                    <stop offset="0.4" stop-color="#93c5fd" stop-opacity="0.7"/>
                    <stop offset="1" stop-color="#4caf50" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="home-hero-wave-2" x1="0" y1="0" x2="640" y2="0" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#6366f1" stop-opacity="0"/>
                    <stop offset="0.5" stop-color="#818cf8" stop-opacity="0.6"/>
                    <stop offset="1" stop-color="#4caf50" stop-opacity="0"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    {{-- Soft ambient glows. Gradients stand in for large blurs so the hero can paint faster. --}}
    <div class="absolute top-0 -left-20 w-[550px] h-[550px] rounded-full pointer-events-none bg-[radial-gradient(circle,rgba(76,175,80,0.22)_0%,rgba(76,175,80,0)_68%)]" aria-hidden="true"></div>
    <div class="absolute top-0 -right-20 w-[550px] h-[550px] rounded-full pointer-events-none bg-[radial-gradient(circle,rgba(129,140,248,0.28)_0%,rgba(129,140,248,0)_68%)]" aria-hidden="true"></div>

    {{-- 4. Clean Glassmorphic Floating Icon Cards --}}
    {{-- Left Chart Card --}}
    <div class="hidden xl:block absolute top-36 left-10 lg:left-14 z-20 pointer-events-none animate-float opacity-10">
        <div class="w-16 h-16 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg shadow-indigo-950/5 border border-slate-200/70 flex items-center justify-center -rotate-6 transform hover:rotate-0 transition-transform">
            <svg class="w-8 h-8 text-[#2e2e80]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </div>
    </div>

    {{-- Right Gear Card --}}
    <div class="hidden xl:block absolute top-48 right-10 lg:right-14 z-20 pointer-events-none animate-float delay-300 opacity-10">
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
            <div class="inline-flex items-center gap-2.5 px-4.5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-semibold text-white mb-3 lg:mb-4 hover:border-white/35 transition-all duration-300">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-500 text-white font-bold text-xs shrink-0">✓</span>
                <span class="text-white/90">Trusted by accounting professionals worldwide</span>
                <span class="text-white/30">|</span>
                <span class="text-white font-bold flex items-center gap-1.5">
                    AI-Powered Accounting
                </span>
            </div>

            {{-- 2. Main Heading --}}
            <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] xl:text-5xl font-bold tracking-tight text-white leading-[1.12] mb-3">
                Ledger <span class="text-[#4caf50] font-black">Genie</span>
                <span class="block text-white/95 mt-1">AI-Powered Bookkeeping Automation</span>
            </h1>

            {{-- 3. Short Description --}}
            <p class="text-base sm:text-lg lg:text-lg xl:text-xl text-white/75 leading-snug max-w-2xl mx-auto mb-4 lg:mb-5 font-normal">
                Transforms your accounting workflow with AI-powered automation, intelligent categorization, and seamless integrations. Perfect for accountants, CPA firms, and businesses alike.
            </p>

            {{-- 4. CTA Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 lg:gap-4 w-full sm:w-auto mb-5 lg:mb-6">
                <x-ui.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    @click="$dispatch('open-book-demo-modal')"
                    class="w-full sm:w-auto bg-[#4caf50] hover:bg-emerald-600 text-white shadow-lg shadow-emerald-500/25 hover:shadow-xl hover:shadow-emerald-500/35 hover:-translate-y-0.5 transition-[color,background-color,border-color,box-shadow,transform,opacity] text-base py-4 px-9 font-bold border-0"
                >
                    Book Free Demo →
                </x-ui.button>

                <x-ui.button
                    type="button"
                    variant="outline-white"
                    size="lg"
                    @click="$dispatch('open-sign-in-modal')"
                    class="w-full sm:w-auto hover:-translate-y-0.5 transition-[color,background-color,border-color,box-shadow,transform,opacity] text-base py-4 px-9 font-bold"
                >
                    Start Your Project →
                </x-ui.button>
            </div>

            {{-- 5. Trust Indicators / Integrations Bar --}}
            <div class="pt-3 pb-1 flex flex-col items-center gap-2.5 w-full border-t border-white/15">
                <p class="text-xs font-bold uppercase tracking-wider text-white/50">
                    Seamless Two-Way Integration With Financial Ecosystems
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-8 lg:gap-10 w-full max-w-3xl mx-auto text-white font-semibold text-xs sm:text-sm">
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 hover:border-white/30 transition-all">
                        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z"/></svg>
                        <span>QuickBooks Online</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 hover:border-white/30 transition-all">
                        <svg class="w-4 h-4 text-sky-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        <span>Xero Accounting</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 hover:border-white/30 transition-all">
                        <svg class="w-4 h-4 text-emerald-300" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                        <span>Excel & CSV Rule Sync</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- 6. Large Centered Product / Dashboard Mockup --}}
        <div class="hidden sm:block max-w-5xl lg:max-w-6xl mx-auto relative mt-5 lg:mt-6 -mb-28 sm:-mb-36 lg:-mb-44 z-20">
            
            {{-- Floating UI Badges for Premium SaaS Aesthetic --}}
            <div class="hidden lg:flex absolute -top-6 -left-8 z-30 animate-float pointer-events-none">
                <div class="bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#4caf50] flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">80% Less Manual Work</p>
                    <p class="text-[11px] text-slate-500 font-medium">AI-Powered Automation</p>
                </div>
                </div>
            </div>

            <div class="hidden lg:flex absolute top-12 -right-8 z-30 animate-float delay-300 pointer-events-none">
                <div class="bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-2xl p-4 flex items-center gap-3.5">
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
            </div>

            {{-- Dedicated Spotlight Glow behind the Dashboard --}}
            <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-[850px] h-[450px] rounded-full pointer-events-none bg-[radial-gradient(ellipse_at_center,rgba(129,140,248,0.34)_0%,rgba(76,175,80,0.16)_46%,transparent_72%)]"></div>

            {{-- Multi-layered Backdrop Frame Glow & Shadow Platform for High-Contrast Visibility --}}
            <div class="absolute -inset-4 rounded-[3rem] opacity-75 pointer-events-none bg-[radial-gradient(ellipse_at_center,rgba(46,46,128,0.2),rgba(52,211,153,0.14)_48%,transparent_74%)]"></div>
            <div class="absolute inset-x-12 bottom-2 h-16 rounded-full pointer-events-none bg-[radial-gradient(ellipse_at_center,rgba(15,23,42,0.22),transparent_70%)]"></div>

            {{-- Laptop Frame & Dashboard Screenshot Container --}}
            <div class="relative z-10 flex justify-center items-center">
                <picture>
                    {{-- Below 640px the mockup is hidden. A data URI avoids requesting the desktop file. --}}
                    <source
                        media="(max-width: 639px)"
                        srcset="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAICTAEAOw=="
                        type="image/gif"
                    >
                    <source
                        media="(min-width: 640px) and (max-width: 1023px)"
                        srcset="{{ asset('uploads/images/lg-laptop-dashboard-screen-800.webp') }} 800w, {{ asset('uploads/images/lg-laptop-dashboard-screen-1280.webp') }} 1280w"
                        sizes="90vw"
                        type="image/webp"
                    >
                    <source
                        media="(min-width: 1024px)"
                        srcset="{{ asset('uploads/images/lg-laptop-dashboard-screen-1280.webp') }} 1280w, {{ asset('uploads/images/lg-laptop-dashboard-screen.webp') }} 1987w"
                        sizes="min(1152px, 92vw)"
                        type="image/webp"
                    >
                    <img
                        src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAICTAEAOw=="
                        alt="Ledger Genie Partner Dashboard on Laptop"
                        width="1280"
                        height="637"
                        class="w-full h-auto max-w-full object-contain shadow-[0_25px_35px_rgba(15,23,42,0.18)]"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                </picture>
            </div>

        </div>

    </x-ui.container>

</section>
