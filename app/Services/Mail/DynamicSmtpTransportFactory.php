<?php

namespace App\Services\Mail;

use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use App\Models\SmtpSetting;
use Symfony\Component\Mailer\Transport\Smtp\Auth\AuthenticatorInterface;
use Symfony\Component\Mailer\Transport\Smtp\Auth\CramMd5Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\LoginAuthenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\PlainAuthenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\XOAuth2Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class DynamicSmtpTransportFactory
{
    public function make(SmtpSetting $settings): EsmtpTransport
    {
        return $this->makeFromArray($this->settingsToConfig($settings));
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public function makeFromArray(array $config): EsmtpTransport
    {
        $encryption = SmtpEncryption::tryFrom((string) ($config['encryption'] ?? SmtpEncryption::Tls->value))
            ?? SmtpEncryption::Tls;
        $authentication = SmtpAuthentication::tryFrom((string) ($config['authentication'] ?? SmtpAuthentication::Auto->value))
            ?? SmtpAuthentication::Auto;

        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (int) ($config['port'] ?? 25);

        $useImplicitTls = $encryption === SmtpEncryption::Ssl;
        $transport = new EsmtpTransport($host, $port, $useImplicitTls);

        if ($encryption === SmtpEncryption::None) {
            $transport->setAutoTls(false);
            $transport->setRequireTls(false);
        } elseif ($encryption === SmtpEncryption::Tls) {
            $transport->setAutoTls(true);
            $transport->setRequireTls(true);
        } else {
            $transport->setAutoTls(false);
            $transport->setRequireTls(false);
        }

        $authenticators = $this->authenticatorsFor($authentication);
        if ($authenticators !== null) {
            $transport->setAuthenticators($authenticators);
        }

        if ($authentication !== SmtpAuthentication::None && filled($config['username'] ?? null)) {
            $transport->setUsername((string) $config['username']);
            $transport->setPassword((string) ($config['password'] ?? ''));
        }

        if (filled($config['local_domain'] ?? null)) {
            $transport->setLocalDomain((string) $config['local_domain']);
        }

        return $transport;
    }

    /**
     * @return array<string, mixed>
     */
    public function settingsToConfig(SmtpSetting $settings): array
    {
        return [
            'transport' => 'dynamic_smtp',
            'host' => $settings->host,
            'port' => $settings->port,
            'encryption' => $settings->encryption?->value ?? SmtpEncryption::Tls->value,
            'authentication' => $settings->authentication?->value ?? SmtpAuthentication::Auto->value,
            'username' => $settings->username,
            'password' => $settings->hasStoredPassword() ? $settings->password : null,
            'local_domain' => parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'localhost',
        ];
    }

    /**
     * @return list<AuthenticatorInterface>|null
     */
    public function authenticatorsFor(SmtpAuthentication $authentication): ?array
    {
        return match ($authentication) {
            SmtpAuthentication::Auto => null,
            SmtpAuthentication::None => [],
            SmtpAuthentication::Login => [new LoginAuthenticator],
            SmtpAuthentication::Plain => [new PlainAuthenticator],
            SmtpAuthentication::CramMd5 => [new CramMd5Authenticator],
            SmtpAuthentication::Xoauth2 => [new XOAuth2Authenticator],
        };
    }
}
