<?php

namespace Tests\Feature;

use App\Enums\EmailLogStatus;
use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use App\Models\EmailLog;
use App\Models\SmtpSetting;
use App\Services\Mail\DynamicSmtpManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CaptureRuntimeMailConfigJob;
use Tests\Support\SendTestSmtpJob;
use Tests\TestCase;

class QueuedDynamicSmtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_queued_jobs_receive_the_current_dynamic_smtp_configuration(): void
    {
        CaptureRuntimeMailConfigJob::$captured = null;

        SmtpSetting::query()->create([
            'enabled' => true,
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls,
            'authentication' => SmtpAuthentication::Login,
            'username' => 'user@gmail.com',
            'password' => 'app-password',
            'from_email' => 'queue-from@example.com',
            'from_name' => 'Queue SMTP',
        ]);

        CaptureRuntimeMailConfigJob::dispatchSync();

        $this->assertNotNull(CaptureRuntimeMailConfigJob::$captured);
        $this->assertSame('queue-from@example.com', CaptureRuntimeMailConfigJob::$captured['from_address']);
        $this->assertSame('Queue SMTP', CaptureRuntimeMailConfigJob::$captured['from_name']);
        $this->assertSame('smtp.gmail.com', CaptureRuntimeMailConfigJob::$captured['dynamic_host']);
        $this->assertSame(587, CaptureRuntimeMailConfigJob::$captured['dynamic_port']);
        $this->assertSame('tls', CaptureRuntimeMailConfigJob::$captured['dynamic_encryption']);
    }

    public function test_changing_smtp_settings_affects_subsequently_processed_jobs(): void
    {
        $settings = SmtpSetting::query()->create([
            'enabled' => true,
            'host' => 'smtp-a.example.test',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls,
            'authentication' => SmtpAuthentication::Login,
            'from_email' => 'first@example.com',
            'from_name' => 'First',
        ]);

        CaptureRuntimeMailConfigJob::$captured = null;
        CaptureRuntimeMailConfigJob::dispatchSync();
        $this->assertSame('smtp-a.example.test', CaptureRuntimeMailConfigJob::$captured['dynamic_host']);
        $this->assertSame('first@example.com', CaptureRuntimeMailConfigJob::$captured['from_address']);

        $settings->update([
            'host' => 'mx4.ibnhost.net',
            'port' => 2525,
            'encryption' => SmtpEncryption::None,
            'authentication' => SmtpAuthentication::CramMd5,
            'from_email' => 'second@example.com',
            'from_name' => 'Second',
        ]);

        app(DynamicSmtpManager::class)->purgeMailers();

        CaptureRuntimeMailConfigJob::$captured = null;
        CaptureRuntimeMailConfigJob::dispatchSync();

        $this->assertSame('mx4.ibnhost.net', CaptureRuntimeMailConfigJob::$captured['dynamic_host']);
        $this->assertSame(2525, CaptureRuntimeMailConfigJob::$captured['dynamic_port']);
        $this->assertSame('none', CaptureRuntimeMailConfigJob::$captured['dynamic_encryption']);
        $this->assertSame('second@example.com', CaptureRuntimeMailConfigJob::$captured['from_address']);
    }

    public function test_queued_job_sends_with_one_log_and_no_double_queue(): void
    {
        SmtpSetting::query()->create([
            'enabled' => true,
            'host' => 'smtp.example.test',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls,
            'authentication' => SmtpAuthentication::Login,
            'from_email' => 'queue-from@example.com',
            'from_name' => 'Queue SMTP',
        ]);

        SendTestSmtpJob::dispatchSync('admin@example.com', 'Queued send');

        $this->assertSame(1, EmailLog::query()->count());
        $log = EmailLog::query()->first();
        $this->assertSame(EmailLogStatus::Sent, $log->status);
        $this->assertSame('Queued send', $log->subject);
        $this->assertStringContainsString('queue-from@example.com', (string) $log->sender);
    }
}
