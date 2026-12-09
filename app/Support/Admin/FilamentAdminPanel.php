<?php

namespace App\Support\Admin;

use Filament\Facades\Filament;

final class FilamentAdminPanel
{
    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public static function url(callable $callback): mixed
    {
        $panel = Filament::getPanel('admin');
        Filament::setCurrentPanel($panel);

        return $callback();
    }
}