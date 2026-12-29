/**
 * Deferred third-party and below-the-fold integrations.
 * Loaded with the main bundle but initialized only when needed.
 */

let recaptchaPromise = null;
let phoneInputsPromise = null;

export function loadRecaptcha() {
    if (window.grecaptcha && typeof window.grecaptcha.render === 'function') {
        return Promise.resolve(window.grecaptcha);
    }

    if (recaptchaPromise) {
        return recaptchaPromise;
    }

    recaptchaPromise = new Promise((resolve, reject) => {
        const finish = () => {
            if (window.grecaptcha && typeof window.grecaptcha.ready === 'function') {
                window.grecaptcha.ready(() => resolve(window.grecaptcha));
                return;
            }

            resolve(window.grecaptcha);
        };

        const existing = document.querySelector('script[data-lg-recaptcha], script[src*="recaptcha/api.js"]');
        if (existing) {
            const wait = (attempts = 0) => {
                if (window.grecaptcha && typeof window.grecaptcha.render === 'function') {
                    finish();
                    return;
                }

                if (attempts >= 80) {
                    reject(new Error('reCAPTCHA failed to initialize'));
                    return;
                }

                setTimeout(() => wait(attempts + 1), 50);
            };

            wait();
            return;
        }

        window.__lgOnRecaptchaLoad = finish;

        const script = document.createElement('script');
        script.src = 'https://www.google.com/recaptcha/api.js?onload=__lgOnRecaptchaLoad&render=explicit';
        script.async = true;
        script.defer = true;
        script.dataset.lgRecaptcha = '1';
        script.onerror = () => reject(new Error('reCAPTCHA failed to load'));
        document.head.appendChild(script);
    });

    return recaptchaPromise;
}

function renderRecaptchaWidgetsWithin(root = document) {
    if (!window.grecaptcha || typeof window.grecaptcha.render !== 'function') {
        return;
    }

    root.querySelectorAll('.g-recaptcha').forEach((el) => {
        if (el.getAttribute('data-widget-id')) {
            return;
        }

        if (el.childElementCount > 0) {
            return;
        }

        const sitekey = el.getAttribute('data-sitekey');
        if (!sitekey) {
            return;
        }

        try {
            const widgetId = window.grecaptcha.render(el, { sitekey });
            el.setAttribute('data-widget-id', String(widgetId));
        } catch (error) {
            // Widget may already be rendered.
        }
    });
}

async function renderVisibleRecaptchaWidgets() {
    try {
        await loadRecaptcha();
    } catch (error) {
        return;
    }

    renderRecaptchaWidgetsWithin(document);
}

export async function ensureRecaptchaIn(root) {
    const scope = root || document;

    try {
        await loadRecaptcha();
    } catch (error) {
        return '';
    }

    renderRecaptchaWidgetsWithin(scope);

    if (!window.grecaptcha || typeof window.grecaptcha.getResponse !== 'function') {
        return '';
    }

    for (const widget of scope.querySelectorAll('.g-recaptcha[data-widget-id]')) {
        const widgetId = widget.getAttribute('data-widget-id');
        if (!widgetId) {
            continue;
        }

        const token = window.grecaptcha.getResponse(widgetId);
        if (token) {
            return token;
        }
    }

    try {
        return window.grecaptcha.getResponse() || '';
    } catch (error) {
        return '';
    }
}

export function resetRecaptchaIn(root) {
    const scope = root || document;
    const widget = scope.querySelector('.g-recaptcha[data-widget-id]');

    if (!widget || !window.grecaptcha || typeof window.grecaptcha.reset !== 'function') {
        return;
    }

    const widgetId = widget.getAttribute('data-widget-id');
    if (widgetId) {
        window.grecaptcha.reset(widgetId);
    }
}

export function observeRecaptcha() {
    const targets = document.querySelectorAll('.g-recaptcha, .book-demo-recaptcha-container');
    if (!targets.length) {
        return;
    }

    const load = () => {
        renderVisibleRecaptchaWidgets();
    };

    if (!('IntersectionObserver' in window)) {
        const onInteract = () => load();
        window.addEventListener('pointerdown', onInteract, { once: true, passive: true });
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
            load();
            observer.disconnect();
        }
    }, { rootMargin: '400px 0px' });

    targets.forEach((el) => observer.observe(el));
}

export async function initPhoneInputs(root = document) {
    const phoneInputs = [...root.querySelectorAll('[data-phone-input]')].filter(
        (input) => !input.dataset.itiReady
    );

    if (!phoneInputs.length) {
        return;
    }

    if (!phoneInputsPromise) {
        phoneInputsPromise = Promise.all([
            import('intl-tel-input'),
            import('intl-tel-input/styles'),
        ]).then(([module]) => module.default);
    }

    const intlTelInput = await phoneInputsPromise;

    phoneInputs.forEach((input) => {
        const hiddenInputId = input.getAttribute('data-hidden-input-id');
        const hiddenInput = document.getElementById(hiddenInputId);
        const container = input.closest('.phone-input-container');
        const clientError = container ? container.querySelector('.phone-error-msg') : null;
        const serverError = container ? container.querySelector('[id$="_server_error"]') : null;

        const iti = intlTelInput(input, {
            separateDialCode: true,
            countrySearch: true,
            preferredCountries: ['us', 'in', 'gb'],
            initialCountry: 'us',
            loadUtils: () => import('intl-tel-input/utils'),
        });

        input.dataset.itiReady = '1';

        const updateHiddenValue = () => {
            if (!hiddenInput) {
                return;
            }

            if (iti.isValidNumber()) {
                hiddenInput.value = iti.getNumber();
                if (clientError) {
                    clientError.classList.add('hidden');
                }
            } else if (input.value.trim() === '') {
                hiddenInput.value = '';
                if (clientError) {
                    clientError.classList.add('hidden');
                }
            } else {
                hiddenInput.value = iti.getNumber() || '';
            }
        };

        input.addEventListener('input', () => {
            updateHiddenValue();
            if (serverError) {
                serverError.classList.add('hidden');
            }
        });

        input.addEventListener('change', () => {
            updateHiddenValue();
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
        input.addEventListener('countrychange', () => {
            updateHiddenValue();
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });

        if (hiddenInput && hiddenInput.value) {
            iti.setNumber(hiddenInput.value);
        }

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
}

export function observePhoneInputs() {
    const inputs = document.querySelectorAll('[data-phone-input]');
    if (!inputs.length) {
        return;
    }

    const init = (root) => {
        initPhoneInputs(root);
    };

    document.addEventListener('focusin', (event) => {
        const input = event.target.closest?.('[data-phone-input]');
        if (input) {
            init(input.closest('form') || document);
        }
    });

    ['open-sign-in-modal', 'open-free-trial-modal', 'open-book-demo-modal'].forEach((eventName) => {
        window.addEventListener(eventName, () => {
            init(document);
            loadRecaptcha();
        });
    });

    if (!('IntersectionObserver' in window)) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            init(entry.target.closest('form') || document);
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '300px 0px' });

    inputs.forEach((input) => observer.observe(input));
}

window.loadRecaptcha = loadRecaptcha;
window.initPhoneInputs = initPhoneInputs;
window.ensureRecaptchaIn = ensureRecaptchaIn;
window.resetRecaptchaIn = resetRecaptchaIn;
