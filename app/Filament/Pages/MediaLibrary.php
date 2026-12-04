<?php

namespace App\Filament\Pages;

use App\Support\Admin\AdminCapabilities;
use App\Modules\Media\Models\MediaFolder;
use App\Modules\Media\Services\MediaCatalog;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class MediaLibrary extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Media Library';

    protected static string|\UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Media Library';

    protected ?string $subheading = 'Upload, search, and reuse images and PDFs.';

    protected string $view = 'filament.pages.media-library';

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'cms.media_library');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label('Upload')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->modalHeading('Upload')
                ->modalSubmitActionLabel('Submit')
                ->modalWidth(Width::Large)
                ->schema([
                    Select::make('folder_id')
                        ->label('Folder')
                        ->placeholder('Library')
                        ->options(fn () => MediaFolder::query()->orderBy('name')->pluck('name', 'id')),
                    TextInput::make('new_folder_name')
                        ->label('Create folder')
                        ->placeholder('Optional new folder name')
                        ->maxLength(80)
                        ->helperText('Leave blank to use the folder above. Enter a name to create a folder for this upload.'),
                    FileUpload::make('file')
                        ->label('File')
                        ->required()
                        ->storeFiles(false)
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                            'image/webp',
                            'application/pdf',
                        ])
                        ->maxSize(10240)
                        ->helperText('JPG, PNG, GIF, and WebP up to 4 MB. PDF up to 10 MB. Existing files are not replaced.'),
                ])
                ->action(function (array $data, MediaCatalog $catalog): void {
                    try {
                        $folderId = filled($data['folder_id'] ?? null) ? (int) $data['folder_id'] : null;
                        $newFolderName = trim((string) ($data['new_folder_name'] ?? ''));

                        if ($newFolderName !== '') {
                            $folderId = $catalog->createFolder($newFolderName)->id;
                        }

                        $catalog->store(
                            $this->uploadedFile($data['file'] ?? null),
                            $folderId,
                            auth()->id(),
                        );
                    } catch (ValidationException $exception) {
                        $firstError = $exception->validator->errors()->first('file')
                            ?: $exception->validator->errors()->first('folder')
                            ?: 'The file could not be uploaded.';
                        Notification::make()
                            ->title($firstError)
                            ->danger()
                            ->send();

                        return;
                    }

                    $this->dispatch('media-library-refresh');

                    Notification::make()
                        ->title('File uploaded.')
                        ->success()
                        ->send();
                }),
        ];
    }

    private function uploadedFile(mixed $file): UploadedFile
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
            'file' => 'Choose a file to upload.',
        ]);
    }
}
