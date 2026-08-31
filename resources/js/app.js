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
        this.handleScroll();
        window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
        window.addEventListener('resize', () => this.handleScroll(), { passive: true });
    },

    handleScroll() {
        if (!this.hero) {
            this.scrolled = true;
            return;
        }

        const headerHeight = this.$el.offsetHeight || 80;
        this.scrolled = this.hero.getBoundingClientRect().bottom <= headerHeight;
    },
}));

// Initialize international phone inputs on demand
document.addEventListener('DOMContentLoaded', async () => {
    const phoneInputs = document.querySelectorAll('[data-phone-input]');
    if (!phoneInputs.length) return;

    const { default: intlTelInput } = await import('intl-tel-input');

    phoneInputs.forEach(input => {
        const hiddenInputId = input.getAttribute('data-hidden-input-id');
        const hiddenInput = document.getElementById(hiddenInputId);
        const container = input.closest('.phone-input-container');
        const clientError = container ? container.querySelector('.phone-error-msg') : null;
        const serverError = container ? container.querySelector('[id$="_server_error"]') : null;

        // Initialize intl-tel-input
        const iti = intlTelInput(input, {
            separateDialCode: true,
            countrySearch: true,
            preferredCountries: ['us', 'in', 'gb'],
            initialCountry: 'us',
            loadUtils: () => import('intl-tel-input/utils'),
        });

        // Sync values to hidden input in E.164 format
        const updateHiddenValue = () => {
            if (iti.isValidNumber()) {
                hiddenInput.value = iti.getNumber();
                if (clientError) clientError.classList.add('hidden');
            } else {
                if (input.value.trim() === '') {
                    hiddenInput.value = '';
                    if (clientError) clientError.classList.add('hidden');
                } else {
                    hiddenInput.value = iti.getNumber() || '';
                }
            }
        };

        // Event listeners
        input.addEventListener('input', () => {
            updateHiddenValue();
            if (serverError) serverError.classList.add('hidden');
        });

        input.addEventListener('change', updateHiddenValue);
        input.addEventListener('countrychange', updateHiddenValue);

        // Prepopulate if there is an existing value
        if (hiddenInput && hiddenInput.value) {
            iti.setNumber(hiddenInput.value);
        }

        // Form submission check
        const form = input.closest('form');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (input.value.trim() !== '' && !iti.isValidNumber()) {
                    e.preventDefault();
                    if (clientError) {
                        clientError.classList.remove('hidden');
                    }
                    input.focus();
                } else {
                    updateHiddenValue();
                }
            });
        }
    });
});

window.Alpine = Alpine;
Alpine.start();

