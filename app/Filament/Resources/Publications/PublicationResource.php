<?php

namespace App\Filament\Resources\Publications;

use App\Filament\Resources\Publications\Pages\ManagePublications;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Filament\Support\UploadTypes;
use App\Models\Publication;
use App\Models\PublicationType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static string|UnitEnum|null $navigationGroup = Menu::RECHERCHE;

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Publications scientifiques';

    protected static ?string $pluralModelLabel = 'Publications scientifiques';

    protected static ?string $modelLabel = 'Publication';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Select::make('publication_type_id')->label('Type')
                ->options(fn () => PublicationType::orderBy('sort_order')->pluck('name', 'id')->all())
                ->required()->native(false)
                ->helperText('Le type détermine la page où la publication apparaît (gérez-les dans « Types de publications »).'),
            TextInput::make('title')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('authors')->label('Auteur(s)')->maxLength(255),
            TextInput::make('year')->label('Année')->numeric()->minValue(1900)->maxValue(2100),
            DatePicker::make('published_at')->label('Date de publication'),
            TextInput::make('source')->label('Revue / ouvrage / collection')->maxLength(255),
            Select::make('program_id')->label('Programme scientifique')
                ->relationship('program', 'title')->searchable()->preload()
                ->helperText('Permet le filtre par programme et l’affichage sur la page du programme.'),
            Select::make('members')->label('Chercheurs du CREDS (auteurs)')
                ->relationship('members', 'name')->multiple()->searchable()->preload()
                ->helperText('Relie la publication aux fiches des chercheurs. Le champ « Auteur(s) » reste le texte affiché.'),
            TextInput::make('programme')->label('Projet / précision (texte libre)')->maxLength(255),
            TextInput::make('keywords')->label('Mots-clés')->maxLength(255)->helperText('Séparés par des virgules.'),
            Textarea::make('abstract')->label('Résumé')->rows(5)->columnSpanFull(),
            TextInput::make('doi')->label('DOI')->maxLength(255),
            TextInput::make('identifier')->label('ISSN / ISBN / ORCID')->maxLength(255),
            FileUpload::make('file')->acceptedFileTypes(UploadTypes::PDF)->label('Fichier PDF')->disk('public')->directory('publications')->maxSize(51200),
            TextInput::make('url')->label('Lien externe (si pas de fichier)')->url()->maxLength(255),
            FileUpload::make('cover')->label('Couverture')->image()->disk('public')->directory('publication-covers')->imageEditor(),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'publications');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type.name')->label('Type')->badge(),
                TextColumn::make('authors')->label('Auteur(s)')->limit(30)->toggleable(),
                TextColumn::make('year')->label('Année')->sortable(),
                TextColumn::make('downloads')->label('Téléchargements')->sortable(),
                IconColumn::make('is_featured')->label('Une')->boolean(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('publication_type_id')->label('Type')
                    ->options(fn () => PublicationType::orderBy('sort_order')->pluck('name', 'id')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePublications::route('/')];
    }
}
