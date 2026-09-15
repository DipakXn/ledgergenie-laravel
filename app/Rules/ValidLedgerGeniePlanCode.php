<?php

namespace App\Rules;

use App\Services\LedgerGenie\LedgerGenieApiService;
use Closure;
use Illuminate\Contracts\Validation\DataAware;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidLedgerGeniePlanCode implements DataAware, ValidationRule
{
    protected array $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $userType = (string) ($this->data['user_type'] ?? '');

        if ($userType === '') {
            return;
        }

        $service = app(LedgerGenieApiService::class);

        if (! $service->planCodeIsValid($userType, (string) $value)) {
            $fail('The selected plan is not available. Please choose another plan.');
        }
    }
}
