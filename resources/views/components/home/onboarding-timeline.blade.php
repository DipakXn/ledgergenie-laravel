{{-- ============================================================
     3-Step Onboarding Process Section Component
     Reference: Section 13 of Homepage
     ============================================================ --}}
<section class="py-14 sm:py-16 lg:py-20 bg-surface border-b border-slate-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Ready to Transform Your Bookkeeping?"
            description="LedgerGenie is available through a controlled access model. Request access for evaluation, demos, and proof-of-concept engagements."
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            
            {{-- Step 01 --}}
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 relative hover:border-brand-blue/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="inline-flex items-center px-3.5 py-1 rounded-full bg-brand-blue text-white font-bold text-xs shadow-2xs">
                    Step 01
                </div>

                <div class="w-15 h-15 mx-auto rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center border border-blue-100 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>

                <h3 class="font-bold text-slate-900 text-xl">Schedule a Demo</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Engage with our product team to see LedgerGenie in action with sample data.
                </p>
            </div>

            {{-- Step 02 --}}
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 relative hover:border-brand-blue/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="inline-flex items-center px-3.5 py-1 rounded-full bg-brand-blue text-white font-bold text-xs shadow-2xs">
                    Step 02
                </div>

                <div class="w-15 h-15 mx-auto rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>

                <h3 class="font-bold text-slate-900 text-xl">Receive Access</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Get provisioned credentials for a controlled-access evaluation environment.
                </p>
            </div>

            {{-- Step 03 --}}
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4 relative hover:border-brand-blue/40 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="inline-flex items-center px-3.5 py-1 rounded-full bg-brand-blue text-white font-bold text-xs shadow-2xs">
                    Step 03
                </div>

                <div class="w-15 h-15 mx-auto rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center border border-emerald-100 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>

                <h3 class="font-bold text-slate-900 text-xl">Evaluate & Deploy</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Explore platform capabilities and discuss scope, timelines, and next steps.
                </p>
            </div>

        </div>

    </x-ui.container>
</section>
