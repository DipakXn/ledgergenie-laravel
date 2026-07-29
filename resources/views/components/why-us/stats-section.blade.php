{{-- ============================================================
     Confidence in Every Calculation (Stats Section Component)
     Reference: Section 1 of Why Us Page
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-slate-50/60 border-b border-gray-100/80 relative overflow-hidden">
    
    {{-- Ambient Light Background Effect --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[300px] bg-brand-blue/5 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        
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
            <div class="bg-white p-8 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-blue/30 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center group relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-brand-blue to-brand-blue-light"></div>
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 text-brand-blue border border-blue-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:from-brand-blue group-hover:to-brand-blue-dark group-hover:text-white group-hover:border-brand-blue transition-all duration-300 shadow-sm">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3 group-hover:scale-105 transition-transform duration-300">
                    90%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-blue transition-colors">
                    Automated Workflows
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    Bookkeeping that practically runs itself.
                </p>
            </div>

            {{-- Card 2: 80% Reduction in Manual Tasks --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-green/40 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center group relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-brand-green to-brand-green-light"></div>
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 text-brand-green border border-emerald-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:from-brand-green group-hover:to-brand-green-dark group-hover:text-white group-hover:border-brand-green transition-all duration-300 shadow-sm">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3 group-hover:scale-105 transition-transform duration-300">
                    80%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-green-dark transition-colors">
                    Reduction in Manual Tasks
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    More accuracy, less effort.
                </p>
            </div>

            {{-- Card 3: 99% Accuracy in 90 Days --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-blue/30 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center group relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-brand-blue to-indigo-600"></div>
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 text-brand-blue border border-blue-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:from-brand-blue group-hover:to-brand-blue-dark group-hover:text-white group-hover:border-brand-blue transition-all duration-300 shadow-sm">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2" />
                        <circle cx="12" cy="12" r="5" stroke-width="2" />
                        <circle cx="12" cy="12" r="1" fill="currentColor" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3 group-hover:scale-105 transition-transform duration-300">
                    99%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-blue transition-colors">
                    Accuracy in 90 Days
                </h3>

                {{-- Description --}}
                <p class="text-sm text-slate-600 leading-relaxed">
                    Clear, dependable categorization powered by machine learning.
                </p>
            </div>

            {{-- Card 4: 40–50% Faster Closing --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-green/40 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center group relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-brand-green to-emerald-500"></div>
                
                {{-- Icon Badge --}}
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 text-brand-green border border-emerald-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:from-brand-green group-hover:to-brand-green-dark group-hover:text-white group-hover:border-brand-green transition-all duration-300 shadow-sm">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                {{-- Metric Number --}}
                <div class="text-4xl lg:text-5xl font-black text-brand-blue tracking-tight mb-3 group-hover:scale-105 transition-transform duration-300">
                    40–50%
                </div>

                {{-- Title --}}
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-green-dark transition-colors">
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

