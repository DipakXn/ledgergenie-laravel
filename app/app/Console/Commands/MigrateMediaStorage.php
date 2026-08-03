<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Services\ModulePathGenerator;

class MigrateMediaStorage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:migrate-storage {--force : Force migration even if target disk matches}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate media files from legacy public storage disk to dedicated media disk with ModulePathGenerator organization.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $targetDiskName = config('media-library.disk_name', 'media');
        $this->info("Starting Media Storage Migration to disk: [{$targetDiskName}]...");

        $targetDisk = Storage::disk($targetDiskName);
        $legacyDisk = Storage::disk('public');
        $pathGenerator = new ModulePathGenerator();

        $query = Media::query();
        if (! $this->option('force')) {
            $query->where('disk', '!=', $targetDiskName)->orWhereNull('disk');
        }

        $mediaItems = $query->get();

        if ($mediaItems->isEmpty()) {
            $this->info("No media items require migration.");
            return self::SUCCESS;
        }

        $migratedCount = 0;
        $failedCount = 0;

        foreach ($mediaItems as $media) {
            $this->line("Processing Media ID #{$media->id} ({$media->file_name})...");

            $newRelativeDir = $pathGenerator->getPath($media);
            $newFullPathDir = $targetDisk->path($newRelativeDir);

            // Candidate legacy source locations
            $dateFolder = $media->created_at ? $media->created_at->format('d-m-Y') : date('d-m-Y');
            $candidateOldPaths = [
                "{$dateFolder}/{$media->file_name}",
                "{$media->id}/{$media->file_name}",
                $media->file_name,
            ];

            // Add search scan for all files in legacy disk matching file_name
            $foundSourcePath = null;

            foreach ($candidateOldPaths as $cand) {
                if ($legacyDisk->exists($cand) || file_exists(storage_path("app/public/{$cand}"))) {
                    $foundSourcePath = $cand;
                    break;
                }
            }

            if (! $foundSourcePath && $legacyDisk->exists('')) {
                $allLegacyFiles = $legacyDisk->allFiles();
                foreach ($allLegacyFiles as $f) {
                    if (basename($f) === $media->file_name) {
                        $foundSourcePath = $f;
                        break;
                    }
                }
            }

            $fileCopied = false;

            if ($foundSourcePath) {
                $stream = $legacyDisk->readStream($foundSourcePath);
                if ($stream) {
                    $targetDisk->writeStream($newRelativeDir . $media->file_name, $stream);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                    $fileCopied = true;
                } else {
                    $legacyAbsPath = storage_path("app/public/{$foundSourcePath}");
                    if (file_exists($legacyAbsPath)) {
                        if (! file_exists($newFullPathDir)) {
                            mkdir($newFullPathDir, 0755, true);
                        }
                        copy($legacyAbsPath, $newFullPathDir . $media->file_name);
                        $fileCopied = true;
                    }
                }
            } elseif ($targetDisk->exists($newRelativeDir . $media->file_name)) {
                $fileCopied = true; // Already present in target location
            }

            // Copy conversions if present
            if ($foundSourcePath) {
                $oldConversionsDir = dirname($foundSourcePath) . '/conversions';
                $newConversionsDir = $pathGenerator->getPathForConversions($media);
                if ($legacyDisk->exists($oldConversionsDir)) {
                    $files = $legacyDisk->allFiles($oldConversionsDir);
                    foreach ($files as $file) {
                        $fileName = basename($file);
                        $stream = $legacyDisk->readStream($file);
                        if ($stream) {
                            $targetDisk->writeStream($newConversionsDir . $fileName, $stream);
                            if (is_resource($stream)) {
                                fclose($stream);
                            }
                        }
                    }
                }
            }

            if ($fileCopied) {
                // Update media record disk column
                $media->disk = $targetDiskName;
                $media->save();
                $migratedCount++;
                $this->info(" -> Successfully migrated Media ID #{$media->id} to {$newRelativeDir}{$media->file_name}");
            } else {
                $failedCount++;
                $this->error(" -> Could not locate source file for Media ID #{$media->id} in storage/app/public");
            }
        }

        $this->info("Migration completed! Successful: {$migratedCount}, Failed: {$failedCount}");

        return self::SUCCESS;
    }
}
