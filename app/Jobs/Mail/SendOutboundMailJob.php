<?php

namespace App\Jobs\Mail;

use App\Services\Mail\OutboundMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable as MailableContract;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendOutboundMailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * @param  string|array<int, string>  $to
     */
    public function __construct(
        public string|array $to,
        public MailableContract $mailable,
    ) {}

    public function handle(OutboundMail $outboundMail): void
    {
        $outboundMail->send($this->to, $this->mailable);
    }
}