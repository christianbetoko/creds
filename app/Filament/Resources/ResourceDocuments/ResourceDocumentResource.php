<?php

namespace App\Filament\Resources\ResourceDocuments;

use App\Filament\Resources\ResourceDocuments\Pages\ManageResourceDocuments;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Filament\Support\UploadTypes;
use App\Models\DocumentType;
use App\Models\ResourceDocument;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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

class ResourceDocumentResource extends Resource
{
    protected static ?string $model = ResourceDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static string|UnitEnum|null $navigationGroup = Menu::MEDIAS;

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Bibliothèque & documents';

    protected static ?string $pluralModelLabel = 'Bibliothèque & documents';

    protected static ?string $modelLabel = 'Document';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Select::make('type')->label('Type')
                ->options(DocumentType::orderBy('sort_order')->pluck('name', 'slug')->all())
                ->required()->native(false)
                ->helperText('Gérez les types dans « Types de documents » : ils déterminent la page où le document apparaît.'),
            TextInput::make('title')->label('Titre')->required()->maxLength(255),
            TextInput::make('author')->label('Auteur(s)')->maxLength(255),
            TextInput::make('year')->label('Année')->numeric()->minValue(1900)->maxValue(2100),
            Textarea::make('description')->label('Description')->rows(3)->maxLength(1000)->columnSpanFull(),
            FileUpload::make('file')->acceptedFileTypes(UploadTypes::DOCUMENTS)->label('Fichier (PDF…)')->disk('public')->directory('library')->maxSize(51200),
            TextInput::make('url')->label('Lien externe (si pas de fichier)')->url()->maxLength(255),
            FileUpload::make('cover')->label('Couverture')->image()->disk('public')->directory('library-covers')->imageEditor(),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'resource_documents');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type')->label('Type')->badge()
                    ->formatStateUsing(fn (string $state) => DocumentType::where('slug', $state)->value('name') ?? $state),
                TextColumn::make('year')->label('Année')->sortable(),
                TextColumn::make('downloads')->label('Téléchargements')->sortable(),
                IconColumn::make('is_featured')->label('Une')->boolean(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Type')
                    ->options(DocumentType::orderBy('sort_order')->pluck('name', 'slug')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageResourceDocuments::route('/')];
    }
}
