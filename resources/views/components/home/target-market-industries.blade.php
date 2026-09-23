{{-- ============================================================
     Target Market & Industries Section Component
     Reference: Section 11 of Homepage
     ============================================================ --}}
<section class="py-14 sm:py-16 lg:py-20 bg-surface border-b border-slate-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Who We Serve"
            description="LedgerGenie is designed for organizations that need reliable, scalable bookkeeping automation, from growing startups to established accounting firms."
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="space-y-10 lg:space-y-12 max-w-5xl mx-auto">
            
            {{-- The Businesses We Empower --}}
            <div class="space-y-8 text-center">
                <h3 class="text-xl sm:text-2xl font-extrabold text-brand-blue tracking-tight">
                The Businesses We Empower
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-blue/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Accounting & CPA Firms</h4>
                    </div>

                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-blue/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center border border-emerald-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Finance Teams</h4>
                    </div>
                    
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-blue/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center border border-sky-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">SMBs</h4>
                    </div>

                    

                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-blue/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Startups</h4>
                    </div>

                    

                </div>
            </div>

            {{-- Industries That Trust Us --}}
            <div class="space-y-8 text-center pt-8 border-t border-slate-200/60">
                <h3 class="text-xl sm:text-2xl font-extrabold text-brand-green tracking-tight">
                Industries That Trust Us
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                    
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-green/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 15a4 4 0 004 4h9a5 5 0 001-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Technology & SaaS</h4>
                    </div>
                    
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-green/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center border border-blue-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Professional Services</h4>
                    </div>

                    

                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-green/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center border border-orange-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Retail & E-commerce</h4>
                    </div>

                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs text-center space-y-3.5 hover:border-brand-green/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-base">Manufacturing & Operations</h4>
                    </div>

                </div>
            </div>

        </div>

    </x-ui.container>
</section>
