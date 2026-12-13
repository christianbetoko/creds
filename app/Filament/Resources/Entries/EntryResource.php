<?php

namespace App\Filament\Resources\Entries;

use App\Filament\Resources\Entries\Pages\ManageEntries;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Filament\Support\UploadTypes;
use App\Models\Entry;
use App\Models\EntryType;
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

class EntryResource extends Resource
{
    protected static ?string $model = Entry::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string|UnitEnum|null $navigationGroup = Menu::RECHERCHE;

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'Réalisations (expertise & impact)';

    protected static ?string $pluralModelLabel = 'Réalisations (expertise & impact)';

    protected static ?string $modelLabel = 'Réalisation';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('title')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
            Select::make('entry_type_id')->label('Catégorie')
                ->options(fn () => EntryType::orderBy('sort_order')->pluck('name', 'id')->all())
                ->required()->native(false)
                ->helperText('La catégorie détermine la page où la fiche apparaît.'),
            DatePicker::make('happened_at')->label('Date'),
            TextInput::make('location')->label('Lieu')->maxLength(255),
            TextInput::make('beneficiaries')->label('Bénéficiaires')->maxLength(255),
            TextInput::make('communities_count')->label('Communautés accompagnées')->numeric()->integer()->minValue(0)
                ->helperText('Nombre vérifié de communautés accompagnées par cette réalisation. Alimente le chiffre clé de l’accueil.'),
            TextInput::make('person')->label('Personne (témoignage)')->maxLength(255),
            TextInput::make('person_role')->label('Fonction de la personne')->maxLength(255),
            TextInput::make('url')->label('Lien externe')->url()->maxLength(255),
            Textarea::make('summary')->label('Résumé')->rows(3)->columnSpanFull(),
            Textarea::make('body')->label('Contenu')->rows(8)->columnSpanFull(),
            FileUpload::make('file')->acceptedFileTypes(UploadTypes::DOCUMENTS)->label('Document (PDF…)')->disk('public')->directory('entries')->maxSize(20480),
            FileUpload::make('image')->label('Image')->image()->disk('public')->directory('entry-images')->imageEditor(),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'entries');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type.name')->label('Catégorie')->badge(),
                TextColumn::make('happened_at')->label('Date')->date('d/m/Y')->sortable(),
                IconColumn::make('is_featured')->label('Une')->boolean(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('entry_type_id')->label('Catégorie')
                    ->options(fn () => EntryType::orderBy('sort_order')->pluck('name', 'id')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageEntries::route('/')];
    }
}
