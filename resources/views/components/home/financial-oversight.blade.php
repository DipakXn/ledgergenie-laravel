{{-- ============================================================
     Transparent Audit Trails & Financial Oversight Section Component
     Reference: Section 16 of Homepage
     ============================================================ --}}
<section class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Transparent Audit Trails & Financial Oversight"
            description="Every AI-driven bookkeeping action is fully traceable and reviewable. See why transactions were categorized, which prior entries influenced the decision, and AI confidence scores."
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
            
            {{-- Card 1 --}}
            <div class="bg-surface p-8 sm:p-9 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-4 hover:border-brand-green/40 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-15 h-15 mx-auto rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center border border-emerald-100 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Total Transactions</h3>
                <p class="text-sm text-slate-600 font-normal">Handled automatically</p>
            </div>

            {{-- Card 2 --}}
            <div class="bg-surface p-8 sm:p-9 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-4 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-15 h-15 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Exceptions</h3>
                <p class="text-sm text-slate-600 font-normal">Awaiting human review</p>
            </div>

            {{-- Card 3 --}}
            <div class="bg-surface p-8 sm:p-9 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-15 h-15 mx-auto rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center border border-blue-100 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Accuracy Rates</h3>
                <p class="text-sm text-slate-600 font-normal">And learning trends</p>
            </div>

        </div>

    </x-ui.container>
</section>
