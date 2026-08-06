{{-- ============================================================
     Mid-Page CTA Banner Component
     Reference: Section 15 of Homepage
     ============================================================ --}}
<section class="py-10 sm:py-12 lg:py-14 bg-surface border-b border-slate-100">
    <x-ui.container size="xl">
        
        <div class="bg-gradient-to-r from-brand-blue-dark via-brand-blue to-indigo-800 rounded-3xl p-10 sm:p-14 lg:p-16 text-white text-center shadow-2xl relative overflow-hidden border border-brand-blue/30">
            
            {{-- Background decorative ambient elements --}}
            <div class="absolute -top-24 -left-24 w-80 h-80 bg-white/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-brand-green/20 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10 max-w-3xl mx-auto space-y-5">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Your Next Step Toward Stress-Free Accounting
                </h2>

                <p class="text-lg sm:text-xl text-blue-100/90 font-medium">
                    Perfect for SaaS – low commitment, high engagement
                </p>

                <div class="pt-6">
                    <x-ui.button
                        type="button"
                        variant="white"
                        size="lg"
                        @click="$dispatch('open-book-demo-modal')"
                        class="font-extrabold text-base py-4 px-9 shadow-xl shadow-black/25 hover:scale-105 transition-all duration-200"
                    >
                        Start Your Free Demo →
                    </x-ui.button>
                </div>
            </div>

        </div>

    </x-ui.container>
</section>
