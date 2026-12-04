<x-emails.layout
    title="Dashboard password reset"
    badge="Account"
    subtitle="LedgerGenie administration panel"
    intro="A super admin reset your dashboard password. Use the temporary password below to sign in, then change it on your account settings or ask another super admin to update it for you."
    headerBgStart="#1B3A6B"
    headerBgEnd="#2563EB"
    badgeBg="rgba(255,255,255,0.2)"
    badgeColor="#ffffff"
>
    <p style="font-size: 15px; color: #1f2937; margin: 0 0 12px 0; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        Hello {{ $user->name }},
    </p>
    <p style="font-size: 15px; color: #1f2937; margin: 0 0 16px 0; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        <strong>Temporary password:</strong>
        <span style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{{ $temporaryPassword }}</span>
    </p>
    <p style="font-size: 15px; color: #1f2937; margin: 0 0 8px 0; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        <strong>Sign in:</strong>
        <a href="{{ $loginUrl }}" style="color: #2563EB;">{{ $loginUrl }}</a>
    </p>
    <p style="font-size: 13px; color: #6b7280; margin: 16px 0 0 0; line-height: 1.5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
        If you did not expect this email, contact your LedgerGenie super admin immediately.
    </p>
</x-emails.layout>