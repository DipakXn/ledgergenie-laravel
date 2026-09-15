<?php

namespace App\Listeners\Mail;

use App\Services\Mail\DynamicSmtpManager;
use App\Services\Mail\EmailLogContext;

class ApplyDynamicSmtpOnQueue
{
    public function __construct(
        protected DynamicSmtpManager $smtp,
        protected EmailLogContext $context,
    ) {}

    public function handle(): void
    {
        $this->context->flush();
        $this->smtp->applyToRuntime();
    }
}
