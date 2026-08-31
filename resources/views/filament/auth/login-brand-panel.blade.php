@php
    $siteName = 'LedgerGenie';
    $logoUrl = '';

    try {
        $siteName = setting('site_name', 'LedgerGenie') ?: 'LedgerGenie';
        $logoUrl = setting('logo_url', '') ?: '';
    } catch (\Throwable) {
        // Login must still render if settings are unavailable.
    }
@endphp

<aside class="lg-login-brand" aria-label="{{ $siteName }}">
    <div class="lg-login-brand-bg" aria-hidden="true">
        <div class="lg-login-brand-dots"></div>
        <div class="lg-login-cube lg-login-cube--1"></div>
        <div class="lg-login-cube lg-login-cube--2"></div>
        <div class="lg-login-cube lg-login-cube--3"></div>
        <svg class="lg-login-waves" viewBox="0 0 640 220" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M-20 150C80 110 160 200 280 160C400 120 480 70 660 120" stroke="url(#lgWave1)" stroke-width="1.4" opacity="0.45"/>
            <path d="M-20 180C90 140 190 210 310 170C430 130 520 90 660 150" stroke="url(#lgWave2)" stroke-width="1.2" opacity="0.3"/>
            <defs>
                <linearGradient id="lgWave1" x1="0" y1="0" x2="640" y2="0" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#7dd3fc" stop-opacity="0"/>
                    <stop offset="0.4" stop-color="#93c5fd" stop-opacity="0.7"/>
                    <stop offset="1" stop-color="#4caf50" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="lgWave2" x1="0" y1="0" x2="640" y2="0" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#6366f1" stop-opacity="0"/>
                    <stop offset="0.5" stop-color="#818cf8" stop-opacity="0.6"/>
                    <stop offset="1" stop-color="#4caf50" stop-opacity="0"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="lg-login-brand-inner">
        @if ($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="lg-login-brand-logo" width="176" height="40" decoding="async">
        @endif

        <p class="lg-login-welcome">Welcome to</p>
        <h2 class="lg-login-wordmark">
            <span class="lg-login-wordmark-ledger">Ledger</span><span class="lg-login-wordmark-genie">Genie.ai</span>
        </h2>
        <p class="lg-login-tagline">
            AI-powered bookkeeping and financial intelligence built for modern businesses.
        </p>

        <ul class="lg-login-features">
            <li class="lg-login-feature">
                <span class="lg-login-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>
                    </svg>
                </span>
                <span>
                    <strong>AI-Powered Accuracy</strong>
                    <small>Smart automation that learns and adapts</small>
                </span>
            </li>
            <li class="lg-login-feature">
                <span class="lg-login-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                </span>
                <span>
                    <strong>Secure &amp; Compliant</strong>
                    <small>Enterprise-grade security for your data</small>
                </span>
            </li>
            <li class="lg-login-feature">
                <span class="lg-login-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                </span>
                <span>
                    <strong>Real-time Insights</strong>
                    <small>Make smarter decisions with up-to-date data</small>
                </span>
            </li>
        </ul>

        <div class="lg-login-security">
            <span class="lg-login-feature-icon lg-login-security-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
            </span>
            <span class="lg-login-security-copy">
                <strong>Bank-level security</strong>
                <small>Your data is encrypted and always protected.</small>
            </span>
            <div class="lg-login-shield" aria-hidden="true">
                <svg viewBox="0 0 88 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="lgShieldFace" x1="16" y1="8" x2="78" y2="90" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#5b6cff"/>
                            <stop offset="1" stop-color="#2e2e80"/>
                        </linearGradient>
                        <linearGradient id="lgShieldSheen" x1="20" y1="10" x2="50" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#ffffff" stop-opacity="0.35"/>
                            <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M44 6L78 20v28c0 22.4-14.8 35.6-34 40.8C24.8 83.6 10 70.4 10 48V20L44 6z" fill="url(#lgShieldFace)"/>
                    <path d="M44 6L78 20v28c0 22.4-14.8 35.6-34 40.8C24.8 83.6 10 70.4 10 48V20L44 6z" fill="url(#lgShieldSheen)"/>
                    <path d="M44 10.2L73.2 22.2V47.6c0 19.6-12.7 31.2-29.2 35.8C27.5 78.8 14.8 67.2 14.8 47.6V22.2L44 10.2z" stroke="white" stroke-opacity="0.22"/>
                    <path d="M30.5 48.5l9 9 18-19" stroke="white" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="lg-login-shield-lock">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.5a4.5 4.5 0 10-9 0v3M7 20.25h10A1.5 1.5 0 0018.5 18.75v-6A1.5 1.5 0 0017 11.25H7A1.5 1.5 0 005.5 12.75v6A1.5 1.5 0 007 20.25z"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
</aside>
