import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';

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

// Header scroll effect
Alpine.data('stickyHeader', () => ({
    scrolled: false,

    init() {
        this.handleScroll();
        window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
    },

    handleScroll() {
        this.scrolled = window.scrollY > 20;
    },
}));

window.Alpine = Alpine;
Alpine.start();
