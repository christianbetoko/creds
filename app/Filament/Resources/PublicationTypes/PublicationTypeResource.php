<?php

namespace App\Filament\Resources\PublicationTypes;

use App\Filament\Resources\PublicationTypes\Pages\ManagePublicationTypes;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\PublicationType;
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

class PublicationTypeResource extends Resource
{
    protected static ?string $model = PublicationType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Types de publications';

    protected static ?string $pluralModelLabel = 'Types de publications';

    protected static ?string $modelLabel = 'Type de publication';

    protected static ?string $recordTitleAttribute = 'name';

    public static function pageOptions(): array
    {
        return collect(['articles', 'ouvrages', 'revue', 'actes', 'rapports', 'working-papers', 'policy-briefs'])
            ->mapWithKeys(fn ($s) => [$s => config("navigation.$s.label") ?? config("navigation.$s.title") ?? ucfirst($s)])
            ->all();
    }

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(100),
            TextInput::make('slug')->label('Identifiant')->required()->maxLength(100)
                ->unique(ignoreRecord: true)->alphaDash()
                ->disabledOn('edit')->dehydrated()
                ->helperText('Non modifiable après création.'),
            TextInput::make('icon')->label('Icône (remixicon)')->default('ri-article-line')->maxLength(60),
            Select::make('page')->label('Page où les publications de ce type apparaissent')
                ->options(fn () => static::pageOptions())->native(false)->required(),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Toggle::make('is_active')->label('Actif')->default(true),
        ])->columns(2), 'publication_types');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('slug')->label('Identifiant')->color('gray'),
                TextColumn::make('page')->label('Page')->badge(),
                TextColumn::make('publications_count')->label('Publications')->counts('publications'),
                IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, PublicationType $record) {
                    if ($record->publications()->exists()) {
                        Notification::make()->danger()
                            ->title('Suppression impossible : des publications utilisent ce type.')->send();
                        $action->cancel();
                    }
                }),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePublicationTypes::route('/')];
    }
}
