<?php

namespace App\Services\Mail;

use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class DynamicSmtpManager
{
    public function __construct(
        protected DynamicSmtpTransportFactory $transportFactory,
    ) {}

    public function current(): SmtpSetting
    {
        return SmtpSetting::current();
    }

    public function isEnabled(): bool
    {
        if (! $this->tableReady()) {
            return false;
        }

        return (bool) $this->current()->enabled;
    }

    public function applyToRuntime(): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        $settings = $this->current();
        $mailerConfig = $this->transportFactory->settingsToConfig($settings);

        config([
            'mail.mailers.dynamic_smtp' => $mailerConfig,
            'mail.from.address' => $settings->from_email ?: config('mail.from.address'),
            'mail.from.name' => $settings->from_name ?: config('mail.from.name'),
        ]);

        if ($this->shouldOverrideDefaultMailer()) {
            config(['mail.default' => 'dynamic_smtp']);
        }

        $this->purgeMailers();
    }

    public function purgeMailers(): void
    {
        Mail::purge();
        Mail::purge('dynamic_smtp');
        Mail::purge('smtp');
        Mail::forgetMailers();
    }

    /**
     * Keep PHPUnit's array/log mailer so automated tests never open a real SMTP socket.
     */
    public function shouldOverrideDefaultMailer(): bool
    {
        if (! app()->environment('testing')) {
            return true;
        }

        return ! in_array(config('mail.default'), ['array', 'log'], true);
    }

    /**
     * @return array<string, mixed>
     */
    public function connectionSummary(?SmtpSetting $settings = null): array
    {
        if ($this->isEnabled()) {
            $settings ??= $this->current();

            return [
                'mailer' => $this->shouldOverrideDefaultMailer() ? 'dynamic_smtp' : config('mail.default'),
                'host' => $settings->host,
                'port' => $settings->port,
                'encryption' => $settings->encryption?->value,
                'summary' => sprintf(
                    'dynamic smtp://%s:%s (%s)',
                    $settings->host ?: 'unknown',
                    $settings->port ?: '0',
                    $settings->encryption?->label() ?? 'unknown'
                ),
            ];
        }

        $mailer = (string) config('mail.default');
        $host = config("mail.mailers.{$mailer}.host") ?? config('mail.mailers.smtp.host');
        $port = config("mail.mailers.{$mailer}.port") ?? config('mail.mailers.smtp.port');
        $scheme = config("mail.mailers.{$mailer}.scheme") ?? config('mail.mailers.smtp.scheme');

        return [
            'mailer' => $mailer,
            'host' => $host,
            'port' => $port,
            'encryption' => $scheme ?: 'env',
            'summary' => sprintf('env %s://%s:%s', $mailer, $host ?: 'n/a', $port ?: 'n/a'),
        ];
    }

    public function tableReady(): bool
    {
        try {
            return Schema::hasTable('smtp_settings');
        } catch (Throwable) {
            return false;
        }
    }
}
