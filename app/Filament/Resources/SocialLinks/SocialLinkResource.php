<?php

namespace App\Filament\Resources\SocialLinks;

use App\Filament\Resources\SocialLinks\Pages\ManageSocialLinks;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\SocialLink;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-share';

    protected static string|UnitEnum|null $navigationGroup = Menu::PARAMETRES;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Réseaux sociaux';

    protected static ?string $pluralModelLabel = 'Réseaux sociaux';

    protected static ?string $modelLabel = 'Réseau social';

    protected static ?string $recordTitleAttribute = 'url';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Select::make('platform')->label('Réseau')
                ->options(SocialLink::platformOptions())
                ->required()->native(false)->live(),
            TextInput::make('url')->label('Adresse du compte')
                ->required()->url()->maxLength(255)
                ->placeholder('https://www.facebook.com/creds.unikin')
                ->helperText('Pour WhatsApp : https://wa.me/243XXXXXXXXX'),
            TextInput::make('label')->label('Nom affiché (facultatif)')->maxLength(100)
                ->helperText('Par défaut : le nom du réseau. Utile pour « Autre ».'),
            TextInput::make('icon')->label('Icône (facultatif)')->maxLength(60)
                ->placeholder(fn ($get) => SocialLink::PLATFORMS[$get('platform')][1] ?? 'ri-global-line')
                ->helperText('Classe remixicon (remixicon.com). Laisser vide pour l’icône du réseau.'),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Toggle::make('is_active')->label('Afficher sur le site')->default(true)->inline(false),
        ])->columns(2), 'social_links');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('platform')->label('Réseau')
                    ->formatStateUsing(fn (SocialLink $record) => $record->name()),
                TextColumn::make('url')->label('Adresse')->limit(50)
                    ->url(fn (SocialLink $record) => $record->url, shouldOpenInNewTab: true)->color('primary'),
                ToggleColumn::make('is_active')->label('Affiché'),
            ])
            ->emptyStateHeading('Aucun réseau social')
            ->emptyStateDescription('Ajoutez les comptes officiels du CREDS : ils s’afficheront dans le pied de page, le menu mobile et la page Contact.')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSocialLinks::route('/')];
    }
}
