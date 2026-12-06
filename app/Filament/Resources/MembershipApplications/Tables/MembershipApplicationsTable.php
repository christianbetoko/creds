<?php

namespace App\Filament\Resources\MembershipApplications\Tables;

use App\Models\MembershipApplication;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MembershipApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Candidat')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('organization_name')
                    ->label('Organisation')
                    ->searchable()
                    ->placeholder('Personne physique'),
                TextColumn::make('membership_category')
                    ->label('Catégorie souhaitée')
                    ->formatStateUsing(fn (string $state): string => MembershipApplication::MEMBERSHIP_CATEGORIES[$state] ?? $state)
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Courriel')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'Nouvelle',
                        'reviewing' => 'En examen',
                        'approved' => 'Acceptée',
                        'rejected' => 'Refusée',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'reviewing' => 'info',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Reçue le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'new' => 'Nouvelle',
                        'reviewing' => 'En examen',
                        'approved' => 'Acceptée',
                        'rejected' => 'Refusée',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Lire la demande'),
                EditAction::make()->label('Traiter'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
