{{-- ============================================================
     Contact / Lead Section Component
     Reference: Section 17 of Homepage
     ============================================================ --}}
<section id="contact-lead-section" class="py-20 lg:py-28 bg-surface border-b border-slate-100 scroll-mt-20">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Have some questions?"
            description="Simple, efficient, intelligent bookkeeping"
            align="center"
            class="mb-16"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 max-w-6xl mx-auto items-center">
            
            {{-- Left Column: Copy & Value Checklist --}}
            <div class="lg:col-span-5 space-y-8">
                <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                    Get a Clear Picture of Your Bookkeeping in Real Time
                </h3>

                <ul class="space-y-4">
                    <li class="flex items-center gap-3.5 text-base sm:text-lg font-semibold text-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>AI-Driven Ledger Accuracy Check</span>
                    </li>

                    <li class="flex items-center gap-3.5 text-base sm:text-lg font-semibold text-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Real-Time Financial Visibility</span>
                    </li>

                    <li class="flex items-center gap-3.5 text-base sm:text-lg font-semibold text-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Process Automation Review</span>
                    </li>

                    <li class="flex items-center gap-3.5 text-base sm:text-lg font-semibold text-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-green flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>Custom Bookkeeping Intelligence Roadmap</span>
                    </li>
                </ul>
            </div>

            {{-- Right Column: Contact Lead Form --}}
            <div class="lg:col-span-7 bg-white p-6 sm:p-10 rounded-3xl border border-slate-200/90 shadow-xl">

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
                    class="space-y-5"
                >
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <input
                                type="text"
                                id="home_name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200/90 text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all shadow-2xs"
                                placeholder="Your Name"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <input
                                type="email"
                                id="home_email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200/90 text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all shadow-2xs"
                                placeholder="Your Email"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <input
                                type="text"
                                id="home_company"
                                name="company"
                                value="{{ old('company') }}"
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200/90 text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all shadow-2xs"
                                placeholder="Company"
                            >
                        </div>

                        <div>
                            <x-ui.phone 
                                name="phone"
                                id="home_phone"
                                placeholder="Phone Number"
                                :label="false"
                            />
                        </div>
                    </div>

                    <div>
                        <textarea
                            id="home_message"
                            name="message"
                            rows="4"
                            required
                            class="w-full px-4 py-3.5 rounded-xl border border-slate-200/90 text-slate-900 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all shadow-2xs"
                            placeholder="Your Message"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Terms Agreement Checkbox --}}
                    <div>
                        <div class="flex items-center gap-2 text-xs text-slate-600">
                            <input
                                type="checkbox"
                                id="home_consent"
                                name="consent"
                                value="1"
                                required
                                class="w-4 h-4 rounded border-slate-300 text-brand-blue focus:ring-brand-blue"
                                checked
                            >
                            <label for="home_consent">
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
                            :class="submitting ? 'opacity-75 cursor-not-allowed bg-brand-blue' : 'bg-brand-blue hover:bg-brand-blue-dark active:scale-[0.99] hover:shadow-lg'"
                            class="w-full py-4 text-white font-bold text-base rounded-xl shadow-md shadow-brand-blue/20 transition-all flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <template x-if="submitting">
                                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 108-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="submitting ? 'Submitting...' : 'Submit'"></span>
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </x-ui.container>
</section>
