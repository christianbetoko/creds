<?php

namespace App\Filament\Resources\Entreprises\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EntrepriseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identité')->schema([
                    TextInput::make('name')->label('Dénomination officielle')->maxLength(255),
                    TextInput::make('sigle')->label('Acronyme')->maxLength(255),
                    TextInput::make('address')->label('Adresse')->maxLength(255),
                    TextInput::make('phone')->label('Téléphone')->maxLength(255),
                    TextInput::make('email')->label('E-mail')->email()->maxLength(255),
                    TextInput::make('latitude')->label('Latitude')->maxLength(255),
                    TextInput::make('longitude')->label('Longitude')->maxLength(255),
                ])->columns(2),

                Section::make('Logos et documents')->schema([
                    FileUpload::make('logo')->label('Logo')->image()->disk('public')->directory('entreprise'),
                    FileUpload::make('logo_white')->label('Logo (version blanche)')->image()->disk('public')->directory('entreprise'),
                    FileUpload::make('logo2')->label('Logo secondaire')->image()->disk('public')->directory('entreprise'),
                    FileUpload::make('logo2_white')->label('Logo secondaire (blanc)')->image()->disk('public')->directory('entreprise'),
                    FileUpload::make('presentation_file')
                        ->label('Présentation institutionnelle (PDF)')
                        ->acceptedFileTypes(['application/pdf'])
                        ->disk('public')
                        ->directory('entreprise'),
                ])->columns(2),

                Toggle::make('is_maintenance')->label('Mode maintenance'),
                Toggle::make('show_developer_credit')->label('Afficher le crédit du développeur')->default(true),
            ]);
    }
}
