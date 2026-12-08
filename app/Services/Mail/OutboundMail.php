<?php

namespace App\Services\Mail;

use App\Jobs\Mail\SendOutboundMailJob;
use App\Mail\BookDemoRequestNotification;
use App\Mail\ContactLeadNotification;
use App\Mail\NewsletterSubscriptionNotification;
use App\Mail\NewsletterWelcomeMail;
use App\Mail\SignInRequestNotification;
use App\Mail\TestSmtpMail;
use Illuminate\Contracts\Mail\Mailable as MailableContract;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OutboundMail
{
    public function __construct(
        protected DynamicSmtpManager $smtp,
        protected EmailLogContext $context,
        protected EmailLogWriter $logs,
    ) {}

    public function send(string|array $to, MailableContract $mailable): void
    {
        $this->smtp->applyToRuntime();
        $this->context->prepare($mailable::class, $this->resendContext($mailable));

        try {
            Mail::to($to)->send($mailable);
        } catch (Throwable $e) {
            $this->logs->recordFailure($e);
            throw $e;
        }
    }

    public function queue(string|array $to, MailableContract $mailable): void
    {
        SendOutboundMailJob::dispatch($to, $mailable);
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function resendContext(MailableContract $mailable): ?array
    {
        if ($mailable instanceof TestSmtpMail) {
            return [
                'type' => 'test',
                'subject' => $mailable->subjectLine,
                'message' => $mailable->bodyMessage,
            ];
        }

        if ($mailable instanceof ContactLeadNotification && $mailable->lead->id) {
            return [
                'type' => 'mailable',
                'model' => $mailable->lead::class,
                'id' => $mailable->lead->id,
            ];
        }

        if ($mailable instanceof SignInRequestNotification && $mailable->signInRequest->id) {
            return [
                'type' => 'mailable',
                'model' => $mailable->signInRequest::class,
                'id' => $mailable->signInRequest->id,
                'api_outcome' => $mailable->apiOutcome,
            ];
        }

        if ($mailable instanceof BookDemoRequestNotification && $mailable->bookDemoRequest->id) {
            return [
                'type' => 'mailable',
                'model' => $mailable->bookDemoRequest::class,
                'id' => $mailable->bookDemoRequest->id,
            ];
        }

        if ($mailable instanceof NewsletterSubscriptionNotification && $mailable->subscriber->id) {
            return [
                'type' => 'mailable',
                'model' => $mailable->subscriber::class,
                'id' => $mailable->subscriber->id,
                'audience' => 'admin',
            ];
        }

        if ($mailable instanceof NewsletterWelcomeMail && $mailable->subscriber->id) {
            return [
                'type' => 'mailable',
                'model' => $mailable->subscriber::class,
                'id' => $mailable->subscriber->id,
                'audience' => 'subscriber',
            ];
        }

        if ($mailable instanceof Mailable) {
            return ['type' => 'mailable'];
        }

        return null;
    }
}
