<?php

namespace Tests\Support;

use App\Mail\TestSmtpMail;
use App\Services\Mail\OutboundMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTestSmtpJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $recipient,
        public string $subject,
    ) {}

    public function handle(OutboundMail $outboundMail): void
    {
        $outboundMail->send(
            $this->recipient,
            new TestSmtpMail($this->subject, 'Queued SMTP test')
        );
    }
}
