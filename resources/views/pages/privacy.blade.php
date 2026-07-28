@extends('layouts.app')

@section('title', isset($page) && $page->meta_title ? $page->meta_title : 'Privacy Policy | LedgerGenie')
@section('description', isset($page) && $page->meta_description ? $page->meta_description : 'Read the LedgerGenie Privacy Policy to understand how we collect, use, process, and protect your personal information.')
@section('canonical', isset($page) && $page->canonical_url ? $page->canonical_url : url('/privacy-policy/'))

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
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight uppercase">
                    LEDGER GENIE PRIVACY POLICY (v1.3)
                </h1>
                <p class="mt-4 text-gray-300 text-base sm:text-lg font-medium">
                    Effective Date: February 2026
                </p>
            </div>
        </x-ui.container>
    </section>

    {{-- Main Content Section --}}
    <section class="py-16 lg:py-24 bg-white">
        <x-ui.container size="lg">
            <div class="max-w-4xl mx-auto space-y-12">

                {{-- Policy Intro Callout Box --}}
                <div class="p-6 sm:p-8 rounded-2xl bg-surface border border-gray-200/80 shadow-xs leading-relaxed text-gray-700 space-y-4">
                    <p class="text-base font-medium text-gray-900 leading-relaxed">
                        Ledger Genie (&quot;Ledger Genie&quot; or the &quot;Platform&quot;) is a Software-as-a-Service (SaaS) accounting automation platform developed, operated, hosted, and managed by IBN Technologies (&quot;IBN&quot;, &quot;we&quot;, &quot;us&quot;, or &quot;our&quot;).
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        This Privacy Policy explains how information is collected, used, disclosed, processed, and protected when customers, authorized users, and service personnel access or use the Ledger Genie platform, applications, websites, and related services (collectively, the &quot;Services&quot;).
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        This Privacy Policy is aligned with Ledger Genie&apos;s Terms of Service and, where applicable, IBN&apos;s BPO / Managed Services Master Service Agreement (MSA). In the event of any conflict, the Terms of Service and applicable MSA shall prevail.
                    </p>
                    <p class="text-gray-700 font-semibold leading-relaxed">
                        By accessing or using the Services, you acknowledge that you have read, understood, and agreed to this Privacy Policy.
                    </p>
                </div>

                {{-- Detailed Policy Sections (1 - 19) --}}
                <div class="space-y-12 text-gray-700 leading-relaxed">

                    {{-- 1. OWNERSHIP, ROLE, AND SCOPE --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">1.</span>
                            OWNERSHIP, ROLE, AND SCOPE
                        </h2>
                        <p class="text-gray-700">
                            Ledger Genie is an IBN-owned proprietary platform. IBN is responsible for the design, development, hosting, maintenance, security, and operation of the Platform.
                        </p>
                        <p class="text-gray-700">
                            Ledger Genie provides a technology and workflow enablement platform only. The Services are intended to support accounting automation, quality assurance, and review workflows and do not constitute accounting, tax, legal, or financial advisory services.
                        </p>
                        <div class="space-y-2 pt-1">
                            <p class="font-semibold text-gray-900">The Platform may be used by:</p>
                            <ul class="space-y-2.5 pl-2">
                                <li class="flex items-start gap-2.5 text-gray-700">
                                    <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Authorized personnel of the customer, and/or</span>
                                </li>
                                <li class="flex items-start gap-2.5 text-gray-700">
                                    <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Authorized employees or contractors of IBN, including BPO, QA, and managed service teams, as part of Human-in-the-Loop (HITL) accounting, bookkeeping, reconciliation, and quality control processes.</span>
                                </li>
                            </ul>
                        </div>
                        <p class="text-gray-700 pt-1">
                            All AI-generated outputs are non-final, informational, and subject to human review and approval. Final responsibility for accounting accuracy, compliance, filings, and financial decisions remains with the customer.
                        </p>
                    </div>

                    {{-- 2. DATA CONTROLLERSHIP AND PROCESSING ROLE --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">2.</span>
                            DATA CONTROLLERSHIP AND PROCESSING ROLE
                        </h2>
                        <p class="text-gray-700">
                            Customers remain the data owners of their accounting and financial information.
                        </p>
                        <p class="text-gray-700">
                            IBN, through the Ledger Genie platform, acts as a data processor and platform operator.
                        </p>
                        <p class="text-gray-700">
                            Where IBN provides BPO or managed services, IBN personnel access customer data strictly under client authorization and contractual scope.
                        </p>
                        <p class="text-gray-700">
                            IBN does not determine statutory accounting outcomes and does not assume responsibility for client regulatory obligations.
                        </p>
                    </div>

                    {{-- 3. INFORMATION WE COLLECT --}}
                    <div class="space-y-6 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">3.</span>
                            INFORMATION WE COLLECT
                        </h2>

                        {{-- 3.1 Information Provided by Users --}}
                        <div class="space-y-3 pl-4 border-l-2 border-brand-blue/20">
                            <h3 class="text-lg font-bold text-gray-900">
                                3.1 Information Provided by Users
                            </h3>
                            <p class="text-gray-700">
                                IBN collects information voluntarily provided to Ledger Genie, including:
                            </p>
                            <ul class="space-y-2 pl-2">
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Account registration and contact details</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Business and workflow configuration data</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>User credentials and access roles</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Communications with IBN support, operations, or BPO teams</span>
                                </li>
                            </ul>
                            <p class="text-gray-700 text-sm italic pt-1">
                                Users represent that they have the legal authority to provide or connect such data.
                            </p>
                        </div>

                        {{-- 3.2 Connected Accounting Platforms --}}
                        <div class="space-y-3 pl-4 border-l-2 border-brand-blue/20">
                            <h3 class="text-lg font-bold text-gray-900">
                                3.2 Connected Accounting Platforms
                            </h3>
                            <p class="text-gray-700">
                                When users connect third-party accounting systems (including QuickBooks Online and similar platforms):
                            </p>
                            <ul class="space-y-2 pl-2">
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Access is granted via secure authorization mechanisms (e.g., OAuth)</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>IBN does not store third-party platform passwords</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Data access is limited to what is required to deliver the Services</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>IBN acts solely as a data processor for connected data</span>
                                </li>
                            </ul>
                            <p class="text-gray-700 font-medium text-sm pt-1">
                                Customers may revoke access at any time.
                            </p>
                        </div>

                        {{-- 3.3 Automatically Collected Information --}}
                        <div class="space-y-3 pl-4 border-l-2 border-brand-blue/20">
                            <h3 class="text-lg font-bold text-gray-900">
                                3.3 Automatically Collected Information
                            </h3>
                            <p class="text-gray-700">
                                IBN may collect limited technical and operational data, including:
                            </p>
                            <ul class="space-y-2 pl-2">
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>IP address and device identifiers</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Browser type and operating system</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Usage logs, timestamps, workflow actions, and audit events</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                    <span>Approximate geographic location</span>
                                </li>
                            </ul>
                            <p class="text-gray-700 text-sm pt-1">
                                This information is used for platform security, auditability, analytics, compliance, and service improvement.
                            </p>
                        </div>
                    </div>

                    {{-- 4. USE OF INFORMATION --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">4.</span>
                            USE OF INFORMATION
                        </h2>
                        <p class="text-gray-700">
                            IBN uses collected information to:
                        </p>
                        <ul class="space-y-2.5 pl-2">
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Operate, host, maintain, and improve Ledger Genie</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Enable AI-assisted automation and HITL workflows</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Authenticate users and prevent misuse</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Provide customer support and managed services</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Process subscriptions and billing</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <svg class="w-5 h-5 text-brand-green shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Enforce contractual terms and protect legal interests</span>
                            </li>
                        </ul>
                        <p class="text-gray-700 pt-2">
                            IBN may use aggregated or anonymized data for analytics and platform optimization.
                        </p>
                    </div>

                    {{-- 4A. LEGAL BASIS FOR PROCESSING --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">4A.</span>
                            LEGAL BASIS FOR PROCESSING
                        </h2>
                        <p class="text-gray-700">
                            IBN processes personal data under one or more of the following legal bases, as applicable:
                        </p>
                        <ul class="space-y-2.5 pl-2">
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-brand-blue/10 text-brand-blue mt-0.5">Contract</span>
                                <span>Performance of a contract</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-brand-blue/10 text-brand-blue mt-0.5">Compliance</span>
                                <span>Compliance with legal obligations</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-brand-blue/10 text-brand-blue mt-0.5">Legitimate Interest</span>
                                <span>Legitimate business interests (including platform security, fraud prevention, and service improvement)</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-gray-700">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-brand-blue/10 text-brand-blue mt-0.5">Consent</span>
                                <span>User consent, where required by law</span>
                            </li>
                        </ul>
                    </div>

                    {{-- 5. ARTIFICIAL INTELLIGENCE & HUMAN-IN-THE-LOOP MODEL --}}
                    <div class="space-y-5 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">5.</span>
                            ARTIFICIAL INTELLIGENCE &amp; HUMAN-IN-THE-LOOP MODEL
                        </h2>
                        <p class="text-gray-700">
                            Ledger Genie employs machine learning technologies developed and operated by IBN.
                        </p>

                        {{-- Principles Card Grid --}}
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-brand-blue/5 via-white to-brand-green/5 border border-brand-blue/15 space-y-4">
                            <h3 class="text-base font-bold text-gray-900 uppercase tracking-wide">Key Principles</h3>
                            <ul class="space-y-3">
                                <li class="flex items-start gap-3 text-gray-700">
                                    <div class="p-1 rounded-md bg-brand-blue/10 text-brand-blue shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                    <span>Each customer operates within a <strong>logically isolated AI environment</strong></span>
                                </li>
                                <li class="flex items-start gap-3 text-gray-700">
                                    <div class="p-1 rounded-md bg-brand-blue/10 text-brand-blue shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                    </div>
                                    <span>AI training occurs <strong>only on the customer&apos;s own historical usage</strong></span>
                                </li>
                                <li class="flex items-start gap-3 text-gray-700">
                                    <div class="p-1 rounded-md bg-brand-blue/10 text-brand-blue shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                    </div>
                                    <span>Data is <strong>not pooled or shared across customers</strong></span>
                                </li>
                                <li class="flex items-start gap-3 text-gray-700">
                                    <div class="p-1 rounded-md bg-brand-blue/10 text-brand-blue shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <span>AI outputs are <strong>assistive and non-deterministic</strong></span>
                                </li>
                            </ul>
                        </div>

                        <p class="text-gray-700">
                            Ledger Genie does not autonomously finalize or post accounting entries. All outputs require explicit human review and approval by authorized client or IBN personnel.
                        </p>
                    </div>

                    {{-- 6. DATA RETENTION AND EXPORT --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">6.</span>
                            DATA RETENTION AND EXPORT
                        </h2>
                        <p class="text-gray-700">
                            IBN retains data only for as long as reasonably necessary to:
                        </p>
                        <ul class="space-y-2 pl-2">
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Deliver the Services</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Fulfill contractual and legal obligations</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Protect IBN&apos;s legal rights</span>
                            </li>
                        </ul>

                        <div class="pt-2 space-y-2">
                            <p class="font-semibold text-gray-900">Upon account termination:</p>
                            <ul class="space-y-2 pl-2">
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 shrink-0 mt-2"></span>
                                    <span>Data may be made available for export for a limited period</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 shrink-0 mt-2"></span>
                                    <span>Data is deleted according to internal retention policies</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 shrink-0 mt-2"></span>
                                    <span>Residual backups may persist temporarily for security, audit, or compliance purposes</span>
                                </li>
                            </ul>
                        </div>

                        <p class="text-gray-700 font-medium text-sm pt-2">
                            Eligible data may be exported in commonly used formats such as CSV, JSON, or Excel.
                        </p>
                    </div>

                    {{-- 7. DATA SHARING AND CROSS-BORDER PROCESSING --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">7.</span>
                            DATA SHARING AND CROSS-BORDER PROCESSING
                        </h2>
                        <p class="text-gray-700">
                            IBN may share information with:
                        </p>
                        <ul class="space-y-2 pl-2">
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Cloud hosting and infrastructure providers</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Payment processors</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Security, analytics, and monitoring vendors</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Legal or regulatory authorities where required</span>
                            </li>
                        </ul>

                        <p class="text-gray-700 pt-2">
                            Data may be stored or processed in the United States, United Kingdom, and India to support availability, performance, disaster recovery, and regulatory compliance, subject to reasonable safeguards and industry-standard protections.
                        </p>

                        <div class="p-4 rounded-xl bg-brand-green/10 border border-brand-green/20 text-gray-900 font-semibold text-sm">
                            IBN does not sell personal data.
                        </div>
                    </div>

                    {{-- 7A. SUB-PROCESSORS --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">7A.</span>
                            SUB-PROCESSORS
                        </h2>
                        <p class="text-gray-700">
                            IBN may engage third-party sub-processors to support cloud hosting, analytics, payment processing, and security monitoring. Such sub-processors are contractually bound to confidentiality and data protection obligations consistent with this Privacy Policy.
                        </p>
                    </div>

                    {{-- 8. USER AND CLIENT RESPONSIBILITIES --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">8.</span>
                            USER AND CLIENT RESPONSIBILITIES
                        </h2>
                        <p class="font-semibold text-gray-900">Customers are solely responsible for:</p>
                        <ul class="space-y-2 pl-2">
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Authorizing access for users, including IBN personnel</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Configuring rules, workflows, approvals, and automation settings within the Platform</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Reviewing and approving AI-generated outputs</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Maintaining accurate accounting records</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Complying with applicable accounting, tax, and regulatory requirements</span>
                            </li>
                        </ul>

                        <div class="pt-2 space-y-2">
                            <p class="font-semibold text-gray-900">IBN and Ledger Genie are not responsible for errors arising from:</p>
                            <ul class="space-y-2 pl-2">
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0 mt-2"></span>
                                    <span>Human judgment or approval decisions</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0 mt-2"></span>
                                    <span>Client-configured rules or workflows</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0 mt-2"></span>
                                    <span>Third-party systems or integrations</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- 9. SECURITY --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">9.</span>
                            SECURITY
                        </h2>
                        <p class="text-gray-700">
                            IBN implements reasonable administrative, technical, and organizational safeguards to protect platform data. However, no system can guarantee absolute security. IBN is not responsible for incidents caused by factors beyond its reasonable control.
                        </p>
                    </div>

                    {{-- 9A. DATA INCIDENT NOTIFICATION --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">9A.</span>
                            DATA INCIDENT NOTIFICATION
                        </h2>
                        <p class="text-gray-700">
                            In the event of a personal data breach that poses a material risk to customers or users, IBN will take reasonable steps to notify affected parties in accordance with applicable law.
                        </p>
                    </div>

                    {{-- 10. USER RIGHTS --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">10.</span>
                            USER RIGHTS
                        </h2>
                        <p class="text-gray-700">
                            Depending on jurisdiction, users may have rights to access, correct, or delete personal data. Requests are subject to verification and legal limitations. IBN reserves the right to deny requests that are excessive or not legally required.
                        </p>
                    </div>

                    {{-- 11. LIMITATION OF LIABILITY --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">11.</span>
                            LIMITATION OF LIABILITY
                        </h2>
                        <p class="text-gray-700">
                            To the maximum extent permitted by law, IBN and Ledger Genie disclaim liability for indirect, incidental, or consequential damages arising from use of the Platform, including reliance on AI-generated outputs or actions taken by authorized users.
                        </p>
                    </div>

                    {{-- 12. CHILDREN --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">12.</span>
                            CHILDREN
                        </h2>
                        <p class="text-gray-700">
                            Ledger Genie is intended for users aged 18 and older. IBN does not knowingly collect personal data from minors.
                        </p>
                    </div>

                    {{-- 13. DIRECT MARKETING --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">13.</span>
                            DIRECT MARKETING
                        </h2>
                        <p class="text-gray-700">
                            IBN may send service-related communications and limited marketing messages regarding Ledger Genie features, updates, and offerings.
                        </p>
                        <p class="text-gray-700">
                            Users may opt out of non-essential marketing communications at any time. Operational and transactional communications related to account activity, security, billing, or service delivery may continue regardless of marketing preferences.
                        </p>
                    </div>

                    {{-- 14. COOKIES --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">14.</span>
                            COOKIES
                        </h2>
                        <p class="text-gray-700">
                            Ledger Genie uses cookies and similar technologies to enable core platform functionality, security, analytics, and performance monitoring.
                        </p>
                        <p class="text-gray-700">
                            Disabling cookies may impact platform availability or functionality. Ledger Genie is not responsible for service degradation resulting from cookie restrictions imposed by users.
                        </p>
                    </div>

                    {{-- 15. ONLINE PAYMENT --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">15.</span>
                            ONLINE PAYMENT
                        </h2>
                        <p class="text-gray-700">
                            Payments for Ledger Genie are processed through third-party payment providers. IBN does not store or process full payment card details.
                        </p>
                        <p class="text-gray-700">
                            Payment processing is governed by the policies of the respective payment providers. IBN disclaims responsibility for payment-related issues arising from third-party payment platforms.
                        </p>
                    </div>

                    {{-- 16. CANCELLATION POLICY --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">16.</span>
                            CANCELLATION POLICY
                        </h2>
                        <p class="text-gray-700">
                            Customers may cancel their Ledger Genie subscription in accordance with the Terms of Service or applicable Master Service Agreement.
                        </p>
                        <p class="text-gray-700">
                            Cancellation does not automatically entitle the customer to refunds unless expressly stated in the applicable agreement. IBN reserves the right to retain limited information post-cancellation for legal, audit, security, or dispute-resolution purposes.
                        </p>
                    </div>

                    {{-- 17. RIGHT TO REQUEST DELETION --}}
                    <div class="space-y-4 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">17.</span>
                            RIGHT TO REQUEST DELETION
                        </h2>
                        <p class="text-gray-700">
                            Users may request deletion of personal data, subject to applicable laws and contractual obligations.
                        </p>
                        <p class="font-semibold text-gray-900">IBN may retain certain information where required:</p>
                        <ul class="space-y-2 pl-2">
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Comply with legal or regulatory requirements</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Enforce contractual rights</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Resolve disputes</span>
                            </li>
                            <li class="flex items-start gap-2 text-gray-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-blue shrink-0 mt-2"></span>
                                <span>Maintain security and audit logs</span>
                            </li>
                        </ul>
                        <p class="text-gray-700 text-sm pt-1">
                            Deletion requests may be denied or limited where legally permissible.
                        </p>
                    </div>

                    {{-- 18. CHANGES TO THIS POLICY --}}
                    <div class="space-y-3 border-b border-gray-100 pb-10">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">18.</span>
                            CHANGES TO THIS POLICY
                        </h2>
                        <p class="text-gray-700">
                            IBN may update this Privacy Policy at its discretion. Continued use of the Services constitutes acceptance of the revised policy.
                        </p>
                    </div>

                    {{-- 19. CONTACT INFORMATION --}}
                    <div class="space-y-4">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 flex items-start gap-3">
                            <span class="text-brand-blue font-black">19.</span>
                            CONTACT INFORMATION
                        </h2>
                        <p class="text-gray-700">
                            For privacy-related inquiries, compliance requests, or data subject requests, please contact us:
                        </p>
                        <div class="p-6 rounded-2xl bg-surface border border-gray-200/80 space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-lg bg-brand-blue/10 text-brand-blue">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block">Email Inquiry</span>
                                    <a href="mailto:productsupport@ledgergenie.ai" class="text-brand-blue font-semibold hover:underline">productsupport@ledgergenie.ai</a>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                                <div class="p-2 rounded-lg bg-brand-blue/10 text-brand-blue">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block">Mailing Address</span>
                                    <span class="text-gray-800 font-medium">IBN Technologies LLC, 66 West Flagler Street Suite 900, Miami, FL 33130</span>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-gray-100">
                                <p class="text-sm text-gray-600">
                                    You can also reach our support team directly via our <a href="{{ route('contact') }}" class="text-brand-blue font-medium hover:underline">Contact Us</a> page.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Bottom CTA Banner --}}
                <div class="mt-12">
                    <x-ui.cta-banner
                        title="Have questions about our Privacy Policy?"
                        description="Our dedicated privacy and support team is here to answer any questions regarding your data security, compliance, or privacy rights."
                        buttonText="Contact Support"
                        buttonUrl="{{ route('contact') }}"
                    />
                </div>

            </div>
        </x-ui.container>
    </section>
@endsection
