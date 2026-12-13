<?php

namespace App\Filament\Resources\PartnershipTypes;

use App\Filament\Resources\PartnershipTypes\Pages\ManagePartnershipTypes;
use App\Filament\Resources\PartnershipTypes\Schemas\PartnershipTypeForm;
use App\Filament\Resources\PartnershipTypes\Tables\PartnershipTypesTable;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\PartnershipType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PartnershipTypeResource extends Resource
{
    protected static ?string $model = PartnershipType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-link';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 120;

    protected static ?string $navigationLabel = 'Types de partenariat';

    protected static ?string $pluralModelLabel = 'Types de partenariat';

    protected static ?string $modelLabel = 'Type de partenariat';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append(PartnershipTypeForm::configure($schema), 'partnership_types');
    }

    public static function table(Table $table): Table
    {
        return PartnershipTypesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePartnershipTypes::route('/'),
        ];
    }
}
