<x-filament-panels::page>
    <style>
        .log-context-box {
            background-color: #f9fafb !important;
            color: #1f2937 !important;
            border-color: #e5e7eb !important;
        }
        .dark .log-context-box {
            background-color: #09090b !important;
            color: #f4f4f5 !important;
            border-color: #27272a !important;
        }
    </style>

    <div class="space-y-6">
        {{-- Filters Section --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            {{-- Search Filter --}}
            <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                <x-filament::input
                    type="search"
                    placeholder="Search logs (datetime, message, context)..."
                    wire:model.live.debounce.300ms="search"
                />
            </x-filament::input.wrapper>

            {{-- Level Filter --}}
            <x-filament::input.wrapper prefix-icon="heroicon-m-funnel">
                <x-filament::input.select wire:model.live="level">
                    <option value="">All Log Levels</option>
                    <option value="DEBUG">DEBUG</option>
                    <option value="INFO">INFO</option>
                    <option value="NOTICE">NOTICE</option>
                    <option value="WARNING">WARNING</option>
                    <option value="ERROR">ERROR</option>
                    <option value="CRITICAL">CRITICAL</option>
                    <option value="ALERT">ALERT</option>
                    <option value="EMERGENCY">EMERGENCY</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>

            {{-- Date Filter --}}
            <x-filament::input.wrapper prefix-icon="heroicon-m-calendar">
                <x-filament::input
                    type="date"
                    wire:model.live="date"
                />
            </x-filament::input.wrapper>
        </div>

        {{-- Table Container --}}
        <div class="fi-ta border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table 
                    x-data="{ 
                        openRows: [],
                        toggle(index) {
                            if (this.openRows.includes(index)) {
                                this.openRows = this.openRows.filter(i => i !== index);
                            } else {
                                this.openRows.push(index);
                            }
                        },
                        isOpen(index) {
                            return this.openRows.includes(index);
                        }
                    }"
                    class="w-full table-fixed text-start divide-y divide-gray-200 dark:divide-white/5"
                >
                    <thead class="bg-gray-50 dark:bg-white/5">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-start text-sm font-semibold text-gray-900 dark:text-white w-[180px]">
                                Date & Time
                            </th>
                            <th scope="col" class="px-4 py-3 text-start text-sm font-semibold text-gray-900 dark:text-white whitespace-nowrap w-[130px]">
                                Level
                            </th>
                            <th scope="col" class="px-4 py-3 text-start text-sm font-semibold text-gray-900 dark:text-white">
                                Message
                            </th>
                            <th scope="col" class="px-4 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white w-[100px]">
                                Context
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                        @forelse($logs as $index => $log)
                            <tr 
                                wire:key="log-row-{{ $log['datetime'] }}-{{ $index }}" 
                                class="hover:bg-gray-50/50 dark:hover:bg-white/5 transition align-top"
                            >
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    {{ $log['datetime'] }}
                                </td>
                                <td class="px-4 py-3 text-sm whitespace-nowrap">
                                    @php
                                        $badgeColor = match($log['level']) {
                                            'EMERGENCY', 'ALERT', 'CRITICAL', 'ERROR' => 'danger',
                                            'WARNING' => 'warning',
                                            'NOTICE', 'INFO' => 'info',
                                            'DEBUG' => 'gray',
                                            default => 'primary'
                                        };
                                    @endphp
                                    <x-filament::badge :color="$badgeColor">
                                        {{ $log['level'] }}
                                    </x-filament::badge>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200 break-all whitespace-normal">
                                    {{ $log['message'] }}
                                </td>
                                <td class="px-4 py-3 text-sm text-center whitespace-nowrap">
                                    @if(!empty($log['context']))
                                        <x-filament::button
                                            size="xs"
                                            color="gray"
                                            x-on:click="toggle({{ $index }})"
                                            icon="heroicon-m-eye"
                                        >
                                            <span x-show="!isOpen({{ $index }})">View</span>
                                            <span x-show="isOpen({{ $index }})" x-cloak>Hide</span>
                                        </x-filament::button>
                                    @else
                                        <span class="text-xs text-gray-400 dark:text-gray-600">-</span>
                                    @endif
                                </td>
                            </tr>
                            
                            @if(!empty($log['context']))
                                <tr 
                                    x-show="isOpen({{ $index }})" 
                                    x-cloak 
                                    class="bg-gray-50/50 dark:bg-gray-950/40"
                                    wire:key="log-context-{{ $log['datetime'] }}-{{ $index }}"
                                >
                                    <td colspan="4" class="px-6 py-4">
                                        <div class="relative">
                                            <div class="log-context-box font-mono text-xs max-h-96 overflow-y-auto whitespace-pre-wrap break-all p-4 rounded-lg border shadow-inner"><code>{{ $log['context'] }}</code></div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-filament::icon
                                            icon="heroicon-o-document-text"
                                            class="h-12 w-12 text-gray-400 dark:text-gray-600 mb-3"
                                        />
                                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">No log entries found</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm mt-1">
                                            There are no system log entries matching the selected filters.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            @if($logs->hasPages())
                <div class="px-4 py-3 border-t border-gray-200 dark:border-white/5">
                    <x-filament::pagination :paginator="$logs" />
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
