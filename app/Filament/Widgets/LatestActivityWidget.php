<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Models\ActivityLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Dernières modifications faites dans l'administration (journal d'activité). */
class LatestActivityWidget extends TableWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Dernières modifications dans l’administration';

    public static function canView(): bool
    {
        return ActivityLogResource::canViewAny();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ActivityLog::query()->latest('created_at')->limit(8))
            ->paginated(false)
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->since(),
                TextColumn::make('user_name')->label('Par'),
                TextColumn::make('action')->label('Action')->badge()
                    ->formatStateUsing(fn (string $state) => ActivityLog::ACTIONS[$state] ?? $state),
                TextColumn::make('subject_label')->label('Élément')->limit(60),
            ])
            ->headerActions([])
            ->emptyStateHeading('Aucune modification enregistrée pour l’instant');
    }
}
