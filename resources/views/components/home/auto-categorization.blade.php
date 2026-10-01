{{-- ============================================================
     Smart Auto-Categorization Section Component
     Reference: Section 6 of Homepage
     ============================================================ --}}
<section id="auto-categorization" class="py-14 sm:py-16 lg:py-20 bg-white border-b border-slate-100 scroll-mt-16 lg:scroll-mt-20">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Smart Auto-Categorization Powered by Rule Engine"
            description="A powerful rule-driven categorization engine that understands transaction behavior and continuously adapts to your business. It learns from every correction, verification, and user-defined rule."
            align="center"
            class="mb-8 sm:mb-10"
        />

        {{-- Interactive Visual Preview Table --}}
        <div class="max-w-5xl mx-auto mb-10 lg:mb-12 rounded-3xl bg-white border border-slate-200/90 shadow-xl overflow-hidden">
            <div class="bg-slate-50/80 border-b border-slate-200/80 p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="font-bold text-slate-900 text-base flex items-center gap-2">
                            <span>Transactions (2)</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        </h4>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">All transactions for ABC Corp</p>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto">
                        <div class="relative min-w-0 flex-1 sm:flex-none">
                            <label for="auto-cat-search" class="sr-only">Search by category or description</label>
                            <input id="auto-cat-search" type="text" readonly value="Search by category or description..." class="text-xs border border-slate-200 rounded-xl px-3.5 py-2 w-full sm:w-64 bg-white text-slate-500 shadow-2xs">
                        </div>
                        <label for="auto-cat-status" class="sr-only">Filter transactions by status</label>
                        <select id="auto-cat-status" class="shrink-0 text-xs border border-slate-200 rounded-xl px-3.5 py-2 bg-white text-slate-700 font-medium shadow-2xs">
                            <option>All Statuses</option>
                        </select>
                    </div>
                </div>
            </div>

            @php
                $previewTransactions = [
                    [
                        'date' => '1/5/2026',
                        'amount' => '$245.67',
                        'category' => 'Office Expenses',
                        'description' => 'Office Supplies - Staples',
                        'priority' => 'Medium',
                        'priorityClass' => 'text-amber-600',
                    ],
                    [
                        'date' => '1/4/2026',
                        'amount' => '$1299.00',
                        'category' => 'Software',
                        'description' => 'Monthly Software Subscription',
                        'priority' => 'High',
                        'priorityClass' => 'text-rose-600',
                    ],
                ];
            @endphp

            {{-- Phone layout: each transaction stacks so the category name stays intact --}}
            <div class="lg:hidden divide-y divide-slate-100">
                @foreach ($previewTransactions as $transaction)
                    <div class="p-4 sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs text-slate-500">{{ $transaction['date'] }}</span>
                                    <span class="text-sm font-bold text-slate-900">{{ $transaction['amount'] }}</span>
                                </div>
                                <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $transaction['description'] }}</p>
                            </div>
                            <span class="inline-flex shrink-0 items-center justify-center text-slate-400" role="img" aria-label="View transaction">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center whitespace-nowrap px-3 py-1.5 rounded-lg bg-blue-50 text-brand-blue font-bold text-xs border border-blue-100/80">{{ $transaction['category'] }}</span>
                            <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-bold text-[11px] border border-purple-200/60">Pending</span>
                            <span class="{{ $transaction['priorityClass'] }} font-semibold text-xs">{{ $transaction['priority'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-100/70 border-b border-slate-200/80 text-slate-600 uppercase font-bold text-[11px] tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Date</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Amount</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Category</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Description</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Status</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Priority</th>
                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800 font-medium">
                        @foreach ($previewTransactions as $transaction)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4.5 px-4 sm:px-6 whitespace-nowrap">{{ $transaction['date'] }}</td>
                                <td class="py-4.5 px-4 sm:px-6 whitespace-nowrap font-bold text-slate-900">{{ $transaction['amount'] }}</td>
                                <td class="py-4.5 px-4 sm:px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-3 py-1.5 rounded-lg bg-blue-50 text-brand-blue font-bold text-xs border border-blue-100/80">{{ $transaction['category'] }}</span>
                                </td>
                                <td class="py-4.5 px-4 sm:px-6 whitespace-nowrap text-slate-600">{{ $transaction['description'] }}</td>
                                <td class="py-4.5 px-4 sm:px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-bold text-[11px] border border-purple-200/60">Pending</span>
                                </td>
                                <td class="py-4.5 px-4 sm:px-6 whitespace-nowrap">
                                    <span class="{{ $transaction['priorityClass'] }} font-semibold text-xs">{{ $transaction['priority'] }}</span>
                                </td>
                                <td class="py-4.5 px-4 sm:px-6 text-center">
                                    <span class="inline-flex items-center justify-center text-slate-400" role="img" aria-label="View transaction">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 4 Sub-Feature Grid (2x2) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
            
            {{-- Card 1 --}}
            <div class="bg-surface p-7 rounded-3xl border border-slate-200/80 flex items-start gap-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-lg transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-blue-100/80 text-brand-blue flex items-center justify-center shrink-0 border border-blue-200/60 group-hover:scale-105 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">Predictive Chart-of-Account Tagging</h3>
                    <p class="text-sm text-slate-600 mt-1 font-normal leading-relaxed">For bank and credit transactions using advanced AI models</p>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="bg-surface p-7 rounded-3xl border border-slate-200/80 flex items-start gap-4 hover:border-brand-green/40 hover:bg-white hover:shadow-lg transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-emerald-100/80 text-brand-green flex items-center justify-center shrink-0 border border-emerald-200/60 group-hover:scale-105 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">Context-Based Classification</h3>
                    <p class="text-sm text-slate-600 mt-1 font-normal leading-relaxed">Using vendor, memo, and historical data for accuracy</p>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="bg-surface p-7 rounded-3xl border border-slate-200/80 flex items-start gap-4 hover:border-brand-blue/40 hover:bg-white hover:shadow-lg transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-indigo-100/80 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-200/60 group-hover:scale-105 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">Confidence Scoring</h3>
                    <p class="text-sm text-slate-600 mt-1 font-normal leading-relaxed">For every AI decision with human review options</p>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="bg-surface p-7 rounded-3xl border border-slate-200/80 flex items-start gap-4 hover:border-amber-400 hover:bg-white hover:shadow-lg transition-all duration-300 group">
                <div class="w-13 h-13 rounded-2xl bg-amber-100/80 text-amber-600 flex items-center justify-center shrink-0 border border-amber-200/60 group-hover:scale-105 transition-transform">
                    <svg class="w-6.5 h-6.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">Rules-Based Customization</h3>
                    <p class="text-sm text-slate-600 mt-1 font-normal leading-relaxed">For firm-wide or client-specific practices</p>
                </div>
            </div>

        </div>

    </x-ui.container>
</section>
