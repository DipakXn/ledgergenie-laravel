<?php

namespace App\Services\Calendly;

use App\Models\WebsiteSetting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class CalendlySettings
{
    public function meetingUrl(): ?string
    {
        $url = $this->storedValue('calendly_meeting_url');

        if (! is_string($url)) {
            return null;
        }

        $url = trim($url);

        if ($url === '' || ! preg_match('#\Ahttps://calendly\.com/[A-Za-z0-9][A-Za-z0-9_./-]{0,200}\z#', $url)) {
            return null;
        }

        $parts = parse_url($url);
        if (! is_array($parts) || ! isset($parts['host'], $parts['path'])) {
            return null;
        }

        return 'https://'.strtolower((string) $parts['host']).rtrim((string) $parts['path'], '/');
    }

    public function apiToken(): ?string
    {
        $stored = $this->storedValue('calendly_api_token');

        if (! is_string($stored) || $stored === '') {
            return null;
        }

        try {
            $token = Crypt::decryptString($stored);
        } catch (DecryptException) {
            return null;
        }

        $token = trim($token);

        return $token === '' ? null : $token;
    }

    public function hasApiToken(): bool
    {
        return $this->apiToken() !== null;
    }

    public function storeMeetingUrl(?string $url): void
    {
        $url = trim((string) $url);
        WebsiteSetting::set('calendly_meeting_url', $url === '' ? null : $url, 'calendly');
    }

    public function storeApiToken(?string $token): void
    {
        $token = trim((string) $token);

        if ($token === '') {
            return;
        }

        WebsiteSetting::set('calendly_api_token', Crypt::encryptString($token), 'calendly');
    }

    private function storedValue(string $key): ?string
    {
        if (! Schema::hasTable('website_settings')) {
            return null;
        }

        $value = WebsiteSetting::query()->where('key', $key)->value('value');

        return is_string($value) && $value !== '' ? $value : null;
    }
}
