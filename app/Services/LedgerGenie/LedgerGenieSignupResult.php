<?php

namespace App\Services\LedgerGenie;

class LedgerGenieSignupResult
{
    public function __construct(
        public readonly bool $successful,
        public readonly int $httpStatus,
        public readonly ?array $data = null,
        public readonly ?string $errorCode = null,
        public readonly ?string $errorMessage = null,
        public readonly ?string $errorField = null,
        public readonly ?string $portalUrl = null,
        public readonly bool $shouldReloadPlans = false,
    ) {}

    public function checkoutUrl(): ?string
    {
        return is_array($this->data) ? ($this->data['checkout_url'] ?? null) : null;
    }

    public function sessionId(): ?string
    {
        return is_array($this->data) ? ($this->data['session_id'] ?? null) : null;
    }

    public function successMessage(): ?string
    {
        if (! is_array($this->data)) {
            return null;
        }

        $message = $this->data['message'] ?? null;

        return is_string($message) && $message !== '' ? $message : null;
    }
}
