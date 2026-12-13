<?php

namespace App\Filament\Resources\Partners\Schemas;

use App\Models\PartnerCategory;
use App\Models\PartnershipType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Partenaire')
                ->schema([
                    TextInput::make('name')->label('Nom')->required()->maxLength(255),
                    TextInput::make('acronym')->label('Sigle / acronyme')->maxLength(50),
                    Select::make('category')->label('Catégorie (page où il apparaît)')
                        ->options(fn () => PartnerCategory::orderBy('sort_order')->pluck('name', 'slug'))
                        ->required(),
                    Select::make('partnership_type')->label('Type de partenariat')
                        ->options(fn () => PartnershipType::orderBy('sort_order')->pluck('name', 'slug')),
                    TextInput::make('country')->label('Pays')->maxLength(100),
                    TextInput::make('website')->label('Site web (URL)')->url()->maxLength(255),
                    Textarea::make('description')->label('Présentation / nature de la collaboration')->rows(4)->columnSpanFull(),
                ])->columns(2),

            Section::make('Logo')
                ->description('Le logo n’est affiché qu’avec l’autorisation du partenaire et une relation institutionnelle vérifiée.')
                ->schema([
                    FileUpload::make('logo')->label('Logo')->image()->disk('public')->directory('partners'),
                    Toggle::make('logo_authorized')->label('Autorisation de publier le logo obtenue')->default(false),
                ])->columns(2),

            Section::make('Affichage')
                ->schema([
                    TextInput::make('sort_order')->label('Ordre d’affichage')->numeric()->default(0),
                    Toggle::make('is_active')->label('Visible sur le site')->default(true),
                ])->columns(2),
        ])->columns(1);
    }
}
