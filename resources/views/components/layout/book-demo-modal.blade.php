<div
    x-data="bookDemoModal()"
    x-show="open"
    x-cloak
    @keydown.escape.window="closeModal()"
    @open-book-demo-modal.window="openModal()"
    class="fixed inset-0 z-50 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="demo-modal-headline"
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
            class="relative w-full transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all my-8"
            :class="step === 'success' ? 'max-w-3xl' : 'max-w-xl'"
        >
            {{-- Modal Header --}}
            <div class="bg-gradient-to-br from-[#4caf50] via-[#388e3c] to-[#2e7d32] px-6 py-7 sm:px-8 sm:py-8 text-white relative overflow-hidden">
                {{-- Soft Green Abstract Ambient Glows --}}
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-white/20 rounded-full blur-2xl pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-emerald-300/30 rounded-full blur-xl pointer-events-none" aria-hidden="true"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.08)_0%,transparent_70%)] pointer-events-none" aria-hidden="true"></div>

                <button
                    type="button"
                    @click.stop="closeModal()"
                    class="absolute top-5 right-5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white/50 transition-colors cursor-pointer z-20"
                    aria-label="Close modal"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative z-10 pr-12">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="inline-flex p-2.5 rounded-2xl bg-white/15 backdrop-blur-md text-white border border-white/20 shadow-xs shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-white/20 text-white border border-white/30 mb-0.5">
                                Live Walkthrough
                            </span>
                            <h2 id="demo-modal-headline" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white font-display">
                                Schedule Your Demo
                            </h2>
                        </div>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm text-white/90 leading-relaxed max-w-lg">
                        Fill in your details and pick a preferred date & time.
                    </p>
                </div>
            </div>

            {{-- Progress Bar Header --}}
            <div x-show="step !== 'success'" class="px-6 sm:px-8 pt-6 pb-2 border-b border-emerald-100/60 bg-emerald-50/20">
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden mb-3">
                    <div
                        class="h-full bg-gradient-to-r from-[#4caf50] to-[#66bb6a] transition-all duration-500 ease-out rounded-full shadow-xs"
                        :style="'width: ' + (step === 1 ? '50%' : '100%')"
                    ></div>
                </div>

                <div class="flex items-center justify-between text-xs sm:text-sm font-medium">
                    <span :class="step === 1 ? 'text-[#388e3c] font-semibold' : 'text-gray-400'">
                        Step 1 of 2 — Schedule
                    </span>
                    <span :class="step === 2 ? 'text-[#388e3c] font-semibold' : 'text-gray-400'">
                        Step 2 of 2 — Your Details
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

                {{-- STEP 1: Plan & Schedule --}}
                <div x-show="step === 1" class="space-y-5">

                    {{-- Region / Country --}}
                    <div>
                        <label for="book_demo_region" class="block text-sm font-medium text-gray-800 mb-1.5">
                            Region / Country <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="book_demo_region"
                                x-model="form.region"
                                @change="clearError('region')"
                                :class="form.region === '' ? 'text-gray-400' : 'text-gray-900'"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all appearance-none bg-white pr-10"
                            >
                                <option value="" disabled selected>Select Region / Country</option>
                                <option value="United States" class="text-gray-900">United States</option>
                                <option value="United Kingdom" class="text-gray-900">United Kingdom</option>
                                <option value="Canada" class="text-gray-900">Canada</option>
                                <option value="Australia" class="text-gray-900">Australia</option>
                                
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3" :class="form.region === '' ? 'text-gray-500' : 'text-[#388e3c]'">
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
                                :class="form.userType === 'CPA' ? 'border-[#4caf50] bg-emerald-50/60 text-[#2e7d32] shadow-xs' : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400'"
                                class="relative flex items-center p-3.5 rounded-xl border cursor-pointer transition-all"
                            >
                                <input
                                    type="radio"
                                    name="book_demo_user_type"
                                    value="CPA"
                                    x-model="form.userType"
                                    @change="onUserTypeChange()"
                                    class="sr-only"
                                >
                                <div
                                    :class="form.userType === 'CPA' ? 'border-[#4caf50] bg-[#4caf50]' : 'border-gray-300 bg-white'"
                                    class="w-5 h-5 rounded-full border flex items-center justify-center mr-3 shrink-0 transition-colors"
                                >
                                    <div x-show="form.userType === 'CPA'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <span class="text-sm font-semibold">CPA</span>
                            </label>

                            <label
                                :class="form.userType === 'Business' ? 'border-[#4caf50] bg-emerald-50/60 text-[#2e7d32] shadow-xs' : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400'"
                                class="relative flex items-center p-3.5 rounded-xl border cursor-pointer transition-all"
                            >
                                <input
                                    type="radio"
                                    name="book_demo_user_type"
                                    value="Business"
                                    x-model="form.userType"
                                    @change="onUserTypeChange()"
                                    class="sr-only"
                                >
                                <div
                                    :class="form.userType === 'Business' ? 'border-[#4caf50] bg-[#4caf50]' : 'border-gray-300 bg-white'"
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

                    {{-- Schedule Grid: Preferred Date & Preferred Time --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Preferred Date --}}
                        <div>
                            <label for="book_demo_date" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Preferred Date <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="date"
                                id="book_demo_date"
                                x-model="form.preferredDate"
                                :min="minDate"
                                @change="clearError('preferred_date')"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all"
                            >
                            <template x-if="errors.preferred_date">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.preferred_date[0]"></p>
                            </template>
                        </div>

                        {{-- Preferred Time (Dropdown - Dynamic 30 min slots for 24 hours) --}}
                        <div>
                            <label for="book_demo_time" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Preferred Time <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select
                                    id="book_demo_time"
                                    x-model="form.preferredTime"
                                    @change="clearError('preferred_time')"
                                    :class="form.preferredTime === '' ? 'text-gray-400' : 'text-gray-900'"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all appearance-none bg-white pr-10"
                                >
                                    <option value="" disabled selected>Select Preferred Time</option>
                                    <template x-for="slot in timeSlots" :key="slot">
                                        <option :value="slot" x-text="slot" class="text-gray-900"></option>
                                    </template>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3" :class="form.preferredTime === '' ? 'text-gray-500' : 'text-[#388e3c]'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                            <template x-if="errors.preferred_time">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.preferred_time[0]"></p>
                            </template>
                        </div>
                    </div>

                    {{-- Step 1 Next Button --}}
                    <div class="pt-4">
                        <button
                            type="button"
                            @click="goToStep2()"
                            :disabled="!canGoNext"
                            :class="canGoNext ? 'bg-[#4caf50] text-white hover:bg-[#388e3c] shadow-md hover:shadow-lg cursor-pointer' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                            class="w-full py-3.5 px-6 rounded-xl font-bold text-base transition-all duration-200 flex items-center justify-center gap-2"
                        >
                            <span>Continue to Details</span>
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
                            <label for="book_demo_name" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="book_demo_name"
                                x-model="form.name"
                                @input="clearError('name')"
                                placeholder="John Doe"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all"
                            >
                            <template x-if="errors.name">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.name[0]"></p>
                            </template>
                        </div>

                        {{-- Email Address --}}
                        <div>
                            <label for="book_demo_email" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="book_demo_email"
                                x-model="form.email"
                                @input="clearError('email')"
                                placeholder="name@company.com"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all"
                            >
                            <template x-if="errors.email">
                                <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.email[0]"></p>
                            </template>
                        </div>

                        {{-- Company Name (Optional) --}}
                        <div>
                            <label for="book_demo_company" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Company Name
                            </label>
                            <input
                                type="text"
                                id="book_demo_company"
                                x-model="form.company"
                                placeholder="Company Name"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all"
                            >
                        </div>

                        {{-- Contact Number (using intl-tel-input component UI) --}}
                        <div>
                            <x-ui.phone
                                name="book_demo_phone"
                                id="book_demo_phone"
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

                    {{-- Message / Special Instructions --}}
                    <div>
                        <label for="book_demo_message" class="block text-sm font-medium text-gray-800 mb-1.5">
                            Message / Special Instructions
                        </label>
                        <textarea
                            id="book_demo_message"
                            x-model="form.message"
                            rows="3"
                            placeholder="We'd love to know what specific topics or features you'd like us to cover..."
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-gray-900 text-sm focus:outline-none focus:ring-0 focus:border-[#4caf50] transition-all resize-none"
                        ></textarea>
                    </div>

                    {{-- Google reCAPTCHA Container --}}
                    <div class="border border-gray-200 rounded-2xl p-4 bg-gray-50/50 flex flex-col items-center justify-center min-h-[90px]">
                        @if(config('services.recaptcha.site_key'))
                            <div class="book-demo-recaptcha-container"></div>
                        @else
                            <div class="text-xs text-gray-500 text-center flex items-center gap-2">
                                <span>🤖 Google reCAPTCHA verified</span>
                            </div>
                        @endif
                        <template x-if="errors['g-recaptcha-response']">
                            <p class="mt-2 text-xs text-red-600 break-words break-all" x-text="errors['g-recaptcha-response'][0]"></p>
                        </template>
                    </div>

                    {{-- Terms & Conditions Checkbox --}}
                    <div>
                        <label class="flex items-start gap-3 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                x-model="form.consent"
                                class="w-4 h-4 mt-0.5 rounded border-gray-300 text-[#4caf50] focus:ring-[#4caf50] focus:ring-0 cursor-pointer transition-colors"
                            >
                            <span class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                                I agree to the
                                <a href="{{ route('terms') }}" target="_blank" class="text-[#388e3c] hover:text-[#2e7d32] font-medium underline underline-offset-2">Terms &amp; Conditions</a>
                                and
                                <a href="{{ route('privacy') }}" target="_blank" class="text-[#388e3c] hover:text-[#2e7d32] font-medium underline underline-offset-2">Privacy Policy</a>
                                <span class="text-red-500">*</span>
                            </span>
                        </label>
                        <template x-if="errors.consent">
                            <p class="mt-1.5 text-xs text-red-600 break-words break-all" x-text="errors.consent[0]"></p>
                        </template>
                    </div>

                    {{-- Step 2 Buttons (Back & Submit) --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="button"
                            @click="step = 1"
                            class="w-1/3 py-3 px-4 rounded-xl border border-gray-200 text-gray-700 bg-gray-50 hover:bg-emerald-50/50 hover:border-emerald-200 font-semibold text-sm transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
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
                            :class="canSubmit && !loading ? 'bg-[#4caf50] hover:bg-[#388e3c] text-white shadow-md hover:shadow-lg cursor-pointer' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                            class="w-2/3 py-3.5 px-6 rounded-xl font-bold text-sm transition-all duration-200 flex items-center justify-center gap-2"
                        >
                            <template x-if="loading">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="loading ? 'Scheduling...' : 'Schedule My Demo'"></span>
                        </button>
                    </div>

                </div>

                {{-- SUCCESS CONFIRMATION STEP --}}
                <div x-show="step === 'success'" x-cloak class="py-2 space-y-5 animate-fade-in">
                    <div class="text-center space-y-4">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-[#388e3c] border border-emerald-200/80 shadow-xs">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <p class="text-sm text-gray-600 max-w-lg mx-auto leading-relaxed">
                            Thank you! Your request has been submitted. Please select a convenient time below to book your demo.
                        </p>
                    </div>

                    <div class="bg-emerald-50/40 border border-emerald-200/80 rounded-2xl p-4 text-left text-xs text-gray-700 space-y-2">
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500 font-medium">User Type:</span>
                            <span class="font-semibold" x-text="form.userType"></span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500 font-medium">Preferred Date:</span>
                            <span class="font-semibold" x-text="form.preferredDate"></span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500 font-medium">Preferred Time:</span>
                            <span class="font-semibold text-[#388e3c]" x-text="form.preferredTime"></span>
                        </div>
                    </div>

                    <div
                        x-ref="calendlyEmbed"
                        class="w-full overflow-hidden rounded-2xl border border-emerald-100 bg-white"
                        style="min-width:320px;height:700px;"
                        aria-label="Choose a demo time"
                    ></div>
                    <p x-show="calendlyError" x-cloak class="text-sm text-red-600 text-center" x-text="calendlyError"></p>

                    <div class="pt-1">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="w-full py-3.5 px-6 bg-[#4caf50] hover:bg-[#388e3c] text-white rounded-xl font-bold text-sm shadow-md hover:shadow-lg transition-all cursor-pointer"
                        >
                            Done &amp; Close
                        </button>
                    </div>
                </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function bookDemoModal() {
    const today = new Date().toISOString().split('T')[0];

    // Helper to generate dynamic 30-minute time slots for full 24 hours
    const generateSlots = () => {
        const slots = [];
        for (let hour = 0; hour < 24; hour++) {
            for (let min of [0, 30]) {
                const startHour12 = hour % 12 === 0 ? 12 : hour % 12;
                const startPeriod = hour >= 12 ? 'PM' : 'AM';
                const startStr = `${String(startHour12).padStart(2, '0')}:${min === 0 ? '00' : '30'} ${startPeriod}`;

                const endTotalMin = hour * 60 + min + 30;
                const endHour24 = Math.floor(endTotalMin / 60) % 24;
                const endMin = endTotalMin % 60;
                const endHour12 = endHour24 % 12 === 0 ? 12 : endHour24 % 12;
                const endPeriod = (endTotalMin >= 24 * 60) ? 'AM' : (endHour24 >= 12 ? 'PM' : 'AM');
                const endStr = `${String(endHour12).padStart(2, '0')}:${endMin === 0 ? '00' : '30'} ${endPeriod}`;

                slots.push(`${startStr} - ${endStr}`);
            }
        }
        return slots;
    };

    return {
        open: false,
        step: 1,
        loading: false,
        serverError: '',
        minDate: today,
        errors: {},
        timeSlots: generateSlots(),
        recaptchaWidgetId: null,
        recaptchaToken: '',
        calendlyUrl: @json(config('services.calendly.book_demo_url')),
        calendlyError: '',

        init() {
            this.$watch('step', (val) => {
                if (val === 2) {
                    this.$nextTick(() => {
                        this.initRecaptcha();
                    });
                }
            });
        },

        async initRecaptcha() {
            if (typeof window.loadRecaptcha === 'function') {
                try {
                    await window.loadRecaptcha();
                } catch (e) {}
            }

            const tryRender = (attempts = 0) => {
                if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.render === 'function') {
                    const container = this.$el.querySelector('.book-demo-recaptcha-container');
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
                        } catch (e) {
                            // Fallback if already rendered
                        }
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

        form: {
            region: '',
            userType: 'CPA',
            preferredDate: today,
            preferredTime: '',
            name: '',
            email: '',
            company: '',
            phone: '',
            message: '',
            consent: true
        },

        get canGoNext() {
            return this.form.region.trim() !== '' &&
                   this.form.userType.trim() !== '' &&
                   this.form.preferredDate.trim() !== '' &&
                   this.form.preferredTime.trim() !== '';
        },

        get canSubmit() {
            return this.form.name.trim() !== '' &&
                   this.form.email.trim() !== '' &&
                   this.form.consent === true;
        },

        onUserTypeChange() {
            this.clearError('user_type');
        },

        openModal() {
            this.open = true;
            document.body.style.overflow = 'hidden';
            if (typeof window.loadRecaptcha === 'function') {
                window.loadRecaptcha();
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
                this.$nextTick(() => {
                    this.initRecaptcha();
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
            this.serverError = '';
            this.errors = {};
            this.calendlyError = '';
            this.resetRecaptcha();
            if (this.$refs.calendlyEmbed) {
                this.$refs.calendlyEmbed.innerHTML = '';
            }
            this.form = {
                region: '',
                userType: 'CPA',
                preferredDate: today,
                preferredTime: '',
                name: '',
                email: '',
                company: '',
                phone: '',
                message: '',
                consent: true
            };
        },

        loadCalendlyAssets() {
            if (window.Calendly) {
                return Promise.resolve();
            }

            if (!window.__bookDemoCalendlyAssets) {
                window.__bookDemoCalendlyAssets = new Promise((resolve, reject) => {
                    const cssHref = 'https://assets.calendly.com/assets/external/widget.css';
                    if (!document.querySelector('link[data-book-demo-calendly]')) {
                        const link = document.createElement('link');
                        link.rel = 'stylesheet';
                        link.href = cssHref;
                        link.setAttribute('data-book-demo-calendly', '1');
                        document.head.appendChild(link);
                    }

                    const script = document.createElement('script');
                    script.src = 'https://assets.calendly.com/assets/external/widget.js';
                    script.async = true;
                    script.onload = () => resolve();
                    script.onerror = () => {
                        window.__bookDemoCalendlyAssets = null;
                        reject(new Error('Calendly failed to load'));
                    };
                    document.body.appendChild(script);
                });
            }

            return window.__bookDemoCalendlyAssets;
        },

        mountCalendly() {
            this.calendlyError = '';

            this.loadCalendlyAssets()
                .then(() => {
                    const parent = this.$refs.calendlyEmbed;
                    if (!parent || typeof window.Calendly === 'undefined' || !this.calendlyUrl) {
                        this.calendlyError = 'We could not load the scheduling calendar. Please try again in a moment.';
                        return;
                    }

                    parent.innerHTML = '';

                    const params = new URLSearchParams({
                        background_color: 'ffffff',
                        text_color: '111827',
                        primary_color: '4caf50',
                    });

                    if (this.form.name) {
                        params.set('name', this.form.name);
                    }
                    if (this.form.email) {
                        params.set('email', this.form.email);
                    }

                    window.Calendly.initInlineWidget({
                        url: this.calendlyUrl + '?' + params.toString(),
                        parentElement: parent,
                    });
                })
                .catch(() => {
                    this.calendlyError = 'We could not load the scheduling calendar. Please try again in a moment.';
                });
        },

        async submitForm() {
            if (!this.canSubmit) return;

            this.loading = true;
            this.serverError = '';
            this.errors = {};

            const hiddenPhone = document.getElementById('book_demo_phone');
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
                region: this.form.region,
                user_type: this.form.userType,
                preferred_date: this.form.preferredDate,
                preferred_time: this.form.preferredTime,
                name: this.form.name,
                email: this.form.email,
                company: this.form.company,
                phone: phoneVal,
                message: this.form.message,
                consent: this.form.consent ? '1' : '',
                'g-recaptcha-response': recaptchaToken
            };

            try {
                const response = await fetch('{{ route("book-demo.store") }}', {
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
                    if (data.calendly_url) {
                        this.calendlyUrl = data.calendly_url;
                    }
                    this.step = 'success';
                    this.$nextTick(() => this.mountCalendly());
                } else if (response.status === 422) {
                    this.errors = data.errors || {};
                    if (this.errors['g-recaptcha-response']) {
                        this.resetRecaptcha();
                    }
                    if (this.errors.region || this.errors.user_type || this.errors.preferred_date || this.errors.preferred_time) {
                        this.step = 1;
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
