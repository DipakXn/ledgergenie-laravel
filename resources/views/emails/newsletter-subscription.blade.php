@php
    $list = $subscriber->newsletter_list ?? \App\Enums\NewsletterList::Blog;
    $subtitle = match ($list) {
        \App\Enums\NewsletterList::CaseStudy => 'Someone subscribed to the LedgerGenie case study digest.',
        default => 'Someone subscribed to the LedgerGenie blog digest.',
    };
@endphp

<x-emails.layout
    title="New Newsletter Subscription"
    badge="Admin Notification"
    :subtitle="$subtitle"
    intro="Hi, you have a new newsletter subscription. Here are the submitted details:"
    headerBgStart="#1B3A6B"
    headerBgEnd="#2563EB"
    badgeBg="rgba(255,255,255,0.2)"
    badgeColor="#ffffff"
>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="responsive-table" style="border: 1px solid #e8eaf0; border-radius: 8px; overflow: hidden; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; width: 100%;">
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Email
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                <a href="mailto:{{ $subscriber->email }}" style="color: #2563EB; text-decoration: none; word-break: break-word;">{{ $subscriber->email }}</a>
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; border-bottom: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Status
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; border-bottom: 1px solid #e8eaf0; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $subscriber->is_active ? 'Active' : 'Inactive' }}
            </td>
        </tr>
        <tr>
            <td class="field-label-cell" width="140" style="background-color: #f8f9fc; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; border-right: 1px solid #e8eaf0; vertical-align: top; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                Source
            </td>
            <td class="field-value-cell" style="padding: 14px 16px; font-size: 14px; color: #1f2937; line-height: 1.6; word-break: break-word; overflow-wrap: break-word; word-wrap: break-word; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                {{ $list->adminSourceLabel() }}
            </td>
        </tr>
    </table>

    <x-slot:meta>
        <p style="margin: 0 0 4px 0;">Subscribed: {{ optional($subscriber->subscribed_at)->format('D, d M Y \a\t H:i') ?? '—' }} UTC</p>
        <p style="margin: 0;">Subscriber ID: #{{ $subscriber->id }}</p>
    </x-slot:meta>
</x-emails.layout>