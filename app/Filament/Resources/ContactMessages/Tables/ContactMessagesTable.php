<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('last_name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Adresse e-mail')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('message')
                    ->label('Message')
                    ->limit(70)
                    ->searchable()
                    ->tooltip(fn (ContactMessage $record): string => (string) $record->getAttribute('message')),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'Nouveau',
                        'read' => 'Lu',
                        'resolved' => 'Traité',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'read' => 'info',
                        'resolved' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'new' => 'Nouveau',
                        'read' => 'Lu',
                        'resolved' => 'Traité',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lire le message'),
                Action::make('markAsRead')
                    ->label('Marquer comme lu')
                    ->color('success')
                    ->visible(fn (ContactMessage $record): bool => $record->getAttribute('status') === 'new')
                    ->action(fn (ContactMessage $record) => $record->update(['status' => 'read'])),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
