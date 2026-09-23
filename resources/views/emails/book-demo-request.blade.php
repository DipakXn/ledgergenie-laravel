<x-emails.layout
    title="Schedule Your Demo Lead"
    badge="New Demo Request"
    subtitle="A new prospect has requested a product demo on LedgerGenie."
    intro="Hi Admin, a new demo request was submitted. Below are the details:"
    headerBgStart="#2e2e80"
    headerBgEnd="#1f1f59"
    badgeBg="rgba(76, 175, 80, 0.25)"
    badgeColor="#4caf50"
>
    <!-- Section 1: Schedule & Plan Details -->
    <div style="font-size: 13px; font-weight: 700; color: #2e2e80; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        Schedule & Plan Details
    </div>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Region / Country
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $bookDemoRequest->region }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                User Type
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <strong>{{ $bookDemoRequest->user_type }}</strong>
            </td>
        </tr>
        @if(filled($bookDemoRequest->plan))
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Selected Plan
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $bookDemoRequest->plan }}
            </td>
        </tr>
        @endif
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Preferred Date
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $bookDemoRequest->preferred_date ? $bookDemoRequest->preferred_date->format('d-M-Y') : 'N/A' }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Preferred Time
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <strong>{{ $bookDemoRequest->preferred_time }}</strong>
            </td>
        </tr>
    </table>

    <!-- Section 2: Contact Details -->
    <div style="font-size: 13px; font-weight: 700; color: #2e2e80; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        Contact Details
    </div>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Full Name
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $bookDemoRequest->name }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Email Address
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <a href="mailto:{{ $bookDemoRequest->email }}" style="color: #2e2e80; text-decoration: none; word-break: break-word;">{{ $bookDemoRequest->email }}</a>
            </td>
        </tr>
        @if($bookDemoRequest->company)
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Company
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $bookDemoRequest->company }}
            </td>
        </tr>
        @endif
        @if($bookDemoRequest->phone)
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Phone
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $bookDemoRequest->phone }}
            </td>
        </tr>
        @endif
    </table>

    <!-- Message Block -->
    @if($bookDemoRequest->message)
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8f9fc; border: 1px solid #e8eaf0; border-radius: 8px; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td style="padding: 18px 20px;">
                <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: #6b7280; margin-bottom: 8px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                    Special Instructions / Message
                </div>
                <div style="font-size: 14px; color: #1f2937; line-height: 1.7; white-space: pre-wrap; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                    {{ $bookDemoRequest->message }}
                </div>
            </td>
        </tr>
    </table>
    @endif

    <!-- Metadata Slot -->
    <x-slot:meta>
        <p style="margin: 0 0 4px 0;">Submitted: {{ $bookDemoRequest->created_at ? $bookDemoRequest->created_at->format('D, d M Y \a\t H:i') : now()->format('D, d M Y \a\t H:i') }} UTC</p>
        @if($bookDemoRequest->ip_address)
        <p style="margin: 0 0 4px 0;">IP Address: {{ $bookDemoRequest->ip_address }}</p>
        @endif
        <p style="margin: 0;">Request ID: #{{ $bookDemoRequest->id }}</p>
    </x-slot:meta>
</x-emails.layout>
