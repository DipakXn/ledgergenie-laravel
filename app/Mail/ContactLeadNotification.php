<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Attachment;
use App\Models\ContactLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactLeadNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public readonly ContactLead $lead) {}

    /**
     * Get the message envelope.
     * Subject is descriptive so it is easy to filter in the inbox.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[LedgerGenie] New Contact Form Submission - ' . $this->lead->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-lead',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}