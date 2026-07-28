@extends('layouts.app')

@section('title', isset($page) && $page->meta_title ? $page->meta_title : 'LedgerGenie | AI Bookkeeping Automation & QuickBooks Sync')
@section('description', isset($page) && $page->meta_description ? $page->meta_description : 'Transforms your accounting workflow with AI-powered automation, intelligent categorization, and seamless QuickBooks integration. Built for accountants, CPA firms, and SMBs.')

@section('content')

    {{-- 1. Hero Section --}}
    <x-home.hero />

    {{-- 2. Product Overview --}}
    <x-home.product-overview />

    {{-- 3. Trusted Results: What Ledger Genie Delivers --}}
    <x-home.trusted-results />

    {{-- 4. Powerful Features Built for Accountants --}}
    <x-home.powerful-features />

    {{-- 5. Real-Time, Two-Way Integration with QuickBooks Banner --}}
    <x-home.quickbooks-banner />

    {{-- 6. Smart Auto-Categorization Powered by Rule Engine --}}
    <x-home.auto-categorization />

    {{-- 7. Sharp Accuracy. Clear Results. Every Time. --}}
    <x-home.accuracy-banner />

    {{-- 8. Intelligent Reconciliation & Document AI --}}
    <x-home.reconciliation-doc-ai />

    {{-- 9. Built for Scalability & Multi-Client Operations --}}
    <x-home.multi-client-scalability />

    {{-- 10. Built for How Finance Teams Actually Work (Interactive Tabs) --}}
    <x-home.finance-teams-tabbed />

    {{-- 11. Target Market & Industries --}}
    <x-home.target-market-industries />

    {{-- 12. Enterprise-Grade Security by Design --}}
    <x-home.security-governance />

    {{-- 13. Ready to Transform Your Bookkeeping? (3-Step Onboarding) --}}
    <x-home.onboarding-timeline />

    {{-- 14. Why Choose Ledger Genie --}}
    <x-home.why-choose />

    {{-- 15. Mid-Page High-Impact CTA Banner --}}
    <x-home.mid-cta-banner />

    {{-- 16. Transparent Audit Trails & Financial Oversight --}}
    <x-home.financial-oversight />

    {{-- 17. Have some questions? (Lead Capture Contact Form) --}}
    <x-home.contact-lead-section />

@endsection
