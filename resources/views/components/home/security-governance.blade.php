{{-- ============================================================
     Enterprise-Grade Security Section Component
     Reference: Section 12 of Homepage
     ============================================================ --}}
<section class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Enterprise-Grade Security by Design"
            description="Built with security and compliance, it protects customer data and supports governance at every layer"
            align="center"
            class="mb-8 sm:mb-10"
        />

        {{-- 6 Security Pillar Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto mb-12">
            
            {{-- Card 1 --}}
            <div class="bg-slate-50/70 p-8 rounded-3xl border border-slate-200/80 space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-blue-100/80 text-brand-blue flex items-center justify-center font-bold border border-blue-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Encryption</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Data protected in transit with TLS and at rest with industry-standard encryption throughout its lifecycle. Your sensitive information remains secure from end to end.
                </p>
            </div>

            {{-- Card 2 --}}
            <div class="bg-slate-50/70 p-8 rounded-3xl border border-slate-200/80 space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-indigo-100/80 text-indigo-600 flex items-center justify-center font-bold border border-indigo-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Role-Based Access Control</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Users access only the data and functions appropriate to their role, enforced at both application and data layers. Granular permissions ensure operational integrity.
                </p>
            </div>

            {{-- Card 3 --}}
            <div class="bg-slate-50/70 p-8 rounded-3xl border border-slate-200/80 space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-cyan-100/80 text-cyan-600 flex items-center justify-center font-bold border border-cyan-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Audit Logs & Activity Tracking</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    All user actions, configuration changes, and transaction approvals are logged with timestamps and user attribution. Complete visibility for compliance audits.
                </p>
            </div>

            {{-- Card 4 --}}
            <div class="bg-slate-50/70 p-8 rounded-3xl border border-slate-200/80 space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-purple-100/80 text-purple-600 flex items-center justify-center font-bold border border-purple-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 001-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Secure Cloud Architecture</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Cloud-ready architecture supporting secure deployment, tenant data isolation, high availability, and resilience. Built to scale without compromising security.
                </p>
            </div>

            {{-- Card 5 --}}
            <div class="bg-slate-50/70 p-8 rounded-3xl border border-slate-200/80 space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-emerald-100/80 text-brand-green flex items-center justify-center font-bold border border-emerald-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Least Privilege Principle</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Access is granted only to the extent required for a user's role and responsibilities. Customer data is treated as confidential and protected by default.
                </p>
            </div>

            {{-- Card 6 --}}
            <div class="bg-slate-50/70 p-8 rounded-3xl border border-slate-200/80 space-y-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-amber-100/80 text-amber-600 flex items-center justify-center font-bold border border-amber-200/60 group-hover:scale-110 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 text-xl">Compliance Alignment</h3>
                <p class="text-sm text-slate-600 leading-relaxed font-normal">
                    Designed to align with industry best practices commonly associated with SOC 2 and ISO 27001 frameworks. We provide the tools for your compliance journey.
                </p>
            </div>

        </div>

        {{-- Bottom Compliance Notice Box --}}
        <div class="max-w-4xl mx-auto bg-blue-50/90 p-5 sm:p-6 rounded-2xl border border-blue-200/80 flex items-start gap-4 text-xs sm:text-sm text-slate-700 font-medium shadow-2xs">
            <svg class="w-5 h-5 text-brand-blue shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Organizations evaluating the platform for compliance purposes should conduct their own assessment based on specific requirements and contractual obligations. No certification claims are made.</span>
        </div>

    </x-ui.container>
</section>
