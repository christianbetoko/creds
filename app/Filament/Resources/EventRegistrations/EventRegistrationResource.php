<?php

namespace App\Filament\Resources\EventRegistrations;

use App\Filament\Resources\EventRegistrations\Pages\ManageEventRegistrations;
use App\Filament\Support\Menu;
use App\Models\Event;
use App\Models\EventRegistration;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class EventRegistrationResource extends Resource
{
    protected static ?string $model = EventRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-ticket';

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 50;

    protected static ?string $navigationLabel = 'Inscriptions aux événements';

    protected static ?string $pluralModelLabel = 'Inscriptions aux événements';

    protected static ?string $modelLabel = 'Inscription';

    public static function getNavigationBadge(): ?string
    {
        $pending = EventRegistration::where('status', 'pending')->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('event_id')
                ->label('Événement')
                ->options(fn () => Event::orderByDesc('starts_at')->pluck('title', 'id'))
                ->disabled()
                ->dehydrated(false),
            TextInput::make('name')->label('Nom')->required()->maxLength(150),
            TextInput::make('email')->label('E-mail')->email()->required()->maxLength(150),
            TextInput::make('phone')->label('Téléphone'),
            TextInput::make('organisation')->label('Organisation'),
            Select::make('status')->label('Statut')->options(EventRegistration::STATUSES)->required(),
            Textarea::make('message')->label('Message')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('organisation')->label('Organisation')->toggleable(),
                TextColumn::make('event.title')->label('Événement')->limit(40)->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => EventRegistration::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_id')->label('Événement')->relationship('event', 'title'),
                SelectFilter::make('status')->label('Statut')->options(EventRegistration::STATUSES),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('confirm')
                        ->label('Confirmer')
                        ->icon('heroicon-o-check')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'confirmed']))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEventRegistrations::route('/'),
        ];
    }
}
