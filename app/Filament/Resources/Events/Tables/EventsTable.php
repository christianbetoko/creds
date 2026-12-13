<?php

namespace App\Filament\Resources\Events\Tables;

use App\Models\EventType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('Visuel')->disk('public'),
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type.name')->label('Type')->badge(),
                TextColumn::make('starts_at')->label('Début')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('registrations_count')->label('Inscrits')->counts('registrations'),
                IconColumn::make('is_published')->label('Publié')->boolean(),
                IconColumn::make('is_featured')->label('À la une')->boolean(),
            ])
            ->filters([
                SelectFilter::make('event_type')
                    ->label('Type')
                    ->options(fn () => EventType::orderBy('sort_order')->pluck('name', 'slug')),
                TernaryFilter::make('is_published')->label('Publié'),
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
