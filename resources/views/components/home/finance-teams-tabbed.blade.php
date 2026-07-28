{{-- ============================================================
     Finance Teams Interactive Tabbed Section Component
     Reference: Section 10 of Homepage
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-white border-b border-gray-100" x-data="{ activeTab: 1 }">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Built for How Finance Teams Actually Work"
            description="From automated categorization to audit-ready trails, LedgerGenie solves the real challenges facing modern finance operations."
            align="center"
            class="mb-16"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-6xl mx-auto items-start">
            
            {{-- Left Column: Tabs List --}}
            <div class="lg:col-span-4 space-y-2">
                
                <button
                    type="button"
                    @click="activeTab = 1"
                    :class="activeTab === 1 ? 'bg-brand-blue text-white shadow-md' : 'bg-surface text-gray-700 hover:bg-gray-100'"
                    class="w-full text-left px-5 py-3.5 rounded-xl font-semibold text-sm sm:text-base flex items-center justify-between transition-all"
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
                    :class="activeTab === 2 ? 'bg-brand-blue text-white shadow-md' : 'bg-surface text-gray-700 hover:bg-gray-100'"
                    class="w-full text-left px-5 py-3.5 rounded-xl font-semibold text-sm sm:text-base flex items-center justify-between transition-all"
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
                    :class="activeTab === 3 ? 'bg-brand-blue text-white shadow-md' : 'bg-surface text-gray-700 hover:bg-gray-100'"
                    class="w-full text-left px-5 py-3.5 rounded-xl font-semibold text-sm sm:text-base flex items-center justify-between transition-all"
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
                    :class="activeTab === 4 ? 'bg-brand-blue text-white shadow-md' : 'bg-surface text-gray-700 hover:bg-gray-100'"
                    class="w-full text-left px-5 py-3.5 rounded-xl font-semibold text-sm sm:text-base flex items-center justify-between transition-all"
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
                    :class="activeTab === 5 ? 'bg-brand-blue text-white shadow-md' : 'bg-surface text-gray-700 hover:bg-gray-100'"
                    class="w-full text-left px-5 py-3.5 rounded-xl font-semibold text-sm sm:text-base flex items-center justify-between transition-all"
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
                    :class="activeTab === 6 ? 'bg-brand-blue text-white shadow-md' : 'bg-surface text-gray-700 hover:bg-gray-100'"
                    class="w-full text-left px-5 py-3.5 rounded-xl font-semibold text-sm sm:text-base flex items-center justify-between transition-all"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        Scalable Bookkeeping Operations
                    </span>
                    <span x-show="activeTab === 6" class="text-xs">→</span>
                </button>

            </div>

            {{-- Right Column: Tab Details Card --}}
            <div class="lg:col-span-8 bg-white border border-gray-200/90 rounded-3xl p-6 sm:p-8 shadow-lg">
                
                {{-- Tab 1 Content --}}
                <div x-show="activeTab === 1" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-brand-blue flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Automated Expense Categorization</h3>
                            <p class="text-xs font-semibold text-brand-green">Finance teams, Staff accountants, Reviewers</p>
                        </div>
                    </div>

                    {{-- The Challenge Box --}}
                    <div class="bg-slate-50 p-5 rounded-2xl border border-gray-200/80 space-y-1">
                        <p class="text-xs font-bold text-gray-900 uppercase">The Challenge</p>
                        <p class="text-sm text-gray-600">Manual transaction categorization is repetitive, inconsistent, and doesn't scale, leading to delays, rework, and bottlenecks during peak periods.</p>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        LedgerGenie applies a rule-driven engine that evaluates transaction descriptions, vendor names, historical patterns, and user-defined rules to propose category suggestions with clear explanations.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2">Key Capabilities</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Bulk transaction processing for staff accountants</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Approve, adjust, or flag suggestions in structured review workflows</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Consistent categorization across periods and team members</li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-2">Business Outcomes</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Faster categorization with reduced manual effort</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Higher transaction volumes without adding headcount</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Fewer reclassifications at month-end</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 2 Content --}}
                <div x-show="activeTab === 2" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-brand-green flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Vendor Name Standardization</h3>
                            <p class="text-xs font-semibold text-brand-green">Accounting teams, Controllers</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-gray-200/80 space-y-1">
                        <p class="text-xs font-bold text-gray-900 uppercase">The Challenge</p>
                        <p class="text-sm text-gray-600">Inconsistent vendor names (e.g. "Amzn", "Amazon Market", "Amazon.com") create duplicate records and mess up general ledgers.</p>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        Automatically normalizes vendor spellings and formats across all incoming streams into unified master vendor entities.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2">Key Capabilities</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Automated string normalization rules</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Custom vendor alias mapping</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Master vendor catalog sync</li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-2">Business Outcomes</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Clean general ledgers</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Accurate vendor reporting</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Zero duplicate vendor entries</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 3 Content --}}
                <div x-show="activeTab === 3" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Multi-Client Bookkeeping</h3>
                            <p class="text-xs font-semibold text-brand-green">CPA firms, Bookkeeping agencies</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-gray-200/80 space-y-1">
                        <p class="text-xs font-bold text-gray-900 uppercase">The Challenge</p>
                        <p class="text-sm text-gray-600">Switching between client accounts is slow and fragmented, increasing audit risks and context switching costs.</p>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        Manage dozens of client entities from a single unified portal with granular role permissions.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2">Key Capabilities</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Consolidated firm-wide dashboard</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Entity-level rules and controls</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Single sign-on for all client files</li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-2">Business Outcomes</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Improved team productivity</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Standardized firm practices</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Easy onboarding of new clients</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 4 Content --}}
                <div x-show="activeTab === 4" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Month-End Close Acceleration</h3>
                            <p class="text-xs font-semibold text-brand-green">Senior accountants, CFOs</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-gray-200/80 space-y-1">
                        <p class="text-xs font-bold text-gray-900 uppercase">The Challenge</p>
                        <p class="text-sm text-gray-600">Month-end close drags on for weeks due to missing receipts, manual reconciliations, and unresolved exceptions.</p>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        Streamline closed period preparation with continuous daily auto-reconciliation and instant anomaly flags.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2">Key Capabilities</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Continuous daily reconciliation</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Automated exception queue</li>
                                <li class="flex items-center gap-2"><span>⊙</span> One-click closing reports</li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-2">Business Outcomes</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> 40-50% reduction in close time</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Real-time financial clarity</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Stress-free month-end reporting</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 5 Content --}}
                <div x-show="activeTab === 5" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Error Reduction & Audit Readiness</h3>
                            <p class="text-xs font-semibold text-brand-green">Compliance officers, Auditors</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-gray-200/80 space-y-1">
                        <p class="text-xs font-bold text-gray-900 uppercase">The Challenge</p>
                        <p class="text-sm text-gray-600">Lack of audit trails makes compliance checks painful and creates governance risks.</p>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        Full traceability for every AI recommendation, timestamped activity logs, and transparent confidence scoring.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2">Key Capabilities</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Full audit trail for every transaction</li>
                                <li class="flex items-center gap-2"><span>⊙</span> AI confidence score transparency</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Role-based authorization logs</li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-2">Business Outcomes</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Audit-ready financial records</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Enhanced governance & compliance</li>
                                <li class="flex items-center gap-2"><span>⊙</span> High confidence in reporting</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab 6 Content --}}
                <div x-show="activeTab === 6" x-cloak class="space-y-6 animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Scalable Bookkeeping Operations</h3>
                            <p class="text-xs font-semibold text-brand-green">Growing SMBs, Finance leaders</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl border border-gray-200/80 space-y-1">
                        <p class="text-xs font-bold text-gray-900 uppercase">The Challenge</p>
                        <p class="text-sm text-gray-600">Scaling transaction volume requires hiring more staff, driving up overhead costs.</p>
                    </div>

                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        Automate repetitive tasks so your team can handle 5x transaction volume with existing staff.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2">Key Capabilities</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> High-volume batch execution</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Adaptive rule learning</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Multi-entity hierarchy configuration</li>
                            </ul>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-brand-green uppercase tracking-wider mb-2">Business Outcomes</p>
                            <ul class="space-y-2 text-xs sm:text-sm text-gray-700">
                                <li class="flex items-center gap-2"><span>⊙</span> Scalable operations without headcount growth</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Lower cost per transaction</li>
                                <li class="flex items-center gap-2"><span>⊙</span> Higher team efficiency</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>
