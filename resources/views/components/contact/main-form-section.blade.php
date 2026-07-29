{{-- ============================================================
     Contact Us Main Form & Info Section
     Reference: Main Section of Contact Us Page
     ============================================================ --}}
<section id="contact-lead-section" class="py-16 sm:py-20 lg:py-24 bg-white border-b border-slate-100 scroll-mt-20">
    <x-ui.container size="xl">
        
        {{-- Main Contact Container Card --}}
        <div class="max-w-5xl mx-auto bg-white rounded-3xl sm:rounded-[2.5rem] shadow-2xl shadow-slate-900/5 border border-slate-200/80 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                
                {{-- Left Column: Contact Info Panel (Enterprise Dark Blue) --}}
                <div class="lg:col-span-5 bg-gradient-to-br from-[#2e2e80] via-[#242468] to-[#1a1a50] p-8 sm:p-10 text-white flex flex-col justify-between relative overflow-hidden">
                    
                    {{-- Decorative Ambient Glows & Grid Pattern --}}
                    <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none" aria-hidden="true"></div>
                    <div class="absolute -top-24 -left-24 w-64 h-64 bg-brand-blue/30 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-brand-green/20 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 space-y-8">
                        
                        {{-- Live Support Pill Indicator --}}
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs font-semibold text-emerald-300">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                            </span>
                            <span>Support Team Online</span>
                        </div>

                        <div>
                            <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                                Get in Touch
                            </h3>
                            <p class="mt-2.5 text-sm text-blue-100/90 leading-relaxed font-medium">
                                Have questions about our bookkeeping services? We're here to help you succeed.
                            </p>
                        </div>

                        {{-- Info Items Grid --}}
                        <div class="space-y-5">
                            
                            {{-- Email Us Card --}}
                            <div class="group flex items-start gap-4 p-3.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-green to-emerald-600 flex items-center justify-center shrink-0 shadow-md text-white group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <h4 class="font-bold text-white text-base">Email Us</h4>
                                    <a href="mailto:productsupport@ledgergenie.ai" class="block text-sm text-blue-100/90 hover:text-white hover:underline transition-colors">
                                        productsupport@ledgergenie.ai
                                    </a>
                                    <a href="mailto:sales@ledgergenie.ai" class="block text-sm text-blue-100/90 hover:text-white hover:underline transition-colors">
                                        sales@ledgergenie.ai
                                    </a>
                                </div>
                            </div>

                            {{-- Call Us Card --}}
                            <div class="group flex items-start gap-4 p-3.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-green to-emerald-600 flex items-center justify-center shrink-0 shadow-md text-white group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <h4 class="font-bold text-white text-base">Call Us</h4>
                                    <a href="tel:+18446448440" class="block text-sm text-blue-100/90 hover:text-white hover:underline transition-colors">
                                        +1 (844) 644-8440
                                    </a>
                                </div>
                            </div>

                            {{-- Business Hours Card --}}
                            <div class="group flex items-start gap-4 p-3.5 rounded-2xl bg-white/5 border border-white/10 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-green to-emerald-600 flex items-center justify-center shrink-0 shadow-md text-white">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="space-y-0.5">
                                    <h4 class="font-bold text-white text-base">Business Hours</h4>
                                    <p class="text-sm text-blue-100/90">Monday - Friday</p>
                                    <p class="text-sm text-blue-100/90">9:00 AM - 6:00 PM</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Panel Footer Tagline --}}
                    <div class="relative z-10 pt-6 mt-8 border-t border-white/15">
                        <p class="text-xs text-blue-100/80 leading-relaxed font-medium">
                            Simple, efficient, intelligent bookkeeping for modern businesses.
                        </p>
                    </div>
                </div>

                {{-- Right Column: Contact Form Panel --}}
                <div class="lg:col-span-7 p-8 sm:p-10 lg:p-12 bg-white flex flex-col justify-between">
                    <div>
                        <div class="mb-6">
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                Send Us a Message
                            </h3>
                            <p class="mt-1.5 text-sm text-slate-500 font-medium">
                                Fill out the form below and we'll get back to you within 24 hours.
                            </p>
                        </div>

                        {{-- Success Session Alert --}}
                        @if(session('success'))
                            <div id="page-contact-success-alert" class="mb-6 p-4 bg-emerald-50/90 border border-emerald-200/90 rounded-2xl text-emerald-900 text-sm font-semibold flex items-center gap-3 shadow-sm scroll-mt-28">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ session('success') }}</span>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const alertEl = document.getElementById('page-contact-success-alert');
                                    if (alertEl) {
                                        alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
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

                            {{-- Row 1: Name & Email --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                <div>
                                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Your Name <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                                        placeholder="Your Name"
                                    >
                                    @error('name')
                                        <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Your Email <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                                        placeholder="Your Email"
                                    >
                                    @error('email')
                                        <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Row 2: Company & Phone --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                <div>
                                    <label for="company" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Company Name
                                    </label>
                                    <input
                                        type="text"
                                        id="company"
                                        name="company"
                                        value="{{ old('company') }}"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs"
                                        placeholder="Company"
                                    >
                                    @error('company')
                                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Phone Number
                                    </label>
                                    <x-ui.phone 
                                        name="phone"
                                        id="phone"
                                        placeholder="Phone Number"
                                        :label="false"
                                    />
                                </div>
                            </div>

                            {{-- Message Textarea --}}
                            <div>
                                <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Message <span class="text-rose-500">*</span>
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-900 text-sm placeholder-slate-400 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue/30 focus:border-brand-blue transition-all shadow-2xs resize-none"
                                    placeholder="Send us a message - we'd love to connect."
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Consent Checkbox --}}
                            <div class="pt-1">
                                <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600">
                                    <input
                                        type="checkbox"
                                        id="consent"
                                        name="consent"
                                        value="1"
                                        required
                                        {{ old('consent', '1') ? 'checked' : '' }}
                                        class="w-4 h-4 mt-0.5 rounded border-slate-300 text-brand-blue focus:ring-brand-blue cursor-pointer transition-colors"
                                    >
                                    <label for="consent" class="select-none cursor-pointer leading-relaxed">
                                        I have read and accept
                                        <a href="{{ route('terms') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Terms</a>
                                        and
                                        <a href="{{ route('privacy') }}" target="_blank" class="text-brand-blue font-semibold hover:underline">Conditions</a>.
                                        <span class="text-rose-500 ml-0.5">*</span>
                                    </label>
                                </div>
                                @error('consent')
                                    <p class="mt-1 text-xs text-rose-600 font-medium flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- reCAPTCHA Widget --}}
                            @if(config('services.recaptcha.site_key'))
                                <div class="pt-1">
                                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                    @error('g-recaptcha-response')
                                        <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            @endif

                            {{-- Submit Button --}}
                            <div class="pt-2">
                                <button
                                    type="submit"
                                    :disabled="submitting"
                                    :class="submitting ? 'opacity-75 cursor-not-allowed bg-brand-blue' : 'bg-brand-blue hover:bg-[#222268] active:scale-[0.99]'"
                                    class="w-full py-3.5 px-6 rounded-xl text-white font-bold text-sm sm:text-base transition-all shadow-lg shadow-brand-blue/20 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:ring-offset-2 flex items-center justify-center gap-2 cursor-pointer"
                                >
                                    <template x-if="submitting">
                                        <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <span x-text="submitting ? 'Submitting...' : 'Send Message'"></span>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>

    </x-ui.container>
</section>
