{{-- ============================================================
     Finance Teams Interactive Tabbed Section Component
     Reference: Section 10 of Homepage
     ============================================================ --}}
<section class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100" x-data="{ activeTab: 1 }">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Built for How Finance Teams Actually Work"
            description="From automated categorization to audit-ready trails, LedgerGenie solves the real challenges facing modern finance operations."
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-6xl mx-auto items-start">
            
            {{-- Left Column: Tabs List --}}
            <div class="lg:col-span-4 space-y-2.5">
                
                <button
                    type="button"
                    @click="activeTab = 1"
                    :class="activeTab === 1 ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20' : 'bg-surface text-slate-700 hover:bg-slate-100/80 border border-slate-200/70'"
                    class="w-full text-left px-5 py-4 rounded-2xl font-bold text-sm sm:text-base flex items-center justify-between transition-all duration-200 cursor-pointer"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Automated Expense Categorization
                    </span>
                    <span x-show="activeTab === 1" class="text-xs">→</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 2"
                    :class="activeTab === 2 ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20' : 'bg-surface text-slate-700 hover:bg-slate-100/80 border border-slate-200/70'"
                    class="w-full text-left px-5 py-4 rounded-2xl font-bold text-sm sm:text-base flex items-center justify-between transition-all duration-200 cursor-pointer"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Vendor Name Standardization
                    </span>
                    <span x-show="activeTab === 2" class="text-xs">→</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 3"
                    :class="activeTab === 3 ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20' : 'bg-surface text-slate-700 hover:bg-slate-100/80 border border-slate-200/70'"
                    class="w-full text-left px-5 py-4 rounded-2xl font-bold text-sm sm:text-base flex items-center justify-between transition-all duration-200 cursor-pointer"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Multi-Client Bookkeeping
                    </span>
                    <span x-show="activeTab === 3" class="text-xs">→</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 4"
                    :class="activeTab === 4 ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20' : 'bg-surface text-slate-700 hover:bg-slate-100/80 border border-slate-200/70'"
                    class="w-full text-left px-5 py-4 rounded-2xl font-bold text-sm sm:text-base flex items-center justify-between transition-all duration-200 cursor-pointer"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Month-End Close Acceleration
                    </span>
                    <span x-show="activeTab === 4" class="text-xs">→</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 5"
                    :class="activeTab === 5 ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20' : 'bg-surface text-slate-700 hover:bg-slate-100/80 border border-slate-200/70'"
                    class="w-full text-left px-5 py-4 rounded-2xl font-bold text-sm sm:text-base flex items-center justify-between transition-all duration-200 cursor-pointer"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Error Reduction & Audit Readiness
                    </span>
                    <span x-show="activeTab === 5" class="text-xs">→</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 6"
                    :class="activeTab === 6 ? 'bg-brand-blue text-white shadow-lg shadow-brand-blue/20' : 'bg-surface text-slate-700 hover:bg-slate-100/80 border border-slate-200/70'"
                    class="w-full text-left px-5 py-4 rounded-2xl font-bold text-sm sm:text-base flex items-center justify-between transition-all duration-200 cursor-pointer"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        Scalable Bookkeeping Operations
                    </span>
                    <span x-show="activeTab === 6" class="text-xs">→</span>
                </button>

            </div>

            {{-- Right Column: Tab Details Card --}}
            <div class="lg:col-span-8 bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-8 shadow-xl">
                
                {{-- Tab 1 Content --}}
                <div x-show="activeTab === 1" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 text-brand-blue flex items-center justify-center font-bold border border-blue-200/60 shadow-2xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Automated Expense Categorization</h3>
                            <p class="text-xs font-bold text-brand-green mt-0.5">Finance teams, Staff accountants, Reviewers</p>
                        </div>
                    </div>

                    {{-- The Challenge Box --}}
                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-1">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">The Challenge</p>
                        <p class="text-sm text-slate-600 font-normal">Manual transaction categorization is repetitive, inconsistent, and doesn't scale, leading to delays, rework, and bottlenecks during peak periods.</p>
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-normal">
                        LedgerGenie applies a rule-driven engine that evaluates transaction descriptions, vendor names, historical patterns, and user-defined rules to propose category suggestions with clear explanations.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-3">Key Capabilities</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Bulk transaction processing for staff accountants</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Approve, adjust, or flag suggestions in review workflows</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Consistent categorization across periods and members</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-3">Business Outcomes</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Faster categorization with reduced manual effort</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Higher transaction volumes without adding headcount</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Fewer reclassifications at month-end</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 2 Content --}}
                <div x-show="activeTab === 2" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-brand-green flex items-center justify-center font-bold border border-emerald-200/60 shadow-2xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Vendor Name Standardization</h3>
                            <p class="text-xs font-bold text-brand-green mt-0.5">Accounting teams, Controllers</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-1">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">The Challenge</p>
                        <p class="text-sm text-slate-600 font-normal">Inconsistent vendor names (e.g. "Amzn", "Amazon Market", "Amazon.com") create duplicate records and mess up general ledgers.</p>
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-normal">
                        Automatically normalizes vendor spellings and formats across all incoming streams into unified master vendor entities.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-3">Key Capabilities</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Automated string normalization rules</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Custom vendor alias mapping</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Master vendor catalog sync</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-3">Business Outcomes</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Clean general ledgers</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Accurate vendor reporting</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Zero duplicate vendor entries</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 3 Content --}}
                <div x-show="activeTab === 3" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold border border-indigo-200/60 shadow-2xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Multi-Client Bookkeeping</h3>
                            <p class="text-xs font-bold text-brand-green mt-0.5">CPA firms, Bookkeeping agencies</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-1">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">The Challenge</p>
                        <p class="text-sm text-slate-600 font-normal">Switching between client accounts is slow and fragmented, increasing audit risks and context switching costs.</p>
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-normal">
                        Manage dozens of client entities from a single unified portal with granular role permissions.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-3">Key Capabilities</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Consolidated firm-wide dashboard</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Entity-level rules and controls</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Single sign-on for all client files</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-3">Business Outcomes</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Improved team productivity</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Standardized firm practices</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Easy onboarding of new clients</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 4 Content --}}
                <div x-show="activeTab === 4" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold border border-amber-200/60 shadow-2xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Month-End Close Acceleration</h3>
                            <p class="text-xs font-bold text-brand-green mt-0.5">Senior accountants, CFOs</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-1">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">The Challenge</p>
                        <p class="text-sm text-slate-600 font-normal">Month-end close drags on for weeks due to missing receipts, manual reconciliations, and unresolved exceptions.</p>
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-normal">
                        Streamline closed period preparation with continuous daily auto-reconciliation and instant anomaly flags.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-3">Key Capabilities</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Continuous daily reconciliation</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Automated exception queue</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>One-click closing reports</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-3">Business Outcomes</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>40-50% reduction in close time</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Real-time financial clarity</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Stress-free month-end reporting</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 5 Content --}}
                <div x-show="activeTab === 5" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold border border-purple-200/60 shadow-2xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Error Reduction & Audit Readiness</h3>
                            <p class="text-xs font-bold text-brand-green mt-0.5">Compliance officers, Auditors</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-1">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">The Challenge</p>
                        <p class="text-sm text-slate-600 font-normal">Lack of audit trails makes compliance checks painful and creates governance risks.</p>
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-normal">
                        Full traceability for every AI recommendation, timestamped activity logs, and transparent confidence scoring.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-3">Key Capabilities</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Full audit trail for every transaction</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>AI confidence score transparency</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Role-based authorization logs</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-3">Business Outcomes</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Audit-ready financial records</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Enhanced governance & compliance</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>High confidence in reporting</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 6 Content --}}
                <div x-show="activeTab === 6" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold border border-cyan-200/60 shadow-2xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Scalable Bookkeeping Operations</h3>
                            <p class="text-xs font-bold text-brand-green mt-0.5">Growing SMBs, Finance leaders</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-1">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">The Challenge</p>
                        <p class="text-sm text-slate-600 font-normal">Scaling transaction volume requires hiring more staff, driving up overhead costs.</p>
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-normal">
                        Automate repetitive tasks so your team can handle 5x transaction volume with existing staff.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-3">Key Capabilities</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>High-volume batch execution</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Adaptive rule learning</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Multi-entity hierarchy configuration</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-3">Business Outcomes</p>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Scalable operations without headcount growth</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Lower cost per transaction</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <div class="w-4 h-4 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 text-[10px]">✓</div>
                                    <span>Higher team efficiency</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>
