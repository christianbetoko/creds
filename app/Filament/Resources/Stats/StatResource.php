<?php

namespace App\Filament\Resources\Stats;

use App\Filament\Resources\Stats\Pages\CreateStat;
use App\Filament\Resources\Stats\Pages\EditStat;
use App\Filament\Resources\Stats\Pages\ListStats;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\Stat;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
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

    protected static ?string $pluralModelLabel = 'Statistiques';

    protected static ?string $modelLabel = 'Statistique';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Section::make('Détails de la statistique')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('number')
                        ->label('Nombre')
                        ->numeric()
                        ->integer()
                        ->required(),

                    Forms\Components\TextInput::make('link')
                        ->label('Lien')
                        ->url()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('icon')
                        ->label('Icône')
                        ->maxLength(255),

                    Forms\Components\Toggle::make('status')
                        ->label('Actif')
                        ->default(true)
                        ->required(),
                ])
                ->columns(2),
        ]), 'stats');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('number')
                    ->label('Nombre')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('link')
                    ->label('Lien')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('icon')
                    ->label('Icône')
                    ->placeholder('—')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('status')
                    ->label('Statut')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
