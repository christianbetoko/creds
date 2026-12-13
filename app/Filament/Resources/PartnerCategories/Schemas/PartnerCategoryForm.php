<?php

namespace App\Filament\Resources\PartnerCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartnerCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nom de la catégorie')->required()->maxLength(255),
            TextInput::make('slug')->label('Identifiant (page)')
                ->helperText('Relie la catégorie à sa page du site ; non modifiable.')
                ->disabled()->dehydrated(false),
            Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
            TextInput::make('sort_order')->label('Ordre d’affichage')->numeric()->default(0),
            Toggle::make('is_active')->label('Visible sur le site')->default(true),
        ])->columns(2);
    }
}
