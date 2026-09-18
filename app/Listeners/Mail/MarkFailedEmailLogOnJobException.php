<?php

namespace App\Listeners\Mail;

use App\Services\Mail\EmailLogWriter;
use Illuminate\Queue\Events\JobExceptionOccurred;

class MarkFailedEmailLogOnJobException
{
    public function __construct(
        protected EmailLogWriter $writer,
    ) {}

    public function handle(JobExceptionOccurred $event): void
    {
        $this->writer->recordFailure($event->exception);
    }
}
