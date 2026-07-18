@extends('layouts.app')

@section('title', 'Contact Us | LedgerGenie')
@section('description', 'Get in touch with the LedgerGenie team. Book a free demo, ask a question, or start your bookkeeping automation journey today.')

{{-- Load reCAPTCHA API --}}
@push('head')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush

@section('content')

    <section class="py-20 lg:py-28">
        <x-ui.container size="md">
            <x-ui.section-heading
                eyebrow="Contact Us"
                title="Get In Touch"
                description="We'd love to hear from you. Send us a message and we'll respond within 24 hours."
                align="center"
            />

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mt-8 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm text-center">
                    ✅ {{ session('success') }}
                </div>
            @endif

            {{-- Contact Form --}}
            <div class="mt-12">
                <x-ui.card padding="lg">
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all"
                                    placeholder="John Smith"
                                >
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all"
                                    placeholder="john@yourfirm.com"
                                >
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="company" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Company / Firm
                                </label>
                                <input
                                    type="text"
                                    id="company"
                                    name="company"
                                    value="{{ old('company') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all"
                                    placeholder="Smith & Associates CPA"
                                >
                            </div>

                            <x-ui.phone 
                                name="phone"
                                id="phone"
                                label="Phone Number"
                                placeholder="0123456789"
                            />
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all resize-none"
                                placeholder="Tell us about your bookkeeping needs..."
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Consent Checkbox --}}
                        <div>
                            <div class="flex items-start gap-3">
                                <div class="flex items-center h-5 mt-0.5">
                                    <input
                                        type="checkbox"
                                        id="consent"
                                        name="consent"
                                        value="1"
                                        required
                                        {{ old('consent', '1') ? 'checked' : '' }}
                                        class="w-4 h-4 rounded border-gray-300 text-brand-blue focus:ring-brand-blue focus:ring-2 cursor-pointer transition-colors"
                                    >
                                </div>
                                <label for="consent" class="text-sm text-gray-700 leading-relaxed cursor-pointer select-none">
                                    I agree to the
                                    <a href="{{ route('terms') }}" target="_blank" class="text-brand-blue hover:text-brand-blue/80 font-medium underline underline-offset-2 transition-colors">Terms &amp; Conditions</a>
                                    and
                                    <a href="{{ route('privacy') }}" target="_blank" class="text-brand-blue hover:text-brand-blue/80 font-medium underline underline-offset-2 transition-colors">Privacy Policy</a>.
                                    <span class="text-red-500 ml-0.5">*</span>
                                </label>
                            </div>
                            @error('consent')
                                <p class="mt-2 text-xs text-red-600 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- reCAPTCHA Widget --}}
                        <div>
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            @error('g-recaptcha-response')
                                <p class="mt-2 text-xs text-red-600 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <x-ui.button type="submit" variant="primary" size="lg">
                                Send Message
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </x-ui.button>
                        </div>
                    </form>
                </x-ui.card>
            </div>
        </x-ui.container>
    </section>

@endsection
