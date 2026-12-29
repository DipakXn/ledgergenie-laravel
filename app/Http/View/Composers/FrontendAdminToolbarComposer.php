<?php

namespace App\Http\View\Composers;

use App\Models\User;
use App\Support\Admin\AdminCapabilities;
use App\Support\Admin\FrontendAdminToolbar;
use Filament\Facades\Filament;
use Illuminate\View\View;

class FrontendAdminToolbarComposer
{
    public function __construct(
        private FrontendAdminToolbar $toolbar,
    ) {}

    public function compose(View $view): void
    {
        $view->with('showFrontendAdminToolbar', false);
        $view->with('frontendAdminToolbar', null);

        $user = auth()->user();

        if (! $user instanceof User || ! $user->isActive()) {
            return;
        }

        if (! AdminCapabilities::allows($user, 'panel.access')) {
            return;
        }

        $panel = Filament::getPanel('admin');

        if (! $user->canAccessPanel($panel)) {
            return;
        }

        $view->with('showFrontendAdminToolbar', true);
        $view->with('frontendAdminToolbar', $this->toolbar->buildFor($user, $view->getData()));
    }
}