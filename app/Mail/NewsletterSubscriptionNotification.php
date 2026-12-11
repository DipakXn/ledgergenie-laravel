<?php

namespace App\Mail;

use App\Enums\NewsletterList;
use App\Modules\Newsletter\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterSubscriptionNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Subscriber $subscriber) {}

    public function envelope(): Envelope
    {
        $list = $this->subscriber->newsletter_list ?? NewsletterList::Blog;

        return new Envelope(
            subject: $list->adminNotificationSubject($this->subscriber->email),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-subscription',
        );
    }
}
