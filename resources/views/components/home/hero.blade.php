{{-- ============================================================
     Hero Section Component
     Reference: Section 1 of Homepage
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-indigo-950 to-brand-blue-dark text-white pt-12 pb-20 lg:pt-16 lg:pb-32">

    {{-- Grid Background & Glow Effects --}}
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-brand-blue/30 rounded-full blur-[120px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/3 right-10 w-96 h-96 bg-brand-green/20 rounded-full blur-[100px] pointer-events-none" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            {{-- Left Column: Copy & CTAs --}}
            <div class="lg:col-span-6 text-center lg:text-left space-y-6">

                {{-- Trust Eyebrow Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs sm:text-sm font-medium text-emerald-300 shadow-inner">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2A11.954 11.954 0 0110 1.944zm4.707 7.293a1 1 0 00-1.414-1.414L9 12.086 6.707 9.793a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l6-6z" clip-rule="evenodd"/>
                    </svg>
                    <span>Trusted by accounting professionals worldwide</span>
                </div>

                {{-- Heading H1 --}}
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.15]">
                    Ledger <span class="text-brand-green font-black">Genie</span> <br class="hidden sm:block">
                    <span class="bg-gradient-to-r from-blue-200 via-indigo-200 to-emerald-300 bg-clip-text text-transparent">Intelligent Bookkeeping</span> Automation
                </h1>

                {{-- Subtitle --}}
                <p class="text-base sm:text-lg text-indigo-100/90 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Transforms your accounting workflow with AI-powered automation, intelligent categorization, and seamless integrations. Perfect for accountants, CPA firms, and businesses alike.
                </p>

                {{-- Action Buttons --}}
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <x-ui.button
                        type="button"
                        variant="secondary"
                        size="lg"
                        @click="$dispatch('open-book-demo-modal')"
                        class="w-full sm:w-auto shadow-lg shadow-brand-green/30 hover:scale-105"
                    >
                        Book Free Demo →
                    </x-ui.button>

                    <x-ui.button
                        type="button"
                        variant="outline"
                        size="lg"
                        @click="$dispatch('open-sign-in-modal')"
                        class="w-full sm:w-auto border-white/40 text-white hover:bg-white/10 hover:text-white"
                    >
                        Start Your Project →
                    </x-ui.button>
                </div>

            </div>

            {{-- Right Column: Interactive UI Dashboard Graphic --}}
            <div class="lg:col-span-6 relative">
                <div class="relative mx-auto max-w-lg lg:max-w-none">
                    
                    {{-- Decorative Backdrop Frame --}}
                    <div class="absolute -inset-1.5 bg-gradient-to-r from-brand-blue-light via-brand-green to-indigo-500 rounded-3xl blur opacity-30 animate-pulse-slow"></div>

                    {{-- Main Mockup Container --}}
                    <div class="relative bg-slate-900/90 backdrop-blur-xl border border-white/20 rounded-2xl p-5 sm:p-6 shadow-2xl space-y-4">
                        
                        {{-- Top Window Bar --}}
                        <div class="flex items-center justify-between border-b border-white/10 pb-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                <span class="ml-2 text-xs font-semibold text-slate-400">AI Accounting Dashboard</span>
                            </div>
                            <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono">Live Sync</span>
                        </div>

                        {{-- KPI Cards Row --}}
                        <div class="grid grid-cols-2 gap-3">
                            {{-- Accuracy Badge Card --}}
                            <div class="bg-slate-800/80 rounded-xl p-3.5 border border-white/10 flex items-center space-x-3">
                                <div class="p-2.5 rounded-lg bg-emerald-500/20 text-emerald-400 font-bold text-lg">
                                    99.8%
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-300">Automation Accuracy</p>
                                    <p class="text-[10px] text-emerald-400 font-medium">Within 90 Days</p>
                                </div>
                            </div>

                            {{-- Total Reviewers --}}
                            <div class="bg-slate-800/80 rounded-xl p-3.5 border border-white/10 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-slate-300">Total Reviewers</p>
                                    <p class="text-xl font-bold text-white mt-0.5">8</p>
                                </div>
                                <span class="text-xs text-indigo-400 underline cursor-pointer hover:text-indigo-300">View details →</span>
                            </div>
                        </div>

                        {{-- Main Graphic Area / Charts Preview --}}
                        <div class="bg-slate-800/60 rounded-xl p-4 border border-white/10 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-slate-300 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-brand-green" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    Monthly Bot Posting Trends
                                </span>
                                <span class="text-[10px] text-slate-400">Current Month</span>
                            </div>

                            {{-- Simulated Trend Bars --}}
                            <div class="h-24 flex items-end justify-between gap-2 pt-4 px-2">
                                <div class="w-full bg-indigo-500/30 hover:bg-brand-green transition-all rounded-t h-[40%]" title="Week 1"></div>
                                <div class="w-full bg-indigo-500/40 hover:bg-brand-green transition-all rounded-t h-[65%]" title="Week 2"></div>
                                <div class="w-full bg-indigo-500/50 hover:bg-brand-green transition-all rounded-t h-[80%]" title="Week 3"></div>
                                <div class="w-full bg-brand-green hover:bg-emerald-400 transition-all rounded-t h-[95%]" title="Week 4"></div>
                            </div>
                        </div>

                        {{-- Footer Quick Stats --}}
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="bg-slate-800/80 p-2.5 rounded-lg border border-white/10 flex items-center justify-between">
                                <span class="text-slate-400">Total Team Leads</span>
                                <span class="font-bold text-white">3</span>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-lg border border-white/10 flex items-center justify-between">
                                <span class="text-slate-400">AI Insights</span>
                                <span class="font-bold text-emerald-400">Active</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </x-ui.container>
</section>
