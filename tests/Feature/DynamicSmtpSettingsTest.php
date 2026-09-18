<?php

namespace Tests\Feature;

use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use App\Mail\ContactLeadNotification;
use App\Mail\TestSmtpMail;
use App\Models\ContactLead;
use App\Models\EmailLog;
use App\Models\SmtpSetting;
use App\Services\Mail\DynamicSmtpManager;
use App\Services\Mail\OutboundMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;
use Tests\TestCase;

class DynamicSmtpSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_disabled_smtp_keeps_env_mail_configuration(): void
    {
        config([
            'mail.default' => 'array',
            'mail.from.address' => 'env-from@example.com',
            'mail.from.name' => 'Env Sender',
        ]);

        SmtpSetting::query()->create([
            'enabled' => false,
            'host' => 'mx4.ibnhost.net',
            'port' => 2525,
            'encryption' => SmtpEncryption::None,
            'authentication' => SmtpAuthentication::CramMd5,
            'from_email' => 'dynamic@example.com',
            'from_name' => 'Dynamic Sender',
        ]);

        app(DynamicSmtpManager::class)->applyToRuntime();

        $this->assertSame('array', config('mail.default'));
        $this->assertSame('env-from@example.com', config('mail.from.address'));
        $this->assertSame('Env Sender', config('mail.from.name'));
        $this->assertNull(config('mail.mailers.dynamic_smtp'));
    }

    public function test_enabled_smtp_overrides_from_address_and_name(): void
    {
        config([
            'mail.from.address' => 'env-from@example.com',
            'mail.from.name' => 'Env Sender',
        ]);

        $this->enableSmtp([
            'from_email' => 'smtp-from@example.com',
            'from_name' => 'Dynamic SMTP',
        ]);

        app(DynamicSmtpManager::class)->applyToRuntime();

        $this->assertSame('smtp-from@example.com', config('mail.from.address'));
        $this->assertSame('Dynamic SMTP', config('mail.from.name'));
        $this->assertSame('smtp.gmail.com', config('mail.mailers.dynamic_smtp.host'));
        $this->assertSame(587, config('mail.mailers.dynamic_smtp.port'));
        $this->assertSame('tls', config('mail.mailers.dynamic_smtp.encryption'));
        $this->assertSame('array', config('mail.default'));
    }

    public function test_enabled_smtp_from_address_is_used_on_send(): void
    {
        $this->enableSmtp([
            'from_email' => 'smtp-from@example.com',
            'from_name' => 'Dynamic SMTP',
        ]);

        app(OutboundMail::class)->send('admin@example.com', new TestSmtpMail('From check', 'Body'));

        $log = EmailLog::query()->sole();
        $this->assertStringContainsString('smtp-from@example.com', (string) $log->sender);
        $this->assertStringContainsString('Dynamic SMTP', (string) $log->sender);
    }

    public function test_disabled_smtp_uses_env_from_on_send(): void
    {
        config([
            'mail.from.address' => 'env-from@example.com',
            'mail.from.name' => 'Env Sender',
        ]);

        Mail::forgetMailers();

        app(OutboundMail::class)->send('admin@example.com', new TestSmtpMail('Env from', 'Body'));

        $log = EmailLog::query()->sole();
        $this->assertStringContainsString('env-from@example.com', (string) $log->sender);
    }

    public function test_password_is_encrypted_and_never_exposed_after_save(): void
    {
        $settings = $this->enableSmtp(['password' => 'SuperSecretSMTP']);

        $this->assertNotSame('SuperSecretSMTP', $settings->getRawOriginal('password'));
        $this->assertSame('SuperSecretSMTP', $settings->password);
        $this->assertArrayNotHasKey('password', $settings->toArray());
        $this->assertArrayNotHasKey('password', $settings->toSafeArray());
        $this->assertTrue($settings->toSafeArray()['password_is_set']);
    }

    public function test_changing_smtp_settings_rebuilds_the_mailer_transport(): void
    {
        $settings = $this->enableSmtp([
            'host' => 'smtp-a.example.test',
            'port' => 587,
        ]);

        $manager = app(DynamicSmtpManager::class);
        $manager->applyToRuntime();

        $first = Mail::mailer('dynamic_smtp')->getSymfonyTransport();
        $firstStream = $first->getStream();
        $this->assertInstanceOf(SocketStream::class, $firstStream);
        $this->assertSame('smtp-a.example.test', $firstStream->getHost());

        $settings->update([
            'host' => 'mx4.ibnhost.net',
            'port' => 2525,
            'encryption' => SmtpEncryption::None,
        ]);

        $manager->applyToRuntime();

        $second = Mail::mailer('dynamic_smtp')->getSymfonyTransport();
        $secondStream = $second->getStream();
        $this->assertInstanceOf(SocketStream::class, $secondStream);
        $this->assertSame('mx4.ibnhost.net', $secondStream->getHost());
        $this->assertSame(2525, $secondStream->getPort());
        $this->assertFalse($second->isAutoTls());
    }

    public function test_mailables_are_not_queued_when_sent(): void
    {
        Queue::fake();

        $lead = ContactLead::query()->create([
            'name' => 'Pat Customer',
            'email' => 'customer@example.com',
            'message' => 'Please call me about bookkeeping.',
            'source_page' => 'contact',
        ]);

        app(OutboundMail::class)->send('admin@example.com', new ContactLeadNotification($lead));

        Queue::assertNothingPushed();
        $this->assertFalse(is_subclass_of(ContactLeadNotification::class, ShouldQueue::class));
        $this->assertFalse(is_subclass_of(TestSmtpMail::class, ShouldQueue::class));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function enableSmtp(array $overrides = []): SmtpSetting
    {
        return SmtpSetting::query()->create(array_merge([
            'enabled' => true,
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls,
            'authentication' => SmtpAuthentication::Login,
            'username' => 'user@gmail.com',
            'password' => 'app-password',
            'from_email' => 'smtp-from@example.com',
            'from_name' => 'Dynamic SMTP',
        ], $overrides));
    }
}
