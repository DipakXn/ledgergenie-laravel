<?php

namespace App\Rules;

use App\Services\RecaptchaService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Recaptcha implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * This rule can be applied to any Form Request by adding:
     *   'g-recaptcha-response' => ['required', new \App\Rules\Recaptcha],
     *
     * @param  string   $attribute
     * @param  mixed    $value
     * @param  Closure  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $service = app(RecaptchaService::class);

        if (! $service->verify($value)) {
            $fail('Please complete the reCAPTCHA verification to continue.');
        }
    }
}