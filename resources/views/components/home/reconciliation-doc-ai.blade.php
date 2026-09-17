{{-- ============================================================
     Intelligent Reconciliation & Document AI Section Component
     Reference: Section 8 of Homepage
     ============================================================ --}}
<section id="reconciliation-doc-ai" class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100 scroll-mt-16 lg:scroll-mt-20">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Intelligent Reconciliation & Document AI"
            description="Your books are not only fast but flawless"
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
            
            {{-- Card 1: Intelligent Reconciliation --}}
            <div class="bg-gradient-to-b from-emerald-50/80 via-slate-50 to-white rounded-3xl p-8 sm:p-10 border border-emerald-200/80 shadow-md flex flex-col justify-between space-y-6 hover:shadow-xl transition-all duration-300 group">
                
                <div class="space-y-6">
                    <div class="flex items-center gap-3.5">
                        <div class="w-13 h-13 rounded-2xl bg-brand-green text-white flex items-center justify-center shadow-md shrink-0 group-hover:scale-105 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">
                            Intelligent Reconciliation
                        </h3>
                    </div>

                    <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-normal">
                        Automatically matches transactions across accounts, identifies discrepancies, and validates revenue and expenses in real time.
                    </p>

                    <ul class="space-y-3.5 pt-2">
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Auto-matching across multiple accounts</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Detection of missing receipts or out-of-balance entries</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Real-time revenue recognition and expense validation</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Exception reporting with suggested corrections</span>
                        </li>
                    </ul>
                </div>

                {{-- Impact Box --}}
                <div class="bg-white p-5 rounded-2xl border border-emerald-200/90 shadow-2xs space-y-1">
                    <p class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Impact</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900">Close books 40% faster and eliminate mismatches</p>
                </div>

            </div>

            {{-- Card 2: OCR-Enabled Document Processing --}}
            <div class="bg-gradient-to-b from-indigo-50/80 via-slate-50 to-white rounded-3xl p-8 sm:p-10 border border-indigo-200/80 shadow-md flex flex-col justify-between space-y-6 hover:shadow-xl transition-all duration-300 group">
                
                <div class="space-y-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-13 h-13 rounded-2xl bg-brand-blue text-white flex items-center justify-center shadow-md shrink-0 group-hover:scale-105 transition-transform">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">
                                OCR-Enabled Document Processing
                            </h3>
                        </div>
                    </div>

                    <div class="inline-flex items-center px-3.5 py-1 rounded-full bg-brand-blue text-white text-xs font-bold uppercase tracking-wider shadow-2xs">
                        Coming Soon
                    </div>

                    <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-normal">
                        AI-powered OCR engine reads and processes invoices, bills and receipts; no manual entry required.
                    </p>

                    <ul class="space-y-3.5 pt-2">
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Scans inbox, uploads, or mobile-captured receipts</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Extracts structured data: amounts, vendors, dates, tax fields</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Automatically links documents to relevant transactions</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-slate-800 font-medium">
                            <div class="w-5 h-5 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>Flags incomplete or suspicious entries for review</span>
                        </li>
                    </ul>
                </div>

                {{-- Result Box --}}
                <div class="bg-white p-5 rounded-2xl border border-indigo-200/90 shadow-2xs space-y-1">
                    <p class="text-[11px] font-bold text-brand-blue uppercase tracking-wider">Result</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900">Reduce manual entry by 75% with accuracy guaranteed</p>
                </div>

            </div>

        </div>

    </x-ui.container>
</section>
