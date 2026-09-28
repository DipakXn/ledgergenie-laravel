import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import { observePhoneInputs, observeRecaptcha } from './integrations';

// Register plugins
Alpine.plugin(collapse);
Alpine.plugin(focus);

// Global store for mobile menu
Alpine.store('nav', {
    mobileOpen: false,

    open() {
        this.mobileOpen = true;
        document.body.style.overflow = 'hidden';
    },

    close() {
        this.mobileOpen = false;
        document.body.style.overflow = '';
    },

    toggle() {
        this.mobileOpen ? this.close() : this.open();
    },
});

// Global store for desktop product mega menu
Alpine.store('productMenu', {
    open: false,

    openMenu() {
        this.open = true;
    },

    close() {
        this.open = false;
    },

    toggle() {
        this.open = !this.open;
    },
});

const PRODUCT_SECTION_IDS = [
    'product-overview',
    'trusted-results',
    'powerful-features',
    'quickbooks-integration',
    'auto-categorization',
    'reconciliation-doc-ai',
];

const PRODUCT_SECTION_STORAGE_KEY = 'lg-product-section';

function getHeaderOffset() {
    const header = document.querySelector('.site-header');
    return header ? header.offsetHeight : 80;
}

function isHomepage() {
    return Boolean(document.getElementById('site-hero'));
}

function scrollToProductSection(sectionId, { behavior = 'smooth' } = {}) {
    if (!PRODUCT_SECTION_IDS.includes(sectionId)) {
        return false;
    }

    const target = document.getElementById(sectionId);
    if (!target) {
        return false;
    }

    const top = target.getBoundingClientRect().top + window.scrollY - getHeaderOffset();

    window.scrollTo({ top: Math.max(top, 0), behavior });

    return true;
}

function waitForProductSection(sectionId, callback, attempts = 0) {
    if (!PRODUCT_SECTION_IDS.includes(sectionId)) {
        callback(false);
        return;
    }

    if (document.getElementById(sectionId)) {
        callback(true);
        return;
    }

    if (attempts >= 60) {
        callback(false);
        return;
    }

    requestAnimationFrame(() => waitForProductSection(sectionId, callback, attempts + 1));
}

function scheduleProductScroll(sectionId) {
    const run = () => {
        requestAnimationFrame(() => scrollToProductSection(sectionId));
    };

    if (document.readyState === 'complete') {
        run();
        return;
    }

    window.addEventListener('load', run, { once: true });
}

function consumePendingProductSection() {
    if (!isHomepage()) {
        return;
    }

    let sectionId = null;

    try {
        sectionId = sessionStorage.getItem(PRODUCT_SECTION_STORAGE_KEY);
        if (sectionId) {
            sessionStorage.removeItem(PRODUCT_SECTION_STORAGE_KEY);
        }
    } catch {
        return;
    }

    if (!sectionId || !PRODUCT_SECTION_IDS.includes(sectionId)) {
        return;
    }

    waitForProductSection(sectionId, (found) => {
        if (found) {
            scheduleProductScroll(sectionId);
        }
    });
}

function navigateToProductSection(event) {
    const sectionId = event.currentTarget?.dataset?.section;

    if (!sectionId || !PRODUCT_SECTION_IDS.includes(sectionId)) {
        return;
    }

    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
        return;
    }

    event.preventDefault();
    Alpine.store('productMenu').close();
    Alpine.store('nav').close();

    if (isHomepage()) {
        scrollToProductSection(sectionId);
        return;
    }

    try {
        sessionStorage.setItem(PRODUCT_SECTION_STORAGE_KEY, sectionId);
    } catch {
        // Navigation still lands on the homepage when storage is unavailable.
    }

    window.location.assign(event.currentTarget.href);
}

Alpine.store('productSections', {
    go(event) {
        navigateToProductSection(event);
    },
});

Alpine.data('productSectionNav', () => ({
    init() {
        consumePendingProductSection();
    },
}));

// Header scroll effect: navy over the hero, white once the hero is left
Alpine.data('stickyHeader', () => ({
    scrolled: false,
    hasHero: false,

    get isOverHero() {
        return this.hasHero && !this.scrolled;
    },

    init() {
        this.hero = document.getElementById('site-hero');
        this.hasHero = Boolean(this.hero);
        this._scrollTicking = false;
        this.measureHero();
        this.handleScroll();

        window.addEventListener('scroll', () => {
            if (this._scrollTicking) {
                return;
            }

            this._scrollTicking = true;
            requestAnimationFrame(() => {
                this.handleScroll();
                this._scrollTicking = false;
            });
        }, { passive: true });

        window.addEventListener('resize', () => {
            this.measureHero();
            this.handleScroll();
        }, { passive: true });
    },

    measureHero() {
        this._headerHeight = this.$el.offsetHeight || 80;
        this._heroBottom = this.hero ? this.hero.offsetTop + this.hero.offsetHeight : 0;
    },

    handleScroll() {
        if (!this.hero) {
            this.scrolled = true;
            return;
        }

        this.scrolled = window.scrollY + this._headerHeight >= this._heroBottom;
    },
}));

window.Alpine = Alpine;
Alpine.start();

observePhoneInputs();
observeRecaptcha();
