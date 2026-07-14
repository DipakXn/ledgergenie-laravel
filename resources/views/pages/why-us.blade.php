@extends('layouts.app')

@section('title', 'Why LedgerGenie | AI Bookkeeping for CPA Firms & SMBs')
@section('description', 'Discover why CPA firms and SMBs choose LedgerGenie for intelligent bookkeeping automation, multi-client management, and real-time QuickBooks sync.')

@section('content')

    <section class="py-20 lg:py-28">
        <x-ui.container>
            <x-ui.section-heading
                eyebrow="Why Us"
                title="Built for Accountants, by Accountants"
                description="LedgerGenie is purpose-built for the workflows of modern CPA firms and growing SMBs."
                align="center"
                :gradient="true"
            />
            <div class="mt-12 text-center text-gray-500">
                <p>Phase 2: Why Us page content coming soon.</p>
            </div>
        </x-ui.container>
    </section>

    <x-ui.cta-banner
        title="Ready to See LedgerGenie in Action?"
        subtitle="Book a free 30-minute demo with our team."
        primaryLabel="Book Free Demo"
        primaryHref="{{ route('contact') }}"
    />

@endsection
