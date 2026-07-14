@extends('layouts.app')

@section('title', 'Pricing | LedgerGenie')
@section('description', 'Simple, transparent pricing for CPA firms and SMBs. Start automating your bookkeeping with LedgerGenie.')

@section('content')

    <section class="py-20 lg:py-28 bg-surface">
        <x-ui.container>
            <x-ui.section-heading
                eyebrow="Pricing"
                title="Simple, Transparent Pricing"
                description="Choose the plan that fits your business. No hidden fees."
                align="center"
            />

            {{-- Sample pricing cards — Phase 2 will configure actual plans --}}
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 items-start">

                <x-ui.pricing-card
                    name="Starter"
                    price="49"
                    period="/month"
                    description="Perfect for solo bookkeepers and small businesses."
                    :features="[
                        'Up to 500 transactions/month',
                        'AI categorization',
                        'QuickBooks sync',
                        'Email support',
                    ]"
                    ctaLabel="Get Started"
                    ctaHref="{{ route('contact') }}"
                />

                <x-ui.pricing-card
                    name="Professional"
                    price="149"
                    period="/month"
                    description="Built for growing CPA firms with multiple clients."
                    :features="[
                        'Up to 5,000 transactions/month',
                        'AI categorization + reconciliation',
                        'Multi-client management',
                        'Priority support',
                        'Audit trail & reporting',
                    ]"
                    :highlighted="true"
                    ctaLabel="Start Free Trial"
                    ctaHref="{{ route('contact') }}"
                />

                <x-ui.pricing-card
                    name="Enterprise"
                    price="Custom"
                    period=""
                    description="Unlimited scale for large accounting firms."
                    :features="[
                        'Unlimited transactions',
                        'Custom integrations',
                        'Dedicated account manager',
                        'SLA guarantee',
                        'On-premise deployment option',
                    ]"
                    ctaLabel="Contact Sales"
                    ctaHref="{{ route('contact') }}"
                />

            </div>
        </x-ui.container>
    </section>

    <x-ui.cta-banner
        title="Not sure which plan is right for you?"
        subtitle="Book a free demo and we'll recommend the perfect plan for your needs."
        primaryLabel="Book Free Demo"
        primaryHref="{{ route('contact') }}"
    />

@endsection
