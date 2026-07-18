<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;

class ValidE164Phone implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  Closure  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (blank($value)) {
            return;
        }

        // E.164 numbers must start with '+'
        if (!is_string($value) || !str_starts_with($value, '+')) {
            $fail('The phone number must be in a valid international format starting with + (e.g., +14155552671).');
            return;
        }

        try {
            $phoneUtil = PhoneNumberUtil::getInstance();
            $phoneNumberProto = $phoneUtil->parse($value, null);

            if (!$phoneUtil->isValidNumber($phoneNumberProto)) {
                $fail('The phone number is invalid.');
            }
        } catch (NumberParseException $e) {
            $fail('The phone number is not a valid international phone number.');
        }
    }
}
