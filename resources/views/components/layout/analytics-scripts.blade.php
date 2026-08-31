{{--
    Public-frontend analytics, verification, and custom scripts.
    Only rendered from layouts.app — never on the Filament admin panel.
--}}
@props(['position'])

@php
    $gaId = preg_replace('/[^A-Za-z0-9_-]/', '', trim((string) setting('google_analytics_id', ''))) ?? '';
    $gtmId = preg_replace('/[^A-Za-z0-9_-]/', '', trim((string) setting('google_tag_manager_id', ''))) ?? '';
    $googleVerification = trim((string) setting('google_site_verification', ''));
    $bingVerification = trim((string) setting('bing_site_verification', ''));
    $customHead = trim((string) setting('custom_head_code', ''));
    $customBodyEnd = trim((string) setting('custom_body_end_code', ''));
@endphp

@if($position === 'head')
    @if($googleVerification !== '')
        <meta name="google-site-verification" content="{{ $googleVerification }}">
    @endif

    @if($bingVerification !== '')
        <meta name="msvalidate.01" content="{{ $bingVerification }}">
    @endif

    @if($gtmId !== '')
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer',@json($gtmId));</script>
    @endif

    @if($gaId !== '')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($gaId));
        </script>
    @endif
@elseif($position === 'head-end')
    @if($customHead !== '')
        {!! $customHead !!}
    @endif
@elseif($position === 'body-start')
    @if($gtmId !== '')
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
@elseif($position === 'body-end')
    @if($customBodyEnd !== '')
        {!! $customBodyEnd !!}
    @endif
@endif
