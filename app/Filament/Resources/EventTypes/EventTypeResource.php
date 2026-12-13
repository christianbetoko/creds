<?php

namespace App\Filament\Resources\EventTypes;

use App\Filament\Resources\EventTypes\Pages\ManageEventTypes;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\EventType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class EventTypeResource extends Resource
{
    protected static ?string $model = EventType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Types d’événements';

    protected static ?string $pluralModelLabel = 'Types d’événements';

    protected static ?string $modelLabel = 'Type d’événement';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('name')
                ->label('Nom')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                    if ($operation === 'create' && blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state, '_'));
                    }
                }),
            TextInput::make('slug')
                ->label('Identifiant')
                ->required()
                ->maxLength(100)
                ->unique(ignoreRecord: true)
                ->disabledOn('edit')
                ->dehydrated(),
            TextInput::make('icon')
                ->label('Icône (classe remixicon)')
                ->default('ri-calendar-event-line')
                ->helperText('Ex. ri-mic-line, ri-group-line, ri-live-line'),
            Textarea::make('description')->label('Description')->rows(2),
            Toggle::make('in_conferences')->label('Afficher dans la page Conférences')->default(false),
            Toggle::make('is_active')->label('Actif')->default(true),
        ]), 'event_types');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('slug')->label('Identifiant')->badge(),
                TextColumn::make('events_count')->label('Événements')->counts('events'),
                IconColumn::make('in_conferences')->label('Conférences')->boolean(),
                IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (EventType $record) => $record->events()->doesntExist()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEventTypes::route('/'),
        ];
    }
}
