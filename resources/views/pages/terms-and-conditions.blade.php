@extends('layouts.app')

@section('title', isset($page) && $page->meta_title ? $page->meta_title : 'Terms & Conditions | LedgerGenie')
@section('description', isset($page) && $page->meta_description ? $page->meta_description : 'Read the LedgerGenie Terms & Conditions to understand the rules and guidelines governing the use of our platform and services.')
@section('canonical', isset($page) && $page->canonical_url ? $page->canonical_url : url('/terms-and-conditions/'))

@section('content')
    {{-- Page Header --}}
    <section class="bg-hero-gradient text-white py-16 lg:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-brand-blue-light/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-brand-green/10 rounded-full blur-3xl pointer-events-none"></div>

        <x-ui.container size="lg" class="relative z-10">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 text-white text-xs font-semibold uppercase tracking-wider mb-4 border border-white/15">
                    <span class="w-2 h-2 rounded-full bg-brand-green"></span>
                    Legal Policy
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    TERMS AND CONDITIONS OF USE
                </h1>
                <p class="mt-4 text-gray-300 text-base sm:text-lg">
                    Last Updated: February 2026
                </p>
            </div>
        </x-ui.container>
    </section>

    {{-- Main Content Section --}}
    <section class="py-16 lg:py-24 bg-white">
        <x-ui.container size="lg">
            <div class="max-w-4xl mx-auto space-y-16">

                {{-- PART A --}}
                <div class="space-y-10">
                    <div class="flex items-center gap-3 border-b border-gray-200 pb-4">
                        <span class="px-3 py-1 rounded-md bg-brand-blue/10 text-brand-blue font-bold text-sm">Part A</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                            Terms &amp; Conditions of Use
                        </h2>
                    </div>

                    {{-- Part A Intro Callout --}}
                    <div class="p-6 sm:p-8 rounded-2xl bg-surface border border-gray-200/80 shadow-xs leading-relaxed text-gray-700">
                        <p class="font-medium text-gray-900">
                            Please read these Terms and Conditions ("Terms") carefully before accessing or using <a href="https://ledgergenie.ai" class="text-brand-blue font-semibold hover:underline">ledgergenie.ai</a> (the "Platform"). By accessing or using the Platform, you agree to be bound by these Terms. If you do not agree, please do not use the Platform.
                        </p>
                    </div>

                    {{-- Part A Sections List --}}
                    <div class="space-y-10 text-gray-700 leading-relaxed">

                        {{-- 1. ACCEPTANCE OF TERMS --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">1.</span>
                                ACCEPTANCE OF TERMS
                            </h3>
                            <p class="text-gray-700">
                                By registering an account, accessing any feature of the Platform, or clicking 'I Agree' during sign-up, you confirm that you have read, understood, and accepted these Terms on behalf of yourself or the organization you represent. You represent that you have the legal authority to bind such organization.
                            </p>
                        </div>

                        {{-- 2. WHO WE ARE --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">2.</span>
                                WHO WE ARE
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie.ai is an AI-powered bookkeeping automation platform developed and operated by IBN Technologies LLC ("IBN Technologies", "we", "us", or "our"). The Platform is available to users in the United States, the United Kingdom, and other permitted jurisdictions. Registered address: IBN Technologies LLC. 66 West Flagler Street Suite 900 Miami, FL 33130.
                            </p>
                        </div>

                        {{-- 3. ELIGIBILITY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">3.</span>
                                ELIGIBILITY
                            </h3>
                            <p class="text-gray-700">
                                You must be at least 18 years of age and a duly authorized representative of a business entity to register for and use the Platform. LedgerGenie is intended for use by accounting professionals, CPA firms, SMBs, startups, and finance teams. It is not intended for personal, household, or consumer use.
                            </p>
                        </div>

                        {{-- 4. DESCRIPTION OF SERVICES --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">4.</span>
                                DESCRIPTION OF SERVICES
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie provides a cloud-based bookkeeping automation platform that includes AI-driven transaction categorization; rule-based workflow automation; two-way QuickBooks integration; vendor normalization; multi-entity and multi-client management; audit trail and reporting tools; and such other features as may be made available from time to time (collectively, the "Services"). Features marked as 'Coming Soon' are not yet available and may change without notice.
                            </p>
                        </div>

                        {{-- 5. FREE TRIAL --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">5.</span>
                                FREE TRIAL
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie may offer eligible new users a free trial of the Platform. Free trial access is subject to the Free Trial Terms &amp; Conditions set out in Part B of this document, which are incorporated herein by reference. By activating a free trial, you agree to those terms.
                            </p>
                        </div>

                        {{-- 6. SUBSCRIPTIONS AND BILLING --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">6.</span>
                                SUBSCRIPTIONS AND BILLING
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie offers paid subscription plans on monthly and annual billing cycles. By purchasing a subscription, you authorize LedgerGenie to charge your designated payment method at the applicable rate. All fees are non-refundable unless expressly stated otherwise or required by applicable law. Prices are exclusive of taxes unless otherwise stated. We reserve the right to modify pricing with 30 days' prior written notice.
                            </p>
                        </div>

                        {{-- 7. CANCELLATION OF PAID SUBSCRIPTION --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">7.</span>
                                CANCELLATION OF PAID SUBSCRIPTION
                            </h3>
                            <p class="text-gray-700">
                                You may cancel your paid subscription at any time by sending a cancellation request to <a href="mailto:productsupport@ledgergenie.ai" class="text-brand-blue font-medium hover:underline">productsupport@ledgergenie.ai</a> from your registered email address. Upon cancellation, you retain access to the Platform until the end of your current billing period. No refunds will be issued for the unused portion of any billing period. Cancellation requests received after a billing cycle has commenced take effect from the next renewal date.
                            </p>
                        </div>

                        {{-- 8. INTELLECTUAL PROPERTY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">8.</span>
                                INTELLECTUAL PROPERTY
                            </h3>
                            <p class="text-gray-700">
                                All content, software, branding, trademarks, and technology comprising the Platform including the LedgerGenie name, logo, and AI models are the exclusive property of IBN Technologies or its licensors. You are granted a limited, non-exclusive, non-transferable, revocable license to use the Platform solely for your internal business purposes during your subscription period. Nothing in these Terms grants you ownership of any intellectual property.
                            </p>
                        </div>

                        {{-- 9. CUSTOMER DATA AND PRIVACY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">9.</span>
                                CUSTOMER DATA AND PRIVACY
                            </h3>
                            <p class="text-gray-700">
                                You retain ownership of all financial and transactional data you input into the Platform ('Customer Data'). By using the Platform, you grant LedgerGenie a limited license to process Customer Data solely as necessary to provide the Services. LedgerGenie will not sell your Customer Data. Our use of your data is governed by our <a href="{{ route('privacy') }}" class="text-brand-blue font-medium hover:underline">Privacy Policy</a>, which is incorporated herein by reference. For UK users, data processing is subject to the UK GDPR and the Data Protection Act 2018.
                            </p>
                        </div>

                        {{-- 10. AI ACCURACY DISCLAIMER --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">10.</span>
                                AI ACCURACY DISCLAIMER
                            </h3>
                            <p class="text-gray-700">
                                The categorization, reconciliation, and financial insights provided by LedgerGenie are generated by automated rule engines and machine learning models. While we target industry-leading accuracy, no AI system is infallible. You are responsible for reviewing, verifying, and approving all automated outputs before relying on them for financial reporting, tax filing, or any other purpose. LedgerGenie shall not be liable for any errors in AI-generated outputs.
                            </p>
                        </div>

                        {{-- 11. SECURITY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">11.</span>
                                SECURITY
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie employs industry-standard security measures including TLS encryption in transit, AES-256 encryption at rest, role-based access controls, and SOC 2-aligned infrastructure practices. However, no system can guarantee absolute security. You are responsible for maintaining the confidentiality of your login credentials and for all activity under your account.
                            </p>
                        </div>

                        {{-- 12. ACCEPTABLE USE --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">12.</span>
                                ACCEPTABLE USE
                            </h3>
                            <p class="text-gray-700">
                                You agree not to: (a) use the Platform for any unlawful purpose; (b) attempt to reverse-engineer or extract any part of the Platform's algorithms or AI models; (c) use automated scraping tools against the Platform; (d) upload or introduce malicious code; (e) use the Platform to process data for third parties outside your authorized organization without our written consent; (f) circumvent any access controls or security features.
                            </p>
                        </div>

                        {{-- 13. LIMITATION OF LIABILITY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">13.</span>
                                LIMITATION OF LIABILITY
                            </h3>
                            <p class="text-gray-700">
                                To the maximum extent permitted by applicable law, LedgerGenie's aggregate liability to you for any claims arising from these Terms or your use of the Platform shall not exceed the total fees paid by you in the 12 months preceding the claim. In no event shall LedgerGenie be liable for indirect, incidental, special, punitive, or consequential damages, including loss of revenue, loss of data, or loss of profits, even if advised of the possibility of such damages.
                            </p>
                        </div>

                        {{-- 14. INDEMNIFICATION --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">14.</span>
                                INDEMNIFICATION
                            </h3>
                            <p class="text-gray-700">
                                You agree to indemnify, defend, and hold harmless LedgerGenie and IBN Technologies, their officers, directors, employees, and agents from any claims, damages, losses, or expenses (including legal fees) arising from: (a) your use or misuse of the Platform; (b) your breach of these Terms; (c) your violation of any applicable law; or (d) any data you provide to the Platform.
                            </p>
                        </div>

                        {{-- 15. MODIFICATIONS TO TERMS AND SERVICES --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">15.</span>
                                MODIFICATIONS TO TERMS AND SERVICES
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie reserves the right to modify these Terms at any time. Material changes will be notified to registered users by email or in-platform notification at least 14 days before taking effect. Continued use of the Platform after the effective date constitutes your acceptance of the revised Terms. If you do not agree to the changes, you must cease using the Platform and cancel your subscription.
                            </p>
                        </div>

                        {{-- 16. GOVERNING LAW AND DISPUTE RESOLUTION --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">16.</span>
                                GOVERNING LAW AND DISPUTE RESOLUTION
                            </h3>
                            <p class="text-gray-700">
                                For users in the United States: These Terms shall be governed by the laws of the State of Delaware, and disputes shall be resolved by binding arbitration under the JAMS rules, except for claims that may be brought in small claims court. YOU WAIVE YOUR RIGHT TO A JURY TRIAL AND TO PARTICIPATE IN ANY CLASS ACTION. For users in the United Kingdom: These Terms shall be governed by the laws of England and Wales, and disputes shall be subject to the exclusive jurisdiction of the courts of England and Wales.
                            </p>
                        </div>

                        {{-- 17. THIRD-PARTY INTEGRATIONS --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">17.</span>
                                THIRD-PARTY INTEGRATIONS
                            </h3>
                            <p class="text-gray-700">
                                The Platform integrates with QuickBooks Online and other third-party services. LedgerGenie does not control and is not responsible for the practices of third-party providers. Your use of QuickBooks and other integrations is subject to those providers' own terms of service. Any data shared with third-party integrations is governed by your agreements with those providers.
                            </p>
                        </div>

                        {{-- 18. TERMINATION --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">18.</span>
                                TERMINATION
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie may suspend or terminate your access to the Platform with or without notice if: (a) you breach these Terms; (b) your payment fails and is not resolved within 7 days; (c) we reasonably believe your account is being used fraudulently. You may terminate your account at any time via your account settings. Upon termination, your right to access the Platform ceases immediately. Customer Data will be retained for 30 days post-termination, after which it may be deleted.
                            </p>
                        </div>

                        {{-- 19. CONTACT INFORMATION --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-blue font-black">19.</span>
                                CONTACT INFORMATION
                            </h3>
                            <p class="text-gray-700">
                                For legal queries, compliance requests, or data subject requests, please contact: LedgerGenie.ai / IBN Technologies | Email: <a href="mailto:productsupport@ledgergenie.ai" class="text-brand-blue font-medium hover:underline">productsupport@ledgergenie.ai</a> | Address: IBN Technologies LLC. 66 West Flagler Street Suite 900 Miami, FL 33130.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- PART B --}}
                <div class="space-y-10 pt-10 border-t-2 border-gray-100">
                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-md bg-brand-green/10 text-brand-green-dark font-bold text-sm">Part B</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                                FREE TRIAL TERMS &amp; CONDITIONS
                            </h2>
                        </div>
                        <p class="text-sm text-gray-500 font-medium">Last Updated: February 2026</p>
                    </div>

                    {{-- Part B Intro Callout --}}
                    <div class="p-6 sm:p-8 rounded-2xl bg-surface border border-gray-200/80 shadow-xs leading-relaxed text-gray-700">
                        <p class="font-medium text-gray-900">
                            These Free Trial Terms are incorporated into and form part of the LedgerGenie Terms &amp; Conditions. By activating a free trial, you agree to these terms in addition to the main Terms &amp; Conditions.
                        </p>
                    </div>

                    {{-- Part B Sections List --}}
                    <div class="space-y-10 text-gray-700 leading-relaxed">

                        {{-- 1. FREE TRIAL ELIGIBILITY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">1.</span>
                                FREE TRIAL ELIGIBILITY
                            </h3>
                            <p class="text-gray-700">
                                New users who register on LedgerGenie.ai are eligible for one free trial per organization. The free trial is non-transferable, valid for a single organization or legal entity, and available only once per email domain (for organization accounts). Users who have previously activated a free trial under any account are not eligible for a new trial.
                            </p>
                        </div>

                        {{-- 2. TRIAL PERIOD AND FEATURE ACCESS --}}
                        <div class="space-y-6">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">2.</span>
                                TRIAL PERIOD AND FEATURE ACCESS
                            </h3>
                            <p class="text-gray-700">
                                The free trial grants access to selected plan features. Trial access includes the following, depending on the applicable user category:
                            </p>

                            {{-- Category Feature Cards Grid --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                                {{-- CPA & Accounting Firms Card --}}
                                <div class="p-6 rounded-xl bg-gray-50 border border-gray-200 space-y-4 hover:border-brand-blue/30 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <div class="p-2 rounded-lg bg-brand-blue/10 text-brand-blue">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0V7m0 4h4m-4 0H7" />
                                            </svg>
                                        </div>
                                        <h4 class="text-base font-bold text-gray-900">CPA &amp; Accounting Firms</h4>
                                    </div>
                                    <ul class="space-y-2.5 text-sm text-gray-700">
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-brand-green mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>Up to 1,000 transactions included</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-brand-green mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>Connect up to 3 QuickBooks Online companies</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-brand-green mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>Guided onboarding support</span>
                                        </li>
                                    </ul>
                                </div>

                                {{-- Business Clients Card --}}
                                <div class="p-6 rounded-xl bg-gray-50 border border-gray-200 space-y-4 hover:border-brand-green/30 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <div class="p-2 rounded-lg bg-brand-green/10 text-brand-green-dark">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <h4 class="text-base font-bold text-gray-900">Business Clients</h4>
                                    </div>
                                    <ul class="space-y-2.5 text-sm text-gray-700">
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-brand-green mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>No setup fee during trial (standard $100 setup fee waived)</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 text-brand-green mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>One quarter (3 months) of transaction processing at no additional transaction cost</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <p class="text-gray-700 text-sm">
                                No charges will be levied during the active trial period, provided usage remains within stated trial limits. LedgerGenie reserves the right to limit or expand trial feature access at its discretion.
                            </p>
                        </div>

                        {{-- 3. PAYMENT INFORMATION DURING TRIAL --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">3.</span>
                                PAYMENT INFORMATION DURING TRIAL
                            </h3>
                            <p class="text-gray-700">
                                A valid payment method is required to activate the free trial. This ensures a seamless transition after the trial period. Your payment method will not be charged during the active trial window.
                            </p>
                        </div>

                        {{-- 4. AUTO-RENEWAL AND BILLING AFTER TRIAL --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">4.</span>
                                AUTO-RENEWAL AND BILLING AFTER TRIAL
                            </h3>
                            <p class="text-gray-700">
                                Unless you cancel before the trial period ends, your account will automatically convert to the paid subscription plan you selected at sign-up. Your payment method on file will be charged at the then-applicable plan rate on a monthly / annual billing cycle. You will receive an email reminder 5 days before your trial expires, notifying you of the upcoming charge. This pre-expiry notice is a regulatory expectation in several markets including the EU and UK.
                            </p>
                        </div>

                        {{-- 5. CANCELLATION BEFORE TRIAL ENDS --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">5.</span>
                                CANCELLATION BEFORE TRIAL ENDS
                            </h3>
                            <p class="text-gray-700">
                                You may cancel your free trial at any time before the trial period ends without incurring any charges by sending a cancellation request to <a href="mailto:productsupport@ledgergenie.ai" class="text-brand-blue font-medium hover:underline">productsupport@ledgergenie.ai</a> from your registered email address. Cancellation requests received by email will be processed within 2 business days. A written confirmation will be sent to your registered email address. No charges will be applied to the saved payment method once cancellation is confirmed. LedgerGenie shall not be liable for charges in the event of late cancellation requests received after the trial expiry date.
                            </p>
                        </div>

                        {{-- 6. TRIAL DATA AFTER EXPIRY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">6.</span>
                                TRIAL DATA AFTER EXPIRY
                            </h3>
                            <p class="text-gray-700">
                                Any data entered into the platform during the free trial period including connected QuickBooks accounts, transaction data, rules, and categorizations will remain accessible if you convert to a paid plan. If you cancel or do not upgrade, your data will be retained for 30 days post-trial expiry, after which it may be permanently deleted. LedgerGenie is not responsible for the recovery of data after this retention period.
                            </p>
                        </div>

                        {{-- 7. NO HIDDEN CHARGES --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">7.</span>
                                NO HIDDEN CHARGES
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie guarantees that no billing will occur during the free trial period. Any add-on purchases or upgrades initiated by the user during the trial will require explicit written consent before any charges are applied. A clear summary of all pending charges will be displayed before any billing occurs.
                            </p>
                        </div>

                        {{-- 8. TRIAL ABUSE POLICY --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">8.</span>
                                TRIAL ABUSE POLICY
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie reserves the right to suspend or revoke free trial access if a user or organization is found to have: (a) previously activated a trial under a different account or email address; (b) registered multiple accounts for the same organization; (c) engaged in usage that violates the Platform's fair use policy or these Terms. In cases of suspected abuse, LedgerGenie may require identity or organization verification before restoring access.
                            </p>
                        </div>

                        {{-- 9. MODIFICATIONS TO TRIAL OFFERING --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">9.</span>
                                MODIFICATIONS TO TRIAL OFFERING
                            </h3>
                            <p class="text-gray-700">
                                LedgerGenie reserves the right to modify, suspend, or discontinue the free trial offering at any time. Registered trial users will receive at least 7 days' prior notice of any material changes to trial terms. Changes to trial duration, feature access, or billing terms will be communicated via email to the registered account holder.
                            </p>
                        </div>

                        {{-- 10. RELATIONSHIP TO MAIN TERMS --}}
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold text-gray-900 flex items-start gap-2.5">
                                <span class="text-brand-green-dark font-black">10.</span>
                                RELATIONSHIP TO MAIN TERMS
                            </h3>
                            <p class="text-gray-700">
                                These Free Trial Terms are supplemental to and form part of the main LedgerGenie Terms &amp; Conditions. In the event of any conflict between these Free Trial Terms and the main Terms, these Free Trial Terms shall prevail with respect to the trial period. Following the trial period, the main Terms &amp; Conditions govern your subscription.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Bottom CTA Banner --}}
                <div class="mt-12">
                    <x-ui.cta-banner
                        title="Have questions about our Terms?"
                        description="Our legal and support team is here to clarify any questions regarding our terms, trial policy, or data privacy."
                        buttonText="Contact Support"
                        buttonUrl="{{ route('contact') }}"
                    />
                </div>

            </div>
        </x-ui.container>
    </section>
@endsection
