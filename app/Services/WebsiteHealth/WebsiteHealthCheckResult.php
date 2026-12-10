<?php

namespace App\Services\WebsiteHealth;

use App\Enums\WebsiteHealthStatus;

final class WebsiteHealthCheckResult
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly WebsiteHealthStatus $status,
        public readonly string $message,
        public readonly ?int $responseTimeMs = null,
        public readonly ?string $linkPage = null,
        public readonly ?string $linkLabel = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'key' => $this->key,
            'label' => $this->label,
            'status' => $this->status->value,
            'message' => $this->message,
            'response_time_ms' => $this->responseTimeMs,
            'link_page' => $this->linkPage,
            'link_label' => $this->linkLabel,
        ], fn ($value) => $value !== null);
    }
}