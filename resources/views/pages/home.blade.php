@extends('layouts.app')

@section('title', 'LedgerGenie | AI Bookkeeping Automation')
@section('description', 'LedgerGenie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Built for CPA firms and SMBs.')

@section('content')

    {{-- Hero section placeholder - Phase 2 will fill this --}}
    <div class="min-h-screen bg-hero-gradient flex items-center justify-center">
        <div class="text-center text-white px-4">
            <h1 class="text-5xl font-bold mb-4">
                <span class="text-brand-blue-light">Ledger</span><span class="text-brand-green-light">Genie</span>
            </h1>
            <p class="text-xl text-indigo-200">Intelligent Bookkeeping Automation</p>
            <p class="mt-4 text-indigo-300 text-sm">Phase 2: Home page content coming soon.</p>
        </div>
    </div>

    {{-- CTA Banner --}}
    <x-ui.cta-banner
        title="Start Automating Your Bookkeeping Today"
        subtitle="Join CPA firms and SMBs who've eliminated 90% of manual bookkeeping work."
        primaryLabel="Book Free Demo"
        primaryHref="{{ route('contact') }}"
        secondaryLabel="View Pricing"
        secondaryHref="{{ route('pricing') }}"
    />

@endsection
