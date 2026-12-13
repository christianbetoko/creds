<?php

namespace App\Filament\Resources\DocumentTypes;

use App\Filament\Resources\DocumentTypes\Pages\ManageDocumentTypes;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\DocumentType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DocumentTypeResource extends Resource
{
    protected static ?string $model = DocumentType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 80;

    protected static ?string $navigationLabel = 'Types de documents';

    protected static ?string $pluralModelLabel = 'Types de documents';

    protected static ?string $modelLabel = 'Type de document';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(100),
            TextInput::make('slug')->label('Identifiant')->required()->maxLength(100)
                ->unique(ignoreRecord: true)->alphaDash()
                ->default(fn () => null)
                ->disabledOn('edit')->dehydrated()
                ->helperText('Non modifiable après création (lié aux documents existants).'),
            TextInput::make('icon')->label('Icône (remixicon)')->default('ri-file-line')->maxLength(60)
                ->helperText('Ex. ri-file-line, ri-book-open-line. Voir remixicon.com.'),
            Select::make('section')->label('Page où ce type est présenté')
                ->options(DocumentType::SECTIONS)->native(false)
                ->placeholder('Bibliothèque uniquement')
                ->helperText('La Bibliothèque affiche toujours tous les types.'),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Toggle::make('is_active')->label('Actif')->default(true),
        ])->columns(2), 'document_types');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('slug')->label('Identifiant')->color('gray'),
                TextColumn::make('section')->label('Page')->badge()
                    ->formatStateUsing(fn (?string $state) => DocumentType::SECTIONS[$state] ?? 'Bibliothèque'),
                TextColumn::make('documents_count')->label('Documents')->counts('documents'),
                IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, DocumentType $record) {
                    if ($record->documents()->exists()) {
                        Notification::make()->danger()
                            ->title('Suppression impossible : des documents utilisent ce type.')->send();
                        $action->cancel();
                    }
                }),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageDocumentTypes::route('/')];
    }
}
