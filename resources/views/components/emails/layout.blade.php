<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $title ?? 'Notification - LedgerGenie' }}</title>
    <style type="text/css">
        /* Client-specific Resets */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        table { border-collapse: collapse !important; }
        body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #f4f4f7; }

        /* iOS Blue Links Reset */
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        /* Gmail Blue Links Reset */
        u + #body a {
            color: inherit;
            text-decoration: none;
            font-size: inherit;
            font-family: inherit;
            font-weight: inherit;
            line-height: inherit;
        }

        /* Mobile Styles */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 auto !important;
            }
            .header-td {
                padding: 24px 16px !important;
            }
            .body-td {
                padding: 24px 16px !important;
            }
            .footer-td {
                padding: 20px 16px !important;
            }
            .responsive-table {
                width: 100% !important;
            }
            .field-label-cell {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
                border-right: none !important;
                border-bottom: 1px solid #e8eaf0 !important;
                background-color: #f8f9fc !important;
                padding: 10px 14px !important;
            }
            .field-value-cell {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
                padding: 12px 14px !important;
            }
            .mobile-title {
                font-size: 20px !important;
                line-height: 26px !important;
            }
            .mobile-subtitle {
                font-size: 13px !important;
            }
        }
    </style>
    <!--[if mso]>
    <noscript>
    <xml>
      <o:OfficeDocumentSettings>
        <o:AllowPNG/>
        <o:PixelsPerInch>96</o:PixelsPerInch>
      </o:OfficeDocumentSettings>
    </xml>
    </noscript>
    <![endif]-->
</head>
<body id="body" style="margin: 0; padding: 0; background-color: #f4f4f7; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">
    <!-- Outer Wrapper Table -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f4f7; width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 20px 10px 40px 10px;">
                <!--[if mso]>
                <table align="center" border="0" cellspacing="0" cellpadding="0" width="600">
                <tr>
                <td align="center" valign="top" width="600">
                <![endif]-->
                <table role="presentation" class="email-container" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-collapse: collapse;">
                    
                    <!-- Header Section -->
                    <tr>
                        <td class="header-td" style="background: {{ $headerBgStart ?? '#1B3A6B' }}; background: linear-gradient(135deg, {{ $headerBgStart ?? '#1B3A6B' }} 0%, {{ $headerBgEnd ?? '#2563EB' }} 100%); padding: 32px 40px; text-align: center;">
                            @if(isset($badge))
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto 12px auto; border-collapse: collapse;">
                                <tr>
                                    <td style="background-color: {{ $badgeBg ?? 'rgba(255,255,255,0.2)' }}; color: {{ $badgeColor ?? '#ffffff' }}; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; padding: 4px 14px; border-radius: 20px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                                        {{ $badge }}
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <h1 class="mobile-title" style="color: #ffffff; font-size: 22px; font-weight: 700; margin: 0 0 6px 0; letter-spacing: -0.3px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 28px;">
                                {{ $title ?? 'Notification' }}
                            </h1>

                            @if(isset($subtitle))
                            <p class="mobile-subtitle" style="color: rgba(255,255,255,0.85); font-size: 14px; margin: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 20px;">
                                {{ $subtitle }}
                            </p>
                            @endif
                        </td>
                    </tr>

                    <!-- Body Section -->
                    <tr>
                        <td class="body-td" style="padding: 36px 40px; background-color: #ffffff;">
                            @if(isset($intro))
                            <p style="font-size: 15px; color: #555555; margin: 0 0 24px 0; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                                {{ $intro }}
                            </p>
                            @endif

                            {{ $slot }}

                            @if(isset($meta))
                            <!-- Metadata Section -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top: 1px solid #e8eaf0; margin-top: 24px; padding-top: 20px; border-collapse: collapse;">
                                <tr>
                                    <td style="font-size: 12px; color: #9ca3af; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                                        {{ $meta }}
                                    </td>
                                </tr>
                            </table>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer Section -->
                    <tr>
                        <td class="footer-td" style="background-color: #f8f9fc; border-top: 1px solid #e8eaf0; padding: 20px 40px; text-align: center;">
                            <p style="font-size: 12px; color: #9ca3af; margin: 0; line-height: 1.6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                                This is an automated notification from LedgerGenie.<br>
                                Do not reply directly to this email.
                            </p>
                        </td>
                    </tr>

                </table>
                <!--[if mso]>
                </td>
                </tr>
                </table>
                <![endif]-->
            </td>
        </tr>
    </table>
</body>
</html>
