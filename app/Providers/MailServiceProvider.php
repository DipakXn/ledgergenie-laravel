<?php

namespace App\Providers;

use App\Listeners\Mail\ApplyDynamicSmtpOnQueue;
use App\Listeners\Mail\MarkFailedEmailLogOnJobException;
use App\Listeners\Mail\RecordOutgoingEmail;
use App\Services\Mail\DynamicSmtpManager;
use App\Services\Mail\DynamicSmtpTransportFactory;
use App\Services\Mail\EmailLogContext;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Queue\Events\JobExceptionOccurred;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class MailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(EmailLogContext::class);
        $this->app->singleton(DynamicSmtpTransportFactory::class);
        $this->app->singleton(DynamicSmtpManager::class);
    }

    public function boot(): void
    {
        Mail::extend('dynamic_smtp', function (array $config = []) {
            return $this->app->make(DynamicSmtpTransportFactory::class)->makeFromArray($config);
        });

        Event::listen(MessageSending::class, [RecordOutgoingEmail::class, 'handleSending']);
        Event::listen(MessageSent::class, [RecordOutgoingEmail::class, 'handleSent']);
        Event::listen(JobProcessing::class, ApplyDynamicSmtpOnQueue::class);
        Event::listen(JobExceptionOccurred::class, MarkFailedEmailLogOnJobException::class);

        $this->app->make(DynamicSmtpManager::class)->applyToRuntime();
    }
}
