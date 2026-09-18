{{-- ============================================================
     Product Overview Section Component
     Reference: Section 2 of Homepage
     ============================================================ --}}
<section id="product-overview" class="py-14 sm:py-16 lg:py-20 bg-white border-b border-gray-100 relative z-10 scroll-mt-16 lg:scroll-mt-20">
    <x-ui.container size="xl">
        
        {{-- Section Heading --}}
        <x-ui.section-heading
            title="Product Overview"
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            {{-- Left Column: Graphic Illustration --}}
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-md p-8 rounded-3xl bg-gradient-to-br from-indigo-50/90 via-surface to-emerald-50/60 border border-slate-200/80 shadow-xl text-center group hover:shadow-2xl hover:border-brand-blue/30 transition-all duration-300">
                    
                    {{-- Central Shield Robot SVG Graphic --}}
                    <div class="relative mx-auto w-44 h-44 flex items-center justify-center">
                        <div class="absolute inset-0 bg-brand-blue/10 rounded-full animate-ping opacity-25"></div>
                        <div class="relative w-36 h-36 bg-gradient-to-tr from-brand-blue via-indigo-700 to-brand-blue-dark rounded-3xl flex items-center justify-center shadow-xl text-white transform group-hover:scale-105 transition-transform duration-300 border border-white/20">
                            <svg class="w-18 h-18 text-emerald-400 drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Surrounding Badge Nodes --}}
                    <div class="mt-8 grid grid-cols-2 gap-3.5 text-left">
                        <div class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0 border border-blue-100">
                                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-800">Rule Engine</span>
                        </div>

                        <div class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100">
                                <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-800">Audit Ready</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Right Column: Content Body & Highlights --}}
            <div class="lg:col-span-7 space-y-6">
                
                <p class="text-slate-700 text-base sm:text-lg leading-relaxed font-normal">
                    Ledger Genie is a rule-engine-driven bookkeeping automation platform built for QuickBooks users, designed to streamline finance and accounting workflows while eliminating manual effort and operational errors. It intelligently categorizes expenses, standardizes vendors, applies automated rules, and provides centralized control across accounts, helping businesses and accounting teams scale effortlessly without adding headcount. Ideal for SMBs, startups, CPA firms, and finance teams, Ledger Genie delivers faster closes, fewer errors, and stronger audit readiness with automation built for accuracy, governance, and growth.
                </p>

                <div class="pt-6 border-t border-slate-200/70 space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">Key Highlights :</h3>
                    
                    <ul class="space-y-3.5">
                        <li class="flex items-start gap-3.5 bg-slate-50/60 p-3.5 rounded-2xl border border-slate-100 hover:border-slate-200 transition-colors">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-slate-700 text-sm sm:text-base leading-snug">
                                <strong class="text-slate-900 font-bold">Automates bookkeeping</strong> with intelligent rules, vendor normalization, and AI-assisted categorization
                            </span>
                        </li>

                        <li class="flex items-start gap-3.5 bg-slate-50/60 p-3.5 rounded-2xl border border-slate-100 hover:border-slate-200 transition-colors">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-slate-700 text-sm sm:text-base leading-snug">
                                <strong class="text-slate-900 font-bold">Accelerates month-end close cycles</strong> with fewer errors and minimal manual intervention
                            </span>
                        </li>

                        <li class="flex items-start gap-3.5 bg-slate-50/60 p-3.5 rounded-2xl border border-slate-100 hover:border-slate-200 transition-colors">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-slate-700 text-sm sm:text-base leading-snug">
                                <strong class="text-slate-900 font-bold">Provides centralized visibility</strong>, audit trails, and role-based control across clients or entities
                            </span>
                        </li>

                        <li class="flex items-start gap-3.5 bg-slate-50/60 p-3.5 rounded-2xl border border-slate-100 hover:border-slate-200 transition-colors">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-slate-700 text-sm sm:text-base leading-snug">
                                <strong class="text-slate-900 font-bold">Designed for SMBs</strong>, accounting firms, startups, and finance teams managing growing transaction volumes
                            </span>
                        </li>
                    </ul>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>
