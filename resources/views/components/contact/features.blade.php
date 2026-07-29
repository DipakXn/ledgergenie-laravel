{{-- ============================================================
     Contact Features / Assistance Promises Grid Component
     Reference: Enterprise Support Highlights
     ============================================================ --}}
<section class="py-16 sm:py-20 bg-surface-2/30 border-b border-slate-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Why Connect With Ledger Genie?"
            subtitle="Enterprise Support SLA & Security"
            description="Our team of dedicated bookkeeping experts and engineers are here to support your firm's growth."
            align="center"
            class="mb-12 sm:mb-16"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 max-w-6xl mx-auto">
            
            {{-- Card 1: Dedicated CPA Support --}}
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-md shadow-slate-900/5 hover:shadow-xl hover:border-brand-blue/30 transition-all duration-300 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-blue/10 to-indigo-50 text-brand-blue flex items-center justify-center border border-brand-blue/15 shadow-2xs group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">
                        Dedicated CPA Support
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed font-normal">
                        Direct guidance from experienced accounting professionals who understand complex financial workflows and QuickBooks integrations.
                    </p>
                </div>
                <div class="pt-6 mt-6 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-brand-blue">
                    <span>Expert Onboarding Guidance</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </div>

            {{-- Card 2: Rapid Turnaround SLA --}}
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-md shadow-slate-900/5 hover:shadow-xl hover:border-brand-green/30 transition-all duration-300 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 text-brand-green flex items-center justify-center border border-emerald-100 shadow-2xs group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">
                        Guaranteed SLA Response
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed font-normal">
                        Every inquiry receives an initial response within 24 business hours, backed by priority ticket routing for active firm accounts.
                    </p>
                </div>
                <div class="pt-6 mt-6 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-brand-green">
                    <span>Fast Ticket Resolution</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </div>

            {{-- Card 3: Bank-Grade Security --}}
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-md shadow-slate-900/5 hover:shadow-xl hover:border-brand-blue/30 transition-all duration-300 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-50 text-brand-blue flex items-center justify-center border border-indigo-100 shadow-2xs group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">
                        Bank-Grade Protection
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed font-normal">
                        256-bit TLS encryption, SOC-2 readiness, and strict confidentiality protocols safeguard all your financial queries and messages.
                    </p>
                </div>
                <div class="pt-6 mt-6 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-brand-blue">
                    <span>100% Secure & Private</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </div>

        </div>

    </x-ui.container>
</section>
