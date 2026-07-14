@extends('layouts.app')

@section('title', 'Privacy Policy | LedgerGenie')
@section('description', 'Read the LedgerGenie Privacy Policy to understand how we collect, use, and protect your personal information.')

@section('content')

    <section class="py-20 lg:py-28">
        <x-ui.container size="lg">

            <x-ui.section-heading
                title="Privacy Policy"
                align="left"
            />

            <div class="mt-8 prose prose-gray max-w-none text-gray-700 leading-relaxed space-y-6">
                <p class="text-muted text-sm">Last updated: {{ date('F j, Y') }}</p>

                <div class="p-6 bg-surface rounded-xl border border-gray-100">
                    <p>
                        At <strong>LedgerGenie</strong>, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or use our services.
                    </p>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">1. Information We Collect</h2>
                <p>Phase 2: Full privacy policy content will be added here.</p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">2. How We Use Your Information</h2>
                <p>Phase 2: Content coming soon.</p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">3. Contact Us</h2>
                <p>
                    If you have questions about this Privacy Policy, please
                    <a href="{{ route('contact') }}" class="text-brand-blue hover:underline">contact us</a>.
                </p>
            </div>

        </x-ui.container>
    </section>

@endsection
