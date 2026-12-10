<?php

namespace App\Services\Calendly;

use Illuminate\Support\Str;

class CalendlyCompletionToken
{
    public const TEST_BYPASS_TOKEN = 'dev-calendly-completion-token';

    public function issue(): string
    {
        $ttl = max(1, (int) config('services.calendly.completion_ttl_seconds', 14400));
        $payload = [
            'exp' => now()->addSeconds($ttl)->getTimestamp(),
            'nonce' => Str::random(32),
        ];

        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = $this->base64UrlEncode(hash_hmac('sha256', $encodedPayload, $this->signingSecret(), true));

        return $encodedPayload.'.'.$signature;
    }

    public function verify(?string $token): bool
    {
        if ($token === self::TEST_BYPASS_TOKEN) {
            return $this->environmentIs(['local', 'testing']);
        }

        if (! is_string($token) || ! str_contains($token, '.')) {
            return false;
        }

        [$encodedPayload, $encodedSignature] = explode('.', $token, 2);

        if ($encodedPayload === '' || $encodedSignature === '') {
            return false;
        }

        $expectedSignature = $this->base64UrlEncode(hash_hmac('sha256', $encodedPayload, $this->signingSecret(), true));

        if (! hash_equals($expectedSignature, $encodedSignature)) {
            return false;
        }

        try {
            $payload = json_decode($this->base64UrlDecode($encodedPayload), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return false;
        }

        $exp = $payload['exp'] ?? null;

        return is_int($exp) && $exp >= now()->getTimestamp();
    }

    private function signingSecret(): string
    {
        $configured = config('services.calendly.completion_secret');

        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        return hash('sha256', 'calendly-completion|'.(string) config('app.key'));
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $padding = strlen($value) % 4;
        if ($padding > 0) {
            $value .= str_repeat('=', 4 - $padding);
        }

        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        return $decoded === false ? '' : $decoded;
    }

    /**
     * @param  string|array<int, string>  $environments
     */
    private function environmentIs(string|array $environments): bool
    {
        $current = (string) config('app.env', app()->environment());
        $names = is_array($environments) ? $environments : [$environments];

        return in_array($current, $names, true);
    }
}