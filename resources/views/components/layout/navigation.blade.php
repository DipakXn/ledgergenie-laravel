{{-- ============================================================
     Desktop Navigation Component
     ============================================================ --}}
@php
    $resourcesItems = config('resources-menu.items', []);
    $resourcesActive = collect($resourcesItems)
        ->flatMap(fn ($item) => $item['active'] ?? [$item['route']])
        ->all();
    $isResourcesActive = $resourcesActive !== [] && Request::routeIs(...$resourcesActive);
    $linksBefore = [
        ['label' => 'Why Us',  'route' => 'why-us'],
        ['label' => 'Pricing', 'route' => 'pricing'],
    ];
    $linksAfter = [
        ['label' => 'Contact Us', 'route' => 'contact'],
    ];
@endphp

<nav aria-label="Main navigation" class="px-2 xl:px-4">
    <ul class="flex items-center gap-2 lg:gap-3 xl:gap-4" role="list">
        {{-- Product Mega Menu Toggle --}}
        <li class="relative flex items-center">
            <button
                type="button"
                id="product-menu-toggle"
                @click="$store.productMenu.toggle()"
                :aria-expanded="$store.productMenu.open"
                aria-controls="product-mega-menu"
                aria-haspopup="true"
                class="nav-link product-nav-toggle inline-flex items-center gap-1.5 rounded-xl border border-transparent text-sm font-semibold transition-all duration-200 lg:text-base"
                :class="{ 'product-nav-toggle--open': $store.productMenu.open }"
            >
                Product
                <svg
                    class="h-4 w-4 transition-transform duration-200"
                    :class="{ 'rotate-180': $store.productMenu.open }"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <span
                x-show="$store.productMenu.open"
                x-cloak
                class="product-nav-caret"
                aria-hidden="true"
            ></span>
        </li>

        @foreach($linksBefore as $link)
            @php
                $isActive = Request::routeIs(...($link['active'] ?? [$link['route']]));
            @endphp
            <li>
                <a
                    href="{{ route($link['route']) }}"
                    @click="$store.productMenu.close(); $store.resourcesMenu.close()"
                    class="nav-link rounded-lg text-sm lg:text-base font-semibold {{ $isActive ? 'active' : '' }} transition-colors duration-200"
                    @if($isActive) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach

        {{-- Resources Dropdown --}}
        <li
            class="relative flex items-center"
            @click.outside="$store.resourcesMenu.close()"
        >
            <button
                type="button"
                id="resources-menu-toggle"
                @click="$store.resourcesMenu.toggle()"
                :aria-expanded="$store.resourcesMenu.open"
                aria-controls="resources-nav-dropdown"
                aria-haspopup="true"
                class="nav-link product-nav-toggle inline-flex items-center gap-1.5 rounded-xl border border-transparent text-sm font-semibold transition-all duration-200 lg:text-base {{ $isResourcesActive ? 'active' : '' }}"
                :class="{ 'product-nav-toggle--open': $store.resourcesMenu.open }"
            >
                Resources
                <svg
                    class="h-4 w-4 transition-transform duration-200"
                    :class="{ 'rotate-180': $store.resourcesMenu.open }"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div
                id="resources-nav-dropdown"
                x-show="$store.resourcesMenu.open"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                class="resources-nav-dropdown fixed z-[60] min-w-[12rem]"
                :style="$store.resourcesMenu.panelStyle"
                role="menu"
                aria-label="Resources menu"
            >
                <div class="resources-nav-dropdown__panel overflow-hidden rounded-2xl border border-gray-100 bg-white py-1.5 shadow-[0_16px_40px_-12px_rgba(10,15,30,0.28)]">
                    @foreach($resourcesItems as $item)
                        @php
                            $itemActive = Request::routeIs(...($item['active'] ?? [$item['route']]));
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            role="menuitem"
                            @click="$store.resourcesMenu.close(); $store.productMenu.close()"
                            class="block px-4 py-2.5 text-sm font-semibold transition-colors {{ $itemActive ? 'bg-brand-blue/5 text-brand-blue' : 'text-gray-700 hover:bg-slate-50 hover:text-brand-blue' }}"
                            @if($itemActive) aria-current="page" @endif
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </li>

        @foreach($linksAfter as $link)
            @php
                $isActive = Request::routeIs(...($link['active'] ?? [$link['route']]));
            @endphp
            <li>
                <a
                    href="{{ route($link['route']) }}"
                    @click="$store.productMenu.close(); $store.resourcesMenu.close()"
                    class="nav-link rounded-lg text-sm lg:text-base font-semibold {{ $isActive ? 'active' : '' }} transition-colors duration-200"
                    @if($isActive) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
