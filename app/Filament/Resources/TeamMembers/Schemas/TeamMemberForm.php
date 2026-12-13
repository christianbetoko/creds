<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use App\Models\TeamGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identité')
                ->schema([
                    TextInput::make('name')->label('Nom complet')->required()->maxLength(255),
                    Select::make('group')->label('Groupe')
                        ->options(fn () => TeamGroup::orderBy('sort_order')->pluck('name', 'slug'))
                        ->required()->default('direction'),
                    TextInput::make('role')->label('Fonction / rôle')->maxLength(255),
                    TextInput::make('grade')->label('Grade / diplôme')->maxLength(255),
                    TextInput::make('institution')->label('Institution')->maxLength(255),
                    TextInput::make('expertise')->label('Domaine d’expertise')->maxLength(255),
                    FileUpload::make('photo')->label('Photo')->image()->imageEditor()
                        ->disk('public')->directory('team')->columnSpanFull(),
                    Textarea::make('bio')->label('Courte biographie')->rows(4)->columnSpanFull(),
                ])->columns(2),

            Section::make('Contact et réseaux sociaux')
                ->description('Seuls les champs renseignés sont affichés sur le site.')
                ->schema([
                    TextInput::make('email')->label('E-mail professionnel')->email()->maxLength(255),
                    TextInput::make('phone')->label('Téléphone')->tel()->maxLength(50),
                    TextInput::make('linkedin')->label('LinkedIn (URL)')->url()->maxLength(255),
                    TextInput::make('facebook')->label('Facebook (URL)')->url()->maxLength(255),
                    TextInput::make('twitter')->label('X / Twitter (URL)')->url()->maxLength(255),
                    TextInput::make('orcid')->label('ORCID (URL)')->url()->maxLength(255),
                    TextInput::make('google_scholar')->label('Google Scholar (URL)')->url()->maxLength(255),
                    TextInput::make('researchgate')->label('ResearchGate (URL)')->url()->maxLength(255),
                ])->columns(2),

            Section::make('Affichage')
                ->schema([
                    TextInput::make('sort_order')->label('Ordre d’affichage')->numeric()->default(0),
                    Toggle::make('is_active')->label('Visible sur le site')->default(true),
                ])->columns(2),
        ])->columns(1);
    }
}
