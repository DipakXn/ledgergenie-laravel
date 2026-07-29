{{-- ============================================================
     Contact Us Hero Component
     Reference: Top Banner of Contact Us Page
     ============================================================ --}}
<section class="relative pt-16 pb-16 lg:pt-24 lg:pb-20 bg-gradient-to-b from-surface via-surface-2/40 to-white border-b border-slate-100 overflow-hidden">
    
    {{-- Decorative Background Ambient Glows & Grid Pattern --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-25 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-full pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/4 w-[500px] h-[500px] bg-gradient-to-br from-brand-blue/15 to-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-10 right-1/4 w-[450px] h-[450px] bg-gradient-to-tr from-brand-green/12 to-emerald-400/10 rounded-full blur-3xl"></div>
    </div>

    <x-ui.container size="xl" class="relative z-10">
        <div class="max-w-4xl mx-auto text-center space-y-6 lg:space-y-7">
            
            {{-- Eyebrow Pill --}}
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/90 border border-brand-blue/15 text-brand-blue font-semibold text-xs uppercase tracking-wider shadow-sm backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-green opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-green"></span>
                </span>
                <span>Direct Support & Inquiries</span>
            </div>

            {{-- Main Page Title --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-brand-blue tracking-tight leading-tight">
                Contact Us
            </h1>

            {{-- Primary Subtitle Statement --}}
            <p class="text-lg sm:text-xl lg:text-2xl font-semibold text-slate-700 max-w-3xl mx-auto leading-relaxed">
                Let Ledger Genie make bookkeeping effortless.
            </p>

            {{-- Secondary Intro Headline & Descriptive Text --}}
            <div class="pt-2 max-w-2xl mx-auto space-y-2">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                    We're Here to Help!
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-normal">
                    Got a question? Need guidance? Want to learn how Ledger Genie can help streamline your financial workflow?
                </p>
            </div>

            {{-- Trust Highlights Bar --}}
            <div class="pt-8 border-t border-slate-200/60 grid grid-cols-2 md:grid-cols-4 gap-4 text-left max-w-3xl mx-auto">
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span>&lt; 2h Avg Response</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span>SOC-2 Ready Platform</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span>Dedicated CPA Support</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span>100% Confidential</span>
                </div>
            </div>

        </div>
    </x-ui.container>
</section>
