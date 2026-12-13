<?php

namespace App\Filament\Resources\Entreprises;

use App\Filament\Resources\Entreprises\Pages\CreateEntreprise;
use App\Filament\Resources\Entreprises\Pages\EditEntreprise;
use App\Filament\Resources\Entreprises\Pages\ListEntreprises;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\Entreprise;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class EntrepriseResource extends Resource
{
    protected static ?string $model = Entreprise::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static string|UnitEnum|null $navigationGroup = Menu::PARAMETRES;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Informations du CREDS';

    protected static ?string $pluralModelLabel = 'Informations Entreprise';

    protected static ?string $modelLabel = 'Entreprise';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([

            Section::make('Identité & Présentation')
                ->schema([

                    Forms\Components\TextInput::make('name')
                        ->label('Nom de l\'université / entreprise')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('sigle')
                        ->label('Sigle')
                        ->maxLength(255),

                ])->columns(2),

            Section::make('Paramètres du site')
                ->schema([
                    Forms\Components\Toggle::make('is_maintenance')
                        ->label('Mode maintenance')
                        ->helperText('Active le mode maintenance pour le site.')
                        ->default(false)
                        ->required(),

                    Forms\Components\Toggle::make('show_developer_credit')
                        ->label('Afficher le crédit du développeur')
                        ->helperText('Mention « Développé par Christian Betoko » en bas du pied de page. Elle reste toujours indiquée dans les mentions légales.')
                        ->default(true),
                ]),

            Section::make('Contacts & Localisation')
                ->schema([
                    Forms\Components\TextInput::make('address')
                        ->label('Adresse physique')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('phone')
                        ->label('Téléphone')
                        ->tel()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->label('Adresse Email')
                        ->email()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('longitude')
                        ->label('Longitude')
                        ->numeric()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('latitude')
                        ->label('Latitude')
                        ->numeric()
                        ->maxLength(255),
                ])->columns(2),

            Section::make('Logos & Identité Visuelle')
                ->schema([
                    Forms\Components\FileUpload::make('logo')
                        ->label('Logo 1')
                        ->image()
                        ->disk('public')
                        ->directory('entreprise')
                        ->imageEditor(),

                    Forms\Components\FileUpload::make('logo_white')
                        ->label('Logo1 monochrome (Blanc)')
                        ->image()
                        ->disk('public')
                        ->directory('entreprise')
                        ->imageEditor(),
                    Forms\Components\FileUpload::make('logo2')
                        ->label('Logo 2')
                        ->image()
                        ->disk('public')
                        ->directory('entreprise')
                        ->imageEditor(),

                    Forms\Components\FileUpload::make('logo2_white')
                        ->label('Logo2 monochrome (Blanc)')
                        ->image()
                        ->disk('public')
                        ->directory('entreprise')
                        ->imageEditor(),
                ])->columns(2),

        ]), 'entreprises');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone'),

                Tables\Columns\IconColumn::make('is_maintenance')
                    ->label('Maintenance')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEntreprises::route('/'),
            'create' => CreateEntreprise::route('/create'),
            'edit' => EditEntreprise::route('/{record}/edit'),
        ];
    }
}
