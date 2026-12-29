<x-filament-panels::page>
    @php
        $latest = $this->latest;
        $checks = $latest?->checks ?? [];
        $overall = $latest?->overall_status?->value ?? null;
        $checkedAt = $latest?->checked_at;
        $isHealthy = $overall === 'healthy';
        $isWarning = $overall === 'warning';
        $isUnhealthy = $overall === 'unhealthy';

        $overallBadgeClass = match ($overall) {
            'healthy' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300',
            'warning' => 'bg-amber-100 text-amber-900 dark:bg-amber-500/10 dark:text-amber-200',
            'unhealthy' => 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-300',
            default => 'bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-300',
        };

        $statusBadge = function (?string $status): string {
            return match ($status) {
                'healthy' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300',
                'warning' => 'bg-amber-100 text-amber-900 dark:bg-amber-500/10 dark:text-amber-200',
                'unhealthy' => 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-300',
                'skipped' => 'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300',
                default => 'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300',
            };
        };

        $statusLabel = fn (?string $status) => ucfirst($status ?? 'Unknown');
    @endphp

    <div class="space-y-6">
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-gray-950 dark:text-white">Latest snapshot</h2>
                    @if ($latest === null)
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            No health checks have been recorded yet. Use <strong>Run check</strong> or wait for the scheduled task.
                        </p>
                    @else
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span @class([
                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                $overallBadgeClass,
                            ])>
                                {{ $latest->overall_status->label() }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                Last checked {{ $checkedAt?->timezone(config('app.timezone'))->format('M j, Y g:i:s A') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            @if ($checks !== [])
                <div class="lg-website-health-checks mt-6">
                    @foreach ($checks as $check)
                        @php
                            $checkStatus = $check['status'] ?? null;
                            $linkUrl = $this->linkForPage($check['link_page'] ?? null);
                        @endphp
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold text-gray-950 dark:text-white">{{ $check['label'] ?? 'Check' }}</p>
                                <span @class([
                                    'inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-xs font-semibold',
                                    $statusBadge($checkStatus),
                                ])>
                                    {{ $statusLabel($checkStatus) }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $check['message'] ?? '' }}</p>
                            @if (! empty($check['response_time_ms']))
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Response time {{ $check['response_time_ms'] }} ms
                                </p>
                            @endif
                            @if ($linkUrl && ! empty($check['link_label']))
                                <p class="mt-2">
                                    <a href="{{ $linkUrl }}" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
                                        {{ $check['link_label'] }}
                                    </a>
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-950 dark:text-white">History: Previous checks</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-sm">
                    <thead class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="pb-2 pr-4">Checked</th>
                            <th class="pb-2 pr-4">Trigger</th>
                            <th class="pb-2 pr-4">Overall</th>
                            <th class="pb-2">Warnings and failures</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($this->history as $row)
                            <tr wire:key="health-history-{{ $row->id }}">
                                <td class="py-3 pr-4 align-top text-gray-800 dark:text-gray-200">
                                    {{ $row->checked_at->timezone(config('app.timezone'))->format('M j, Y g:i:s A') }}
                                </td>
                                <td class="py-3 pr-4 align-top">{{ $row->trigger->label() }}</td>
                                <td class="py-3 pr-4 align-top">
                                    @php
                                        $rowStatus = $row->overall_status->value;
                                    @endphp
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold',
                                        $statusBadge($rowStatus),
                                    ])>
                                        {{ $row->overall_status->label() }}
                                    </span>
                                </td>
                                <td class="py-3 align-top text-xs text-gray-600 dark:text-gray-300">
                                    {{ $row->summary ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-gray-500 dark:text-gray-400">No history yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $this->history->links() }}
            </div>
        </section>
    </div>
</x-filament-panels::page>