@props(['toolbar'])

@php
    assert(is_array($toolbar));
    $iconClass = 'lg-frontend-admin-toolbar__icon';
    $formatBadge = static function (int $count): string {
        return $count > 99 ? '99+' : (string) $count;
    };
    $submissionsBadgeLabel = $formatBadge((int) $toolbar['submissionsBadge']);
@endphp

<div
    class="lg-frontend-admin-toolbar"
    x-data="{
        mobileOpen: false,
        openMenu: null,
        closeTimer: null,
        desktop: false,
        init() {
            this.media = window.matchMedia('(min-width: 1024px)');
            this.syncDesktop();
            this.media.addEventListener('change', () => this.syncDesktop());
        },
        syncDesktop() {
            this.desktop = this.media.matches;
            if (this.desktop) {
                this.mobileOpen = false;
            } else {
                this.openMenu = null;
            }
        },
        cancelClose() {
            if (this.closeTimer) {
                clearTimeout(this.closeTimer);
                this.closeTimer = null;
            }
        },
        scheduleClose() {
            if (! this.desktop) {
                return;
            }
            this.cancelClose();
            this.closeTimer = setTimeout(() => {
                this.openMenu = null;
            }, 200);
        },
        openDropdown(id) {
            if (! this.desktop) {
                return;
            }
            this.cancelClose();
            this.openMenu = id;
        },
        toggleDropdown(id) {
            this.openMenu = this.openMenu === id ? null : id;
        },
        closeDropdowns() {
            this.openMenu = null;
            this.mobileOpen = false;
        },
        onTriggerKeydown(event, id) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                this.toggleDropdown(id);
            }
            if (event.key === 'ArrowDown' && this.openMenu !== id) {
                event.preventDefault();
                this.openMenu = id;
            }
        },
    }"
    @keydown.escape.window="closeDropdowns()"
    @click.outside="if (desktop) { openMenu = null }"
>
    @vite('resources/css/frontend-admin-toolbar.css')

    @if (session('frontend_admin_toolbar_cache_cleared'))
        <div class="lg-frontend-admin-toolbar__flash" role="status">Cache cleared.</div>
    @endif
    @if (session('frontend_admin_toolbar_error'))
        <div class="lg-frontend-admin-toolbar__flash lg-frontend-admin-toolbar__flash--error" role="alert">{{ session('frontend_admin_toolbar_error') }}</div>
    @endif

    <div class="lg-frontend-admin-toolbar__inner">
        <a href="{{ $toolbar['homeUrl'] }}" class="lg-frontend-admin-toolbar__brand">
            <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="lg-frontend-admin-toolbar__brand-text">LedgerGenie</span>
        </a>

        <button
            type="button"
            class="lg-frontend-admin-toolbar__menu-toggle"
            @click="mobileOpen = ! mobileOpen; openMenu = null"
            :aria-expanded="mobileOpen"
            aria-controls="lg-frontend-admin-toolbar-mobile"
        >
            <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span>Menu</span>
            @if ($toolbar['submissionsBadge'] > 0)
                <span class="lg-frontend-admin-toolbar__badge" aria-label="{{ $submissionsBadgeLabel }} unread submissions">{{ $submissionsBadgeLabel }}</span>
            @endif
        </button>

        <nav class="lg-frontend-admin-toolbar__nav" aria-label="Admin toolbar">
            @if ($toolbar['dashboardUrl'])
                <a href="{{ $toolbar['dashboardUrl'] }}" class="lg-frontend-admin-toolbar__item">
                    <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            @endif

            @if (count($toolbar['newItems']) > 0)
                <div
                    class="lg-frontend-admin-toolbar__dropdown-wrap"
                    @mouseenter="openDropdown('new')"
                    @mouseleave="scheduleClose()"
                >
                    <button
                        type="button"
                        class="lg-frontend-admin-toolbar__item"
                        :class="{ 'is-active': openMenu === 'new' }"
                        :aria-expanded="openMenu === 'new'"
                        aria-haspopup="menu"
                        @click="toggleDropdown('new')"
                        @keydown="onTriggerKeydown($event, 'new')"
                    >
                        <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>New</span>
                    </button>
                    <div
                        class="lg-frontend-admin-toolbar__dropdown"
                        role="menu"
                        x-show="openMenu === 'new'"
                        x-cloak
                        @mouseenter="cancelClose()"
                        @mouseleave="scheduleClose()"
                    >
                        @foreach ($toolbar['newItems'] as $item)
                            <a href="{{ $item['url'] }}" role="menuitem">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($toolbar['contextEdit'])
                <a href="{{ $toolbar['contextEdit']['url'] }}" class="lg-frontend-admin-toolbar__item">
                    <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>{{ $toolbar['contextEdit']['label'] }}</span>
                </a>
            @endif

            @if (count($toolbar['controlItems']) > 0)
                <div
                    class="lg-frontend-admin-toolbar__dropdown-wrap"
                    @mouseenter="openDropdown('control')"
                    @mouseleave="scheduleClose()"
                >
                    <button
                        type="button"
                        class="lg-frontend-admin-toolbar__item"
                        :class="{ 'is-active': openMenu === 'control' }"
                        :aria-expanded="openMenu === 'control'"
                        aria-haspopup="menu"
                        @click="toggleDropdown('control')"
                        @keydown="onTriggerKeydown($event, 'control')"
                    >
                        <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        <span>Control</span>
                    </button>
                    <div
                        class="lg-frontend-admin-toolbar__dropdown"
                        role="menu"
                        x-show="openMenu === 'control'"
                        x-cloak
                        @mouseenter="cancelClose()"
                        @mouseleave="scheduleClose()"
                    >
                        @foreach ($toolbar['controlItems'] as $item)
                            <a href="{{ $item['url'] }}" role="menuitem">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($toolbar['canClearCache'])
                <form
                    method="POST"
                    action="{{ $toolbar['clearCacheUrl'] }}"
                    class="lg-frontend-admin-toolbar__inline-form"
                    onsubmit="return confirm('Clear sitemap, application, and view caches?');"
                >
                    @csrf
                    <button type="submit" class="lg-frontend-admin-toolbar__item">
                        <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Clear Cache</span>
                    </button>
                </form>
            @endif

            @if (count($toolbar['submissionItems']) > 0)
                <div
                    class="lg-frontend-admin-toolbar__dropdown-wrap"
                    @mouseenter="openDropdown('submissions')"
                    @mouseleave="scheduleClose()"
                >
                    <button
                        type="button"
                        class="lg-frontend-admin-toolbar__item"
                        :class="{ 'is-active': openMenu === 'submissions' }"
                        :aria-expanded="openMenu === 'submissions'"
                        aria-haspopup="menu"
                        @click="toggleDropdown('submissions')"
                        @keydown="onTriggerKeydown($event, 'submissions')"
                    >
                        <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Submissions</span>
                        @if ($toolbar['submissionsBadge'] > 0)
                            <span class="lg-frontend-admin-toolbar__badge">{{ $submissionsBadgeLabel }}</span>
                        @endif
                    </button>
                    <div
                        class="lg-frontend-admin-toolbar__dropdown"
                        role="menu"
                        x-show="openMenu === 'submissions'"
                        x-cloak
                        @mouseenter="cancelClose()"
                        @mouseleave="scheduleClose()"
                    >
                        @foreach ($toolbar['submissionItems'] as $item)
                            <a href="{{ $item['url'] }}" role="menuitem">
                                <span>{{ $item['label'] }}</span>
                                @if ($item['count'] > 0)
                                    <span class="lg-frontend-admin-toolbar__badge">{{ $formatBadge((int) $item['count']) }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </nav>

        <div
            class="lg-frontend-admin-toolbar__user"
            @mouseenter="openDropdown('user')"
            @mouseleave="scheduleClose()"
            @click.outside="if (! desktop) { openMenu = null }"
        >
            <button
                type="button"
                class="lg-frontend-admin-toolbar__item lg-frontend-admin-toolbar__item--user"
                :class="{ 'is-active': openMenu === 'user' }"
                :aria-expanded="openMenu === 'user'"
                aria-haspopup="menu"
                @click="toggleDropdown('user')"
                @keydown="onTriggerKeydown($event, 'user')"
            >
                <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="lg-frontend-admin-toolbar__user-name">{{ $toolbar['userName'] }}</span>
            </button>
            <div
                class="lg-frontend-admin-toolbar__dropdown lg-frontend-admin-toolbar__dropdown--right"
                role="menu"
                x-show="openMenu === 'user'"
                x-cloak
                @mouseenter="cancelClose()"
                @mouseleave="scheduleClose()"
            >
                @if ($toolbar['dashboardUrl'])
                    <a href="{{ $toolbar['dashboardUrl'] }}" role="menuitem">Admin panel</a>
                @endif
                @if ($toolbar['editAccountUrl'])
                    <a href="{{ $toolbar['editAccountUrl'] }}" role="menuitem">Edit my account</a>
                @endif
                <form method="POST" action="{{ $toolbar['logoutUrl'] }}">
                    @csrf
                    <button type="submit" role="menuitem">Log out</button>
                </form>
            </div>
        </div>
    </div>

    <div
        id="lg-frontend-admin-toolbar-mobile"
        class="lg-frontend-admin-toolbar__mobile-panel"
        x-show="mobileOpen"
        x-cloak
        @click.outside="mobileOpen = false"
    >
        @if ($toolbar['dashboardUrl'])
            <div class="lg-frontend-admin-toolbar__mobile-group">
                <a href="{{ $toolbar['dashboardUrl'] }}">Dashboard</a>
            </div>
        @endif

        @if (count($toolbar['newItems']) > 0)
            <div class="lg-frontend-admin-toolbar__mobile-group">
                <div class="lg-frontend-admin-toolbar__mobile-label">New</div>
                @foreach ($toolbar['newItems'] as $item)
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @endforeach
            </div>
        @endif

        @if ($toolbar['contextEdit'])
            <div class="lg-frontend-admin-toolbar__mobile-group">
                <a href="{{ $toolbar['contextEdit']['url'] }}">{{ $toolbar['contextEdit']['label'] }}</a>
            </div>
        @endif

        @if (count($toolbar['controlItems']) > 0)
            <div class="lg-frontend-admin-toolbar__mobile-group">
                <div class="lg-frontend-admin-toolbar__mobile-label">Control</div>
                @foreach ($toolbar['controlItems'] as $item)
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @endforeach
            </div>
        @endif

        @if ($toolbar['canClearCache'])
            <div class="lg-frontend-admin-toolbar__mobile-group">
                <form
                    method="POST"
                    action="{{ $toolbar['clearCacheUrl'] }}"
                    onsubmit="return confirm('Clear sitemap, application, and view caches?');"
                >
                    @csrf
                    <button type="submit">Clear Cache</button>
                </form>
            </div>
        @endif

        @if (count($toolbar['submissionItems']) > 0)
            <div class="lg-frontend-admin-toolbar__mobile-group">
                <div class="lg-frontend-admin-toolbar__mobile-label">Submissions</div>
                @foreach ($toolbar['submissionItems'] as $item)
                    <a href="{{ $item['url'] }}">
                        <span>{{ $item['label'] }}</span>
                        @if ($item['count'] > 0)
                            <span class="lg-frontend-admin-toolbar__badge">{{ $formatBadge((int) $item['count']) }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif

        <div class="lg-frontend-admin-toolbar__mobile-group">
            <div class="lg-frontend-admin-toolbar__mobile-label">Account</div>
            @if ($toolbar['editAccountUrl'])
                <a href="{{ $toolbar['editAccountUrl'] }}">Edit my account</a>
            @endif
            <form method="POST" action="{{ $toolbar['logoutUrl'] }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </div>
    </div>
</div>