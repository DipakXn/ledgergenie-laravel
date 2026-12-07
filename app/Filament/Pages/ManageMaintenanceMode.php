<?php

namespace App\Filament\Pages;

use App\Models\MaintenanceActionLog;
use App\Services\Maintenance\MaintenanceAuditLogger;
use App\Services\Maintenance\PublicWebsiteMaintenanceService;
use App\Support\Admin\AdminCapabilities;
use App\Support\Maintenance\MaintenanceBypass;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ManageMaintenanceMode extends Page
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Maintenance Mode';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 25;

    protected static ?string $title = 'Maintenance Mode';

    protected ?string $subheading = 'Take the public website offline while signed-in administrators keep working.';

    protected string $view = 'filament.pages.manage-maintenance-mode';

    public array $data = [];

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.website_settings_maintenance');
    }

    public function mount(): void
    {
        $this->form->fill([
            'enabled' => app(PublicWebsiteMaintenanceService::class)->isActive(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Public website')
                    ->description('Visitors see a maintenance page. Administrators can still browse the website and this panel.')
                    ->schema([
                        Placeholder::make('current_status')
                            ->label('Current status')
                            ->content(function (): HtmlString {
                                $active = app(PublicWebsiteMaintenanceService::class)->isActive();
                                $label = $active ? 'Enabled' : 'Disabled';

                                return new HtmlString('<span class="text-sm font-medium text-gray-950 dark:text-white">'.e($label).'</span>');
                            }),

                        Toggle::make('enabled')
                            ->label('Maintenance mode')
                            ->helperText('Turn this on to show the maintenance page to public visitors.')
                            ->inline(false),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $desired = (bool) ($data['enabled'] ?? false);
        $service = app(PublicWebsiteMaintenanceService::class);
        $currentlyActive = $service->isActive();

        if ($desired === $currentlyActive) {
            Notification::make()
                ->title('No changes to save')
                ->info()
                ->send();

            return;
        }

        $bypassSecret = null;

        try {
            if ($desired) {
                $bypassSecret = $service->enable();
                MaintenanceBypass::queueCookieIfEligible(auth()->user());
            } else {
                $service->disable();
            }
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('Failed to update maintenance mode')
                ->body('Please try again or check the application logs.')
                ->danger()
                ->send();

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            $desired
                ? MaintenanceActionLog::ACTION_PUBLIC_MAINTENANCE_ENABLED
                : MaintenanceActionLog::ACTION_PUBLIC_MAINTENANCE_DISABLED,
            auth()->user(),
        );

        $this->form->fill(['enabled' => $service->isActive()]);

        if ($desired) {
            $body = 'The public site shows the maintenance page. Admin login and this panel stay available.';

            if ($bypassSecret !== null && AdminCapabilities::allows(auth()->user(), 'admin.website_settings')) {
                $body .= ' Bookmark this emergency bypass URL: '.url('/'.$bypassSecret);
            }

            Notification::make()
                ->title('Maintenance mode is now enabled')
                ->body($body)
                ->success()
                ->duration(15000)
                ->send();

            return;
        }

        Notification::make()
            ->title('Maintenance mode is now disabled')
            ->success()
            ->send();
    }
}