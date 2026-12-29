<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Cache status --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <div class="mb-4 flex items-start gap-2">
                <x-filament::icon
                    icon="heroicon-o-information-circle"
                    class="mt-0.5 h-5 w-5 shrink-0 text-gray-400"
                />
                <div>
                    <h2 class="text-base font-semibold text-gray-950 dark:text-white">Cache status</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Read-only. Shows the cache store and whether route and configuration cache files exist.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/5">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Cache store</p>
                    <p class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">
                        {{ $cacheStatus['cache_store'] ?? '—' }}
                    </p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/5">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Configuration cache</p>
                    <p class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">
                        {{ ! empty($cacheStatus['configuration_cached']) ? 'Cached' : 'Not cached' }}
                    </p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 dark:border-white/10 dark:bg-white/5">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Route cache</p>
                    <p class="mt-1 text-sm font-semibold text-gray-950 dark:text-white">
                        {{ ! empty($cacheStatus['route_cached']) ? 'Cached' : 'Not cached' }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Action cards --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            @php
                $cards = [
                    [
                        'icon' => 'heroicon-o-globe-alt',
                        'title' => 'Clear Sitemap Cache',
                        'description' => 'Removes cached XML sitemaps so they are regenerated on the next request.',
                        'action' => 'clearSitemapCache',
                        'color' => 'gray',
                        'visible' => true,
                        'highlight' => false,
                    ],
                    [
                        'icon' => 'heroicon-o-arrow-path',
                        'title' => 'Clear Application Cache',
                        'description' => 'Removes every entry in the configured cache store. Sessions, jobs, and database content stay in place.',
                        'action' => 'clearApplicationCache',
                        'color' => 'danger',
                        'visible' => true,
                        'highlight' => false,
                    ],
                    [
                        'icon' => 'heroicon-o-code-bracket',
                        'title' => 'Clear View Cache',
                        'description' => 'Deletes compiled Blade templates so Laravel compiles them again on the next request.',
                        'action' => 'clearViewCache',
                        'color' => 'warning',
                        'visible' => \App\Filament\Pages\ManageCacheManagement::canClearCompiledViews(),
                        'highlight' => false,
                    ],
                    [
                        'icon' => 'heroicon-o-map',
                        'title' => 'Clear Route Cache',
                        'description' => 'Deletes the cached route file so the next request loads routes from the route files.',
                        'action' => 'clearRouteCache',
                        'color' => 'warning',
                        'visible' => \App\Filament\Pages\ManageCacheManagement::canClearFrameworkCaches(),
                        'highlight' => false,
                    ],
                    [
                        'icon' => 'heroicon-o-cog-6-tooth',
                        'title' => 'Clear Configuration Cache',
                        'description' => 'Deletes the cached configuration file so the next request reads config files and the environment.',
                        'action' => 'clearConfigCache',
                        'color' => 'danger',
                        'visible' => \App\Filament\Pages\ManageCacheManagement::canClearFrameworkCaches(),
                        'highlight' => false,
                    ],
                    [
                        'icon' => 'heroicon-o-circle-stack',
                        'title' => 'Clear All Application Cache',
                        'description' => 'Clears the configuration cache, route cache, compiled views, and application cache, in that order.',
                        'action' => 'clearAllApplicationCache',
                        'color' => 'danger',
                        'visible' => \App\Filament\Pages\ManageCacheManagement::canClearAllApplicationCaches(),
                        'highlight' => true,
                    ],
                ];
            @endphp

            @foreach ($cards as $card)
                @if ($card['visible'])
                    <div @class([
                        'flex flex-col rounded-xl border p-6 shadow-sm',
                        'border-primary-200 bg-primary-50/40 dark:border-primary-500/30 dark:bg-primary-500/5' => $card['highlight'],
                        'border-gray-200 bg-white dark:border-white/10 dark:bg-gray-900' => ! $card['highlight'],
                    ])>
                        <x-filament::icon
                            :icon="$card['icon']"
                            class="mb-3 h-8 w-8 text-gray-500 dark:text-gray-400"
                        />
                        <h3 class="text-sm font-semibold text-gray-950 dark:text-white">{{ $card['title'] }}</h3>
                        <p class="mt-2 flex-1 text-sm text-gray-500 dark:text-gray-400">
                            {{ $card['description'] }}
                        </p>
                        <div class="mt-4">
                            <x-filament::button
                                :color="$card['color']"
                                wire:click="mountAction('{{ $card['action'] }}')"
                            >
                                {{ $card['title'] }}
                            </x-filament::button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>