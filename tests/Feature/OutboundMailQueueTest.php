<?php

namespace Tests\Feature;

use App\Jobs\Mail\SendOutboundMailJob;
use App\Mail\ContactLeadNotification;
use App\Models\ContactLead;
use App\Services\Mail\OutboundMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OutboundMailQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_outbound_mail_queue_dispatches_job(): void
    {
        Queue::fake();

        $lead = ContactLead::query()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Hello',
            'source_page' => 'contact',
        ]);

        app(OutboundMail::class)->queue(
            'admin@example.com',
            new ContactLeadNotification($lead)
        );

        Queue::assertPushed(SendOutboundMailJob::class, function (SendOutboundMailJob $job): bool {
            return $job->to === 'admin@example.com'
                && $job->mailable instanceof ContactLeadNotification;
        });
    }

    public function test_contact_form_dispatches_mail_job(): void
    {
        Queue::fake();

        $response = $this->post('/contact-us/', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'company' => 'Analytical Engines',
            'message' => 'Hello from the form.',
            'consent' => '1',
            'g-recaptcha-response' => 'dev-bypassed-token',
        ]);

        $response->assertRedirect();

        Queue::assertPushed(SendOutboundMailJob::class);
    }
}