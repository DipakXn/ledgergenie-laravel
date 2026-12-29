<x-filament-panels::page>
    @php
        $snapshot = $this->snapshot ?? [];
        $health = $snapshot['health'] ?? [];
        $totals = $snapshot['totals'] ?? [];
        $config = $snapshot['config'] ?? [];
        $queues = $snapshot['queues'] ?? [];
        $failedRecent = $snapshot['failed_recent'] ?? [];
        $refreshedAt = \Illuminate\Support\Carbon::parse($snapshot['refreshed_at'] ?? now());
        $isHealthy = (bool) ($health['is_healthy'] ?? true);
        $driverSupported = (bool) ($snapshot['driver_supported'] ?? false);
    @endphp

    <div class="space-y-6">
        {{-- Health --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span @class([
                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold',
                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300' => $isHealthy,
                            'bg-amber-100 text-amber-900 dark:bg-amber-500/10 dark:text-amber-200' => ! $isHealthy,
                        ])>
                            {{ $isHealthy ? 'Healthy' : 'Busy' }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Last updated {{ $refreshedAt->timezone(config('app.timezone'))->format('M j, Y g:i:s A') }}
                        </span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                        Health matches Laravel&apos;s <code class="text-xs">queue:monitor</code> check: ready jobs on
                        <strong>{{ ($config['connection'] ?? 'database') }}:{{ $config['monitored_queue'] ?? 'default' }}</strong>
                        versus the busy threshold of {{ $health['threshold'] ?? 100 }}.
                        @if (! empty($config['media_shares_default']))
                            Media conversions currently share the monitored queue until <code class="text-xs">MEDIA_QUEUE</code> is set.
                        @else
                            Media conversions use a separate <strong>{{ $config['media_queue'] ?? 'media' }}</strong> lane.
                        @endif
                    </p>
                    @if (! empty($health['last_busy_at']))
                        <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">
                            Last busy alert: {{ \Illuminate\Support\Carbon::parse($health['last_busy_at'])->diffForHumans() }}
                        </p>
                    @endif
                </div>
            </div>

            @unless ($driverSupported)
                <p class="mt-4 text-sm text-amber-800 dark:text-amber-200">
                    Queue monitor maintenance actions require <code>QUEUE_CONNECTION=database</code>. Current driver: {{ $snapshot['driver'] ?? 'unknown' }}.
                </p>
            @endunless
        </section>

        {{-- Metrics --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['label' => 'Total queued jobs', 'value' => $totals['total_queued'] ?? 0, 'hint' => 'All rows currently in the jobs table.'],
                ['label' => 'Pending jobs', 'value' => $totals['pending'] ?? 0, 'hint' => 'Ready for a worker. Delayed jobs are counted separately.'],
                ['label' => 'Reserved jobs', 'value' => $totals['reserved'] ?? 0, 'hint' => 'Jobs currently reserved by active workers.'],
                ['label' => 'Failed jobs', 'value' => $totals['failed'] ?? 0, 'hint' => ($totals['failed_last_24h'] ?? 0).' failed in the last 24 hours.'],
            ] as $card)
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $card['label'] }}</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-950 dark:text-white">{{ $card['value'] }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $card['hint'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Backlog --}}
            <section class="lg:col-span-2 rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                <h2 class="text-base font-semibold text-gray-950 dark:text-white">Backlog by queue</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[32rem] text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="pb-2 pr-4">Queue</th>
                                <th class="pb-2 pr-4">Total</th>
                                <th class="pb-2 pr-4">Pending</th>
                                <th class="pb-2 pr-4">Delayed</th>
                                <th class="pb-2 pr-4">Reserved</th>
                                <th class="pb-2">Oldest pending</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @forelse ($queues as $row)
                                <tr>
                                    <td class="py-3 pr-4">
                                        <span class="font-medium text-gray-950 dark:text-white">{{ $row['name'] }}</span>
                                        <span class="ml-2 text-xs text-gray-500">{{ $row['label'] }}</span>
                                    </td>
                                    <td class="py-3 pr-4">{{ $row['total'] }}</td>
                                    <td class="py-3 pr-4">{{ $row['pending'] }}</td>
                                    <td class="py-3 pr-4">{{ $row['delayed'] }}</td>
                                    <td class="py-3 pr-4">{{ $row['reserved'] }}</td>
                                    <td class="py-3">{{ $row['oldest_pending'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-gray-500">No queue data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Config --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
                <h2 class="text-base font-semibold text-gray-950 dark:text-white">Scheduled queue check</h2>
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['Connection', $config['connection'] ?? '—', 'Watched by the scheduler each minute.'],
                        ['Monitored queue', $config['monitored_queue'] ?? '—', 'Compared against the busy threshold.'],
                        ['Media queue', $config['media_queue'] ?? '—', 'Spatie conversion jobs (when MEDIA_QUEUE is set).'],
                        ['Busy threshold', (string) ($config['busy_threshold'] ?? '—'), 'QueueBusy event when ready jobs reach this count.'],
                    ] as [$label, $value, $hint])
                        <p class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 dark:border-white/10 dark:bg-white/5">
                            <span class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $label }}</span>
                            <span class="mt-0.5 block text-sm font-semibold text-gray-950 dark:text-white">{{ $value }}</span>
                            <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</span>
                        </p>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Failed jobs --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-950 dark:text-white">Recent failed jobs</h2>
            @if ($failedRecent === [])
                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">No failed jobs recorded.</p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[48rem] text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="pb-2 pr-4">Job</th>
                                <th class="pb-2 pr-4">Queue</th>
                                <th class="pb-2 pr-4">Exception</th>
                                <th class="pb-2 pr-4">Failed</th>
                                <th class="pb-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @foreach ($failedRecent as $job)
                                <tr wire:key="failed-{{ $job['uuid'] }}">
                                    <td class="py-3 pr-4 align-top font-mono text-xs text-gray-800 dark:text-gray-200">{{ $job['job'] }}</td>
                                    <td class="py-3 pr-4 align-top">{{ $job['queue'] }}</td>
                                    <td class="py-3 pr-4 align-top">
                                        <p class="text-xs text-gray-600 dark:text-gray-300">{{ $job['exception_preview'] }}</p>
                                        <details class="mt-1">
                                            <summary class="cursor-pointer text-xs text-primary-600 dark:text-primary-400">Show exception</summary>
                                            <pre class="mt-2 max-h-48 overflow-auto rounded bg-gray-50 p-2 text-xs text-gray-800 dark:bg-white/5 dark:text-gray-200">{{ $job['exception'] }}</pre>
                                        </details>
                                    </td>
                                    <td class="py-3 pr-4 align-top text-xs text-gray-500">{{ $job['failed_human'] }}</td>
                                    <td class="py-3 align-top text-right">
                                        @if ($driverSupported)
                                            <div class="flex justify-end gap-2">
                                                <x-filament::button size="xs" color="gray" wire:click="retryFailedJob('{{ $job['uuid'] }}')">
                                                    Retry
                                                </x-filament::button>
                                                <x-filament::button size="xs" color="danger" wire:click="forgetFailedJob('{{ $job['uuid'] }}')">
                                                    Forget
                                                </x-filament::button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>