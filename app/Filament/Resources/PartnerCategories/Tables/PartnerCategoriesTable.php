<?php

namespace App\Filament\Resources\PartnerCategories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnerCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Catégorie')->searchable(),
                TextColumn::make('slug')->label('Page')->badge(),
                TextColumn::make('partners_count')->label('Partenaires')->counts('partners'),
                IconColumn::make('is_active')->label('Visible')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
