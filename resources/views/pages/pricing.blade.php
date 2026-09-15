@extends('layouts.app')

@section('title', isset($page) && $page->meta_title ? $page->meta_title : 'Plans that scale with your business | Pricing | LedgerGenie')
@section('description', isset($page) && $page->meta_description ? $page->meta_description : 'Flexible pricing for CPA firms and end clients. Transparent pricing for bookkeeping automation, QuickBooks sync, and multi-client management.')
@section('canonical', isset($page) && $page->canonical_url ? $page->canonical_url : route('pricing'))

@section('content')

    {{-- Main Pricing State Container (Alpine.js) --}}
    <div x-data="{ mainTab: 'cpa', cpaBilling: 'monthly' }" class="flex-grow">

        {{-- 1. Hero Section & Main Tab Switcher --}}
        <x-pricing.hero />

        {{-- 2. CPA Partner Plans Section --}}
        <x-pricing.cpa-section />

        {{-- 3. Business Plans / End Client Section --}}
        <x-pricing.business-section />

        {{-- 4. Billing Terms Section --}}
        <x-pricing.billing-terms />

        {{-- 5. Bottom Call to Action Banner --}}
        <x-ui.cta-banner
            title="Ready to automate your bookkeeping?"
            subtitle="Choose the perfect plan for your needs. Start with a free trial and upgrade as you grow."
            primaryLabel="Start Free Trial"
            primaryClick="$dispatch('open-sign-in-modal', { startTrial: true, userType: 'CPA', planCode: 'cpa_monthly' })"
            secondaryLabel="Schedule a Demo"
            secondaryClick="$dispatch('open-book-demo-modal')"
        >
            <div class="mt-4 text-center">
                <button
                    type="button"
                    @click="$dispatch('open-sign-in-modal')"
                    class="inline-flex items-center gap-2 text-sm text-blue-200 hover:text-white font-medium transition-colors underline decoration-blue-400/50 underline-offset-4"
                >
                    <span>Already have an account or looking to request access?</span>
                    <span class="font-semibold text-brand-green-light">Start Now here &rarr;</span>
                </button>
            </div>
        </x-ui.cta-banner>

    </div>

@endsection
