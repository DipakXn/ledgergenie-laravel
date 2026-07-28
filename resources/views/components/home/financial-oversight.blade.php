{{-- ============================================================
     Transparent Audit Trails & Financial Oversight Section Component
     Reference: Section 16 of Homepage
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-white border-b border-gray-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Transparent Audit Trails & Financial Oversight"
            description="Every AI-driven bookkeeping action is fully traceable and reviewable. See why transactions were categorized, which prior entries influenced the decision, and AI confidence scores."
            align="center"
            class="mb-16"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
            
            {{-- Card 1 --}}
            <div class="bg-surface p-8 rounded-3xl border border-gray-100 shadow-sm text-center space-y-3 hover:border-brand-green/30 transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Total Transactions</h3>
                <p class="text-sm text-gray-600">Handled automatically</p>
            </div>

            {{-- Card 2 --}}
            <div class="bg-surface p-8 rounded-3xl border border-gray-100 shadow-sm text-center space-y-3 hover:border-amber-500/30 transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Exceptions</h3>
                <p class="text-sm text-gray-600">Awaiting human review</p>
            </div>

            {{-- Card 3 --}}
            <div class="bg-surface p-8 rounded-3xl border border-gray-100 shadow-sm text-center space-y-3 hover:border-brand-blue/30 transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Accuracy Rates</h3>
                <p class="text-sm text-gray-600">And learning trends</p>
            </div>

        </div>

    </x-ui.container>
</section>
