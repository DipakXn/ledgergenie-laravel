@once
<script>
    window.lgReadRecaptchaToken = window.lgReadRecaptchaToken || async function lgReadRecaptchaToken(root) {
        if (!root) {
            return '';
        }

        if (typeof window.ensureRecaptchaIn === 'function') {
            const token = await window.ensureRecaptchaIn(root);
            if (token) {
                return token;
            }
        }

        if (typeof window.loadRecaptcha === 'function') {
            try {
                await window.loadRecaptcha();
            } catch (error) {
                return '';
            }
        }

        if (!window.grecaptcha || typeof window.grecaptcha.getResponse !== 'function') {
            return '';
        }

        const widgets = root.querySelectorAll('.g-recaptcha');

        for (const el of widgets) {
            let widgetId = el.getAttribute('data-widget-id');

            if (!widgetId && el.childElementCount === 0) {
                const sitekey = el.getAttribute('data-sitekey');
                if (sitekey) {
                    try {
                        widgetId = String(window.grecaptcha.render(el, { sitekey }));
                        el.setAttribute('data-widget-id', widgetId);
                    } catch (error) {
                        // Already rendered elsewhere on the element.
                    }
                }
            }

            if (widgetId) {
                const token = window.grecaptcha.getResponse(widgetId);
                if (token) {
                    return token;
                }
            }
        }

        try {
            return window.grecaptcha.getResponse() || '';
        } catch (error) {
            return '';
        }
    };

    window.lgResetRecaptchaToken = window.lgResetRecaptchaToken || function lgResetRecaptchaToken(root) {
        if (typeof window.resetRecaptchaIn === 'function') {
            window.resetRecaptchaIn(root);
            return;
        }

        if (!root || !window.grecaptcha || typeof window.grecaptcha.reset !== 'function') {
            return;
        }

        root.querySelectorAll('.g-recaptcha[data-widget-id]').forEach((el) => {
            const widgetId = el.getAttribute('data-widget-id');
            if (widgetId) {
                window.grecaptcha.reset(widgetId);
            }
        });
    };
</script>
@endonce