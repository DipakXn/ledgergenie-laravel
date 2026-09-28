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

    // Parser-blocking third-party tags in custom head (CookieYes) hold up first paint.
    // Keep the same src and id, but inject them after the load event.
    if ($customHead !== '') {
        $deferredCustomHead = preg_replace_callback(
            '/<script\b([^>]*?)\bsrc\s*=\s*([\'"])(.*?)\2([^>]*)>\s*<\/script>/is',
            static function (array $matches): string {
                $attrs = $matches[1] . $matches[4];

                if (preg_match('/\b(?:async|defer)\b/i', $attrs)) {
                    return $matches[0];
                }

                $id = '';
                if (preg_match('/\bid\s*=\s*([\'"])(.*?)\1/i', $attrs, $idMatch)) {
                    $id = $idMatch[2];
                }

                $flags = JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
                $srcJson = json_encode($matches[3], $flags);
                $idJson = json_encode($id, $flags);
                $idLine = $id !== '' ? 's.id=' . $idJson . ';' : '';

                return '<script>window.addEventListener("load",function(){var s=document.createElement("script");s.src='
                    . $srcJson . ';s.async=true;' . $idLine . 'document.body.appendChild(s);});</script>';
            },
            $customHead
        );

        if (is_string($deferredCustomHead)) {
            $customHead = $deferredCustomHead;
        }
    }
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
