{{-- ============================================================
     Confidence in Every Calculation (Stats Section Component)
     Reference: Section 1 of Why Us Page
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-white border-b border-gray-100/80 relative">
    <x-ui.container size="xl">
        
        {{-- Section Heading --}}
        <x-ui.section-heading
            title="Confidence in Every Calculation"
            description="Real results that transform how you manage financial records"
            align="center"
            class="mb-16"
        />

        {{-- 4 Stat Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 mt-12">
            
            {{-- Card 1: 90% Automated Workflows --}}
            <div class="bg-surface/80 p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-blue/20 hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center text-center group">
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-brand-blue group-hover:text-white transition-all duration-300 shadow-xs">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3">
                    90%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2">
                    Automated Workflows
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    Bookkeeping that practically runs itself.
                </p>
            </div>

            {{-- Card 2: 80% Reduction in Manual Tasks --}}
            <div class="bg-surface/80 p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-blue/20 hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center text-center group">
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-brand-blue group-hover:text-white transition-all duration-300 shadow-xs">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3">
                    80%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2">
                    Reduction in Manual Tasks
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    More accuracy, less effort.
                </p>
            </div>

            {{-- Card 3: 99% Accuracy in 90 Days --}}
            <div class="bg-surface/80 p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-blue/20 hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center text-center group">
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-brand-blue group-hover:text-white transition-all duration-300 shadow-xs">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2" />
                        <circle cx="12" cy="12" r="5" stroke-width="2" />
                        <circle cx="12" cy="12" r="1" fill="currentColor" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3">
                    99%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2">
                    Accuracy in 90 Days
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    Clear, dependable categorization powered by machine learning.
                </p>
            </div>

            {{-- Card 4: 40–50% Faster Closing --}}
            <div class="bg-surface/80 p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-blue/20 hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center text-center group">
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-brand-blue group-hover:text-white transition-all duration-300 shadow-xs">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3">
                    40–50%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2">
                    Faster Closing
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    Stay ahead of deadlines with confidence.
                </p>
            </div>

        </div>

    </x-ui.container>
</section>
