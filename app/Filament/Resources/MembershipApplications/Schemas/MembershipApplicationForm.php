<?php

namespace App\Filament\Resources\MembershipApplications\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MembershipApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Examen administratif')
                    ->schema([
                        Select::make('status')
                            ->label('Décision / statut')
                            ->options([
                                'new' => 'Nouvelle demande',
                                'reviewing' => 'En cours d’examen',
                                'approved' => 'Acceptée',
                                'rejected' => 'Refusée',
                            ])
                            ->required(),
                        Textarea::make('admin_notes')
                            ->label('Notes internes')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
