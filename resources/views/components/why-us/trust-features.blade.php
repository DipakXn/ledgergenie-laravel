{{-- ============================================================
     Why Accountants Trust Ledger Genie (Trust Features Component)
     Reference: Section 2 of Why Us Page
     ============================================================ --}}
<section id="trust-features" class="py-20 lg:py-28 bg-white border-b border-gray-100/80 relative overflow-hidden">
    
    {{-- Decorative Background Ambient Glows --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-blue/5 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-brand-green/5 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        
        {{-- Section Heading --}}
        <x-ui.section-heading
            title="Why Accountants Trust Ledger Genie"
            description="Built by accounting experts with 27 years of industry experience. AI-driven precision combined with human oversight giving you bookkeeping you can actually trust."
            align="center"
            class="mb-16"
        />

        {{-- 5 Feature Cards Grid (Top row 3, Bottom row 2 centered) --}}
        <div class="space-y-6 lg:space-y-8 mt-12 max-w-6xl mx-auto">
            
            {{-- Top Row: 3 Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                
                {{-- Card 1: AI That Learns Your Practice --}}
                <div class="bg-white p-8 lg:p-9 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-blue/30 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-blue to-indigo-600"></div>
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            {{-- Icon Circle --}}
                            <div class="w-13 h-13 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 text-brand-blue border border-blue-100 flex items-center justify-center shadow-xs group-hover:scale-110 group-hover:from-brand-blue group-hover:to-brand-blue-dark group-hover:text-white group-hover:border-brand-blue transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L5.6 15.1a2 2 0 00-1.78.966l-.105.18a2 2 0 00.17 2.164l.872.969a2 2 0 001.328.618l3.155.225a6 6 0 004.093-.979l.348-.232a6 6 0 014.093-.979l1.642.117a2 2 0 001.9-1.282l.148-.372a2 2 0 00-.14-1.702l-.6-1.002z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a4 4 0 00-4 4v1a4 4 0 008 0V6a4 4 0 00-4-4z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-brand-blue text-[11px] font-semibold tracking-wide border border-blue-100/80">
                                Continuous Learning
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-blue transition-colors">
                            AI That Learns Your Practice
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Your corrections strengthen the model, improving accuracy with each transaction processed.
                        </p>
                    </div>
                </div>

                {{-- Card 2: Total Transparency --}}
                <div class="bg-white p-8 lg:p-9 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-green/40 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-green to-emerald-500"></div>
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            {{-- Icon Circle --}}
                            <div class="w-13 h-13 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 text-brand-green border border-emerald-100 flex items-center justify-center shadow-xs group-hover:scale-110 group-hover:from-brand-green group-hover:to-brand-green-dark group-hover:text-white group-hover:border-brand-green transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-brand-green-dark text-[11px] font-semibold tracking-wide border border-emerald-100/80">
                                Full Audit Trails
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-green-dark transition-colors">
                            Total Transparency
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Clear reasoning for every categorization. Detailed audit trails for every AI action. No guesswork ever.
                        </p>
                    </div>
                </div>

                {{-- Card 3: Faster, Error-Free Reconciliation --}}
                <div class="bg-white p-8 lg:p-9 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-blue/30 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-blue to-indigo-600"></div>
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            {{-- Icon Circle --}}
                            <div class="w-13 h-13 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 text-brand-blue border border-blue-100 flex items-center justify-center shadow-xs group-hover:scale-110 group-hover:from-brand-blue group-hover:to-brand-blue-dark group-hover:text-white group-hover:border-brand-blue transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-brand-blue text-[11px] font-semibold tracking-wide border border-blue-100/80">
                                Automated Matching
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-blue transition-colors">
                            Faster, Error-Free Reconciliation
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            AI identifies mismatches immediately, reducing cleanup time and preventing surprises at month end.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Bottom Row: 2 Centered Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-4xl mx-auto">
                
                {{-- Card 4: Built for Multi-Client Operations --}}
                <div class="bg-white p-8 lg:p-9 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-green/40 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-green to-emerald-500"></div>
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            {{-- Icon Circle --}}
                            <div class="w-13 h-13 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 text-brand-green border border-emerald-100 flex items-center justify-center shadow-xs group-hover:scale-110 group-hover:from-brand-green group-hover:to-brand-green-dark group-hover:text-white group-hover:border-brand-green transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4m-4 0H9m4 0V5" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-brand-green-dark text-[11px] font-semibold tracking-wide border border-emerald-100/80">
                                Multi-Entity Ready
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-green-dark transition-colors">
                            Built for Multi-Client Operations
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            From firms to franchises, manage every client flawlessly with entity-level customization and a unified dashboard.
                        </p>
                    </div>
                </div>

                {{-- Card 5: Real-Time QuickBooks Sync --}}
                <div class="bg-white p-8 lg:p-9 rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-2xl hover:border-brand-blue/30 hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-blue to-indigo-600"></div>
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            {{-- Icon Circle --}}
                            <div class="w-13 h-13 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 text-brand-blue border border-blue-100 flex items-center justify-center shadow-xs group-hover:scale-110 group-hover:from-brand-blue group-hover:to-brand-blue-dark group-hover:text-white group-hover:border-brand-blue transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-brand-blue text-[11px] font-semibold tracking-wide border border-blue-100/80">
                                Bi-Directional Sync
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-blue transition-colors">
                            Real-Time QuickBooks Sync
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Always-current books powered by continuous two-way data syncing—accounts, vendors, transactions, and bank feeds all aligned automatically.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>

