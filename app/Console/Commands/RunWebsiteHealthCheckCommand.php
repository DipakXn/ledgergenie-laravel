<?php

namespace App\Console\Commands;

use App\Enums\WebsiteHealthTrigger;
use App\Services\WebsiteHealth\WebsiteHealthRecorder;
use App\Services\WebsiteHealth\WebsiteHealthService;
use Illuminate\Console\Command;
use InvalidArgumentException;

class RunWebsiteHealthCheckCommand extends Command
{
    protected $signature = 'website-health:run {--trigger=scheduled : scheduled or manual}';

    protected $description = 'Run website health checks and store a snapshot.';

    public function handle(WebsiteHealthService $service, WebsiteHealthRecorder $recorder): int
    {
        $trigger = WebsiteHealthTrigger::tryFrom((string) $this->option('trigger'));

        if ($trigger === null) {
            throw new InvalidArgumentException('Trigger must be scheduled or manual.');
        }

        $payload = $service->run();
        $record = $recorder->record($payload, $trigger);

        $this->info(sprintf(
            'Website health snapshot #%d recorded (%s, %s).',
            $record->id,
            $trigger->value,
            $payload['overall_status']->value,
        ));

        return self::SUCCESS;
    }
}