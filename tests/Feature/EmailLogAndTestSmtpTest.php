<?php

namespace Tests\Feature;

use App\Enums\EmailLogStatus;
use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use App\Mail\TestSmtpMail;
use App\Models\EmailLog;
use App\Models\SmtpSetting;
use App\Models\User;
use App\Services\Mail\EmailResender;
use App\Services\Mail\MailErrorSanitizer;
use App\Services\Mail\OutboundMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\RawMessage;
use Tests\TestCase;

class EmailLogAndTestSmtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_send_creates_exactly_one_log(): void
    {
        app(OutboundMail::class)->send('admin@example.com', new TestSmtpMail('One log', 'Body'));

        $this->assertSame(1, EmailLog::query()->count());
        $log = EmailLog::query()->first();
        $this->assertSame(EmailLogStatus::Sent, $log->status);
        $this->assertSame('One log', $log->subject);
        $this->assertStringContainsString('admin@example.com', (string) $log->recipient);
        $this->assertNotEmpty($log->body);
        $this->assertStringNotContainsString('password', strtolower((string) $log->connection_summary));
        $this->assertNull($log->error_message);
    }

    public function test_failed_send_creates_exactly_one_failed_log_without_credentials(): void
    {
        SmtpSetting::query()->create([
            'enabled' => false,
            'password' => 'SuperSecretSMTP',
        ]);

        Mail::extend('failing_smtp', fn () => new class implements TransportInterface
        {
            public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
            {
                throw new TransportException('SMTP auth failed password=SuperSecretSMTP user=smtp-user');
            }

            public function __toString(): string
            {
                return 'failing_smtp';
            }
        });

        config([
            'mail.default' => 'failing_smtp',
            'mail.mailers.failing_smtp' => ['transport' => 'failing_smtp'],
        ]);
        Mail::forgetMailers();

        try {
            app(OutboundMail::class)->send('admin@example.com', new TestSmtpMail('Failing send', 'Body'));
            $this->fail('Expected the failing transport to throw.');
        } catch (TransportException) {
            // expected
        }

        $this->assertSame(1, EmailLog::query()->count());
        $log = EmailLog::query()->first();
        $this->assertSame(EmailLogStatus::Failed, $log->status);
        $this->assertNotEmpty($log->error_message);
        $this->assertStringNotContainsString('SuperSecretSMTP', (string) $log->error_message);
        $this->assertStringNotContainsString('SuperSecretSMTP', json_encode($log->toArray()));
    }

    public function test_resend_creates_exactly_one_new_log(): void
    {
        app(OutboundMail::class)->send('admin@example.com', new TestSmtpMail('Original', 'Please resend me'));

        $original = EmailLog::query()->sole();
        $this->assertTrue($original->canResend());

        app(EmailResender::class)->resend($original);

        $this->assertSame(2, EmailLog::query()->count());
        $this->assertSame(1, EmailLog::query()->whereKey($original->id)->count());
        $resent = EmailLog::query()->whereKeyNot($original->id)->sole();
        $this->assertSame(EmailLogStatus::Sent, $resent->status);
        $this->assertSame('Original', $resent->subject);
    }

    public function test_error_sanitizer_never_exposes_smtp_password(): void
    {
        $settings = SmtpSetting::query()->create([
            'enabled' => true,
            'host' => 'smtp.example.test',
            'password' => 'SuperSecretSMTP',
        ]);

        $sanitized = app(MailErrorSanitizer::class)->sanitize(
            'smtp://user:SuperSecretSMTP@smtp.example.test:587 failed password=SuperSecretSMTP',
            $settings
        );

        $this->assertStringNotContainsString('SuperSecretSMTP', $sanitized);
        $this->assertStringContainsString('***', $sanitized);
    }

    public function test_test_smtp_page_sends_immediately_and_logs_once(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(\App\Filament\Clusters\SmtpSettings\Pages\TestSmtp::class)
            ->fillForm([
                'recipient' => 'tester@example.com',
                'subject' => 'Livewire SMTP test',
                'message' => 'Sent from the Test SMTP page.',
            ])
            ->call('sendTest')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertSame(1, EmailLog::query()->count());
        $log = EmailLog::query()->first();
        $this->assertSame('Livewire SMTP test', $log->subject);
        $this->assertSame(EmailLogStatus::Sent, $log->status);
        $this->assertStringContainsString('tester@example.com', (string) $log->recipient);
    }

    public function test_test_smtp_is_rate_limited(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        RateLimiter::hit('smtp-test:'.$user->id, 60);
        RateLimiter::hit('smtp-test:'.$user->id, 60);
        RateLimiter::hit('smtp-test:'.$user->id, 60);
        RateLimiter::hit('smtp-test:'.$user->id, 60);
        RateLimiter::hit('smtp-test:'.$user->id, 60);

        Livewire::actingAs($user)
            ->test(\App\Filament\Clusters\SmtpSettings\Pages\TestSmtp::class)
            ->fillForm([
                'recipient' => 'tester@example.com',
                'subject' => 'Rate limited',
                'message' => 'Should not send.',
            ])
            ->call('sendTest');

        $this->assertSame(0, EmailLog::query()->count());
    }

    public function test_enabled_dynamic_smtp_is_recorded_on_the_email_log(): void
    {
        SmtpSetting::query()->create([
            'enabled' => true,
            'host' => 'mx4.ibnhost.net',
            'port' => 2525,
            'encryption' => SmtpEncryption::None,
            'authentication' => SmtpAuthentication::CramMd5,
            'username' => 'ibntech@mx4.ibnhost.net',
            'password' => 'secret',
            'from_email' => 'noreply@example.com',
            'from_name' => 'LedgerGenie',
        ]);

        app(OutboundMail::class)->send('admin@example.com', new TestSmtpMail('Custom SMTP', 'Body'));

        $log = EmailLog::query()->sole();
        $this->assertSame('mx4.ibnhost.net', $log->smtp_host);
        $this->assertSame(2525, $log->smtp_port);
        $this->assertSame('none', $log->encryption);
        $this->assertStringContainsString('mx4.ibnhost.net:2525', (string) $log->connection_summary);
        $this->assertStringNotContainsString('secret', json_encode($log->getAttributes()));
    }
}
