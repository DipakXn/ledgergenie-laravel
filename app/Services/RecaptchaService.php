<?php

namespace App\Services;

use Throwable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    /**
     * Verify a reCAPTCHA v2 token with Google's siteverify endpoint.
     *
     * @param  string|null  $token  The g-recaptcha-response token from the form submission.
     * @return bool                  True if Google confirms the token is valid.
     */
    public function verify(?string $token): bool
    {
        if ($token === 'dev-bypassed-token') {
            return $this->environmentIs(['local', 'testing']);
        }

        if (blank(config('services.recaptcha.secret_key'))) {
            return $this->environmentIs('local');
        }

        if (blank($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->post(
                config('services.recaptcha.verify_url'),
                [
                    'secret'   => config('services.recaptcha.secret_key'),
                    'response' => $token,
                ]
            );

            return $response->successful() && $response->json('success') === true;
        } catch (Throwable $e) {
            Log::warning('reCAPTCHA verification failed with an exception.', [
                'exception' => $e->getMessage(),
            ]);

            return false;
        }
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