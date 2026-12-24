{{-- ============================================================
     Desktop Navigation Component
     ============================================================ --}}
@php
    $resourcesItems = \App\Support\Frontend\ResourcesMenu::items();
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

<nav aria-label="Main navigation" class="px-1 xl:px-4">
    <ul class="flex flex-nowrap items-center gap-0.5 lg:gap-1 xl:gap-4" role="list">
        {{-- Product Mega Menu Toggle --}}
        <li class="relative flex shrink-0 items-center">
            <button
                type="button"
                id="product-menu-toggle"
                @click="$store.productMenu.toggle()"
                :aria-expanded="$store.productMenu.open"
                aria-controls="product-mega-menu"
                aria-haspopup="true"
                class="nav-link product-nav-toggle inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl border border-transparent text-sm font-semibold transition-all duration-200 lg:text-base"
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
            <li class="flex shrink-0 items-center">
                <a
                    href="{{ route($link['route']) }}"
                    @click="$store.productMenu.close(); $store.resourcesMenu.close()"
                    class="nav-link inline-flex items-center whitespace-nowrap rounded-lg border border-transparent text-sm lg:text-base font-semibold {{ $isActive ? 'active' : '' }} transition-colors duration-200"
                    @if($isActive) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach

        {{-- Resources Menu Toggle --}}
        <li class="relative flex shrink-0 items-center">
            <button
                type="button"
                id="resources-menu-toggle"
                @click="$store.resourcesMenu.toggle()"
                :aria-expanded="$store.resourcesMenu.open"
                aria-controls="resources-nav-menu"
                aria-haspopup="true"
                class="nav-link product-nav-toggle inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl border border-transparent text-sm font-semibold transition-all duration-200 lg:text-base {{ $isResourcesActive ? 'active' : '' }}"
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
            <span
                x-show="$store.resourcesMenu.open"
                x-cloak
                class="product-nav-caret"
                aria-hidden="true"
            ></span>
        </li>

        @foreach($linksAfter as $link)
            @php
                $isActive = Request::routeIs(...($link['active'] ?? [$link['route']]));
            @endphp
            <li class="flex shrink-0 items-center">
                <a
                    href="{{ route($link['route']) }}"
                    @click="$store.productMenu.close(); $store.resourcesMenu.close()"
                    class="nav-link inline-flex items-center whitespace-nowrap rounded-lg border border-transparent text-sm lg:text-base font-semibold {{ $isActive ? 'active' : '' }} transition-colors duration-200"
                    @if($isActive) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>