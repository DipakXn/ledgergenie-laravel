{{-- ============================================================
     Sharp Accuracy Banner Section Component
     Reference: Section 7 of Homepage
     ============================================================ --}}
<section class="py-10 sm:py-12 lg:py-14 bg-surface border-b border-slate-100">
    <x-ui.container size="xl">
        
        <div class="bg-gradient-to-br from-brand-blue-dark via-brand-blue to-slate-900 rounded-3xl p-8 sm:p-14 text-white shadow-2xl relative overflow-hidden border border-brand-blue/30">
            
            {{-- Decorative ambient glow circles --}}
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-green/20 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10 max-w-3xl mx-auto text-center mb-8 lg:mb-10">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white mb-5 leading-tight">
                    Sharp Accuracy. Clear Results. Every Time.
                </h2>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md text-white font-bold text-sm sm:text-base border border-white/20 shadow-sm">
                    <svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>85-90% accuracy in 90 days</span>
                </div>
            </div>

            {{-- Cards Container --}}
            <div class="relative z-10 space-y-6 max-w-5xl mx-auto">
                
                {{-- Top Row: 3 Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {{-- Card 1 --}}
                    <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl text-slate-900 shadow-lg text-center space-y-3 hover:scale-[1.02] hover:shadow-xl transition-all duration-300 group border border-slate-100">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center font-bold border border-emerald-100 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">Smart Data Ingestion</h3>
                        <p class="text-xs sm:text-sm text-slate-600 font-normal">Efficiently capture and process data streams</p>
                    </div>

                    {{-- Card 2 --}}
                    <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl text-slate-900 shadow-lg text-center space-y-3 hover:scale-[1.02] hover:shadow-xl transition-all duration-300 group border border-slate-100">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center font-bold border border-emerald-100 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">Clear Financial Insights</h3>
                        <p class="text-xs sm:text-sm text-slate-600 font-normal">Gain actionable clarity into financial outcomes.</p>
                    </div>

                    {{-- Card 3 --}}
                    <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl text-slate-900 shadow-lg text-center space-y-3 hover:scale-[1.02] hover:shadow-xl transition-all duration-300 group border border-slate-100">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center font-bold border border-emerald-100 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">Intelligent Pattern Recognition</h3>
                        <p class="text-xs sm:text-sm text-slate-600 font-normal">Identify trends and anomalies with precision.</p>
                    </div>

                </div>

                {{-- Bottom Row: 2 Cards Centered --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto">
                    
                    {{-- Card 4 --}}
                    <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl text-slate-900 shadow-lg text-center space-y-3 hover:scale-[1.02] hover:shadow-xl transition-all duration-300 group border border-slate-100">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center font-bold border border-emerald-100 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">Automated Categorization</h3>
                        <p class="text-xs sm:text-sm text-slate-600 font-normal">Organize data seamlessly into meaningful groups.</p>
                    </div>

                    {{-- Card 5 --}}
                    <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl text-slate-900 shadow-lg text-center space-y-3 hover:scale-[1.02] hover:shadow-xl transition-all duration-300 group border border-slate-100">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center font-bold border border-emerald-100 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">Continuous Optimization</h3>
                        <p class="text-xs sm:text-sm text-slate-600 font-normal">Improve performance with adaptive algorithms.</p>
                    </div>

                </div>

            </div>

        </div>

    </x-ui.container>
</section>
