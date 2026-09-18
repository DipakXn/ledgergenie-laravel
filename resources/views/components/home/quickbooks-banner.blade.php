{{-- ============================================================
     QuickBooks Integration Banner Section Component
     Reference: Section 5 of Homepage
     ============================================================ --}}
<section id="quickbooks-integration" class="py-10 sm:py-12 lg:py-14 bg-surface border-b border-slate-100 relative overflow-hidden scroll-mt-16 lg:scroll-mt-20">

    {{-- Subtle mesh glow --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-25 pointer-events-none" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        
        <div class="bg-gradient-to-br from-indigo-50/90 via-slate-50 to-emerald-50/60 rounded-3xl p-8 sm:p-12 lg:p-14 border border-slate-200/90 shadow-lg relative overflow-hidden">
            
            {{-- Glowing ambient circles --}}
            <div class="absolute -top-20 -right-20 w-80 h-80 bg-brand-green/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-brand-blue/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mx-auto text-center mb-8 lg:mb-10">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-blue/10 border border-brand-blue/20 text-brand-blue font-bold text-xs mb-5 shadow-2xs">
                    <span>⚡ Seamless QuickBooks Sync</span>
                </div>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Real-Time, Two-Way Integration with QuickBooks
                </h2>

                <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed font-normal">
                    Ledger Genie keeps your books in perfect sync with QuickBooks – automatically and in real time. Every entry, update, or deletion is instantly mirrored in the other system.
                </p>
            </div>

            {{-- 4 Mini Cards Grid --}}
            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                {{-- Mini Card 1 --}}
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center space-y-3 hover:border-brand-blue/40 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center border border-blue-100 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base">Chart of Accounts</h3>
                    <p class="text-xs text-slate-500 font-medium">Synchronized instantly</p>
                </div>

                {{-- Mini Card 2 --}}
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center space-y-3 hover:border-brand-green/40 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center border border-emerald-100 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base">Vendors and Customers</h3>
                    <p class="text-xs text-slate-500 font-medium">Always up to date</p>
                </div>

                {{-- Mini Card 3 --}}
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center space-y-3 hover:border-indigo-400 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base">Transactions and Payments</h3>
                    <p class="text-xs text-slate-500 font-medium">Real-time sync</p>
                </div>

                {{-- Mini Card 4 --}}
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl border border-slate-200/80 shadow-xs text-center space-y-3 hover:border-amber-400 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base">Bank Feeds and Balances</h3>
                    <p class="text-xs text-slate-500 font-medium">Always consistent</p>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>
