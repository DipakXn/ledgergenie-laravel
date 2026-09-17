{{-- ============================================================
     Trusted Results Section Component
     Reference: Section 3 of Homepage
     ============================================================ --}}
<section id="trusted-results" class="py-14 sm:py-16 lg:py-20 bg-surface border-b border-slate-100 relative overflow-hidden scroll-mt-16 lg:scroll-mt-20">

    {{-- Background subtle ambient glow --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[350px] bg-gradient-to-r from-brand-blue/5 via-indigo-100/20 to-brand-green/5 blur-[120px] pointer-events-none" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        
        <x-ui.section-heading
            title="Trusted Results: What Ledger Genie Delivers"
            description="Real metrics from accounting professionals using our platform"
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            
            {{-- Metric Card 1 --}}
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm text-left group hover:border-brand-blue/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-blue to-indigo-600"></div>
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight group-hover:scale-105 transition-transform duration-300">
                    90%
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">
                    Task Automation
                </h3>
                <p class="mt-1 text-sm text-slate-600 font-normal leading-relaxed">
                    Repetitive bookkeeping tasks
                </p>
            </div>

            {{-- Metric Card 2 --}}
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm text-left group hover:border-brand-green/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-green to-emerald-500"></div>
                <div class="text-4xl lg:text-5xl font-black text-brand-green tracking-tight group-hover:scale-105 transition-transform duration-300">
                    80%
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">
                    Data Entry Reduction
                </h3>
                <p class="mt-1 text-sm text-slate-600 font-normal leading-relaxed">
                    Fewer manual data entry
                </p>
            </div>

            {{-- Metric Card 3 --}}
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm text-left group hover:border-brand-blue/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-blue via-indigo-600 to-brand-green"></div>
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight group-hover:scale-105 transition-transform duration-300">
                    99%
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">
                    Categorization Accuracy
                </h3>
                <p class="mt-1 text-sm text-slate-600 font-normal leading-relaxed">
                    Within first 90 days
                </p>
            </div>

            {{-- Metric Card 4 --}}
            <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm text-left group hover:border-brand-green/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-green to-teal-500"></div>
                <div class="text-4xl lg:text-5xl font-black text-brand-green tracking-tight group-hover:scale-105 transition-transform duration-300">
                    40-50%
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">
                    Faster Closes
                </h3>
                <p class="mt-1 text-sm text-slate-600 font-normal leading-relaxed">
                    Decrease in close time
                </p>
            </div>

        </div>

    </x-ui.container>
</section>
