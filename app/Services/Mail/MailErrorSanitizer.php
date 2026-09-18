<?php

namespace App\Services\Mail;

use App\Models\SmtpSetting;
use Throwable;

class MailErrorSanitizer
{
    public function sanitize(Throwable|string $error, ?SmtpSetting $settings = null): string
    {
        $message = $error instanceof Throwable ? $error->getMessage() : $error;

        $secrets = array_filter([
            $settings?->hasStoredPassword() ? $settings->password : null,
            config('mail.mailers.dynamic_smtp.password'),
            config('mail.mailers.smtp.password'),
        ], fn ($value) => filled($value));

        foreach ($secrets as $secret) {
            $message = str_replace((string) $secret, '***', $message);
        }

        $message = (string) preg_replace('/password=([^&\s"\']+)/i', 'password=***', $message);
        $message = (string) preg_replace('#//([^:/@]+):([^@/]+)@#', '//$1:***@', $message);
        $message = (string) preg_replace('/\bpass(?:word)?["\']?\s*[:=]\s*["\']?([^\s"\']+)/i', 'password=***', $message);

        return $message;
    }
}
