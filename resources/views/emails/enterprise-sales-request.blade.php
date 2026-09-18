@php
    $planLabel = config('ledgergenie.enterprise_plan_label', 'Enterprise');
    $planCode = config('ledgergenie.enterprise_plan_code', 'biz_enterprise');
@endphp

<x-emails.layout
    title="Enterprise Sales Inquiry"
    badge="Manual Enterprise Onboarding"
    subtitle="A prospect submitted the Enterprise pricing sales form on LedgerGenie."
    intro="Hi Sales Team, this is a manual Enterprise onboarding request. Do not process this through Stripe checkout or the LedgerGenie self-serve signup API."
    headerBgStart="#2e2e80"
    headerBgEnd="#1f1f59"
    badgeBg="rgba(245, 158, 11, 0.25)"
    badgeColor="#f59e0b"
>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                Request Type
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #e8eaf0;">
                <strong>Enterprise sales inquiry</strong> (not a checkout request)
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                User Type
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #e8eaf0;">
                Business
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                Selected Plan
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #e8eaf0;">
                {{ $planLabel }} ({{ $planCode }})
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                Full Name
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #e8eaf0;">
                {{ $signInRequest->name }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                Email Address
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #e8eaf0;">
                <a href="mailto:{{ $signInRequest->email }}" style="color: #2e2e80; text-decoration: none; word-break: break-word;">{{ $signInRequest->email }}</a>
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                Company Name
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #e8eaf0;">
                {{ $signInRequest->company }}
            </td>
        </tr>
        @if($signInRequest->phone)
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top;">
                Contact Number
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937;">
                {{ $signInRequest->phone }}
            </td>
        </tr>
        @endif
    </table>

    @if($signInRequest->message)
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8f9fc; border: 1px solid #e8eaf0; border-radius: 8px; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td style="padding: 18px 20px;">
                <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: #6b7280; margin-bottom: 8px;">
                    Message / Requirements
                </div>
                <div style="font-size: 14px; color: #1f2937; line-height: 1.7; white-space: pre-wrap; word-break: break-word;">
                    {{ $signInRequest->message }}
                </div>
            </td>
        </tr>
    </table>
    @endif

    <x-slot:meta>
        <p style="margin: 0 0 4px 0;">Submitted: {{ $signInRequest->created_at ? $signInRequest->created_at->format('D, d M Y \a\t H:i') : now()->format('D, d M Y \a\t H:i') }} UTC</p>
        @if($signInRequest->ip_address)
        <p style="margin: 0 0 4px 0;">IP Address: {{ $signInRequest->ip_address }}</p>
        @endif
        <p style="margin: 0;">Request ID: #{{ $signInRequest->id }}</p>
    </x-slot:meta>
</x-emails.layout>
