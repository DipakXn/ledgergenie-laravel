{{-- ============================================================
     Product Overview Section Component
     Reference: Section 2 of Homepage
     ============================================================ --}}
<section class="pt-32 sm:pt-40 lg:pt-48 pb-20 lg:pb-28 bg-white border-b border-gray-100 relative z-10">
    <x-ui.container size="xl">
        
        {{-- Section Heading --}}
        <x-ui.section-heading
            title="Product Overview"
            align="center"
            class="mb-16"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            {{-- Left Column: Graphic Illustration --}}
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-md p-8 rounded-3xl bg-gradient-to-br from-indigo-50/80 via-surface to-emerald-50/50 border border-gray-200/80 shadow-xl text-center">
                    
                    {{-- Central Shield Robot SVG Graphic --}}
                    <div class="relative mx-auto w-40 h-40 flex items-center justify-center">
                        <div class="absolute inset-0 bg-brand-blue/10 rounded-full animate-ping opacity-25"></div>
                        <div class="relative w-32 h-32 bg-gradient-to-tr from-brand-blue to-indigo-600 rounded-3xl flex items-center justify-center shadow-lg text-white">
                            <svg class="w-16 h-16 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Surrounding Badge Nodes --}}
                    <div class="mt-6 grid grid-cols-2 gap-3 text-left">
                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <span class="text-xs font-semibold text-gray-800">Rule Engine</span>
                        </div>

                        <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            <span class="text-xs font-semibold text-gray-800">Audit Ready</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Right Column: Content Body & Highlights --}}
            <div class="lg:col-span-7 space-y-6">
                
                <p class="text-gray-700 text-base sm:text-lg leading-relaxed">
                    Ledger Genie is a rule-engine-driven bookkeeping automation platform built for QuickBooks users, designed to streamline finance and accounting workflows while eliminating manual effort and operational errors. It intelligently categorizes expenses, standardizes vendors, applies automated rules, and provides centralized control across accounts, helping businesses and accounting teams scale effortlessly without adding headcount. Ideal for SMBs, startups, CPA firms, and finance teams, Ledger Genie delivers faster closes, fewer errors, and stronger audit readiness with automation built for accuracy, governance, and growth.
                </p>

                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Key Highlights :</h3>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-gray-700 text-sm sm:text-base">
                                <strong class="text-gray-900">Automates bookkeeping</strong> with intelligent rules, vendor normalization, and AI-assisted categorization
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-gray-700 text-sm sm:text-base">
                                <strong class="text-gray-900">Accelerates month-end close cycles</strong> with fewer errors and minimal manual intervention
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-gray-700 text-sm sm:text-base">
                                <strong class="text-gray-900">Provides centralized visibility</strong>, audit trails, and role-based control across clients or entities
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-gray-700 text-sm sm:text-base">
                                <strong class="text-gray-900">Designed for SMBs</strong>, accounting firms, startups, and finance teams managing growing transaction volumes
                            </span>
                        </li>
                    </ul>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>
