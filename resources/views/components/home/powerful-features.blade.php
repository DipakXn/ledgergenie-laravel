{{-- ============================================================
     Powerful Features Section Component
     Reference: Section 4 of Homepage
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-white border-b border-gray-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Powerful Features Built for Accountants"
            description="Everything you need to modernize your bookkeeping operations"
            align="center"
            class="mb-16"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            {{-- Column 1: Automated Workflow --}}
            <x-ui.card class="flex flex-col h-full bg-slate-50/60 border-slate-100 p-8 hover:border-brand-blue/30">
                <div class="w-12 h-12 rounded-xl bg-brand-blue text-white flex items-center justify-center shadow-md mb-6 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-3">
                    Automated Workflow
                </h3>

                <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                    Streamline your entire bookkeeping process with intelligent automation that saves hours every week.
                </p>

                <ul class="mt-auto space-y-3 pt-6 border-t border-gray-200/80">
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-blue shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Seamless Sync with QuickBooks and other ledgers</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-blue shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Smart Categorization of transactions</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-blue shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Multi-Entity Support</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-blue shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Daily Reconciliation</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-blue shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Instant Financial Reports</span>
                    </li>
                </ul>
            </x-ui.card>

            {{-- Column 2: Real-Time Integration --}}
            <x-ui.card class="flex flex-col h-full bg-emerald-50/40 border-emerald-100/80 p-8 hover:border-brand-green/30">
                <div class="w-12 h-12 rounded-xl bg-brand-green text-white flex items-center justify-center shadow-md mb-6 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-3">
                    Real-Time Integration
                </h3>

                <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                    Two-way integration with QuickBooks keeps your books in perfect sync automatically and in real time.
                </p>

                <ul class="mt-auto space-y-3 pt-6 border-t border-emerald-200/80">
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Chart of Accounts sync</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Vendors and Customers</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Transactions and Payments</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-brand-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Bank Feeds and Balances</span>
                    </li>
                </ul>
            </x-ui.card>

            {{-- Column 3: ML Categorization --}}
            <x-ui.card class="flex flex-col h-full bg-cyan-50/40 border-cyan-100/80 p-8 hover:border-cyan-500/30">
                <div class="w-12 h-12 rounded-xl bg-cyan-600 text-white flex items-center justify-center shadow-md mb-6 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-gray-900 mb-3">
                    ML Categorization
                </h3>

                <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                    Powerful Machine Learning engine that understands transaction behavior and adapts to your business.
                </p>

                <ul class="mt-auto space-y-3 pt-6 border-t border-cyan-200/80">
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Predictive Chart-of-Account Tagging</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Context-Based Classification</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Confidence Scoring</span>
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Rules-Based Customization</span>
                    </li>
                </ul>
            </x-ui.card>

        </div>

    </x-ui.container>
</section>
