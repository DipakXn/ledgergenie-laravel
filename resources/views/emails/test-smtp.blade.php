<x-emails.layout
    title="SMTP Test Message"
    badge="SMTP Test"
    subtitle="This message was sent from LedgerGenie SMTP Settings."
    intro="If you received this email, the currently active SMTP configuration is working."
    headerBgStart="#1B3A6B"
    headerBgEnd="#2563EB"
    badgeBg="rgba(255,255,255,0.2)"
    badgeColor="#ffffff"
>
    <p style="font-size: 15px; color: #1f2937; margin: 0 0 16px 0; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; white-space: pre-wrap;">{{ $bodyMessage }}</p>
</x-emails.layout>
