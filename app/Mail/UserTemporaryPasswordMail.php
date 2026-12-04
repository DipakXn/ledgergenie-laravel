<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class UserTemporaryPasswordMail extends Mailable
{
    public function __construct(
        public readonly User $user,
        public readonly string $temporaryPassword,
        public readonly string $loginUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your LedgerGenie dashboard password was reset',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user-temporary-password',
        );
    }

    /**
     * @return array<int, mixed>
     */
    public function attachments(): array
    {
        return [];
    }
}