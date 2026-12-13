<?php

namespace App\Filament\Resources\OpportunityTypes;

use App\Filament\Resources\OpportunityTypes\Pages\ManageOpportunityTypes;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\OpportunityType;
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

class OpportunityTypeResource extends Resource
{
    protected static ?string $model = OpportunityType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 60;

    protected static ?string $navigationLabel = 'Types d’opportunités';

    protected static ?string $pluralModelLabel = 'Types d’opportunités';

    protected static ?string $modelLabel = 'Type d’opportunité';

    protected static ?string $recordTitleAttribute = 'name';

    public static function pageOptions(): array
    {
        return collect(['bourses', 'stages', 'fellowships', 'appels-projets', 'appels-communications', 'carrieres'])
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
            TextInput::make('icon')->label('Icône (remixicon)')->default('ri-briefcase-line')->maxLength(60),
            Select::make('page')->label('Page où les opportunités de ce type apparaissent')
                ->options(fn () => static::pageOptions())->native(false)->required(),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Toggle::make('is_active')->label('Actif')->default(true),
        ])->columns(2), 'opportunity_types');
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
                TextColumn::make('opportunities_count')->label('Opportunités')->counts('opportunities'),
                IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, OpportunityType $record) {
                    if ($record->opportunities()->exists()) {
                        Notification::make()->danger()
                            ->title('Suppression impossible : des opportunités utilisent ce type.')->send();
                        $action->cancel();
                    }
                }),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageOpportunityTypes::route('/')];
    }
}
