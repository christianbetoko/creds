<?php

namespace App\Filament\Resources\TeamGroups\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TeamGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nom du groupe')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                    if ($operation === 'create' && blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state, '_'));
                    }
                }),

            TextInput::make('slug')
                ->label('Identifiant (slug)')
                ->helperText('Non modifiable après création : il relie les membres au groupe.')
                ->required()
                ->maxLength(255)
                ->alphaDash()
                ->unique(ignoreRecord: true)
                ->disabledOn('edit')
                ->dehydrated(),

            Textarea::make('description')
                ->label('Description affichée sous le titre')
                ->rows(3)
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Ordre d’affichage')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('Visible sur le site')
                ->default(true),
        ])->columns(2);
    }
}
