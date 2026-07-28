{{-- ============================================================
     Multi-Client Scalability Section Component
     Reference: Section 9 of Homepage
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-surface border-b border-gray-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Built for Scalability & Multi-Client Operations"
            description="Whether you're an accountant managing multiple clients or a business with several branches, Ledger Genie simplifies complexity with its multi-entity architecture."
            align="center"
            class="mb-16"
        />

        {{-- Role Hierarchy Mockup Graphic --}}
        <div class="max-w-4xl mx-auto mb-16 rounded-2xl bg-white border border-gray-200 shadow-xl overflow-hidden p-6 sm:p-8 space-y-6">
            
            {{-- Header tabs --}}
            <div class="space-y-3">
                <p class="text-xs font-semibold text-pink-600 uppercase tracking-wider">Your Role Hierarchy</p>
                <p class="text-xs text-gray-500">You can manage users at the following levels:</p>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <span class="px-3 py-1 rounded-lg bg-pink-500 text-white font-bold text-xs">Partner Admin (You)</span>
                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-xs">Team Lead</span>
                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-xs">Reviewer</span>
                    <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-xs">Client User</span>
                </div>
            </div>

            {{-- Users Table --}}
            <div class="border-t border-gray-100 pt-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 text-base">Users (24)</h4>
                        <p class="text-xs text-gray-500">Manage Client Users, Team Leads, and Reviewers</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50 text-gray-600 font-semibold border-b border-gray-200">
                            <tr>
                                <th class="py-2.5 px-4">User</th>
                                <th class="py-2.5 px-4">Role</th>
                                <th class="py-2.5 px-4">Team Role / Scope</th>
                                <th class="py-2.5 px-4">Status</th>
                                <th class="py-2.5 px-4">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 font-medium">
                            <tr>
                                <td class="py-3 px-4 font-semibold text-gray-900">Client User<br><span class="text-[11px] text-gray-400 font-normal">clientuser@test.com</span></td>
                                <td class="py-3 px-4"><span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">Client User</span></td>
                                <td class="py-3 px-4 text-xs text-gray-500">Company Admin<br><span class="text-[10px] text-gray-400">Company-level</span></td>
                                <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-bold text-[11px]">active</span></td>
                                <td class="py-3 px-4 text-xs text-gray-500">Feb 10, 2026</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-gray-900">John Smith<br><span class="text-[11px] text-gray-400 font-normal">clientuser2@test.com</span></td>
                                <td class="py-3 px-4"><span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">Client User</span></td>
                                <td class="py-3 px-4 text-xs text-gray-500">Company Admin<br><span class="text-[10px] text-gray-400">Company-level</span></td>
                                <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-bold text-[11px]">active</span></td>
                                <td class="py-3 px-4 text-xs text-gray-500">Jan 17, 2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- 3 Feature Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
            
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm text-center space-y-3 hover:border-brand-blue/30 transition-all">
                <div class="w-12 h-12 mx-auto rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Consolidated View</h3>
                <p class="text-sm text-gray-600">Across all client accounts</p>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm text-center space-y-3 hover:border-brand-green/30 transition-all">
                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Per-Entity Customization</h3>
                <p class="text-sm text-gray-600">Of rules and permissions</p>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm text-center space-y-3 hover:border-cyan-500/30 transition-all">
                <div class="w-12 h-12 mx-auto rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 001-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-xl">Unified Dashboard</h3>
                <p class="text-sm text-gray-600">For reconciliation and transaction status</p>
            </div>

        </div>

    </x-ui.container>
</section>
