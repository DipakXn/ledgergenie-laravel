<?php

namespace App\Rules;

use App\Services\LedgerGenie\LedgerGenieApiService;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidLedgerGeniePlanCode implements ValidationRule, DataAwareRule
{
    /**
     * @var array<string, mixed>
     */
    protected array $data = [];

    public function __construct(
        protected LedgerGenieApiService $api,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $userType = is_string($this->data['user_type'] ?? null)
            ? $this->data['user_type']
            : '';

        if ($userType === '') {
            $fail('Please select a user type before choosing a plan.');

            return;
        }

        if (! $this->api->planCodeIsValid($userType, $value)) {
            $fail('The selected plan is not available for the chosen user type.');
        }
    }
}
