<?php

namespace App\Filament\Resources\MediaTypes;

use App\Filament\Resources\MediaTypes\Pages\ManageMediaTypes;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\MediaType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class MediaTypeResource extends Resource
{
    protected static ?string $model = MediaType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 70;

    protected static ?string $navigationLabel = 'Types de médias';

    protected static ?string $pluralModelLabel = 'Types de médias';

    protected static ?string $modelLabel = 'Type de média';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(100),
            TextInput::make('slug')->label('Identifiant')->required()->maxLength(100)
                ->unique(ignoreRecord: true)->alphaDash()
                ->disabledOn('edit')->dehydrated()
                ->helperText('Non modifiable après création (lié aux médias existants).'),
            TextInput::make('icon')->label('Icône (remixicon)')->default('ri-file-line')->maxLength(60)
                ->helperText('Ex. ri-movie-line, ri-mic-line. Voir remixicon.com.'),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Toggle::make('is_active')->label('Actif (filtre affiché sur le site)')->default(true),
        ])->columns(2), 'media_types');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('slug')->label('Identifiant')->color('gray'),
                TextColumn::make('items_count')->label('Médias')->counts('items'),
                IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, MediaType $record) {
                    if ($record->items()->exists()) {
                        Notification::make()->danger()
                            ->title('Suppression impossible : des médias utilisent ce type.')->send();
                        $action->cancel();
                    }
                }),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMediaTypes::route('/')];
    }
}
