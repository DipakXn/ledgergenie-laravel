<?php

namespace App\Listeners\Mail;

use App\Services\Mail\EmailLogWriter;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;

class RecordOutgoingEmail
{
    public function __construct(
        protected EmailLogWriter $writer,
    ) {}

    public function handleSending(MessageSending $event): void
    {
        $this->writer->recordSending($event);
    }

    public function handleSent(MessageSent $event): void
    {
        $this->writer->recordSent($event);
    }
}
