<?php

namespace App\Filament\Resources\TeamMembers\Tables;

use App\Models\TeamGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeamMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('photo')->label('Photo')->disk('public')->circular(),
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('role')->label('Fonction')->searchable(),
                TextColumn::make('group')->label('Groupe')->badge()
                    ->formatStateUsing(fn (string $state) => TeamGroup::where('slug', $state)->value('name') ?? $state),
                IconColumn::make('is_active')->label('Visible')->boolean(),
            ])
            ->filters([
                SelectFilter::make('group')->label('Groupe')
                    ->options(fn () => TeamGroup::orderBy('sort_order')->pluck('name', 'slug')),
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
