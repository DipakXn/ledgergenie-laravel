<div
    id="sign-in-modal"
    x-data="signInModal()"
    x-show="open"
    x-cloak
    @keydown.escape.window="closeModal()"
    @open-sign-in-modal.window="openModal($event.detail)"
    class="fixed inset-0 z-50 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-headline"
>
    {{-- Backdrop --}}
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

    {{-- Modal Dialog Positioner --}}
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
            {{-- Modal Header --}}
            <div class="bg-gradient-to-br from-[#2e2e80] via-[#242468] to-[#1f1f59] px-6 py-7 sm:px-8 sm:py-8 text-white relative overflow-hidden">
                {{-- Geometric Abstract Background Pattern --}}
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px] opacity-15 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-blue-600/10 rounded-full blur-2xl pointer-events-none" aria-hidden="true"></div>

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
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/15 text-white border border-white/20 mb-0.5">
                                Project Kickoff
                            </span>
                            <p id="modal-headline" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white font-display">
                                Start Your Project
                            </p>
                        </div>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm text-white/90 leading-relaxed max-w-lg">
                        Complete your details to begin your project.
                    </p>
                </div>
            </div>

            {{-- Progress Bar Header --}}
            <div x-show="step !== 'success'" class="px-6 sm:px-8 pt-6 pb-2 border-b border-indigo-100/60 bg-indigo-50/20">
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden mb-3">
                    <div
                        class="h-full bg-gradient-to-r from-[#2e2e80] to-[#4747b2] transition-all duration-500 ease-out rounded-full shadow-xs"
                        :style="'width: ' + (step === 1 ? '50%' : '100%')"
                    ></div>
                </div>

                <div class="flex items-center justify-between text-xs sm:text-sm font-medium">
                    <span :class="step === 1 ? 'text-[#2e2e80] font-semibold' : 'text-gray-400'">
                        Step 1 of 2 — Project Scope &amp; Region
                    </span>
                    <span :class="step === 2 ? 'text-[#2e2e80] font-semibold' : 'text-gray-400'">
                        Step 2 of 2 — Contact Details
                    </span>
                </div>
            </div>

            {{-- Modal Content Body --}}
            <div class="p-6 sm:p-8">

                {{-- General Server Error Notification --}}
                <div x-show="serverError" x-cloak class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-xs sm:text-sm flex items-start gap-2.5 max-w-full overflow-hidden break-words">
                    <svg class="w-5 h-5 shrink-0 text-red-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="min-w-0 flex-1 break-words break-all leading-normal text-red-800" x-text="serverError"></span>
                </div>

                {{-- STEP 1: Account Setup --}}
                <div x-show="step === 1" class="space-y-5">

                    {{-- Region / Country --}}
                    <div>
                        <label for="modal_region" class="block text-sm font-medium text-gray-800 mb-1.5">
                            Region / Country <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="modal_region"
                                x-model="form.region"
                                @change="clearError('region')"
                                :class="form.region === '' ? 'text-gray-400' : 'text-gray-900'"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all appearance-none bg-white pr-10"
                            >
                                <option value="" disabled selected>Select Region / Country</option>
                                <option value="United States" class="text-gray-900">United States</option>
                                <option value="United Kingdom" class="text-gray-900">United Kingdom</option>
                                <option value="Canada" class="text-gray-900">Canada</option>
                                <option value="Australia" class="text-gray-900">Australia</option>
                                
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3" :class="form.region === '' ? 'text-gray-500' : 'text-[#2e2e80]'">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <template x-if="errors.region">
                            <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.region[0]"></p>
                        </template>
                    </div>

                    {{-- User Type (Radio Cards) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1.5">
                            I am <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 gap-3">
                            <label
                                :class="form.userType === 'CPA' ? 'border-[#2e2e80] bg-indigo-50/60 text-[#2e2e80] shadow-xs' : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400'"
                                class="relative flex items-center p-3.5 rounded-xl border cursor-pointer transition-all"
                            >
                                <input
                                    type="radio"
                                    name="user_type"
                                    value="CPA"
                                    x-model="form.userType"
                                    @change="onUserTypeChange()"
                                    class="sr-only"
                                >
                                <div
                                    :class="form.userType === 'CPA' ? 'border-[#2e2e80] bg-[#2e2e80]' : 'border-gray-300 bg-white'"
                                    class="w-5 h-5 rounded-full border flex items-center justify-center mr-3 shrink-0 transition-colors"
                                >
                                    <div x-show="form.userType === 'CPA'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <span class="text-sm font-semibold">CPA</span>
                            </label>

                            <label
                                :class="form.userType === 'Business' ? 'border-[#2e2e80] bg-indigo-50/60 text-[#2e2e80] shadow-xs' : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400'"
                                class="relative flex items-center p-3.5 rounded-xl border cursor-pointer transition-all"
                            >
                                <input
                                    type="radio"
                                    name="user_type"
                                    value="Business"
                                    x-model="form.userType"
                                    @change="onUserTypeChange()"
                                    class="sr-only"
                                >
                                <div
                                    :class="form.userType === 'Business' ? 'border-[#2e2e80] bg-[#2e2e80]' : 'border-gray-300 bg-white'"
                                    class="w-5 h-5 rounded-full border flex items-center justify-center mr-3 shrink-0 transition-colors"
                                >
                                    <div x-show="form.userType === 'Business'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <span class="text-sm font-semibold">Business (Owner)</span> 
                            </label>
                        </div>
                        <template x-if="errors.user_type">
                            <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.user_type[0]"></p>
                        </template>
                    </div>

                    {{-- Dynamic Select Plan --}}
                    <div>
                        <label for="modal_plan" class="block text-sm font-medium text-gray-800 mb-1.5">
                            Select Plan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="modal_plan"
                                x-model="form.plan"
                                @change="clearError('plan')"
                                :class="form.plan === '' ? 'text-gray-400' : 'text-gray-900'"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all appearance-none bg-white pr-10"
                            >
                                <option value="" disabled selected>Choose Your Preferred Plan</option>
                                <template x-for="option in availablePlans" :key="option.value">
                                    <option :value="option.value" x-text="option.label" class="text-gray-900"></option>
                                </template>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3" :class="form.plan === '' ? 'text-gray-500' : 'text-[#2e2e80]'">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <template x-if="errors.plan">
                            <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.plan[0]"></p>
                        </template>
                    </div>

                    {{-- Step 1 Next Button --}}
                    <div class="pt-4">
                        <button
                            type="button"
                            @click="goToStep2()"
                            :disabled="!canGoNext"
                            :class="canGoNext ? 'bg-[#2e2e80] text-white hover:bg-[#1f1f59] shadow-md hover:shadow-lg cursor-pointer' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                            class="w-full py-3.5 px-6 rounded-xl font-bold text-base transition-all duration-200 flex items-center justify-center gap-2"
                        >
                            <span>Continue Project Setup</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                </div>

                {{-- STEP 2: Account Details --}}
                <div x-show="step === 2" x-cloak class="space-y-5">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Full Name --}}
                        <div>
                            <label for="modal_name" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="modal_name"
                                x-model="form.name"
                                @input="clearError('name')"
                                placeholder="John Doe"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all"
                            >
                            <template x-if="errors.name">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.name[0]"></p>
                            </template>
                        </div>

                        {{-- Email Address --}}
                        <div>
                            <label for="modal_email" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="modal_email"
                                x-model="form.email"
                                @input="clearError('email')"
                                placeholder="name@company.com"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all"
                            >
                            <template x-if="errors.email">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.email[0]"></p>
                            </template>
                        </div>

                        {{-- Company Name --}}
                        <div>
                            <label for="modal_company" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Company Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="modal_company"
                                x-model="form.company"
                                @input="clearError('company')"
                                placeholder="Company Name"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#2e2e80] transition-all"
                            >
                            <template x-if="errors.company">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.company[0]"></p>
                            </template>
                        </div>

                        {{-- Contact Number (using intl-tel-input component UI) --}}
                        <div>
                            <x-ui.phone
                                name="modal_phone"
                                id="modal_phone"
                                label="Contact Number"
                                placeholder="000-000-0000"
                                x-on:input="syncPhoneFromInput(); clearError('phone')"
                                x-on:change="syncPhoneFromInput(); clearError('phone')"
                                x-on:countrychange="syncPhoneFromInput(); clearError('phone')"
                            />
                            <template x-if="errors.phone">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.phone[0]"></p>
                            </template>
                        </div>
                    </div>

                    {{-- Honeypot: hidden from humans, bots that fill it are rejected --}}
                    <div aria-hidden="true" class="absolute left-[-10000px] top-auto h-px w-px overflow-hidden">
                        <label for="modal_website">Website</label>
                        <input
                            type="text"
                            id="modal_website"
                            name="website"
                            tabindex="-1"
                            autocomplete="off"
                            x-model="form.website"
                        >
                    </div>

                    {{-- Terms & Conditions Checkbox --}}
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

                    @if(config('services.recaptcha.site_key'))
                        <div>
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            <template x-if="errors['g-recaptcha-response']">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors['g-recaptcha-response'][0]"></p>
                            </template>
                        </div>
                    @endif

                    {{-- Step 2 Buttons (Back & Submit) --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="button"
                            @click="step = 1"
                            class="w-1/3 py-3 px-4 rounded-xl border border-gray-200 text-gray-700 bg-gray-50 hover:bg-indigo-50/50 hover:border-indigo-200 font-semibold text-sm transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>Back</span>
                        </button>

                        <button
                            type="button"
                            @click="submitForm()"
                            :disabled="loading || !canSubmit"
                            :class="canSubmit && !loading ? 'bg-[#2e2e80] hover:bg-[#1f1f59] text-white shadow-md hover:shadow-lg cursor-pointer' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                            class="w-2/3 py-3.5 px-6 rounded-xl font-bold text-sm transition-all duration-200 flex items-center justify-center gap-2"
                        >
                            <template x-if="loading">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="submitButtonLabel"></span>
                        </button>
                    </div>

                </div>

                {{-- SUCCESS CONFIRMATION STEP --}}
                <div x-show="step === 'success'" x-cloak class="text-center py-6 space-y-5 animate-fade-in">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-[#2e2e80] border border-indigo-200/80 shadow-xs">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <p class="text-2xl font-extrabold text-gray-900 font-display">
                        Thank You!
                    </p>

                    <p class="text-sm text-gray-600 max-w-md mx-auto leading-relaxed" x-text="successMessage"></p>

                    <div class="bg-indigo-50/40 border border-indigo-200/80 rounded-2xl p-4 text-left text-xs text-gray-700 space-y-2 max-w-md mx-auto">
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">Selected Plan:</span>
                            <span class="font-semibold text-[#2e2e80]" x-text="form.plan"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 font-medium">User Type:</span>
                            <span class="font-semibold" x-text="form.userType"></span>
                        </div>
                    </div>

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

@include('partials.lg-recaptcha-modal-helpers')

<script>
function signInModal() {
    return {
        open: false,
        recaptchaEnabled: @json(filled(config('services.recaptcha.site_key'))),
        step: 1,
        loading: false,
        redirecting: false,
        serverError: '',
        errors: {},
        cpaPlans: [],
        businessPlans: [],
        plansLoading: false,
        successMessage: 'Your project onboarding request has been submitted successfully. Our team will review your project requirements and reach out shortly!',
        enterprisePlanCode: @json(config('ledgergenie.enterprise_plan_code', 'biz_enterprise')),

        form: {
            region: '',
            userType: 'CPA',
            plan: '',
            name: '',
            email: '',
            company: '',
            phone: '',
            website: '',
            consent: true
        },

        get availablePlans() {
            return this.form.userType === 'CPA' ? this.cpaPlans : this.businessPlans;
        },

        get canGoNext() {
            return this.form.region.trim() !== '' &&
                   this.form.userType.trim() !== '' &&
                   this.form.plan.trim() !== '';
        },

        get isEnterprisePlan() {
            return this.form.plan === this.enterprisePlanCode;
        },

        get submitButtonLabel() {
            if (this.loading) {
                if (this.redirecting) {
                    return 'Redirecting to checkout...';
                }

                return this.isEnterprisePlan ? 'Submitting...' : 'Continuing...';
            }

            return this.isEnterprisePlan ? 'Submit' : 'Continue to Checkout';
        },

        get canSubmit() {
            const baseReady = this.form.region.trim() !== '' &&
                   this.form.userType.trim() !== '' &&
                   this.form.plan.trim() !== '' &&
                   this.form.name.trim() !== '' &&
                   this.form.email.trim() !== '' &&
                   this.form.company.trim() !== '' &&
                   this.form.consent === true;

            if (! baseReady) {
                return false;
            }

            if (this.isEnterprisePlan) {
                return this.form.phone.trim() !== '';
            }

            return true;
        },

        syncPhoneFromInput() {
            const hiddenPhone = document.getElementById('modal_phone');
            this.form.phone = hiddenPhone ? hiddenPhone.value.trim() : '';
        },

        mapPlanOptions(plans) {
            return (Array.isArray(plans) ? plans : []).map(plan => ({
                value: plan.plan_code,
                label: plan.label
            }));
        },

        async fetchPlansFor(userType, refresh = false) {
            const url = new URL('{{ route("sign-in.plans") }}', window.location.origin);
            url.searchParams.set('user_type', userType);
            if (refresh) {
                url.searchParams.set('refresh', '1');
            }

            const response = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            return this.mapPlanOptions(data.plans);
        },

        ensureSelectedPlanIsValid() {
            const mapped = this.availablePlans;
            if (this.form.plan && !mapped.some(p => p.value === this.form.plan)) {
                this.form.plan = '';
            }
        },

        async preloadPlans(refresh = false) {
            const needsCpa = refresh || this.cpaPlans.length === 0;
            const needsBusiness = refresh || this.businessPlans.length === 0;

            if (!needsCpa && !needsBusiness) {
                this.ensureSelectedPlanIsValid();
                return;
            }

            this.plansLoading = true;

            try {
                const tasks = [];

                if (needsCpa) {
                    tasks.push(this.fetchPlansFor('CPA', refresh).then((plans) => {
                        this.cpaPlans = plans;
                    }));
                }

                if (needsBusiness) {
                    tasks.push(this.fetchPlansFor('Business', refresh).then((plans) => {
                        this.businessPlans = plans;
                    }));
                }

                await Promise.all(tasks);
                this.ensureSelectedPlanIsValid();
            } catch (e) {
                this.serverError = 'Unable to load plans. Please try again.';
            } finally {
                this.plansLoading = false;
            }
        },

        onUserTypeChange() {
            this.clearError('user_type');
            this.clearError('plan');
            this.form.plan = '';
            this.ensureSelectedPlanIsValid();
        },

        async openModal(detail = null) {
            this.open = true;
            document.body.style.overflow = 'hidden';

            if (detail && typeof detail === 'object' && detail.userType) {
                this.form.userType = detail.userType;
            }

            await this.preloadPlans(false);

            if (detail && typeof detail === 'object' && detail.planCode) {
                this.form.plan = detail.planCode;
                this.ensureSelectedPlanIsValid();
            }
        },

        closeModal() {
            this.open = false;
            document.body.style.overflow = '';
            setTimeout(() => {
                this.resetForm();
            }, 300);
        },

        goToStep2() {
            if (this.canGoNext) {
                this.step = 2;
                this.$nextTick(async () => {
                    this.syncPhoneFromInput();
                    if (!this.recaptchaEnabled) {
                        return;
                    }

                    const root = document.getElementById('sign-in-modal');
                    if (root && typeof window.lgReadRecaptchaToken === 'function') {
                        await window.lgReadRecaptchaToken(root);
                    }
                });
            }
        },

        clearError(field) {
            if (this.errors[field]) {
                delete this.errors[field];
            }
            this.serverError = '';
        },

        resetForm() {
            this.step = 1;
            this.loading = false;
            this.redirecting = false;
            this.serverError = '';
            this.errors = {};
            this.successMessage = 'Your project onboarding request has been submitted successfully. Our team will review your project requirements and reach out shortly!';
            this.form = {
                region: '',
                userType: 'CPA',
                plan: '',
                name: '',
                email: '',
                company: '',
                phone: '',
                website: '',
                consent: true
            };
        },

        async submitForm() {
            if (!this.canSubmit || this.loading) return;

            this.loading = true;
            this.serverError = '';
            this.errors = {};

            const hiddenPhone = document.getElementById('modal_phone');
            const phoneVal = hiddenPhone ? hiddenPhone.value : this.form.phone;

            const payload = {
                region: this.form.region,
                user_type: this.form.userType,
                plan: this.form.plan,
                name: this.form.name,
                email: this.form.email,
                company: this.form.company,
                phone: phoneVal,
                consent: this.form.consent ? '1' : '',
                website: this.form.website || ''
            };

            const signInRoot = document.getElementById('sign-in-modal');
            if (this.recaptchaEnabled) {
                payload['g-recaptcha-response'] = signInRoot && typeof window.lgReadRecaptchaToken === 'function'
                    ? await window.lgReadRecaptchaToken(signInRoot)
                    : '';
            }

            try {
                const response = await fetch('{{ route("sign-in.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success && data.redirect_url) {
                    this.redirecting = true;
                    window.location.href = data.redirect_url;
                    return;
                }

                if (response.ok && data.success && ! data.redirect_url) {
                    this.successMessage = data.message || this.successMessage;
                    this.step = 'success';
                    return;
                }

                if (data.redirect_url && data.reason === 'active_subscription') {
                    window.location.href = data.redirect_url;
                    return;
                }

                if (response.status === 422) {
                    this.errors = data.errors || {};
                    if (this.errors.region || this.errors.user_type || this.errors.plan) {
                        this.step = 1;
                    }
                    if (this.errors['g-recaptcha-response'] && signInRoot) {
                        if (typeof window.lgResetRecaptchaToken === 'function') {
                            window.lgResetRecaptchaToken(signInRoot);
                        }
                    }
                    if (Object.keys(this.errors).length === 0 && data.message) {
                        this.serverError = data.message;
                    }
                } else {
                    this.serverError = data.message || 'An unexpected error occurred. Please try again.';
                }

                if (data.reload_plans) {
                    await this.preloadPlans(true);
                    this.step = 1;
                }
            } catch (err) {
                this.serverError = 'Unable to connect to server. Please check your internet connection.';
            } finally {
                if (!this.redirecting) {
                    this.loading = false;
                }
            }
        }
    };
}
</script>
