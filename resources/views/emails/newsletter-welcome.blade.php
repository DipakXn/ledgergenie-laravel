<x-emails.layout
    title="You're on the list"
    badge="Newsletter"
    subtitle="Thanks for subscribing to the LedgerGenie Blog."
    intro="You'll get practical notes on bookkeeping automation, client workflows, and how finance teams get more done with less manual work."
    headerBgStart="#1B3A6B"
    headerBgEnd="#2563EB"
    badgeBg="rgba(255,255,255,0.2)"
    badgeColor="#ffffff"
>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Email
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $subscriber->email }}
            </td>
        </tr>
    </table>

    <p style="margin: 0 0 16px 0; font-size: 14px; color: #1f2937; line-height: 1.7; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        Reply to this email if you did not mean to subscribe or want to be removed.
    </p>

    <x-slot:meta>
        <p style="margin: 0;">Subscribed: {{ optional($subscriber->subscribed_at)->format('D, d M Y \a\t H:i') ?? '—' }} UTC</p>
    </x-slot:meta>
</x-emails.layout>
