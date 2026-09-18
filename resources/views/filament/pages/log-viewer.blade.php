<x-filament-panels::page>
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
        <div class="fi-ta-ctn overflow-hidden">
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
                    class="w-full table-fixed text-start"
                >
                    <thead>
                        <tr>
                            <th scope="col" class="fi-ta-header-cell px-4 w-[180px]">
                                Date & Time
                            </th>
                            <th scope="col" class="fi-ta-header-cell px-4 whitespace-nowrap w-[130px]">
                                Level
                            </th>
                            <th scope="col" class="fi-ta-header-cell px-4">
                                Message
                            </th>
                            <th scope="col" class="fi-ta-header-cell px-4 text-center w-[100px]">
                                Context
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                            <tr
                                wire:key="log-row-{{ $log['datetime'] }}-{{ $index }}"
                                class="fi-ta-record"
                            >
                                <td class="fi-ta-cell px-4 text-[var(--lg-text-muted)] whitespace-nowrap">
                                    {{ $log['datetime'] }}
                                </td>
                                <td class="fi-ta-cell px-4 whitespace-nowrap">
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
                                <td class="fi-ta-cell px-4 break-all whitespace-normal">
                                    {{ $log['message'] }}
                                </td>
                                <td class="fi-ta-cell px-4 text-center whitespace-nowrap">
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
                                        <span class="text-xs text-[var(--lg-text-muted)]">-</span>
                                    @endif
                                </td>
                            </tr>

                            @if(!empty($log['context']))
                                <tr
                                    x-show="isOpen({{ $index }})"
                                    x-cloak
                                    wire:key="log-context-{{ $log['datetime'] }}-{{ $index }}"
                                >
                                    <td colspan="4" class="px-6 py-4">
                                        <div class="relative">
                                            <div class="font-mono text-xs max-h-96 overflow-y-auto whitespace-pre-wrap break-all p-4 rounded-lg border border-[var(--lg-border-subtle)] bg-[var(--lg-bg-app)] text-[var(--lg-text-main)] shadow-inner"><code>{{ $log['context'] }}</code></div>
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
                                            class="h-12 w-12 text-[var(--lg-text-muted)] mb-3"
                                        />
                                        <h3 class="text-base font-semibold text-[var(--lg-text-main)]">No log entries found</h3>
                                        <p class="text-sm text-[var(--lg-text-muted)] max-w-sm mt-1">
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
                <div class="fi-pagination px-4 py-3 border-t border-[var(--lg-border-subtle)]">
                    <x-filament::pagination :paginator="$logs" />
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
