@extends('layouts.app')

@section('title', isset($page) && $page->meta_title ? $page->meta_title : 'Contact Us | LedgerGenie')
@section('description', isset($page) && $page->meta_description ? $page->meta_description : 'Get in touch with the LedgerGenie team. Book a free demo, ask a question, or start your bookkeeping automation journey today.')
@section('canonical', isset($page) && $page->canonical_url ? $page->canonical_url : route('contact'))

@push('head')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush

@section('content')

    <div class="flex-grow">

        {{-- 1. Hero Banner --}}
        <x-contact.hero />

        {{-- 2. Main Contact Form & Info Panel Section --}}
        <x-contact.main-form-section />

        {{-- 3. Enterprise Support Assistance Promises --}}
        <x-contact.features />

        {{-- 4. Bottom Call to Action Banner --}}
        <x-ui.cta-banner
            title="Ready to Simplify Your Accounting?"
            subtitle="Speak with our team and discover how Ledger Genie fits into your operations."
            primaryLabel="Book Your Free Demo"
            primaryClick="$dispatch('open-book-demo-modal')"
            secondaryLabel="Explore Pricing"
            secondaryHref="{{ route('pricing') }}"
        >
            <div class="mt-4 text-center">
                <button
                    type="button"
                    @click="$dispatch('open-sign-in-modal')"
                    class="inline-flex items-center gap-2 text-sm text-blue-200 hover:text-white font-medium transition-colors underline decoration-blue-400/50 underline-offset-4 cursor-pointer"
                >
                    <span>Already have an account or looking to request access?</span>
                    <span class="font-semibold text-brand-green-light">Start Now here &rarr;</span>
                </button>
            </div>
        </x-ui.cta-banner>

    </div>

@endsection
