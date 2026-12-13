<?php

namespace App\Filament\Resources\Stats;

use App\Filament\Resources\Stats\Pages\CreateStat;
use App\Filament\Resources\Stats\Pages\EditStat;
use App\Filament\Resources\Stats\Pages\ListStats;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\Stat;
use App\Support\KeyFigures;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class StatResource extends Resource
{
    protected static ?string $model = Stat::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = Menu::ACCUEIL;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Chiffres clés';

    protected static ?string $pluralModelLabel = 'Chiffres clés';

    protected static ?string $modelLabel = 'Chiffre clé';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Section::make('Chiffre clé')
                ->description('Les chiffres de l’accueil sont calculés à partir des contenus publiés. Un chiffre saisi à la main n’est affiché qu’après vérification.')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(120),

                    Forms\Components\Select::make('source')
                        ->label('Origine du chiffre')
                        ->options(KeyFigures::options())
                        ->default('projects')
                        ->required()
                        ->live(),

                    Forms\Components\Placeholder::make('computed_value')
                        ->label('Valeur calculée aujourd’hui')
                        ->content(fn (Get $get) => number_format((int) KeyFigures::compute((string) $get('source')), 0, ',', ' ')
                            .' — '.(KeyFigures::SOURCES[$get('source')][4] ?? ''))
                        ->visible(fn (Get $get) => array_key_exists((string) $get('source'), KeyFigures::SOURCES))
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('number')
                        ->label('Nombre')
                        ->numeric()
                        ->integer()
                        ->minValue(0)
                        ->required(fn (Get $get) => $get('source') === KeyFigures::MANUAL)
                        ->visible(fn (Get $get) => $get('source') === KeyFigures::MANUAL),

                    Forms\Components\TextInput::make('source_note')
                        ->label('Source de vérification')
                        ->placeholder('Ex. : rapport annuel 2026, feuilles de présence…')
                        ->maxLength(255)
                        ->required(fn (Get $get) => filled($get('verified_at')))
                        ->visible(fn (Get $get) => $get('source') === KeyFigures::MANUAL),

                    Forms\Components\DatePicker::make('verified_at')
                        ->label('Vérifié le')
                        ->helperText('Laisser vide tant que le chiffre n’est pas vérifié : il ne sera pas affiché. Modifier le nombre annule la vérification.')
                        ->maxDate(now())
                        ->visible(fn (Get $get) => $get('source') === KeyFigures::MANUAL),

                    Forms\Components\TextInput::make('link')
                        ->label('Lien')
                        ->helperText('Adresse complète ou chemin du site, ex. /projets.')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('icon')
                        ->label('Icône')
                        ->helperText('Classe Bootstrap Icons, ex. bi bi-people.')
                        ->maxLength(120),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Ordre')
                        ->numeric()
                        ->integer()
                        ->default(0),

                    Forms\Components\Toggle::make('status')
                        ->label('Afficher sur l’accueil')
                        ->default(true),
                ])
                ->columns(2),
        ]), 'stats');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),

                Tables\Columns\TextColumn::make('source')
                    ->label('Origine')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === KeyFigures::MANUAL ? 'Saisie manuelle' : 'Calcul automatique')
                    ->color(fn (string $state) => $state === KeyFigures::MANUAL ? 'gray' : 'success'),

                Tables\Columns\TextColumn::make('display_value')
                    ->label('Valeur affichée')
                    ->state(fn (Stat $record) => $record->value())
                    ->formatStateUsing(fn ($state) => number_format((int) $state, 0, ',', ' '))
                    ->placeholder('Non vérifié')
                    ->description(fn (Stat $record) => $record->origin()),

                Tables\Columns\IconColumn::make('shown')
                    ->label('Sur l’accueil')
                    ->state(fn (Stat $record) => $record->status && $record->value() > 0)
                    ->boolean()
                    ->tooltip(fn (Stat $record) => match (true) {
                        ! $record->status => 'Masqué (désactivé)',
                        $record->value() === null => 'Masqué : chiffre non vérifié',
                        $record->value() === 0 => 'Masqué : valeur nulle',
                        default => 'Affiché',
                    }),

                Tables\Columns\ToggleColumn::make('status')
                    ->label('Actif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        1 => 'Actif',
                        0 => 'Inactif',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStats::route('/'),
            'create' => CreateStat::route('/create'),
            'edit' => EditStat::route('/{record}/edit'),
        ];
    }
}
