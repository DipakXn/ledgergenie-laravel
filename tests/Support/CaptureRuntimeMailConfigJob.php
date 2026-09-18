<?php

namespace Tests\Support;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

class CaptureRuntimeMailConfigJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    /**
     * @var array<string, mixed>|null
     */
    public static ?array $captured = null;

    public function handle(): void
    {
        self::$captured = [
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'dynamic_host' => config('mail.mailers.dynamic_smtp.host'),
            'dynamic_port' => config('mail.mailers.dynamic_smtp.port'),
            'dynamic_encryption' => config('mail.mailers.dynamic_smtp.encryption'),
        ];
    }
}
