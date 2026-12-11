<?php

namespace App\Filament\Forms;

use Closure;
use App\Filament\Support\LibraryFieldState;
use App\Modules\Media\Models\MediaAsset;
use App\Modules\Media\Services\MediaCatalog;
use App\Support\Content\ContentBlocks;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class MediaLibraryPicker
{
    /**
     * @return array<Closure(): Action>|array<Closure(SpatieMediaLibraryFileUpload): Action>
     */
    public static function hintActionsForCollection(string $collection): array
    {
        return [
            fn (): Action => self::forCollection($collection),
            fn (SpatieMediaLibraryFileUpload $component): Action => self::replaceForSpatieCollection($collection, $component),
        ];
    }

    /**
     * @return array<Closure(FileUpload): Action>
     */
    public static function hintActionsForField(): array
    {
        return [
            fn (FileUpload $component): Action => self::forField($component),
            fn (FileUpload $component): Action => self::replaceForUploadField($component),
        ];
    }

    public static function forCollection(string $collection): Action
    {
        return self::chooseAction('choose_library_'.$collection)
            ->modalContent(fn () => view('filament.media.picker', [
                'collection' => $collection,
                'statePath' => null,
            ]));
    }

    public static function forField(FileUpload $component): Action
    {
        $statePath = $component->getStatePath();

        return self::chooseAction('choose_library_'.md5($statePath))
            ->modalContent(fn () => view('filament.media.picker', [
                'collection' => null,
                'statePath' => $statePath,
            ]));
    }

    public static function replaceForSpatieCollection(string $collection, SpatieMediaLibraryFileUpload $component): Action
    {
        $statePath = $component->getStatePath();

        return self::replaceAction('replace_library_'.$collection.'_'.md5($statePath))
            ->visible(fn (): bool => self::canReplaceSpatieCollection($component, $collection))
            ->action(function (array $data) use ($component, $collection): void {
                $record = $component->getRecord();
                $media = ($record && $record->exists) ? $record->getFirstMedia($collection) : null;

                if ($media) {
                    self::runReplaceAttachedMedia($media, $data['file'] ?? null);

                    $record->refresh();
                    $record->load('media');

                    return;
                }

                $asset = self::resolveAssetForSpatieUpload($component, $collection);

                if (! $asset) {
                    Notification::make()
                        ->title('No image is selected to replace.')
                        ->warning()
                        ->send();

                    return;
                }

                self::runReplace($asset, $data['file'] ?? null);
            });
    }

    public static function replaceForUploadField(FileUpload $component): Action
    {
        $statePath = $component->getStatePath();

        return self::replaceAction('replace_upload_'.md5($statePath))
            ->visible(fn (): bool => self::hasReplaceableUploadState($component->getState()))
            ->action(function (array $data) use ($component): void {
                $state = $component->getState();
                $asset = self::resolveAssetForUploadState($state);

                if ($asset) {
                    self::runReplace($asset, $data['file'] ?? null);

                    return;
                }

                $path = self::pathFromUploadState($state);

                if ($path === null) {
                    Notification::make()
                        ->title('No image is selected to replace.')
                        ->warning()
                        ->send();

                    return;
                }

                self::runReplaceAtPath(ContentBlocks::diskName(), $path, $data['file'] ?? null);
            });
    }

    private static function chooseAction(string $name): Action
    {
        return Action::make($name)
            ->label('Choose from library')
            ->color('success')
            ->link()
            ->modalHeading('Media Library')
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close')
            ->modalWidth(Width::SevenExtraLarge);
    }

    private static function replaceAction(string $name): Action
    {
        return Action::make($name)
            ->label('Replace image')
            ->color('warning')
            ->link()
            ->modalHeading('Replace image')
            ->modalDescription('Upload a new file with the same extension. The public URL stays the same when the file path is unchanged.')
            ->modalSubmitActionLabel('Replace')
            ->modalWidth(Width::Large)
            ->schema([
                FileUpload::make('file')
                    ->label('New image')
                    ->image()
                    ->required()
                    ->storeFiles(false)
                    ->maxSize(4096),
            ]);
    }

    private static function runReplaceAtPath(string $disk, string $path, mixed $file): void
    {
        try {
            app(MediaCatalog::class)->replaceAtPath($disk, $path, self::toUploadedFile($file));
        } catch (ValidationException $exception) {
            Notification::make()
                ->title($exception->validator->errors()->first('file') ?: 'The image could not be replaced.')
                ->danger()
                ->send();

            return;
        } catch (Throwable) {
            Notification::make()
                ->title('The image could not be replaced.')
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('Image replaced.')
            ->success()
            ->send();
    }

    private static function runReplaceAttachedMedia(Media $media, mixed $file): void
    {
        try {
            app(MediaCatalog::class)->replaceAttachedMedia($media, self::toUploadedFile($file));
        } catch (ValidationException $exception) {
            Notification::make()
                ->title($exception->validator->errors()->first('file') ?: 'The image could not be replaced.')
                ->danger()
                ->send();

            return;
        } catch (Throwable) {
            Notification::make()
                ->title('The image could not be replaced.')
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('Image replaced.')
            ->success()
            ->send();
    }

    private static function runReplace(MediaAsset $asset, mixed $file): void
    {
        try {
            app(MediaCatalog::class)->replace($asset, self::toUploadedFile($file));
        } catch (ValidationException $exception) {
            Notification::make()
                ->title($exception->validator->errors()->first('file') ?: 'The image could not be replaced.')
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('Image replaced.')
            ->success()
            ->send();
    }

    private static function resolveAssetForSpatieUpload(SpatieMediaLibraryFileUpload $component, string $collection): ?MediaAsset
    {
        $state = $component->getState();

        if (is_array($state)) {
            foreach (array_keys($state) as $key) {
                $assetId = LibraryFieldState::assetId((string) $key);

                if ($assetId !== null) {
                    return MediaAsset::query()->find($assetId);
                }
            }
        }

        $record = $component->getRecord();

        if ($record && $record->exists && $record->hasMedia($collection)) {
            $media = $record->getFirstMedia($collection);
            $catalogAssetId = (int) ($media?->getCustomProperty(MediaCatalog::CATALOG_ASSET_PROPERTY) ?? 0);

            if ($catalogAssetId > 0) {
                return MediaAsset::query()->find($catalogAssetId);
            }

            return self::resolveAssetForMedia($media);
        }

        return null;
    }

    private static function canReplaceSpatieCollection(SpatieMediaLibraryFileUpload $component, string $collection): bool
    {
        if (self::resolveAssetForSpatieUpload($component, $collection) !== null) {
            return true;
        }

        $record = $component->getRecord();

        return (bool) ($record && $record->exists && $record->hasMedia($collection));
    }

    private static function hasReplaceableUploadState(mixed $state): bool
    {
        if (self::resolveAssetForUploadState($state) !== null) {
            return true;
        }

        $path = self::pathFromUploadState($state);

        return $path !== null && Storage::disk(ContentBlocks::diskName())->exists($path);
    }

    private static function pathFromUploadState(mixed $state): ?string
    {
        if (is_array($state)) {
            foreach (array_keys($state) as $key) {
                if (LibraryFieldState::assetId((string) $key) !== null) {
                    continue;
                }

                $path = self::managedPath((string) $key);

                if ($path !== null) {
                    return $path;
                }
            }

            $value = array_values($state)[0] ?? null;

            if (is_string($value)) {
                return self::managedPath($value);
            }
        }

        if (is_string($state)) {
            return self::managedPath($state);
        }

        return null;
    }

    private static function resolveAssetForUploadState(mixed $state): ?MediaAsset
    {
        if (is_array($state)) {
            foreach (array_keys($state) as $key) {
                $assetId = LibraryFieldState::assetId((string) $key);

                if ($assetId !== null) {
                    return MediaAsset::query()->find($assetId);
                }
            }

            $value = array_values($state)[0] ?? null;

            if (is_string($value)) {
                $path = self::managedPath($value);

                if ($path !== null) {
                    return self::resolveAssetForPath($path);
                }
            }
        }

        if (is_string($state)) {
            $path = self::managedPath($state);

            if ($path !== null) {
                return self::resolveAssetForPath($path);
            }
        }

        return null;
    }

    private static function resolveAssetForMedia(?Media $media): ?MediaAsset
    {
        if (! $media) {
            return null;
        }

        $relative = ltrim(str_replace('\\', '/', $media->getPathRelativeToRoot()), '/');

        if ($relative === '') {
            return null;
        }

        return MediaAsset::query()->where('spatie_media_id', $media->id)->first()
            ?? MediaAsset::query()
                ->where('disk', $media->disk)
                ->where('path', $relative)
                ->first();
    }

    private static function resolveAssetForPath(string $path): ?MediaAsset
    {
        $disk = ContentBlocks::diskName();

        return MediaAsset::query()
            ->where('disk', $disk)
            ->where('path', $path)
            ->first();
    }

    private static function managedPath(string $value): ?string
    {
        $path = ltrim(str_replace('\\', '/', trim($value)), '/');

        return ContentBlocks::isManagedPath($path) ? $path : null;
    }

    private static function toUploadedFile(mixed $file): UploadedFile
    {
        if ($file instanceof UploadedFile || $file instanceof TemporaryUploadedFile) {
            return $file;
        }

        if (is_array($file)) {
            $first = reset($file);

            if ($first instanceof UploadedFile || $first instanceof TemporaryUploadedFile) {
                return $first;
            }
        }

        throw ValidationException::withMessages([
            'file' => 'Choose an image to upload.',
        ]);
    }
}