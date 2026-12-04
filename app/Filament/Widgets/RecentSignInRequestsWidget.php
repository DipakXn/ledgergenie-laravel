<?php

namespace App\Filament\Widgets;

use App\Support\Admin\AdminCapabilities;
use App\Filament\Resources\SignInRequestResource;
use App\Filament\Support\AdminUi;
use App\Models\SignInRequest;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentSignInRequestsWidget extends TableWidget
{
    public static function canView(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'dashboard.crm_widgets');
    }

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Sign In Requests';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent Sign In Requests')
            ->description('Latest onboarding requests from the website.')
            ->headerActions([
                Action::make('viewAll')
                    ->label('View all')
                    ->url(SignInRequestResource::getUrl('index'))
                    ->color('gray'),
            ])
            ->query(
                SignInRequest::query()->latest('created_at')
            )
            ->columns([
                AdminUi::nameColumn(),
                TextColumn::make('user_type')
                    ->label('User Type')
                    ->badge()
                    ->color(fn (string $state) => $state === 'CPA' ? 'primary' : 'success'),
                TextColumn::make('plan')
                    ->label('Plan')
                    ->limit(24),
                TextColumn::make('region')
                    ->label('Region'),
                AdminUi::readStatusColumn(),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->date()
                    ->sortable(),
            ])
            ->recordUrl(fn (SignInRequest $record): string => SignInRequestResource::getUrl('view', ['record' => $record]))
            ->paginated([8])
            ->defaultPaginationPageOption(8)
            ->defaultSort('created_at', 'desc');
    }
}
