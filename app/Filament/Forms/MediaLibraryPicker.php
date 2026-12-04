<?php

namespace App\Filament\Forms;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Support\Enums\Width;

class MediaLibraryPicker
{
    public static function forCollection(string $collection): Action
    {
        return self::action('choose_library_'.$collection)
            ->modalContent(fn () => view('filament.media.picker', [
                'collection' => $collection,
                'statePath' => null,
            ]));
    }

    public static function forField(FileUpload $component): Action
    {
        $statePath = $component->getStatePath();

        return self::action('choose_library_'.md5($statePath))
            ->modalContent(fn () => view('filament.media.picker', [
                'collection' => null,
                'statePath' => $statePath,
            ]));
    }

    private static function action(string $name): Action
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
}
