<?php

namespace App\Services\Mail;

use App\Enums\EmailLogStatus;
use App\Models\EmailLog;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Throwable;

class EmailLogWriter
{
    public function __construct(
        protected EmailLogContext $context,
        protected DynamicSmtpManager $smtp,
        protected MailErrorSanitizer $sanitizer,
    ) {}

    public function recordSending(MessageSending $event): void
    {
        if (! $this->tableReady()) {
            return;
        }

        $message = $event->message;

        if ($this->logIdFrom($message) !== null) {
            return;
        }

        $summary = $this->smtp->connectionSummary();

        $payload = [
            'subject' => $message->getSubject(),
            'recipient' => $this->addresses($message->getTo()),
            'sender' => $this->addresses($message->getFrom()),
            'status' => EmailLogStatus::Pending,
            'mailer' => $event->data['mailer'] ?? $summary['mailer'],
            'smtp_host' => $summary['host'],
            'smtp_port' => $summary['port'],
            'encryption' => $summary['encryption'],
            'connection_summary' => $summary['summary'],
            'mailable' => $this->context->mailable,
            'resend_context' => $this->context->resendContext,
        ];

        if (Schema::hasColumn('email_logs', 'body')) {
            $payload['body'] = $this->messageBody($message);
        }

        $log = EmailLog::query()->create($payload);

        $message->getHeaders()->addTextHeader(EmailLogContext::HEADER, (string) $log->id);
        $this->context->remember($log->id);
    }

    public function recordSent(MessageSent $event): void
    {
        if (! $this->tableReady()) {
            return;
        }

        $message = $event->message;
        $id = $this->logIdFrom($message) ?? $this->context->id;

        if ($id === null) {
            return;
        }

        EmailLog::query()->whereKey($id)->update([
            'status' => EmailLogStatus::Sent->value,
            'error_message' => null,
            'sender' => $this->addresses($message->getFrom()) ?: null,
            'recipient' => $this->addresses($message->getTo()) ?: null,
            'subject' => $message->getSubject() ?: null,
        ]);
    }

    public function recordFailure(Throwable $exception): void
    {
        if (! $this->tableReady() || $this->context->id === null) {
            return;
        }

        EmailLog::query()
            ->whereKey($this->context->id)
            ->where('status', EmailLogStatus::Pending->value)
            ->update([
                'status' => EmailLogStatus::Failed->value,
                'error_message' => $this->sanitizer->sanitize($exception, $this->smtp->current()),
            ]);
    }

    protected function messageBody(Email $message): ?string
    {
        $html = $message->getHtmlBody();
        $text = $message->getTextBody();
        $body = filled($html) ? (string) $html : (filled($text) ? (string) $text : null);

        if ($body === null) {
            return null;
        }

        return $this->sanitizer->sanitize($body, $this->smtp->current());
    }

    protected function logIdFrom(Email $message): ?int
    {
        $header = $message->getHeaders()->get(EmailLogContext::HEADER);

        if ($header === null) {
            return null;
        }

        $id = (int) $header->getBodyAsString();

        return $id > 0 ? $id : null;
    }

    /**
     * @param  list<Address>  $addresses
     */
    protected function addresses(array $addresses): ?string
    {
        if ($addresses === []) {
            return null;
        }

        return collect($addresses)
            ->map(function (Address $address) {
                $email = $address->getAddress();
                $name = $address->getName();

                return filled($name) ? "{$name} <{$email}>" : $email;
            })
            ->implode(', ');
    }

    protected function tableReady(): bool
    {
        try {
            return Schema::hasTable('email_logs');
        } catch (Throwable) {
            return false;
        }
    }
}
