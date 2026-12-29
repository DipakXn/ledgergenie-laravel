<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QueueBusyAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $connectionName,
        public readonly string $queueName,
        public readonly int $size,
        public readonly int $threshold,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'LedgerGenie queue busy: '.$this->queueName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.queue-busy-alert',
        );
    }
}