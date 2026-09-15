<?php

namespace Tests\Feature;

use App\Enums\NotificationKey;
use App\Mail\ContactLeadNotification;
use App\Mail\TestSmtpMail;
use App\Models\ContactLead;
use App\Models\EmailLog;
use App\Models\NotificationRecipientSetting;
use App\Services\Mail\NotificationRecipientResolver;
use App\Services\Mail\OutboundMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationRecipientTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_override_wins_over_default_and_env(): void
    {
        config([
            'mail.admin_address' => 'env-admin@example.com',
            'mail.from.address' => 'from@example.com',
        ]);

        NotificationRecipientSetting::query()->create([
            'notification_key' => NotificationKey::Default,
            'email' => 'default-admin@example.com',
        ]);
        NotificationRecipientSetting::query()->create([
            'notification_key' => NotificationKey::Contact,
            'email' => 'contact-admin@example.com',
        ]);

        $resolver = app(NotificationRecipientResolver::class);

        $this->assertSame('contact-admin@example.com', $resolver->admin(NotificationKey::Contact));
        $this->assertSame('default-admin@example.com', $resolver->admin(NotificationKey::SignIn));
        $this->assertSame('default-admin@example.com', $resolver->admin(NotificationKey::BookDemo));
    }

    public function test_default_recipient_wins_over_env_fallback(): void
    {
        config(['mail.admin_address' => 'env-admin@example.com']);

        NotificationRecipientSetting::query()->create([
            'notification_key' => NotificationKey::Default,
            'email' => 'default-admin@example.com',
        ]);

        $this->assertSame(
            'default-admin@example.com',
            app(NotificationRecipientResolver::class)->admin(NotificationKey::Contact)
        );
    }

    public function test_env_admin_address_is_used_when_no_overrides_exist(): void
    {
        config([
            'mail.admin_address' => 'env-admin@example.com',
            'mail.from.address' => 'from@example.com',
        ]);

        $this->assertSame(
            'env-admin@example.com',
            app(NotificationRecipientResolver::class)->admin(NotificationKey::Contact)
        );
    }

    public function test_from_address_is_used_when_admin_address_is_empty(): void
    {
        config([
            'mail.admin_address' => null,
            'mail.from.address' => 'from@example.com',
        ]);

        $this->assertSame(
            'from@example.com',
            app(NotificationRecipientResolver::class)->admin(NotificationKey::SignIn)
        );
    }

    public function test_customer_email_stays_separate_from_admin_recipient(): void
    {
        config(['mail.admin_address' => 'admin@example.com']);

        $resolver = app(NotificationRecipientResolver::class);
        $lead = ContactLead::query()->create([
            'name' => 'Pat Customer',
            'email' => 'customer@example.com',
            'message' => 'Please call me about bookkeeping.',
            'source_page' => 'contact',
        ]);

        $this->assertSame('admin@example.com', $resolver->admin(NotificationKey::Contact));
        $this->assertSame('customer@example.com', $resolver->customer($lead->email));
        $this->assertNotSame($resolver->admin(NotificationKey::Contact), $resolver->customer($lead->email));

        app(OutboundMail::class)->send(
            $resolver->admin(NotificationKey::Contact),
            new ContactLeadNotification($lead)
        );

        $log = EmailLog::query()->sole();
        $this->assertStringContainsString('admin@example.com', (string) $log->recipient);
        $this->assertStringNotContainsString('customer@example.com', (string) $log->recipient);
    }

    public function test_test_smtp_uses_the_typed_recipient_not_admin_resolver(): void
    {
        config(['mail.admin_address' => 'admin@example.com']);

        app(OutboundMail::class)->send(
            'tester@example.com',
            new TestSmtpMail('Recipient check', 'Hello')
        );

        $log = EmailLog::query()->sole();
        $this->assertStringContainsString('tester@example.com', (string) $log->recipient);
        $this->assertStringNotContainsString('admin@example.com', (string) $log->recipient);
    }
}
