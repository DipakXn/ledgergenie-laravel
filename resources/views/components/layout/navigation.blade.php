{{-- ============================================================
     Desktop Navigation Component
     ============================================================ --}}
@php
    $links = [
        ['label' => 'Why Us',     'route' => 'why-us'],
        ['label' => 'Pricing',    'route' => 'pricing'],
        ['label' => 'Blog',       'route' => 'blogs.index', 'active' => ['blogs.index', 'blog.show']],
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

        @foreach($links as $link)
            @php
                $isActive = Request::routeIs(...($link['active'] ?? [$link['route']]));
            @endphp
            <li>
                <a
                    href="{{ route($link['route']) }}"
                    @click="$store.productMenu.close()"
                    class="nav-link rounded-lg text-sm lg:text-base font-semibold {{ $isActive ? 'active' : '' }} transition-colors duration-200"
                    @if($isActive) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
