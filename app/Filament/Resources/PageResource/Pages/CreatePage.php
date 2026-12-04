<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\PageResource;
use App\Models\Page;
use App\Services\Cms\Scaffold\PageAssetScaffolder;
use App\Services\Cms\Scaffold\ViewAssetScaffolder;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class CreatePage extends CreateRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = PageResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        unset($data['template']);

        if (! filled($data['robots_meta'] ?? null)) {
            unset($data['robots_meta']);
        }

        $record = new Page($data);
        $record->deferPublishAssetCheck = true;

        $created = [];
        $result = null;
        $writer = app(ViewAssetScaffolder::class);

        try {
            return DB::transaction(function () use ($record, &$created, &$result) {
                $record->save();

                $scaffolder = app(PageAssetScaffolder::class);
                $key = $scaffolder->templateKeyForSlug((string) $record->slug);
                $result = $scaffolder->scaffold($key);
                $created = $result->createdPaths();

                $record->deferPublishAssetCheck = false;
                $record->template = $key;
                $record->save();

                return $record;
            });
        } catch (ValidationException $exception) {
            $writer->deleteCreated($created);

            throw $exception;
        } catch (Throwable $exception) {
            $writer->deleteCreated($created);

            Log::error('Page scaffold failed.', [
                'message' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'title' => 'The page files could not be created. Nothing was saved.',
                'data.title' => 'The page files could not be created. Nothing was saved.',
            ]);
        }
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Page created';
    }

    protected function afterCreate(): void
    {
        $this->attachPendingLibraryMedia();
    }
}
