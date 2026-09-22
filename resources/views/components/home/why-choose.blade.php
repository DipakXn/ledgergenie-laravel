{{-- ============================================================
     Why Choose Ledger Genie Section Component
     Reference: Section 14 of Homepage
     ============================================================ --}}
<section class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Why Choose Ledger Genie"
            description="Engineered by IBN Technologies, a global outsourcing leader"
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto items-center">
            
            {{-- Left Column: Our Expertise --}}
            <div class="space-y-6">
                <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Our Expertise
                </h3>

                <p class="text-slate-700 text-base sm:text-lg leading-relaxed font-normal">
                    With over 27 years in accounting and financial technology, we blend AI precision with deep domain expertise to deliver unmatched reliability, transparency, and scalability.
                </p>

                <ul class="space-y-4 pt-2">
                    <li class="flex items-center gap-3.5 text-base font-semibold text-slate-800">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Proven track record in accounting automation</span>
                    </li>

                    <li class="flex items-center gap-3.5 text-base font-semibold text-slate-800">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Deep understanding of accounting workflows</span>
                    </li>

                    <li class="flex items-center gap-3.5 text-base font-semibold text-slate-800">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Trusted by accounting professionals globally</span>
                    </li>
                </ul>
            </div>

            {{-- Right Column: Key Benefits Card Container --}}
            <div class="bg-gradient-to-br from-emerald-50/80 via-slate-50 to-white p-8 sm:p-10 rounded-3xl border border-emerald-200/80 shadow-lg space-y-6">
                <h3 class="text-2xl font-bold text-slate-900 border-b border-emerald-200/80 pb-4">
                    Key Benefits
                </h3>

                <ul class="space-y-4">
                    <li class="flex items-center gap-3.5 bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs hover:border-emerald-200 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-2xs">
                            💻
                        </div>
                        <span class="font-bold text-slate-900 text-sm sm:text-base">Automates up to 90% of bookkeeping activities</span>
                    </li>

                    <li class="flex items-center gap-3.5 bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs hover:border-emerald-200 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-2xs">
                            ↓
                        </div>
                        <span class="font-bold text-slate-900 text-sm sm:text-base">Reduces manual data entry by 80%</span>
                    </li>

                    <li class="flex items-center gap-3.5 bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs hover:border-emerald-200 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-2xs">
                            📊
                        </div>
                        <span class="font-bold text-slate-900 text-sm sm:text-base">Improves categorization accuracy by 70% monthly</span>
                    </li>

                    <li class="flex items-center gap-3.5 bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs hover:border-emerald-200 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-2xs">
                            ⏱️
                        </div>
                        <span class="font-bold text-slate-900 text-sm sm:text-base">Decreases book-closing time by 40-50%</span>
                    </li>

                    <li class="flex items-center gap-3.5 bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs hover:border-emerald-200 transition-colors">
                        <div class="w-9 h-9 rounded-xl bg-brand-green text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-2xs">
                            🧠
                        </div>
                        <span class="font-bold text-slate-900 text-sm sm:text-base">Learns and adapts uniquely to your business</span>
                    </li>
                </ul>
            </div>

        </div>

    </x-ui.container>
</section>
