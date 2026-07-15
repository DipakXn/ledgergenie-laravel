{{-- ============================================================
     Desktop Navigation Component
     ============================================================ --}}
<nav aria-label="Main navigation">
    <ul class="flex items-center gap-1" role="list">
        @php
            $links = [
                ['label' => 'Why Us',    'route' => 'why-us'],
                ['label' => 'Pricing',   'route' => 'pricing'],
                ['label' => 'Contact Us','route' => 'contact'],
            ];
        @endphp

        @foreach($links as $link)
            <li>
                <a
                    href="{{ route($link['route']) }}"
                    class="nav-link px-3 py-2 rounded-lg text-sm font-medium {{ Request::routeIs($link['route']) ? 'text-brand-blue active' : 'text-gray-700 hover:text-brand-blue hover:bg-brand-blue/5' }} transition-colors duration-200"
                    @if(Request::routeIs($link['route'])) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
