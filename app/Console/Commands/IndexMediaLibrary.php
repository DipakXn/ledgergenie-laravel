<?php

namespace App\Console\Commands;

use App\Modules\Media\Services\MediaCatalog;
use Illuminate\Console\Command;

class IndexMediaLibrary extends Command
{
    protected $signature = 'media:index-library';

    protected $description = 'Index existing media and content-block files into the media library without moving them.';

    public function handle(MediaCatalog $catalog): int
    {
        $count = $catalog->indexExisting();
        $this->info("Media library index updated ({$count} files).");

        return self::SUCCESS;
    }
}
