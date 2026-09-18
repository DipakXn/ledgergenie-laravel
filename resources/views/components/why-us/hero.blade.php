{{-- ============================================================
     Why Us Hero Component
     Reference: Top Banner of Why Us Page
     ============================================================ --}}
<section class="relative pt-16 pb-20 lg:pt-24 lg:pb-28 bg-gradient-to-b from-surface via-surface-2/30 to-white border-b border-gray-100/80 overflow-hidden">
    
    {{-- Decorative Background Ambient Glows & Grid Pattern --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-30 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-full pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/4 w-[500px] h-[500px] bg-gradient-to-br from-brand-blue/15 to-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-10 right-1/4 w-[450px] h-[450px] bg-gradient-to-tr from-brand-green/12 to-emerald-400/10 rounded-full blur-3xl"></div>
    </div>

    <x-ui.container size="xl" class="relative z-10">
        <div class="max-w-4xl mx-auto text-center space-y-6 lg:space-y-8">
            
            {{-- Eyebrow Pill --}}
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/90 border border-brand-blue/15 text-brand-blue font-semibold text-xs uppercase tracking-wider shadow-sm backdrop-blur-md animate-fade-in">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-green opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-green"></span>
                </span>
                <span>Why Choose Us</span>
            </div>

            {{-- Main Page Title --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-brand-blue tracking-tight leading-tight animate-fade-in-up">
                Why Ledger Genie
            </h1>

            {{-- Subtitle Statement --}}
            <p class="text-lg sm:text-xl lg:text-2xl font-medium text-slate-600 max-w-3xl mx-auto leading-relaxed animate-fade-in-up delay-100">
                Your financial records deserve a platform that protects accuracy, consistency, and control
            </p>

            {{-- Hero Action CTAs --}}
            <div class="pt-2 flex flex-wrap items-center justify-center gap-4 animate-fade-in-up delay-200">
                <x-ui.button
                    variant="primary"
                    size="lg"
                    @click="$dispatch('open-book-demo-modal')"
                    class="shadow-lg shadow-brand-blue/25 hover:shadow-xl hover:shadow-brand-blue/35 transition-all duration-300"
                >
                    Book Your Free Demo &rarr;
                </x-ui.button>

                <x-ui.button
                    variant="outline"
                    size="lg"
                    href="#trust-features"
                    class="bg-white text-brand-blue border border-brand-blue/30 hover:bg-brand-blue hover:text-white hover:border-brand-blue shadow-sm"
                >
                    Explore Platform Benefits
                </x-ui.button>
            </div>

            {{-- Trust Highlights Bar --}}
            <div class="pt-8 border-t border-gray-200/60 grid grid-cols-2 md:grid-cols-4 gap-4 text-left max-w-3xl mx-auto animate-fade-in-up delay-300">
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-gray-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span>26+ Yrs Industry Expertise</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-gray-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span>99% AI Accuracy</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-gray-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span>Real-Time QB Sync</span>
                </div>
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-gray-700 font-medium">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span>SOC-2 Ready Architecture</span>
                </div>
            </div>

        </div>
    </x-ui.container>
</section>

