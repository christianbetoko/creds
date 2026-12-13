<?php

namespace App\Filament\Resources\Partners\Tables;

use App\Models\PartnerCategory;
use App\Models\PartnershipType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('logo')->label('Logo')->disk('public'),
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('category')->label('Catégorie')->badge()
                    ->formatStateUsing(fn (string $state) => PartnerCategory::where('slug', $state)->value('name') ?? $state),
                TextColumn::make('partnership_type')->label('Type')
                    ->formatStateUsing(fn (?string $state) => $state ? (PartnershipType::where('slug', $state)->value('name') ?? $state) : null),
                IconColumn::make('is_active')->label('Visible')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Catégorie')
                    ->options(fn () => PartnerCategory::orderBy('sort_order')->pluck('name', 'slug')),
                SelectFilter::make('partnership_type')->label('Type')
                    ->options(fn () => PartnershipType::orderBy('sort_order')->pluck('name', 'slug')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
