<?php

namespace Tests\Unit;

use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use App\Services\Mail\DynamicSmtpTransportFactory;
use ReflectionObject;
use Symfony\Component\Mailer\Transport\Smtp\Auth\CramMd5Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\LoginAuthenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\PlainAuthenticator;
use Symfony\Component\Mailer\Transport\Smtp\Auth\XOAuth2Authenticator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;
use Tests\TestCase;

class DynamicSmtpTransportFactoryTest extends TestCase
{
    public function test_none_encryption_uses_smtp_and_disables_starttls(): void
    {
        $transport = $this->factory()->makeFromArray([
            'host' => 'mx4.ibnhost.net',
            'port' => 2525,
            'encryption' => SmtpEncryption::None->value,
            'authentication' => SmtpAuthentication::CramMd5->value,
            'username' => 'ibntech@mx4.ibnhost.net',
            'password' => 'secret',
        ]);

        $this->assertInstanceOf(EsmtpTransport::class, $transport);
        $this->assertFalse($transport->isAutoTls());
        $this->assertFalse($transport->isTlsRequired());

        $stream = $transport->getStream();
        $this->assertInstanceOf(SocketStream::class, $stream);
        $this->assertSame('mx4.ibnhost.net', $stream->getHost());
        $this->assertSame(2525, $stream->getPort());
        $this->assertFalse($stream->isTLS());
        $this->assertSame(['CRAM-MD5'], $this->authenticatorKeywords($transport));
    }

    public function test_tls_enables_starttls_and_requires_tls(): void
    {
        $transport = $this->factory()->makeFromArray([
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls->value,
            'authentication' => SmtpAuthentication::Login->value,
            'username' => 'user@gmail.com',
            'password' => 'app-password',
        ]);

        $this->assertTrue($transport->isAutoTls());
        $this->assertTrue($transport->isTlsRequired());
        $this->assertSame(['LOGIN'], $this->authenticatorKeywords($transport));

        $stream = $transport->getStream();
        $this->assertInstanceOf(SocketStream::class, $stream);
        $this->assertSame(587, $stream->getPort());
        $this->assertFalse($stream->isTLS());
    }

    public function test_ssl_uses_implicit_tls(): void
    {
        $transport = $this->factory()->makeFromArray([
            'host' => 'smtp.gmail.com',
            'port' => 465,
            'encryption' => SmtpEncryption::Ssl->value,
            'authentication' => SmtpAuthentication::Plain->value,
            'username' => 'user@gmail.com',
            'password' => 'app-password',
        ]);

        $this->assertFalse($transport->isAutoTls());
        $this->assertFalse($transport->isTlsRequired());
        $this->assertSame(['PLAIN'], $this->authenticatorKeywords($transport));

        $stream = $transport->getStream();
        $this->assertInstanceOf(SocketStream::class, $stream);
        $this->assertTrue($stream->isTLS());
        $this->assertSame(465, $stream->getPort());
    }

    public function test_authentication_none_does_not_set_credentials(): void
    {
        $transport = $this->factory()->makeFromArray([
            'host' => 'smtp.example.test',
            'port' => 25,
            'encryption' => SmtpEncryption::None->value,
            'authentication' => SmtpAuthentication::None->value,
            'username' => 'should-not-apply',
            'password' => 'should-not-apply',
        ]);

        $this->assertSame('', $transport->getUsername());
        $this->assertSame('', $transport->getPassword());
        $this->assertSame([], $this->authenticatorKeywords($transport));
    }

    public function test_auto_authentication_keeps_default_authenticators(): void
    {
        $transport = $this->factory()->makeFromArray([
            'host' => 'smtp.example.test',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls->value,
            'authentication' => SmtpAuthentication::Auto->value,
            'username' => 'user@example.test',
            'password' => 'secret',
        ]);

        $keywords = $this->authenticatorKeywords($transport);

        $this->assertContains('CRAM-MD5', $keywords);
        $this->assertContains('LOGIN', $keywords);
        $this->assertContains('PLAIN', $keywords);
        $this->assertContains('XOAUTH2', $keywords);
    }

    public function test_xoauth2_uses_xoauth2_authenticator(): void
    {
        $transport = $this->factory()->makeFromArray([
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'encryption' => SmtpEncryption::Tls->value,
            'authentication' => SmtpAuthentication::Xoauth2->value,
            'username' => 'user@gmail.com',
            'password' => 'token',
        ]);

        $this->assertSame(['XOAUTH2'], $this->authenticatorKeywords($transport));
        $this->assertContainsOnlyInstancesOf(XOAuth2Authenticator::class, $this->authenticators($transport));
    }

    public function test_login_and_plain_authenticators_are_specific(): void
    {
        $login = $this->factory()->authenticatorsFor(SmtpAuthentication::Login);
        $plain = $this->factory()->authenticatorsFor(SmtpAuthentication::Plain);
        $cram = $this->factory()->authenticatorsFor(SmtpAuthentication::CramMd5);

        $this->assertCount(1, $login);
        $this->assertInstanceOf(LoginAuthenticator::class, $login[0]);
        $this->assertInstanceOf(PlainAuthenticator::class, $plain[0]);
        $this->assertInstanceOf(CramMd5Authenticator::class, $cram[0]);
    }

    protected function factory(): DynamicSmtpTransportFactory
    {
        return new DynamicSmtpTransportFactory;
    }

    /**
     * @return list<object>
     */
    protected function authenticators(EsmtpTransport $transport): array
    {
        $reflection = new ReflectionObject($transport);
        $property = $reflection->getProperty('authenticators');
        $property->setAccessible(true);

        return $property->getValue($transport);
    }

    /**
     * @return list<string>
     */
    protected function authenticatorKeywords(EsmtpTransport $transport): array
    {
        return array_map(
            fn ($authenticator) => $authenticator->getAuthKeyword(),
            $this->authenticators($transport)
        );
    }
}
