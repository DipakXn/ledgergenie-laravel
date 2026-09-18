@extends('layouts.app')

@section('title', isset($page) && $page->meta_title ? $page->meta_title : 'Why Ledger Genie | AI Bookkeeping for CPA Firms & SMBs')
@section('description', isset($page) && $page->meta_description ? $page->meta_description : 'Your financial records deserve a platform that protects accuracy, consistency, and control. Discover why accountants trust Ledger Genie.')
@section('canonical', isset($page) && $page->canonical_url ? $page->canonical_url : route('why-us'))

@section('content')

    <div class="flex-grow">

        {{-- 1. Hero Section --}}
        <x-why-us.hero />

        {{-- 2. Confidence in Every Calculation (Stats Section) --}}
        <x-why-us.stats-section />

        {{-- 3. Why Accountants Trust Ledger Genie (5 Feature Cards) --}}
        <x-why-us.trust-features />

        {{-- 4. Choosing Ledger Genie Means Choosing Confidence (6 Pillars + Dashboard Visual) --}}
        <x-why-us.confidence-pillars />

        {{-- 5. Bottom Call to Action Banner --}}
        <x-ui.cta-banner
            title="Ready to Simplify Your Accounting?"
            subtitle="Speak with our team and discover how Ledger Genie fits into your operations."
            primaryLabel="Book Your Free Demo"
            primaryClick="$dispatch('open-book-demo-modal')"
            secondaryLabel="Contact Us"
            secondaryHref="{{ route('contact') }}"
        >
            <div class="mt-4 text-center">
                <button
                    type="button"
                    @click="$dispatch('open-sign-in-modal')"
                    class="inline-flex items-center gap-2 text-sm text-blue-200 hover:text-white font-medium transition-colors underline decoration-blue-400/50 underline-offset-4 cursor-pointer"
                >
                <span>If you need to request access to this platform or service,</span>
                <span class="font-semibold text-brand-green-light">Click here to get started now &rarr;</span>
                </button>
            </div>
        </x-ui.cta-banner>

    </div>

@endsection
