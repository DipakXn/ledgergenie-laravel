<?php

namespace App\Services\Mail;

class EmailLogContext
{
    public const HEADER = 'X-LedgerGenie-Email-Log-Id';

    public ?int $id = null;

    public ?string $mailable = null;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $resendContext = null;

    /**
     * @param  array<string, mixed>|null  $resendContext
     */
    public function prepare(?string $mailable, ?array $resendContext = null): void
    {
        $this->mailable = $mailable;
        $this->resendContext = $resendContext;
        $this->id = null;
    }

    public function remember(int $id): void
    {
        $this->id = $id;
    }

    public function flush(): void
    {
        $this->id = null;
        $this->mailable = null;
        $this->resendContext = null;
    }
}
