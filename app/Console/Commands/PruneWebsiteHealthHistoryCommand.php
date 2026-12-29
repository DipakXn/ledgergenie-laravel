<?php

namespace App\Console\Commands;

use App\Services\WebsiteHealth\WebsiteHealthRecorder;
use Illuminate\Console\Command;

class PruneWebsiteHealthHistoryCommand extends Command
{
    protected $signature = 'website-health:prune';

    protected $description = 'Remove website health history older than the configured retention window.';

    public function handle(WebsiteHealthRecorder $recorder): int
    {
        $deleted = $recorder->pruneHistory();
        $this->info("Pruned {$deleted} website health record(s).");

        return self::SUCCESS;
    }
}