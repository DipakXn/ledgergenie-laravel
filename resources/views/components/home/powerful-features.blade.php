{{-- ============================================================
     Powerful Features Section Component
     Reference: Section 4 of Homepage
     ============================================================ --}}
<section id="powerful-features" class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100 scroll-mt-16 lg:scroll-mt-20">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Powerful Features Built for Accountants"
            description="Everything you need to modernize your bookkeeping operations"
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            {{-- Column 1: Automated Workflow --}}
            <div class="flex flex-col h-full bg-slate-50/70 rounded-3xl border border-slate-200/80 p-8 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-brand-blue"></div>
                
                <div class="w-14 h-14 rounded-2xl bg-blue-100/80 text-brand-blue flex items-center justify-center shadow-xs mb-6 shrink-0 border border-blue-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-slate-900 mb-3">
                    Automated Workflow
                </h3>

                <p class="text-sm text-slate-600 mb-8 leading-relaxed font-normal">
                    Streamline your entire bookkeeping process with intelligent automation that saves hours every week.
                </p>

                <ul class="mt-auto space-y-3.5 pt-6 border-t border-slate-200/80">
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Seamless Sync with QuickBooks and other ledgers</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Smart Categorization of transactions</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Multi-Entity Support</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Daily Reconciliation</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Instant Financial Reports</span>
                    </li>
                </ul>
            </div>

            {{-- Column 2: Real-Time Integration --}}
            <div class="flex flex-col h-full bg-slate-50/70 rounded-3xl border border-slate-200/80 p-8 hover:border-brand-green/40 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-brand-green"></div>
                
                <div class="w-14 h-14 rounded-2xl bg-emerald-100/80 text-brand-green flex items-center justify-center shadow-xs mb-6 shrink-0 border border-emerald-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-slate-900 mb-3">
                    Real-Time Integration
                </h3>

                <p class="text-sm text-slate-600 mb-8 leading-relaxed font-normal">
                    Two-way integration with QuickBooks keeps your books in perfect sync automatically and in real time.
                </p>

                <ul class="mt-auto space-y-3.5 pt-6 border-t border-slate-200/80">
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Chart of Accounts sync</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Vendors and Customers</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Transactions and Payments</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Bank Feeds and Balances</span>
                    </li>
                </ul>
            </div>

            {{-- Column 3: ML Categorization --}}
            <div class="flex flex-col h-full bg-slate-50/70 rounded-3xl border border-slate-200/80 p-8 hover:border-cyan-500/40 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-cyan-600"></div>
                
                <div class="w-14 h-14 rounded-2xl bg-cyan-100/80 text-cyan-600 flex items-center justify-center shadow-xs mb-6 shrink-0 border border-cyan-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-slate-900 mb-3">
                    ML Categorization
                </h3>

                <p class="text-sm text-slate-600 mb-8 leading-relaxed font-normal">
                    Powerful Machine Learning engine that understands transaction behavior and adapts to your business.
                </p>

                <ul class="mt-auto space-y-3.5 pt-6 border-t border-slate-200/80">
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Predictive Chart-of-Account Tagging</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Context-Based Classification</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Confidence Scoring</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <div class="w-5 h-5 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Rules-Based Customization</span>
                    </li>
                </ul>
            </div>

        </div>

    </x-ui.container>
</section>
