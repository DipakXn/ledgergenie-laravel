{{-- ============================================================
     Hero Section Component (World-Class Enterprise SaaS Design)
     Reference: Section 1 of Homepage
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50/90 via-indigo-50/20 to-white text-slate-900 pt-12 sm:pt-16 lg:pt-20 pb-16 lg:pb-24 border-b border-slate-100/80">

    {{-- Ambient Decorative Mesh Pattern & Soft Brand Light Glows --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-30 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-gradient-to-tr from-brand-blue/10 via-indigo-200/20 to-brand-green/15 blur-[140px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/4 -right-32 w-[28rem] h-[28rem] bg-brand-green/10 rounded-full blur-[120px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/3 -left-32 w-[28rem] h-[28rem] bg-brand-blue/10 rounded-full blur-[120px] pointer-events-none" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        
        {{-- Centered Single-Column Content Wrapper --}}
        <div class="max-w-4xl mx-auto text-center flex flex-col items-center">

            {{-- 1. Trust Eyebrow Badge --}}
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-sm shadow-indigo-100/40 text-xs sm:text-sm font-semibold text-brand-blue mb-8 hover:border-brand-blue/30 transition-all duration-300">
                <span class="flex h-2.5 w-2.5 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-green opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-brand-green"></span>
                </span>
                <span class="text-slate-700">Trusted by accounting professionals worldwide</span>
                <span class="text-slate-300">|</span>
                <span class="text-brand-blue font-bold flex items-center gap-1.5">
                    AI-Powered Accounting
                    <svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </span>
            </div>

            {{-- 2. Main Heading --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold tracking-tight text-slate-900 leading-[1.10] mb-6">
                Ledger <span class="text-brand-green font-black">Genie</span>
                <span class="block text-gradient-blue mt-2">Intelligent Bookkeeping Automation</span>
            </h1>

            {{-- 3. Short Description --}}
            <p class="text-base sm:text-lg lg:text-xl text-slate-600 leading-relaxed max-w-2xl mx-auto mb-10 font-normal">
                Transforms your accounting workflow with AI-powered automation, intelligent categorization, and seamless integrations. Perfect for accountants, CPA firms, and businesses alike.
            </p>

            {{-- 4. CTA Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full sm:w-auto mb-12">
                <x-ui.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    @click="$dispatch('open-book-demo-modal')"
                    class="w-full sm:w-auto shadow-lg shadow-brand-green/25 hover:shadow-xl hover:shadow-brand-green/35 hover:-translate-y-0.5 transition-all text-base py-4 px-9 font-bold"
                >
                    Book Free Demo →
                </x-ui.button>

                <x-ui.button
                    type="button"
                    variant="outline"
                    size="lg"
                    @click="$dispatch('open-sign-in-modal')"
                    class="w-full sm:w-auto border-brand-blue/80 text-brand-blue hover:bg-brand-blue hover:text-white hover:border-brand-blue hover:-translate-y-0.5 transition-all text-base py-4 px-9 font-bold shadow-xs"
                >
                    Start Your Project →
                </x-ui.button>
            </div>

            {{-- 5. Trust Indicators / Integrations Bar --}}
            <div class="pt-6 pb-4 flex flex-col items-center gap-3.5 w-full border-t border-slate-200/60">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Seamless Two-Way Integration With Financial Ecosystems
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-slate-700 font-semibold text-xs sm:text-sm">
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z"/></svg>
                        <span>QuickBooks Online</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        <span>Xero Accounting</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
                        <span>Bank Direct Feeds</span>
                    </div>
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-slate-200/80 shadow-2xs hover:border-slate-300 transition-all">
                        <svg class="w-4 h-4 text-emerald-700" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                        <span>Excel & CSV Rule Sync</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- 6. Large Centered Product / Dashboard Mockup --}}
        <div class="max-w-5xl lg:max-w-6xl mx-auto relative mt-10 -mb-28 sm:-mb-36 lg:-mb-44 z-20">
            
            {{-- Floating UI Badges for Premium SaaS Aesthetic --}}
            <div class="hidden lg:flex absolute -top-6 -left-8 z-30 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-2xl p-4 items-center gap-3.5 animate-float pointer-events-none">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">99.8% Accuracy</p>
                    <p class="text-[11px] text-slate-500 font-medium">AI Rule Engine Active</p>
                </div>
            </div>

            <div class="hidden lg:flex absolute top-12 -right-8 z-30 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-2xl p-4 items-center gap-3.5 animate-float delay-300 pointer-events-none">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-brand-blue flex items-center justify-center shrink-0 border border-indigo-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">2-Way Live Sync</p>
                    <p class="text-[11px] text-emerald-600 font-semibold">QuickBooks Connected</p>
                </div>
            </div>

            {{-- Backdrop Frame Glow --}}
            <div class="absolute -inset-2 bg-gradient-to-r from-brand-blue/20 via-brand-green/20 to-indigo-500/20 rounded-[2.5rem] blur-xl opacity-60"></div>

            {{-- Main SaaS Window Container --}}
            <div class="relative bg-slate-900 text-white rounded-2xl sm:rounded-3xl border border-slate-700/80 shadow-[0_25px_60px_-15px_rgba(15,23,42,0.35)] overflow-hidden">
                
                {{-- Mac Window Header Bar --}}
                <div class="bg-slate-950/90 border-b border-slate-800 px-5 py-3.5 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 rounded-full bg-rose-500/90"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-500/90"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-500/90"></div>
                        <span class="ml-3 text-xs font-semibold text-slate-400 hidden sm:inline-block">app.ledgergenie.ai/dashboard</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Live Engine Active
                        </span>
                    </div>
                </div>

                {{-- Dashboard Body Content --}}
                <div class="p-5 sm:p-7 lg:p-8 space-y-6">

                    {{-- Top KPI Cards Row --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4">
                        <div class="bg-slate-800/80 border border-slate-700/70 rounded-xl p-4 transition-all hover:border-slate-600">
                            <div class="text-xs font-medium text-slate-400 mb-1">Processed Entries</div>
                            <div class="text-xl sm:text-2xl font-bold text-white">14,892</div>
                            <div class="text-[11px] text-emerald-400 font-semibold mt-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7 7 7"/></svg>
                                +18.4% this month
                            </div>
                        </div>

                        <div class="bg-slate-800/80 border border-slate-700/70 rounded-xl p-4 transition-all hover:border-slate-600">
                            <div class="text-xs font-medium text-slate-400 mb-1">AI Categorization</div>
                            <div class="text-xl sm:text-2xl font-bold text-emerald-400">99.8%</div>
                            <div class="text-[11px] text-slate-400 mt-1">High Confidence Rate</div>
                        </div>

                        <div class="bg-slate-800/80 border border-slate-700/70 rounded-xl p-4 transition-all hover:border-slate-600">
                            <div class="text-xs font-medium text-slate-400 mb-1">Time Saved</div>
                            <div class="text-xl sm:text-2xl font-bold text-white">128 hrs</div>
                            <div class="text-[11px] text-indigo-300 mt-1">Per Accounting Team</div>
                        </div>

                        <div class="bg-slate-800/80 border border-slate-700/70 rounded-xl p-4 transition-all hover:border-slate-600">
                            <div class="text-xs font-medium text-slate-400 mb-1">QuickBooks Status</div>
                            <div class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                                Synced
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <div class="text-[11px] text-slate-400 mt-1">Last run 2 mins ago</div>
                        </div>
                    </div>

                    {{-- Main Workspace Split Grid --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6">
                        
                        {{-- Left Column: Real-time Transaction Processing Table (8 cols) --}}
                        <div class="lg:col-span-8 bg-slate-800/60 border border-slate-700/60 rounded-xl p-4 sm:p-5 space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-700/60 pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                                        <svg class="w-4 h-4 text-brand-green" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                        Live AI Categorization Stream
                                    </h3>
                                    <p class="text-[11px] text-slate-400">Real-time automated transaction mapping & rule matching</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-md bg-indigo-500/20 text-indigo-300 text-[11px] font-semibold">Automated</span>
                            </div>

                            {{-- Transaction Rows --}}
                            <div class="space-y-2.5 text-xs">
                                {{-- Row 1 --}}
                                <div class="bg-slate-900/80 border border-slate-700/50 rounded-lg p-3 flex items-center justify-between gap-3 hover:border-slate-600 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 font-bold">
                                            AWS
                                        </div>
                                        <div class="truncate">
                                            <p class="font-semibold text-white truncate">Amazon Web Services Inc</p>
                                            <p class="text-[10px] text-slate-400">Rule #104 Applied • Cloud Hosting</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-medium">99.9% Confidence</span>
                                        <span class="font-bold text-white">$1,420.00</span>
                                        <span class="px-2 py-1 rounded bg-brand-green/20 text-brand-green font-semibold text-[10px]">Posted</span>
                                    </div>
                                </div>

                                {{-- Row 2 --}}
                                <div class="bg-slate-900/80 border border-slate-700/50 rounded-lg p-3 flex items-center justify-between gap-3 hover:border-slate-600 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 font-bold">
                                            SF
                                        </div>
                                        <div class="truncate">
                                            <p class="font-semibold text-white truncate">Salesforce.com Subscription</p>
                                            <p class="text-[10px] text-slate-400">Vendor Rule • Software & SaaS</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-medium">99.7% Confidence</span>
                                        <span class="font-bold text-white">$3,850.50</span>
                                        <span class="px-2 py-1 rounded bg-brand-green/20 text-brand-green font-semibold text-[10px]">Posted</span>
                                    </div>
                                </div>

                                {{-- Row 3 --}}
                                <div class="bg-slate-900/80 border border-slate-700/50 rounded-lg p-3 flex items-center justify-between gap-3 hover:border-slate-600 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-purple-500/10 text-purple-400 flex items-center justify-center shrink-0 font-bold">
                                            UB
                                        </div>
                                        <div class="truncate">
                                            <p class="font-semibold text-white truncate">Uber Technologies Ride</p>
                                            <p class="text-[10px] text-slate-400">Pattern Match • Travel & Meals</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-medium">99.5% Confidence</span>
                                        <span class="font-bold text-white">$42.80</span>
                                        <span class="px-2 py-1 rounded bg-brand-green/20 text-brand-green font-semibold text-[10px]">Posted</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Right Column: Rule Engine Insights & Trends (4 cols) --}}
                        <div class="lg:col-span-4 bg-slate-800/60 border border-slate-700/60 rounded-xl p-4 sm:p-5 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between border-b border-slate-700/60 pb-3 mb-3">
                                    <h4 class="text-xs font-bold text-slate-200 uppercase tracking-wider">Bot Automation Trend</h4>
                                    <span class="text-[10px] text-emerald-400 font-mono">100% Audit Ready</span>
                                </div>

                                {{-- Animated Height Bar Chart --}}
                                <div class="h-28 flex items-end justify-between gap-2 pt-2 px-1">
                                    <div class="w-full bg-slate-700 hover:bg-brand-green transition-all rounded-t h-[45%]" title="Mon: 1,200"></div>
                                    <div class="w-full bg-slate-700 hover:bg-brand-green transition-all rounded-t h-[65%]" title="Tue: 1,850"></div>
                                    <div class="w-full bg-slate-700 hover:bg-brand-green transition-all rounded-t h-[75%]" title="Wed: 2,100"></div>
                                    <div class="w-full bg-slate-700 hover:bg-brand-green transition-all rounded-t h-[60%]" title="Thu: 1,600"></div>
                                    <div class="w-full bg-brand-green transition-all rounded-t h-[95%]" title="Fri: 3,420 (Peak)"></div>
                                </div>
                            </div>

                            {{-- Active Rule Badge --}}
                            <div class="bg-slate-900/90 rounded-lg p-3 border border-slate-700/70 text-xs space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-400">Active Rule Engine</span>
                                    <span class="text-emerald-400 font-semibold">Running</span>
                                </div>
                                <p class="text-white font-medium text-xs">Standardizing 48 vendor aliases</p>
                                <p class="text-[10px] text-slate-400">Zero manual intervention required</p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </x-ui.container>

</section>
