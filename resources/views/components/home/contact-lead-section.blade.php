{{-- ============================================================
     Contact / Lead Section Component
     Reference: Section 17 of Homepage
     ============================================================ --}}
<section id="contact-lead-section" class="relative py-14 sm:py-16 lg:py-20 bg-gradient-to-b from-slate-50 via-indigo-50/20 to-white border-b border-slate-200/70 scroll-mt-20 overflow-hidden">

    {{-- Decorative Ambient Light Glows --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-green/10 rounded-full blur-[130px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-brand-blue/10 rounded-full blur-[130px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none" style="mask-image: radial-gradient(ellipse 70% 70% at 50% 50%, black 30%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 70% 70% at 50% 50%, black 30%, transparent 100%);" aria-hidden="true"></div>

    <x-ui.container size="xl" class="relative z-10">
        
        <x-ui.section-heading
            title="Have some questions?"
            description="Simple, efficient, intelligent bookkeeping tailored for your growth"
            align="center"
            class="mb-8 sm:mb-10"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 max-w-6xl mx-auto items-stretch">
            
            {{-- Left Column: Copy & Value Checklist --}}
            <div class="lg:col-span-5 flex flex-col space-y-8">
                <div class="space-y-1">
                    
                    {{-- Eyebrow badge --}}
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-xs font-bold text-emerald-700 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Fast Response • Bookkeeping Guidance
                    </div>

                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight tracking-tight">
                        Get a Clear Picture of Your Bookkeeping in <span class="text-gradient-blue">Real Time</span>
                    </h3>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Speak with our financial automation specialists to discover how LedgerGenie streamlines your ledger categorization, rule matching, and live QuickBooks sync.
                    </p>

                    {{-- Feature Bullet Cards --}}
                    <div class="space-y-3.5 pt-2">
                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/90 border border-slate-200/70 shadow-2xs hover:border-brand-blue/30 transition-all">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100/80 mt-0.5">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">AI-Driven Ledger Accuracy Check</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Identify anomalies and unmapped vendor rules instantly.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/90 border border-slate-200/70 shadow-2xs hover:border-brand-blue/30 transition-all">
                            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-blue flex items-center justify-center shrink-0 border border-indigo-100/80 mt-0.5">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Real-Time Financial Visibility</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Live two-way sync across QuickBooks, Xero, and bank feeds.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/90 border border-slate-200/70 shadow-2xs hover:border-brand-blue/30 transition-all">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center shrink-0 border border-emerald-100/80 mt-0.5">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Process Automation Review</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Custom audit setup for firm scaling and CPA efficiency.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/90 border border-slate-200/70 shadow-2xs hover:border-brand-blue/30 transition-all">
                            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-brand-blue flex items-center justify-center shrink-0 border border-indigo-100/80 mt-0.5">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Custom Bookkeeping Roadmap</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Tailored workflow design built for your team size.</p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Trust Bar Guarantee --}}
                <div class="p-4 rounded-2xl bg-slate-900 text-white flex items-center justify-between gap-4 shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold">100% Confidential Guarantee</p>
                            <p class="text-[11px] text-slate-400">We respect your privacy. No spam, no sales pitches.</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right Column: Contact Lead Form Card --}}
            <div class="lg:col-span-7 bg-white/95 backdrop-blur-xl p-6 sm:p-8 lg:p-10 rounded-3xl border border-slate-200/90 shadow-[0_20px_50px_-12px_rgba(15,23,42,0.12)] relative">

                {{-- Form Top Header Badge --}}
                <div class="flex items-center pb-6 mb-6 border-b border-slate-100">
                    <div>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight tracking-tight">Request a Free Consultation</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Fill in your details and our team will get in touch shortly.</p>
                    </div>
                    <!-- <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/60">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Advisors Online
                    </span> -->
                </div>

                {{-- Success Session Alert (Inside Card) --}}
                @if(session('success'))
                    <div id="contact-success-alert" class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm font-semibold flex items-center gap-3 shadow-xs scroll-mt-28">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const alertEl = document.getElementById('contact-success-alert');
                            if (alertEl) {
                                alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        });
                    </script>
                @endif

                @if($errors->any())
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const sectionEl = document.getElementById('contact-lead-section');
                            if (sectionEl) {
                                sectionEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        });
                    </script>
                @endif

                <form
                    method="POST"
                    action="{{ route('contact.store') }}"
                    x-data="{ submitting: false }"
                    @submit="submitting = true"
                    class="space-y-4 sm:space-y-5"
                >
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <!-- <label for="home_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Full Name <span class="text-rose-500">*</span></label> -->
                            <input
                                type="text"
                                id="home_name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                                placeholder="Full Name"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <!-- <label for="home_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address <span class="text-rose-500">*</span></label> -->
                            <input
                                type="email"
                                id="home_email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                                placeholder="Email Address"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <!-- <label for="home_company" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Company Name</label> -->
                            <input
                                type="text"
                                id="home_company"
                                name="company"
                                value="{{ old('company') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                                placeholder="Company Name"
                            >
                        </div>

                        <div>
                            <!-- <label for="home_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number</label> -->
                            <x-ui.phone 
                                name="phone"
                                id="home_phone"
                                placeholder="Phone Number"
                                :label="false"
                            />
                        </div>
                    </div>

                    <div>
                        <!-- <label for="home_message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Your Message <span class="text-rose-500">*</span></label> -->
                        <textarea
                            id="home_message"
                            name="message"
                            rows="4"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                            placeholder="Tell us about your bookkeeping needs or questions..."
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Terms Agreement Checkbox --}}
                    <div class="pt-1">
                        <div class="flex items-start gap-2.5 text-xs text-slate-600">
                            <input
                                type="checkbox"
                                id="home_consent"
                                name="consent"
                                value="1"
                                required
                                class="w-4 h-4 rounded border-slate-300 text-brand-blue focus:ring-brand-blue mt-0.5 shrink-0"
                                checked
                            >
                            <label for="home_consent" class="leading-normal">
                                I agree to the <a href="{{ route('terms') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Terms & Conditions</a> and <a href="{{ route('privacy') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Privacy Policy</a>.
                            </label>
                        </div>
                        @error('consent')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- reCAPTCHA widget --}}
                    @if(config('services.recaptcha.site_key'))
                        <div class="pt-2">
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            @error('g-recaptcha-response')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="submitting"
                            :class="submitting ? 'opacity-75 cursor-not-allowed bg-brand-blue' : 'bg-gradient-to-r from-brand-blue via-[#2e2e80] to-indigo-700 hover:from-brand-blue-dark hover:to-indigo-800 hover:shadow-xl hover:shadow-brand-blue/25 hover:-translate-y-0.5 active:translate-y-0'"
                            class="w-full py-4 text-white font-extrabold text-base rounded-xl shadow-lg shadow-brand-blue/20 transition-all flex items-center justify-center gap-2.5 cursor-pointer group"
                        >
                            <template x-if="submitting">
                                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 108-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="submitting ? 'Sending Request...' : 'Send Message'"></span>
                            <svg class="w-5 h-5 text-emerald-400 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="!submitting">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </x-ui.container>
</section>
