<x-emails.layout
    title="New Contact Form Submission"
    badge="Admin Notification"
    subtitle="Someone submitted the contact form on LedgerGenie."
    intro="Hi, you have a new contact form enquiry. Here are the submitted details:"
    headerBgStart="#1B3A6B"
    headerBgEnd="#2563EB"
    badgeBg="rgba(255,255,255,0.2)"
    badgeColor="#ffffff"
>
    <!-- Contact Details Table -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="120" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Name
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $lead->name }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="120" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Email
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <a href="mailto:{{ $lead->email }}" style="color: #2563EB; text-decoration: none; word-break: break-word;">{{ $lead->email }}</a>
            </td>
        </tr>
        @if($lead->company)
        <tr>
            <td class="field-label-cell" width="120" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Company
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $lead->company }}
            </td>
        </tr>
        @endif
        @if($lead->phone)
        <tr>
            <td class="field-label-cell" width="120" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Phone
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $lead->phone }}
            </td>
        </tr>
        @endif
        <tr>
            <td class="field-label-cell" width="120" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Source
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ ucfirst($lead->source_page ?? 'contact') }} page
            </td>
        </tr>
    </table>

    <!-- Message Block -->
    @if($lead->message)
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8f9fc; border: 1px solid #e8eaf0; border-radius: 8px; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td style="padding: 18px 20px;">
                <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: #6b7280; margin-bottom: 8px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                    Message
                </div>
                <div style="font-size: 14px; color: #1f2937; line-height: 1.7; white-space: pre-wrap; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                    {{ $lead->message }}
                </div>
            </td>
        </tr>
    </table>
    @endif

    <!-- Metadata Slot -->
    <x-slot:meta>
        <p style="margin: 0 0 4px 0;">Submitted: {{ $lead->created_at->format('D, d M Y \a\t H:i') }} UTC</p>
        @if($lead->ip_address)
        <p style="margin: 0 0 4px 0;">IP Address: {{ $lead->ip_address }}</p>
        @endif
        <p style="margin: 0;">Lead ID: #{{ $lead->id }}</p>
    </x-slot:meta>
</x-emails.layout>
