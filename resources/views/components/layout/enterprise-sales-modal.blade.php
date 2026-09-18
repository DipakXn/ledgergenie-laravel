<div
    x-data="enterpriseSalesModal()"
    x-show="open"
    x-cloak
    @keydown.escape.window="closeModal()"
    @open-enterprise-sales-modal.window="openModal()"
    class="fixed inset-0 z-50 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="enterprise-modal-headline"
>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="closeModal()"
        class="fixed inset-0 bg-dark/70 backdrop-blur-md transition-opacity"
        aria-hidden="true"
    ></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-6 lg:p-8">
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-xl transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all my-8"
        >
            <div class="bg-gradient-to-br from-[#2e2e80] via-[#242468] to-[#1f1f59] px-6 py-7 sm:px-8 sm:py-8 text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px] opacity-15 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

                <button
                    type="button"
                    @click.stop="closeModal()"
                    class="absolute top-5 right-5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 transition-colors cursor-pointer z-20"
                    aria-label="Close modal"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative z-10 pr-12">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="inline-flex p-2.5 rounded-2xl bg-white/10 backdrop-blur-md text-white border border-white/20 shadow-xs shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/15 text-white border border-white/20 mb-0.5">
                                Enterprise Sales
                            </span>
                            <h2 id="enterprise-modal-headline" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white font-display">
                                Contact Our Sales Team
                            </h2>
                        </div>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm text-white/90 leading-relaxed max-w-lg">
                        Tell us about your Enterprise requirements and our sales team will follow up with you.
                    </p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div x-show="serverError" x-cloak class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-xs sm:text-sm flex items-start gap-2.5 max-w-full overflow-hidden break-words">
                    <svg class="w-5 h-5 shrink-0 text-red-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="min-w-0 flex-1 break-words break-all leading-normal text-red-800" x-text="serverError"></span>
                </div>

                <div x-show="step === 'form'" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="enterprise_modal_name" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="enterprise_modal_name"
                                x-model="form.name"
                                @input="clearError('name')"
                                placeholder="John Doe"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all"
                            >
                            <template x-if="errors.name">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.name[0]"></p>
                            </template>
                        </div>

                        <div>
                            <label for="enterprise_modal_email" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="enterprise_modal_email"
                                x-model="form.email"
                                @input="clearError('email')"
                                placeholder="name@company.com"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all"
                            >
                            <template x-if="errors.email">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.email[0]"></p>
                            </template>
                        </div>

                        <div>
                            <label for="enterprise_modal_company" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Company Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="enterprise_modal_company"
                                x-model="form.company"
                                @input="clearError('company')"
                                placeholder="Company Name"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all"
                            >
                            <template x-if="errors.company">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.company[0]"></p>
                            </template>
                        </div>

                        <div>
                            <x-ui.phone
                                name="enterprise_modal_phone"
                                id="enterprise_modal_phone"
                                label="Contact Number"
                                placeholder="000-000-0000"
                                x-on:input="clearError('phone')"
                                x-on:change="clearError('phone')"
                            />
                            <template x-if="errors.phone">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.phone[0]"></p>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label for="enterprise_modal_message" class="block text-sm font-medium text-gray-800 mb-1.5">
                            Message / Requirements <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="enterprise_modal_message"
                            x-model="form.message"
                            @input="clearError('message')"
                            rows="4"
                            placeholder="Briefly describe your Enterprise requirements..."
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all resize-y min-h-[120px]"
                        ></textarea>
                        <template x-if="errors.message">
                            <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.message[0]"></p>
                        </template>
                    </div>

                    <div aria-hidden="true" class="absolute left-[-10000px] top-auto h-px w-px overflow-hidden">
                        <label for="enterprise_modal_website">Website</label>
                        <input
                            type="text"
                            id="enterprise_modal_website"
                            name="website"
                            tabindex="-1"
                            autocomplete="off"
                            x-model="form.website"
                        >
                    </div>

                    <div class="border border-gray-200 rounded-2xl p-4 bg-gray-50/50 flex flex-col items-center justify-center min-h-[90px]">
                        @if(config('services.recaptcha.site_key'))
                            <div class="enterprise-recaptcha-container"></div>
                        @else
                            <div class="text-xs text-gray-500 text-center flex items-center gap-2">
                                <span>🤖 Google reCAPTCHA verified</span>
                            </div>
                        @endif
                        <template x-if="errors['g-recaptcha-response']">
                            <p class="mt-2 text-xs text-red-600 break-words break-all" x-text="errors['g-recaptcha-response'][0]"></p>
                        </template>
                    </div>

                    <div>
                        <label class="flex items-start gap-3 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                x-model="form.consent"
                                class="w-4 h-4 mt-0.5 rounded border-gray-300 text-[#2e2e80] focus:ring-[#2e2e80] focus:ring-0 cursor-pointer transition-colors"
                            >
                            <span class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                                I agree to the
                                <a href="{{ route('terms') }}" target="_blank" class="text-[#2e2e80] hover:text-[#1f1f59] font-medium underline underline-offset-2">Terms &amp; Conditions</a>
                                and
                                <a href="{{ route('privacy') }}" target="_blank" class="text-[#2e2e80] hover:text-[#1f1f59] font-medium underline underline-offset-2">Privacy Policy</a>
                                <span class="text-red-500">*</span>
                            </span>
                        </label>
                        <template x-if="errors.consent">
                            <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.consent[0]"></p>
                        </template>
                    </div>

                    <div class="pt-2">
                        <button
                            type="button"
                            @click="submitForm()"
                            :disabled="loading || !canSubmit"
                            :class="canSubmit && !loading ? 'bg-[#2e2e80] hover:bg-[#1f1f59] text-white shadow-md hover:shadow-lg cursor-pointer' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                            class="w-full py-3.5 px-6 rounded-xl font-bold text-sm transition-all duration-200 flex items-center justify-center gap-2"
                        >
                            <template x-if="loading">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="loading ? 'Submitting...' : 'Submit Request'"></span>
                        </button>
                    </div>
                </div>

                <div x-show="step === 'success'" x-cloak class="text-center py-6 space-y-5">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-[#2e2e80] border border-indigo-200/80 shadow-xs">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <h3 class="text-2xl font-extrabold text-gray-900 font-display">
                        Thank You!
                    </h3>

                    <p class="text-sm text-gray-600 max-w-md mx-auto leading-relaxed" x-text="successMessage"></p>

                    <div class="pt-2">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="w-full py-3.5 px-6 bg-[#2e2e80] hover:bg-[#1f1f59] text-white rounded-xl font-bold text-sm shadow-md hover:shadow-lg transition-all cursor-pointer"
                        >
                            Done &amp; Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function enterpriseSalesModal() {
    return {
        open: false,
        step: 'form',
        loading: false,
        serverError: '',
        successMessage: 'Thank you. Our sales team will review your requirements and contact you shortly.',
        errors: {},
        recaptchaWidgetId: null,
        recaptchaToken: '',

        form: {
            name: '',
            email: '',
            company: '',
            phone: '',
            message: '',
            website: '',
            consent: true
        },

        get canSubmit() {
            return this.form.name.trim() !== '' &&
                   this.form.email.trim() !== '' &&
                   this.form.company.trim() !== '' &&
                   this.form.message.trim().length >= 10 &&
                   this.form.consent === true;
        },

        async initRecaptcha() {
            if (typeof window.loadRecaptcha === 'function') {
                try {
                    await window.loadRecaptcha();
                } catch (e) {}
            }

            const tryRender = (attempts = 0) => {
                if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.render === 'function') {
                    const container = this.$el.querySelector('.enterprise-recaptcha-container');
                    if (container && container.children.length === 0) {
                        try {
                            this.recaptchaWidgetId = grecaptcha.render(container, {
                                'sitekey': '{{ config("services.recaptcha.site_key") }}',
                                'callback': (token) => {
                                    this.recaptchaToken = token;
                                    this.clearError('g-recaptcha-response');
                                },
                                'expired-callback': () => {
                                    this.recaptchaToken = '';
                                }
                            });
                        } catch (e) {}
                    }
                    return;
                }

                if (attempts < 40) {
                    setTimeout(() => tryRender(attempts + 1), 50);
                }
            };

            tryRender();
        },

        resetRecaptcha() {
            this.recaptchaToken = '';
            if (this.recaptchaWidgetId !== null && typeof grecaptcha !== 'undefined') {
                try {
                    grecaptcha.reset(this.recaptchaWidgetId);
                } catch (e) {}
            }
        },

        openModal() {
            this.open = true;
            document.body.style.overflow = 'hidden';
            if (typeof window.loadRecaptcha === 'function') {
                window.loadRecaptcha();
            }
            this.$nextTick(() => {
                this.initRecaptcha();
            });
        },

        closeModal() {
            this.open = false;
            document.body.style.overflow = '';
            setTimeout(() => {
                this.resetForm();
            }, 300);
        },

        clearError(field) {
            if (this.errors[field]) {
                delete this.errors[field];
            }
            this.serverError = '';
        },

        resetForm() {
            this.step = 'form';
            this.loading = false;
            this.serverError = '';
            this.errors = {};
            this.resetRecaptcha();
            this.form = {
                name: '',
                email: '',
                company: '',
                phone: '',
                message: '',
                website: '',
                consent: true
            };
        },

        async submitForm() {
            if (!this.canSubmit || this.loading) return;

            this.loading = true;
            this.serverError = '';
            this.errors = {};

            const hiddenPhone = document.getElementById('enterprise_modal_phone');
            const phoneVal = hiddenPhone ? hiddenPhone.value : this.form.phone;

            let recaptchaToken = this.recaptchaToken;

            if (!recaptchaToken) {
                const recaptchaInput = this.$el.querySelector('textarea[name="g-recaptcha-response"], .g-recaptcha-response');
                if (recaptchaInput && recaptchaInput.value) {
                    recaptchaToken = recaptchaInput.value;
                }
            }

            if (!recaptchaToken && this.recaptchaWidgetId !== null && typeof grecaptcha !== 'undefined') {
                try {
                    recaptchaToken = grecaptcha.getResponse(this.recaptchaWidgetId);
                } catch (e) {}
            }

            if (!recaptchaToken && typeof grecaptcha !== 'undefined') {
                try {
                    recaptchaToken = grecaptcha.getResponse();
                } catch (e) {
                    recaptchaToken = '';
                }
            }

            if (!recaptchaToken && !'{{ config("services.recaptcha.site_key") }}') {
                recaptchaToken = 'dev-bypassed-token';
            }

            const payload = {
                name: this.form.name,
                email: this.form.email,
                company: this.form.company,
                phone: phoneVal,
                message: this.form.message,
                consent: this.form.consent ? '1' : '',
                website: this.form.website || '',
                'g-recaptcha-response': recaptchaToken
            };

            try {
                const response = await fetch('{{ route("sign-in.enterprise") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    this.successMessage = data.message || this.successMessage;
                    this.step = 'success';
                    return;
                }

                if (response.status === 422) {
                    this.errors = data.errors || {};
                    if (this.errors['g-recaptcha-response']) {
                        this.resetRecaptcha();
                    }
                    if (Object.keys(this.errors).length === 0 && data.message) {
                        this.serverError = data.message;
                    }
                } else {
                    this.serverError = data.message || 'An unexpected error occurred. Please try again.';
                }
            } catch (err) {
                this.serverError = 'Unable to connect to server. Please check your internet connection.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
