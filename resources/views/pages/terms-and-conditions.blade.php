@extends('layouts.app')

@section('title', 'Terms & Conditions | LedgerGenie')
@section('description', 'Read the LedgerGenie Terms & Conditions to understand the rules and guidelines governing the use of our platform and services.')

@section('content')

    <section class="py-20 lg:py-28">
        <x-ui.container size="lg">

            <x-ui.section-heading
                title="Terms &amp; Conditions"
                align="left"
            />

            <div class="mt-8 prose prose-gray max-w-none text-gray-700 leading-relaxed space-y-6">
                <p class="text-muted text-sm">Last updated: {{ date('F j, Y') }}</p>

                <div class="p-6 bg-surface rounded-xl border border-gray-100">
                    <p>
                        Please read these Terms &amp; Conditions carefully before using the <strong>LedgerGenie</strong> platform and services. By accessing or using our services, you agree to be bound by these terms.
                    </p>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">1. Acceptance of Terms</h2>
                <p>
                    By accessing or using LedgerGenie's website, platform, or any associated services (collectively, the "Services"), you acknowledge that you have read, understood, and agree to be bound by these Terms &amp; Conditions and our <a href="{{ route('privacy') }}" class="text-brand-blue hover:underline">Privacy Policy</a>. If you do not agree to these terms, please discontinue your use of our Services immediately.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">2. Description of Services</h2>
                <p>
                    LedgerGenie provides an AI-powered bookkeeping automation platform designed for CPA firms and small-to-medium businesses (SMBs). Our Services include, but are not limited to, automated transaction categorization, intelligent reconciliation, QuickBooks integration, and multi-client financial management tools.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">3. User Accounts &amp; Eligibility</h2>
                <p>
                    To access certain features of the Services, you must create an account. You agree to provide accurate, current, and complete information during the registration process and to update such information to keep it accurate, current, and complete. You must be at least 18 years of age to use our Services. By using LedgerGenie, you represent and warrant that you meet this eligibility requirement.
                </p>
                <p>
                    You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You agree to notify us immediately of any unauthorized use of your account.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">4. Acceptable Use</h2>
                <p>You agree not to use the Services to:</p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Violate any applicable local, state, national, or international law or regulation.</li>
                    <li>Transmit any material that is unlawful, harmful, threatening, abusive, harassing, defamatory, or otherwise objectionable.</li>
                    <li>Attempt to gain unauthorized access to any portion of our Services or systems.</li>
                    <li>Interfere with or disrupt the integrity or performance of the Services.</li>
                    <li>Use our Services to provide false or misleading financial information.</li>
                    <li>Reverse engineer, decompile, or disassemble any software component of our platform.</li>
                </ul>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">5. Intellectual Property</h2>
                <p>
                    All content, features, and functionality available through LedgerGenie — including but not limited to text, graphics, logos, icons, images, audio clips, software, and the compilation thereof — are the exclusive property of LedgerGenie and are protected by applicable intellectual property laws. You may not reproduce, distribute, modify, or create derivative works without our prior written consent.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">6. Data &amp; Privacy</h2>
                <p>
                    Your use of the Services is also governed by our <a href="{{ route('privacy') }}" class="text-brand-blue hover:underline">Privacy Policy</a>, which is incorporated into these Terms &amp; Conditions by reference. We are committed to protecting your personal and financial data in accordance with applicable privacy laws.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">7. Disclaimers</h2>
                <p>
                    LedgerGenie's Services are provided on an "as-is" and "as-available" basis without any warranties of any kind, either express or implied, including but not limited to warranties of merchantability, fitness for a particular purpose, or non-infringement. We do not warrant that the Services will be uninterrupted, error-free, or completely secure.
                </p>
                <p>
                    LedgerGenie does not provide legal, tax, or financial advice. The platform is a technology tool and should be used in conjunction with advice from qualified professionals.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">8. Limitation of Liability</h2>
                <p>
                    To the fullest extent permitted by applicable law, LedgerGenie and its affiliates, officers, directors, employees, and agents shall not be liable for any indirect, incidental, special, consequential, or punitive damages — including loss of profits, data, or goodwill — arising out of or in connection with your use of the Services, even if we have been advised of the possibility of such damages.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">9. Modifications to Terms</h2>
                <p>
                    We reserve the right to update or modify these Terms &amp; Conditions at any time at our sole discretion. We will notify you of material changes by updating the "Last updated" date at the top of this page. Your continued use of the Services after any such changes constitutes your acceptance of the revised Terms &amp; Conditions.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">10. Governing Law</h2>
                <p>
                    These Terms &amp; Conditions shall be governed by and construed in accordance with the laws of the State of California, United States, without regard to its conflict of law provisions. Any disputes arising under these terms shall be subject to the exclusive jurisdiction of the courts located in San Francisco County, California.
                </p>

                <h2 class="text-2xl font-bold text-gray-900 mt-8">11. Contact Us</h2>
                <p>
                    If you have any questions or concerns about these Terms &amp; Conditions, please
                    <a href="{{ route('contact') }}" class="text-brand-blue hover:underline">contact us</a>.
                    We are happy to assist.
                </p>
            </div>

        </x-ui.container>
    </section>

@endsection
