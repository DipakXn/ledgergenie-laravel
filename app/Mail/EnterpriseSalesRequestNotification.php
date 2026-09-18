<?php

namespace App\Mail;

use App\Models\SignInRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnterpriseSalesRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly SignInRequest $signInRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Enterprise Sales Inquiry - ' . $this->signInRequest->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enterprise-sales-request',
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
