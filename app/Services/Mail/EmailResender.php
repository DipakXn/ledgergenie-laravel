<?php

namespace App\Services\Mail;

use App\Mail\BookDemoRequestNotification;
use App\Mail\ContactLeadNotification;
use App\Mail\SignInRequestNotification;
use App\Mail\TestSmtpMail;
use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\EmailLog;
use App\Models\SignInRequest;
use Illuminate\Mail\Mailable;
use RuntimeException;

class EmailResender
{
    public function __construct(
        protected OutboundMail $outboundMail,
        protected NotificationRecipientResolver $recipients,
    ) {}

    public function resend(EmailLog $log): void
    {
        if (! $log->canResend()) {
            throw new RuntimeException('This email cannot be safely resent.');
        }

        $mailable = $this->makeMailable($log);
        $recipient = $this->recipientFor($log, $mailable);

        $this->outboundMail->send($recipient, $mailable);
    }

    protected function makeMailable(EmailLog $log): Mailable
    {
        $context = $log->resend_context ?? [];

        if (($context['type'] ?? null) === 'test') {
            return new TestSmtpMail(
                (string) ($context['subject'] ?? $log->subject ?? 'SMTP Test'),
                (string) ($context['message'] ?? 'This is a resent SMTP test message.'),
            );
        }

        $modelClass = $context['model'] ?? null;
        $modelId = $context['id'] ?? null;

        if (! is_string($modelClass) || $modelId === null) {
            throw new RuntimeException('This email cannot be safely resent.');
        }

        $record = $modelClass::query()->find($modelId);

        if ($record instanceof ContactLead) {
            return new ContactLeadNotification($record);
        }

        if ($record instanceof SignInRequest) {
            return new SignInRequestNotification($record, $context['api_outcome'] ?? []);
        }

        if ($record instanceof BookDemoRequest) {
            return new BookDemoRequestNotification($record);
        }

        throw new RuntimeException('This email cannot be safely resent.');
    }

    protected function recipientFor(EmailLog $log, Mailable $mailable): string
    {
        if ($mailable instanceof TestSmtpMail) {
            $recipient = $this->firstEmail($log->recipient);

            if ($recipient === null) {
                throw new RuntimeException('This email cannot be safely resent.');
            }

            return $recipient;
        }

        if ($mailable instanceof ContactLeadNotification) {
            return $this->recipients->admin(\App\Enums\NotificationKey::Contact);
        }

        if ($mailable instanceof SignInRequestNotification || $mailable instanceof \App\Mail\EnterpriseSalesRequestNotification) {
            return $this->recipients->admin(\App\Enums\NotificationKey::SignIn);
        }

        if ($mailable instanceof BookDemoRequestNotification) {
            return $this->recipients->admin(\App\Enums\NotificationKey::BookDemo);
        }

        $recipient = $this->firstEmail($log->recipient);

        if ($recipient === null) {
            throw new RuntimeException('This email cannot be safely resent.');
        }

        return $recipient;
    }

    protected function firstEmail(?string $recipient): ?string
    {
        if (! filled($recipient)) {
            return null;
        }

        if (preg_match('/<([^>]+)>/', $recipient, $matches) === 1) {
            return $matches[1];
        }

        return trim(explode(',', $recipient)[0]);
    }
}
