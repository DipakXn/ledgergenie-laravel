<x-emails.layout
    title="Sign In / Onboarding Lead"
    badge="New Onboarding Request"
    subtitle="A new client has completed the 2-step onboarding modal on LedgerGenie."
    intro="Hi Admin, a new project onboarding request was submitted. Below are the details and API signup outcome:"
    headerBgStart="#2e2e80"
    headerBgEnd="#1f1f59"
    badgeBg="rgba(76, 175, 80, 0.25)"
    badgeColor="#4caf50"
>
    <!-- Section 1: Step 1 — Plan & Region -->
    <div style="font-size: 13px; font-weight: 700; color: #2e2e80; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        Step 1 — Plan & Region
    </div>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Region / Country
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $signInRequest->region }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                User Type
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <strong>{{ $signInRequest->user_type }}</strong>
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Selected Plan
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $signInRequest->plan }}
            </td>
        </tr>
    </table>

    @if(!empty($apiOutcome))
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                Trial Intent
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937;">
                {{ !empty($apiOutcome['trial_intent']) ? 'Free trial' : 'Paid signup' }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top;">
                API Status
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937;">
                {{ !empty($apiOutcome['successful']) ? 'Success' : 'Failed' }}
                @if(!empty($apiOutcome['http_status']))
                    (HTTP {{ $apiOutcome['http_status'] }})
                @endif
            </td>
        </tr>
        @if(!empty($apiOutcome['error_code']) || !empty($apiOutcome['error_message']))
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top;">
                API Error
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937;">
                {{ trim(($apiOutcome['error_code'] ?? '') . ' ' . ($apiOutcome['error_message'] ?? '')) }}
            </td>
        </tr>
        @endif
        @if(!empty($apiOutcome['session_id']))
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top;">
                Checkout Session
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937;">
                {{ $apiOutcome['session_id'] }}
            </td>
        </tr>
        @endif
    </table>
    @endif

    <!-- Section 2: Step 2 — Contact Details -->
    <div style="font-size: 13px; font-weight: 700; color: #2e2e80; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        Step 2 — Contact Details
    </div>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Full Name
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $signInRequest->name }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Email Address
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <a href="mailto:{{ $signInRequest->email }}" style="color: #2e2e80; text-decoration: none; word-break: break-word;">{{ $signInRequest->email }}</a>
            </td>
        </tr>
        @if($signInRequest->company)
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Company
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $signInRequest->company }}
            </td>
        </tr>
        @endif
        @if($signInRequest->phone)
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Phone
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $signInRequest->phone }}
            </td>
        </tr>
        @endif
    </table>

    <!-- Message Block -->
    @if($signInRequest->message)
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8f9fc; border: 1px solid #e8eaf0; border-radius: 8px; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td style="padding: 18px 20px;">
                <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: #6b7280; margin-bottom: 8px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                    Special Instructions / Message
                </div>
                <div style="font-size: 14px; color: #1f2937; line-height: 1.7; white-space: pre-wrap; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                    {{ $signInRequest->message }}
                </div>
            </td>
        </tr>
    </table>
    @endif

    <!-- Metadata Slot -->
    <x-slot:meta>
        <p style="margin: 0 0 4px 0;">Submitted: {{ $signInRequest->created_at ? $signInRequest->created_at->format('D, d M Y \a\t H:i') : now()->format('D, d M Y \a\t H:i') }} UTC</p>
        @if($signInRequest->ip_address)
        <p style="margin: 0 0 4px 0;">IP Address: {{ $signInRequest->ip_address }}</p>
        @endif
        <p style="margin: 0;">Request ID: #{{ $signInRequest->id }}</p>
    </x-slot:meta>
</x-emails.layout>
