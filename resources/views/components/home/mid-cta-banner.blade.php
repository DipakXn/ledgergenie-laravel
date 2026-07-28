{{-- ============================================================
     Mid-Page CTA Banner Component
     Reference: Section 15 of Homepage
     ============================================================ --}}
<section class="py-16 bg-surface border-b border-gray-100">
    <x-ui.container size="xl">
        
        <div class="bg-gradient-to-r from-blue-600 via-brand-blue to-indigo-700 rounded-3xl p-10 sm:p-14 text-white text-center shadow-xl relative overflow-hidden">
            
            {{-- Background decorative elements --}}
            <div class="absolute -top-24 -left-24 w-80 h-80 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-brand-green/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mx-auto space-y-4">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                    Your Next Step Toward Stress-Free Accounting
                </h2>

                <p class="text-lg sm:text-xl text-blue-100/90 font-medium">
                    Perfect for SaaS – low commitment, high engagement
                </p>

                <div class="pt-6">
                    <x-ui.button
                        type="button"
                        variant="primary"
                        size="lg"
                        @click="$dispatch('open-book-demo-modal')"
                        class="bg-white text-brand-blue hover:bg-gray-100 hover:text-brand-blue-dark font-bold shadow-lg shadow-black/20 hover:scale-105"
                    >
                        Start Your Free Demo →
                    </x-ui.button>
                </div>
            </div>

        </div>

    </x-ui.container>
</section>
